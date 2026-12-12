<?php

namespace Tests\Feature;

use App\Database\Seeds\TiketinSeeder;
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
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

class TiketinEndToEndTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = TiketinSeeder::class;

    public function testBookingPaymentWebhookEticketAndCheckInEndToEnd(): void
    {
        $customer = (new UserModel())->where('email', 'customer@tiketin.id')->first();
        $officer  = (new UserModel())->where('email', 'officer@tiketin.id')->first();
        $event    = (new EventModel())->where('slug', 'music-fest-2026')->first();
        $ticket   = (new TicketCategoryModel())
            ->where('event_id', $event['id'])
            ->where('ticket_name', 'Regular')
            ->first();

        $initialAvailable = TicketCategoryModel::availableQty($ticket);

        // 1. Create Booking (2 Regular tickets @ Rp150.000 + Rp5.000 admin fee = Rp305.000)
        $bookingService = new BookingService();
        $booking        = $bookingService->createBooking(
            (int) $customer['id'],
            (int) $event['id'],
            [['ticket_category_id' => (int) $ticket['id'], 'quantity' => 2]],
            [
                'customer_name'  => 'Budi Santoso',
                'customer_email' => 'customer@tiketin.id',
                'customer_phone' => '081234567890',
            ]
        );

        $this->assertSame('pending', $booking['status']);
        $this->assertEquals(305000.0, (float) $booking['total_amount']);

        // Stock should be reserved atomically
        $afterReserve = (new TicketCategoryModel())->find($ticket['id']);
        $this->assertSame(2, (int) $afterReserve['reserved_qty']);
        $this->assertSame($initialAvailable - 2, TicketCategoryModel::availableQty($afterReserve));

        // 2. Initiate Payment
        $paymentService = new PaymentService();
        $payment        = $paymentService->initiatePayment((int) $booking['id'], 'virtual_account');
        $this->assertSame('pending', $payment['payment_status']);

        // 3. Reject Webhook with Invalid Signature
        $rawPayload = json_encode([
            'gateway_event_id'  => 'GW-TEST-001',
            'payment_reference' => $payment['payment_reference'],
            'amount'            => (float) $payment['amount'],
            'status'            => 'paid',
        ]);
        try {
            $paymentService->handleWebhook($rawPayload, 'invalid-signature');
            $this->fail('Webhook with invalid signature must throw RuntimeException.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('Signature', $e->getMessage());
        }

        // 4. Accept Valid Signed Webhook
        $validPayload = json_encode([
            'gateway_event_id'  => 'GW-TEST-002',
            'payment_reference' => $payment['payment_reference'],
            'amount'            => (float) $payment['amount'],
            'status'            => 'paid',
        ]);
        $signature = $paymentService->computeSignature($validPayload);
        $res       = $paymentService->handleWebhook($validPayload, $signature);

        $this->assertSame('paid', $res['status']);
        $this->assertSame(2, $res['tickets_issued']);

        // Stock moved from reserved -> sold
        $afterPaid = (new TicketCategoryModel())->find($ticket['id']);
        $this->assertSame(0, (int) $afterPaid['reserved_qty']);
        $this->assertSame(2, (int) $afterPaid['sold_qty']);

        // 5. Idempotency: replaying the same gateway_event_id must NOT duplicate tickets
        $replay = $paymentService->handleWebhook($validPayload, $signature);
        $this->assertSame('ignored_duplicate', $replay['status']);

        $detailed = (new BookingModel())->findDetailedByCode($booking['booking_code']);
        $this->assertCount(2, $detailed['tickets']);

        // 6. QR Code & E-Ticket PDF generation
        $firstTicket = (new ETicketModel())->findDetailedByCode($detailed['tickets'][0]['ticket_code']);
        $qrUri       = (new QRCodeService())->generateDataUri($firstTicket['qr_token']);
        $this->assertStringStartsWith('data:image/png;base64,', $qrUri);

        $ticketService = new TicketService();
        $pdfBinary     = $ticketService->generateTicketPdf($firstTicket);
        $this->assertStringStartsWith('%PDF-', $pdfBinary);

        // 7. QR Validation & Check-in: First scan succeeds, second scan rejected!
        $scan1 = $ticketService->validateAndCheckIn($firstTicket['qr_token'], (int) $officer['id'], 'officer');
        $this->assertTrue($scan1['valid']);
        $this->assertSame('SUCCESS', $scan1['code']);

        $scan2 = $ticketService->validateAndCheckIn($firstTicket['qr_token'], (int) $officer['id'], 'officer');
        $this->assertFalse($scan2['valid']);
        $this->assertSame('ALREADY_USED', $scan2['code']);
    }

    public function testExpiredBookingReleasesReservedStock(): void
    {
        $customer = (new UserModel())->where('email', 'customer@tiketin.id')->first();
        $event    = (new EventModel())->where('slug', 'tech-conference-2026')->first();
        $ticket   = (new TicketCategoryModel())->where('event_id', $event['id'])->first();

        $bookingService = new BookingService();
        $booking        = $bookingService->createBooking(
            (int) $customer['id'],
            (int) $event['id'],
            [['ticket_category_id' => (int) $ticket['id'], 'quantity' => 2]],
            [
                'customer_name'  => 'Budi Santoso',
                'customer_email' => 'customer@tiketin.id',
                'customer_phone' => '081234567890',
            ]
        );

        // Force expired_at in the past
        (new BookingModel())->update($booking['id'], [
            'expired_at' => date('Y-m-d H:i:s', strtotime('-5 minutes')),
        ]);

        $expiredCount = $bookingService->expireOverdueBookings();
        $this->assertGreaterThanOrEqual(1, $expiredCount);

        $updatedBooking = (new BookingModel())->find($booking['id']);
        $this->assertSame('expired', $updatedBooking['status']);

        $updatedTicket = (new TicketCategoryModel())->find($ticket['id']);
        $this->assertSame(0, (int) $updatedTicket['reserved_qty']);
    }

    public function testReportPdfAndExcelExports(): void
    {
        $reportService = new ReportService();
        $report        = $reportService->getReportData('sales');

        $pdf = $reportService->exportPdf($report);
        $this->assertStringStartsWith('%PDF-', $pdf);

        $xlsx = $reportService->exportExcel($report);
        $this->assertStringStartsWith('PK', $xlsx);
    }
}
