<?php

namespace App\Services;

use App\Models\ActivityLogModel;
use App\Models\BookingModel;
use App\Models\CheckInModel;
use App\Models\ETicketModel;
use App\Models\EventOfficerModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use RuntimeException;

class TicketService
{
    /**
     * Issue unique e-tickets (1 per unit quantity) for a verified paid booking.
     * Idempotent: if tickets already exist for a booking_item, does not duplicate.
     */
    public function issueTicketsForBooking(int $bookingId): array
    {
        $db           = db_connect();
        $bookingModel = new BookingModel();
        $booking      = $bookingModel->find($bookingId);

        if (! $booking || $booking['status'] !== 'paid') {
            throw new RuntimeException('E-Ticket hanya dapat diterbitkan untuk booking berstatus Paid.');
        }

        $items       = $db->table('booking_items')->where('booking_id', $bookingId)->get()->getResultArray();
        $ticketModel = new ETicketModel();
        $now         = date('Y-m-d H:i:s');
        $issued      = [];

        foreach ($items as $item) {
            $existingCount = $ticketModel->where('booking_item_id', $item['id'])->countAllResults();
            if ($existingCount >= (int) $item['quantity']) {
                continue; // Idempotent guard
            }

            $toCreate = (int) $item['quantity'] - $existingCount;
            for ($i = 0; $i < $toCreate; $i++) {
                $ticketCode = 'ETK-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
                $qrToken    = bin2hex(random_bytes(32)); // 64-char cryptographic random token

                $id = $ticketModel->insert([
                    'booking_item_id' => $item['id'],
                    'ticket_code'     => $ticketCode,
                    'attendee_name'   => $booking['customer_name'],
                    'attendee_email'  => $booking['customer_email'],
                    'qr_token'        => $qrToken,
                    'status'          => 'valid',
                    'issued_at'       => $now,
                ], true);

                $issued[] = $ticketModel->find($id);
            }
        }

        return $issued;
    }

    /**
     * Atomic QR Code validation and check-in for Ticket Officers / Organizers / Super Admins.
     */
    public function validateAndCheckIn(string $tokenOrCode, int $officerId, string $officerRole, ?int $selectedEventId = null): array
    {
        $tokenOrCode = trim($tokenOrCode);
        if ($tokenOrCode === '') {
            return ['valid' => false, 'code' => 'EMPTY', 'message' => 'QR Token atau kode tiket tidak boleh kosong.'];
        }

        $db  = db_connect();
        $now = date('Y-m-d H:i:s');

        $ticket = $db->table('e_tickets')
            ->select('e_tickets.*, bookings.booking_code, bookings.status as booking_status, bookings.event_id, events.event_name, events.event_date, events.venue, events.organizer_id, ticket_categories.ticket_name')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->join('events', 'events.id = bookings.event_id')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
            ->groupStart()
                ->where('e_tickets.qr_token', $tokenOrCode)
                ->orWhere('e_tickets.ticket_code', $tokenOrCode)
            ->groupEnd()
            ->get()
            ->getRowArray();

        if (! $ticket) {
            return [
                'valid'   => false,
                'code'    => 'NOT_FOUND',
                'message' => 'Tiket tidak ditemukan atau QR Code tidak valid.',
            ];
        }

        // Verify officer authorization for this event
        if ($officerRole === 'officer') {
            $officerModel = new EventOfficerModel();
            if (! $officerModel->isAssigned((int) $ticket['event_id'], $officerId)) {
                return [
                    'valid'   => false,
                    'code'    => 'UNAUTHORIZED_EVENT',
                    'message' => 'Anda tidak ditugaskan untuk memvalidasi acara: ' . $ticket['event_name'],
                    'ticket'  => $ticket,
                ];
            }
        } elseif ($officerRole === 'organizer' && (int) $ticket['organizer_id'] !== $officerId) {
            return [
                'valid'   => false,
                'code'    => 'UNAUTHORIZED_EVENT',
                'message' => 'Tiket ini bukan milik acara yang Anda kelola.',
                'ticket'  => $ticket,
            ];
        }

        if ($selectedEventId !== null && (int) $ticket['event_id'] !== $selectedEventId) {
            return [
                'valid'   => false,
                'code'    => 'WRONG_EVENT',
                'message' => "Tiket ini untuk acara '{$ticket['event_name']}', bukan acara yang dipilih.",
                'ticket'  => $ticket,
            ];
        }

        $checkInModel = new CheckInModel();

        // Check booking payment status
        if ($ticket['booking_status'] !== 'paid') {
            $checkInModel->insert([
                'e_ticket_id'  => $ticket['id'],
                'officer_id'   => $officerId,
                'checkin_time' => $now,
                'status'       => 'rejected_unpaid',
                'notes'        => 'Booking belum berstatus paid (' . $ticket['booking_status'] . ')',
            ]);

            return [
                'valid'   => false,
                'code'    => 'UNPAID',
                'message' => 'Pembayaran tiket belum terverifikasi.',
                'ticket'  => $ticket,
            ];
        }

        if ($ticket['status'] === 'cancelled') {
            $checkInModel->insert([
                'e_ticket_id'  => $ticket['id'],
                'officer_id'   => $officerId,
                'checkin_time' => $now,
                'status'       => 'rejected_invalid',
                'notes'        => 'Tiket sudah dibatalkan',
            ]);

            return [
                'valid'   => false,
                'code'    => 'CANCELLED',
                'message' => 'Tiket ini telah dibatalkan dan tidak dapat digunakan.',
                'ticket'  => $ticket,
            ];
        }

        // Atomic transition valid -> used (prevents concurrent double check-in)
        $db->transStart();
        $db->query(
            'UPDATE e_tickets SET status = ?, updated_at = ? WHERE id = ? AND status = ?',
            ['used', $now, $ticket['id'], 'valid']
        );

        if ($db->affectedRows() !== 1) {
            $db->transRollback();
            $checkInModel->insert([
                'e_ticket_id'  => $ticket['id'],
                'officer_id'   => $officerId,
                'checkin_time' => $now,
                'status'       => 'rejected_used',
                'notes'        => 'Tiket sudah digunakan sebelumnya',
            ]);

            return [
                'valid'   => false,
                'code'    => 'ALREADY_USED',
                'message' => 'DITOLAK! Tiket sudah pernah digunakan untuk check-in.',
                'ticket'  => $ticket,
            ];
        }

        $checkInModel->insert([
            'e_ticket_id'  => $ticket['id'],
            'officer_id'   => $officerId,
            'checkin_time' => $now,
            'status'       => 'success',
            'notes'        => 'Check-in berhasil',
        ]);
        $db->transComplete();

        $ticket['status']       = 'used';
        $ticket['checkin_time'] = $now;

        ActivityLogModel::record(
            $officerId,
            'ticket_checkin',
            "Check-in berhasil untuk tiket {$ticket['ticket_code']} ({$ticket['attendee_name']}) pada acara {$ticket['event_name']}"
        );

        return [
            'valid'   => true,
            'code'    => 'SUCCESS',
            'message' => 'Check-in BERHASIL! Selamat datang, ' . $ticket['attendee_name'] . '.',
            'ticket'  => $ticket,
        ];
    }

    /**
     * Render downloadable PDF binary for an E-Ticket.
     */
    public function generateTicketPdf(array $ticket): string
    {
        $qrService = new QRCodeService();
        $qrDataUri = $qrService->generateDataUri($ticket['qr_token'], 6);

        $html = view('tickets/pdf', [
            'ticket'    => $ticket,
            'qrDataUri' => $qrDataUri,
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A5', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }
}
