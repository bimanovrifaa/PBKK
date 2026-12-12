<?php

namespace App\Services;

use App\Models\ActivityLogModel;
use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\EventModel;
use App\Models\TicketCategoryModel;
use RuntimeException;

class BookingService
{
    /**
     * Create a new booking with atomic stock reservation to prevent overselling.
     *
     * @param int   $userId
     * @param int   $eventId
     * @param array $requestedItems Array of ['ticket_category_id' => int, 'quantity' => int]
     * @param array $customerData   ['customer_name', 'customer_email', 'customer_phone']
     * @param float $discount
     *
     * @return array Created booking record with items
     */
    public function createBooking(
        int $userId,
        int $eventId,
        array $requestedItems,
        array $customerData,
        float $discount = 0.0
    ): array {
        // First release any overdue bookings so stock is always accurate
        $this->expireOverdueBookings();

        $eventModel = new EventModel();
        $event      = $eventModel->find($eventId);
        if (! $event || $event['status'] !== 'published') {
            throw new RuntimeException('Acara tidak ditemukan atau belum dipublikasikan.');
        }

        // Filter non-zero quantities
        $items = [];
        foreach ($requestedItems as $item) {
            $qty = (int) ($item['quantity'] ?? 0);
            $catId = (int) ($item['ticket_category_id'] ?? 0);
            if ($qty > 0 && $catId > 0) {
                $items[] = ['ticket_category_id' => $catId, 'quantity' => $qty];
            }
        }

        if (empty($items)) {
            throw new RuntimeException('Silakan pilih minimal 1 tiket untuk dipesan.');
        }

        $db           = db_connect();
        $now          = date('Y-m-d H:i:s');
        $expiryMin    = (int) (env('tiketin.bookingExpiryMinutes') ?: 15);
        $adminFee     = (float) (env('tiketin.adminFee') !== null ? env('tiketin.adminFee') : 5000);
        $expiredAt    = date('Y-m-d H:i:s', strtotime("+{$expiryMin} minutes"));
        $bookingCode  = $this->generateBookingCode();

        $db->transException(true)->transStart();

        try {
            $subtotal       = 0.0;
            $preparedItems  = [];
            $ticketModel    = new TicketCategoryModel();

            foreach ($items as $req) {
                $cat = $ticketModel->where('id', $req['ticket_category_id'])
                    ->where('event_id', $eventId)
                    ->first();

                if (! $cat || $cat['status'] !== 'active') {
                    throw new RuntimeException('Kategori tiket tidak tersedia atau nonaktif.');
                }

                // Check sale period
                if (! empty($cat['sale_start']) && $now < $cat['sale_start']) {
                    throw new RuntimeException("Penjualan tiket {$cat['ticket_name']} belum dibuka.");
                }
                if (! empty($cat['sale_end']) && $now > $cat['sale_end']) {
                    throw new RuntimeException("Periode penjualan tiket {$cat['ticket_name']} telah berakhir.");
                }

                // Check max per order
                if ($req['quantity'] > (int) $cat['max_per_order']) {
                    throw new RuntimeException("Maksimal pembelian untuk {$cat['ticket_name']} adalah {$cat['max_per_order']} tiket per pesanan.");
                }

                // Atomic conditional stock reservation (prevents overselling under concurrency)
                $db->query(
                    'UPDATE ticket_categories
                     SET reserved_qty = reserved_qty + ?, updated_at = ?
                     WHERE id = ? AND status = ? AND deleted_at IS NULL
                       AND (quota - reserved_qty - sold_qty) >= ?',
                    [$req['quantity'], $now, $cat['id'], 'active', $req['quantity']]
                );

                if ($db->affectedRows() !== 1) {
                    throw new RuntimeException("Maaf, stok tiket {$cat['ticket_name']} tidak mencukupi.");
                }

                $unitPrice    = (float) $cat['price'];
                $itemSubtotal = $unitPrice * $req['quantity'];
                $subtotal    += $itemSubtotal;

                $preparedItems[] = [
                    'ticket_category_id' => $cat['id'],
                    'quantity'           => $req['quantity'],
                    'unit_price'         => $unitPrice,
                    'subtotal'           => $itemSubtotal,
                    'created_at'         => $now,
                ];
            }

            $totalAmount = max(0.0, $subtotal + $adminFee - $discount);

            $bookingModel = new BookingModel();
            $bookingId    = $bookingModel->insert([
                'booking_code'   => $bookingCode,
                'user_id'        => $userId,
                'event_id'       => $eventId,
                'booking_date'   => $now,
                'customer_name'  => trim($customerData['customer_name']),
                'customer_email' => trim($customerData['customer_email']),
                'customer_phone' => trim($customerData['customer_phone']),
                'subtotal'       => $subtotal,
                'admin_fee'      => $adminFee,
                'discount'       => $discount,
                'total_amount'   => $totalAmount,
                'status'         => 'pending',
                'expired_at'     => $expiredAt,
            ], true);

            $itemModel = new BookingItemModel();
            foreach ($preparedItems as $pi) {
                $pi['booking_id'] = $bookingId;
                $itemModel->insert($pi);
            }

            $db->transComplete();

            ActivityLogModel::record(
                $userId,
                'booking_created',
                "Booking {$bookingCode} dibuat untuk acara {$event['event_name']} (Total: Rp" . number_format($totalAmount, 0, ',', '.') . ')'
            );

            return $bookingModel->findDetailedByCode($bookingCode);
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    /**
     * Expire all overdue pending bookings and release reserved stock atomically.
     */
    public function expireOverdueBookings(): int
    {
        $db  = db_connect();
        $now = date('Y-m-d H:i:s');

        $overdue = $db->table('bookings')
            ->where('status', 'pending')
            ->where('expired_at <', $now)
            ->get()
            ->getResultArray();

        $expiredCount = 0;

        foreach ($overdue as $booking) {
            $db->transStart();

            // Atomic guard: only transition if still pending
            $db->query(
                'UPDATE bookings SET status = ?, updated_at = ? WHERE id = ? AND status = ?',
                ['expired', $now, $booking['id'], 'pending']
            );

            if ($db->affectedRows() === 1) {
                $items = $db->table('booking_items')->where('booking_id', $booking['id'])->get()->getResultArray();
                foreach ($items as $item) {
                    $db->query(
                        'UPDATE ticket_categories
                         SET reserved_qty = CASE WHEN reserved_qty >= ? THEN reserved_qty - ? ELSE 0 END,
                             updated_at = ?
                         WHERE id = ?',
                        [$item['quantity'], $item['quantity'], $now, $item['ticket_category_id']]
                    );
                }

                $db->table('payments')
                    ->where('booking_id', $booking['id'])
                    ->where('payment_status', 'pending')
                    ->update(['payment_status' => 'expired', 'updated_at' => $now]);

                $expiredCount++;
            }

            $db->transComplete();
        }

        return $expiredCount;
    }

    /**
     * Cancel a pending booking and release its reserved stock.
     */
    public function cancelBooking(int $bookingId, int $actorUserId): bool
    {
        $db  = db_connect();
        $now = date('Y-m-d H:i:s');

        $db->transStart();

        $db->query(
            'UPDATE bookings SET status = ?, updated_at = ? WHERE id = ? AND status = ?',
            ['cancelled', $now, $bookingId, 'pending']
        );

        if ($db->affectedRows() !== 1) {
            $db->transRollback();
            return false;
        }

        $items = $db->table('booking_items')->where('booking_id', $bookingId)->get()->getResultArray();
        foreach ($items as $item) {
            $db->query(
                'UPDATE ticket_categories
                 SET reserved_qty = CASE WHEN reserved_qty >= ? THEN reserved_qty - ? ELSE 0 END,
                     updated_at = ?
                 WHERE id = ?',
                [$item['quantity'], $item['quantity'], $now, $item['ticket_category_id']]
            );
        }

        $db->table('payments')
            ->where('booking_id', $bookingId)
            ->where('payment_status', 'pending')
            ->update(['payment_status' => 'failed', 'updated_at' => $now]);

        $db->transComplete();

        ActivityLogModel::record($actorUserId, 'booking_cancelled', "Booking ID #{$bookingId} dibatalkan dan stok dilepas.");

        return true;
    }

    private function generateBookingCode(): string
    {
        return 'TKT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }
}
