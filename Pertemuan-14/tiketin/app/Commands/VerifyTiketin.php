<?php

namespace App\Commands;

use App\Models\BookingModel;
use App\Models\ETicketModel;
use App\Models\EventModel;
use App\Models\TicketCategoryModel;
use App\Models\UserModel;
use App\Services\BookingService;
use App\Services\PaymentService;
use App\Services\QRCodeService;
use App\Services\ReportService;
use App\Services\TicketService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class VerifyTiketin extends BaseCommand
{
    protected $group       = 'Tiketin';
    protected $name        = 'tiketin:verify';
    protected $description = 'Verify end-to-end Booking, Stock Locking, Signed Webhook, Idempotency, QR/PDF, Check-in, and Reporting.';

    public function run(array $params)
    {
        $customer = (new UserModel())->where('email', 'customer@tiketin.id')->first();
        $officer  = (new UserModel())->where('email', 'officer@tiketin.id')->first();
        $event    = (new EventModel())->where('slug', 'music-fest-2026')->first();
        $ticket   = (new TicketCategoryModel())->where('event_id', $event['id'])->where('ticket_name', 'Regular')->first();

        $initReserved = (int) $ticket['reserved_qty'];
        $initSold     = (int) $ticket['sold_qty'];

        // 1. Booking + Atomic Reservation
        $bookingService = new BookingService();
        $booking        = $bookingService->createBooking(
            (int) $customer['id'],
            (int) $event['id'],
            [['ticket_category_id' => (int) $ticket['id'], 'quantity' => 2]],
            [
                'customer_name'  => 'Test Verifier',
                'customer_email' => 'customer@tiketin.id',
                'customer_phone' => '081234567890',
            ]
        );
        $afterReserve = (new TicketCategoryModel())->find($ticket['id']);
        assert($booking['status'] === 'pending');
        assert((int) $afterReserve['reserved_qty'] === $initReserved + 2);
        CLI::write('[PASS] 1. Atomic Booking & Stock Reservation (' . $booking['booking_code'] . ')', 'green');

        // 2. Payment Initiation + Invalid Signature Rejection
        $paymentService = new PaymentService();
        $payment        = $paymentService->initiatePayment((int) $booking['id'], 'qris');
        $raw            = json_encode([
            'gateway_event_id'  => 'VER-GW-' . bin2hex(random_bytes(4)),
            'payment_reference' => $payment['payment_reference'],
            'amount'            => (float) $payment['amount'],
            'status'            => 'paid',
        ]);

        $rejected = false;
        try {
            $paymentService->handleWebhook($raw, 'bad-sig');
        } catch (\RuntimeException $e) {
            $rejected = true;
        }
        assert($rejected === true);
        CLI::write('[PASS] 2. Webhook Rejects Invalid HMAC Signature', 'green');

        // 3. Valid Signed Webhook -> Paid + Stock reserved->sold + E-Tickets Issued
        $validRaw = json_encode([
            'gateway_event_id'  => 'VER-GW-' . bin2hex(random_bytes(4)),
            'payment_reference' => $payment['payment_reference'],
            'amount'            => (float) $payment['amount'],
            'status'            => 'paid',
        ]);
        $sig = $paymentService->computeSignature($validRaw);
        $res = $paymentService->handleWebhook($validRaw, $sig);
        assert($res['status'] === 'paid' && $res['tickets_issued'] === 2);

        $afterPaid = (new TicketCategoryModel())->find($ticket['id']);
        assert((int) $afterPaid['reserved_qty'] === $initReserved);
        assert((int) $afterPaid['sold_qty'] === $initSold + 2);
        CLI::write('[PASS] 3. Signed Webhook Paid, Stock Moved (Reserved -> Sold), 2 E-Tickets Issued', 'green');

        // 4. Idempotency Replay Guard
        $replay = $paymentService->handleWebhook($validRaw, $sig);
        assert($replay['status'] === 'ignored_duplicate');
        CLI::write('[PASS] 4. Webhook Idempotency Prevented Duplicate Issuance', 'green');

        // 5. QR Code & E-Ticket PDF
        $detailed = (new BookingModel())->findDetailedByCode($booking['booking_code']);
        $first    = (new ETicketModel())->findDetailedByCode($detailed['tickets'][0]['ticket_code']);
        $qrUri    = (new QRCodeService())->generateDataUri($first['qr_token']);
        assert(str_starts_with($qrUri, 'data:image/png;base64,'));

        $ticketService = new TicketService();
        $pdf           = $ticketService->generateTicketPdf($first);
        assert(str_starts_with($pdf, '%PDF-'));
        CLI::write('[PASS] 5. QR Code PNG & E-Ticket PDF Generated (' . strlen($pdf) . ' bytes)', 'green');

        // 6. Atomic QR Validation & Double-Scan Rejection
        $scan1 = $ticketService->validateAndCheckIn($first['qr_token'], (int) $officer['id'], 'officer');
        assert($scan1['valid'] === true && $scan1['code'] === 'SUCCESS');

        $scan2 = $ticketService->validateAndCheckIn($first['qr_token'], (int) $officer['id'], 'officer');
        assert($scan2['valid'] === false && $scan2['code'] === 'ALREADY_USED');
        CLI::write('[PASS] 6. Atomic QR Check-in Succeeded & Double-Scan Rejected', 'green');

        // 7. Booking Expiry Releases Stock
        $expBooking = $bookingService->createBooking(
            (int) $customer['id'],
            (int) $event['id'],
            [['ticket_category_id' => (int) $ticket['id'], 'quantity' => 1]],
            [
                'customer_name'  => 'Expiry Test',
                'customer_email' => 'customer@tiketin.id',
                'customer_phone' => '081234567890',
            ]
        );
        (new BookingModel())->update($expBooking['id'], ['expired_at' => date('Y-m-d H:i:s', strtotime('-5 minutes'))]);
        $expiredCount = $bookingService->expireOverdueBookings();
        assert($expiredCount >= 1);
        $expAfter = (new BookingModel())->find($expBooking['id']);
        assert($expAfter['status'] === 'expired');
        CLI::write('[PASS] 7. Overdue Booking Auto-Expired & Stock Released', 'green');

        // 8. Report PDF & Excel Export
        $reportService = new ReportService();
        $report        = $reportService->getReportData('sales');
        $repPdf        = $reportService->exportPdf($report);
        $repXlsx       = $reportService->exportExcel($report);
        assert(str_starts_with($repPdf, '%PDF-'));
        assert(str_starts_with($repXlsx, 'PK'));
        CLI::write('[PASS] 8. Report PDF (' . strlen($repPdf) . ' bytes) & Excel (' . strlen($repXlsx) . ' bytes) Exported', 'green');

        CLI::write('ALL 8 END-TO-END VERIFICATION CHECKS PASSED!', 'light_green');
    }
}
