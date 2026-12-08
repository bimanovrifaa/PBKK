<?php

namespace App\Services;

use App\Models\ActivityLogModel;
use App\Models\BookingModel;
use App\Models\PaymentLogModel;
use App\Models\PaymentModel;
use RuntimeException;

class PaymentService
{
    public const ALLOWED_METHODS = [
        'virtual_account' => 'Virtual Account (BCA / Mandiri / BRI / BNI)',
        'qris'            => 'QRIS (Semua E-Wallet & Mobile Banking)',
        'e_wallet'        => 'E-Wallet (GoPay / OVO / DANA / ShopeePay)',
        'bank_transfer'   => 'Transfer Bank Manual',
    ];

    /**
     * Initiate a payment attempt for a pending booking.
     */
    public function initiatePayment(int $bookingId, string $method): array
    {
        $bookingService = new BookingService();
        $bookingService->expireOverdueBookings();

        $bookingModel = new BookingModel();
        $booking      = $bookingModel->find($bookingId);

        if (! $booking) {
            throw new RuntimeException('Data booking tidak ditemukan.');
        }
        if ($booking['status'] !== 'pending') {
            throw new RuntimeException('Booking ini sudah berstatus ' . strtoupper($booking['status']) . ' dan tidak dapat dibayar.');
        }
        if (! array_key_exists($method, self::ALLOWED_METHODS)) {
            throw new RuntimeException('Metode pembayaran tidak valid.');
        }

        $paymentModel = new PaymentModel();
        $reference    = 'PAY-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $account      = $this->generatePaymentAccount($method);

        $id = $paymentModel->insert([
            'booking_id'        => $booking['id'],
            'payment_reference' => $reference,
            'payment_method'    => $method,
            'amount'            => $booking['total_amount'],
            'payment_status'    => 'pending',
            'payment_account'   => $account,
        ], true);

        ActivityLogModel::record(
            (int) $booking['user_id'],
            'payment_initiated',
            "Pembayaran {$reference} dibuat via {$method} untuk booking {$booking['booking_code']}"
        );

        return $paymentModel->find($id);
    }

    /**
     * Compute HMAC-SHA256 webhook signature for a payload.
     */
    public function computeSignature(string $rawPayload): string
    {
        $secret = (string) (env('tiketin.webhookSecret') ?: 'tiketin_webhook_secret_2026_change_in_prod');
        return hash_hmac('sha256', $rawPayload, $secret);
    }

    /**
     * Process an incoming Payment Gateway webhook with signature validation & idempotency.
     */
    public function handleWebhook(string $rawPayload, ?string $signatureHeader): array
    {
        $payload = json_decode($rawPayload, true);
        if (! is_array($payload)) {
            throw new RuntimeException('Payload JSON tidak valid.');
        }

        $expectedSignature = $this->computeSignature($rawPayload);
        $signatureValid    = $signatureHeader !== null && hash_equals($expectedSignature, $signatureHeader);

        $paymentRef     = (string) ($payload['payment_reference'] ?? '');
        $status         = strtolower((string) ($payload['status'] ?? ''));
        $amount         = (float) ($payload['amount'] ?? 0);
        $gatewayEventId = ! empty($payload['gateway_event_id']) ? (string) $payload['gateway_event_id'] : null;

        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->where('payment_reference', $paymentRef)->first();

        if (! $payment) {
            throw new RuntimeException('Referensi pembayaran tidak ditemukan.');
        }

        $logModel = new PaymentLogModel();

        // Idempotency check by gateway_event_id
        if ($gatewayEventId !== null) {
            $alreadyProcessed = $logModel->where('gateway_event_id', $gatewayEventId)->first();
            if ($alreadyProcessed) {
                return [
                    'status'     => 'ignored_duplicate',
                    'message'    => 'Callback sudah pernah diproses sebelumnya (idempotent).',
                    'payment_id' => $payment['id'],
                ];
            }
        }

        // Record audit log
        $logModel->insert([
            'payment_id'       => $payment['id'],
            'gateway_event_id' => $gatewayEventId,
            'payload'          => $rawPayload,
            'signature_valid'  => $signatureValid ? 1 : 0,
            'processed_at'     => date('Y-m-d H:i:s'),
        ]);

        if (! $signatureValid) {
            throw new RuntimeException('Signature webhook tidak valid.');
        }

        // Amount match validation
        if (abs((float) $payment['amount'] - $amount) > 0.01) {
            throw new RuntimeException('Nominal pembayaran tidak sesuai dengan tagihan.');
        }

        return $this->applyPaymentStatusTransition($payment, $status);
    }

    /**
     * Verify a pending payment directly (Admin manual verification or Sandbox Simulator).
     * Internally builds a signed webhook payload and processes through handleWebhook().
     */
    public function simulateOrVerifyPayment(string $paymentReference, string $status = 'paid', ?int $actorUserId = null): array
    {
        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->where('payment_reference', $paymentReference)->first();
        if (! $payment) {
            throw new RuntimeException('Transaksi pembayaran tidak ditemukan.');
        }

        $payload = json_encode([
            'gateway_event_id'  => 'EVT-' . strtoupper(bin2hex(random_bytes(6))),
            'payment_reference' => $payment['payment_reference'],
            'amount'            => (float) $payment['amount'],
            'status'            => $status,
            'verified_by'       => $actorUserId,
            'timestamp'         => date('c'),
        ]);

        $signature = $this->computeSignature($payload);

        return $this->handleWebhook($payload, $signature);
    }

    /**
     * Atomic transition for payment + booking + stock (reserved -> sold) + e-ticket issuance.
     */
    private function applyPaymentStatusTransition(array $payment, string $targetStatus): array
    {
        $db           = db_connect();
        $now          = date('Y-m-d H:i:s');
        $bookingModel = new BookingModel();
        $booking      = $bookingModel->find($payment['booking_id']);

        if (! $booking) {
            throw new RuntimeException('Booking terkait tidak ditemukan.');
        }

        // Idempotent guard if already paid
        if ($booking['status'] === 'paid' && $targetStatus === 'paid') {
            return [
                'status'     => 'already_paid',
                'message'    => 'Booking sudah lunas sebelumnya.',
                'booking_id' => $booking['id'],
            ];
        }

        if ($targetStatus === 'paid') {
            $db->transException(true)->transStart();

            // Atomic guard: only one successful payment may settle the booking
            $db->query(
                'UPDATE bookings SET status = ?, updated_at = ? WHERE id = ? AND status = ?',
                ['paid', $now, $booking['id'], 'pending']
            );

            if ($db->affectedRows() !== 1) {
                $db->transRollback();
                throw new RuntimeException('Transisi status booking tidak sah (status saat ini: ' . $booking['status'] . ').');
            }

            // Update payment status
            $db->table('payments')->where('id', $payment['id'])->update([
                'payment_status' => 'paid',
                'paid_at'        => $now,
                'updated_at'     => $now,
            ]);

            // Move stock from reserved_qty -> sold_qty atomically
            $items = $db->table('booking_items')->where('booking_id', $booking['id'])->get()->getResultArray();
            foreach ($items as $item) {
                $db->query(
                    'UPDATE ticket_categories
                     SET reserved_qty = CASE WHEN reserved_qty >= ? THEN reserved_qty - ? ELSE 0 END,
                         sold_qty = sold_qty + ?,
                         updated_at = ?
                     WHERE id = ?',
                    [$item['quantity'], $item['quantity'], $item['quantity'], $now, $item['ticket_category_id']]
                );
            }

            $db->transComplete();

            // Issue e-tickets with unique QR tokens
            $ticketService = new TicketService();
            $tickets       = $ticketService->issueTicketsForBooking((int) $booking['id']);

            ActivityLogModel::record(
                (int) $booking['user_id'],
                'payment_verified',
                "Pembayaran {$payment['payment_reference']} terverifikasi. " . count($tickets) . " e-ticket diterbitkan untuk {$booking['booking_code']}."
            );

            return [
                'status'         => 'paid',
                'message'        => 'Pembayaran berhasil diverifikasi dan e-ticket telah diterbitkan.',
                'booking_id'     => $booking['id'],
                'tickets_issued' => count($tickets),
            ];
        }

        if (in_array($targetStatus, ['failed', 'expired'], true)) {
            $db->table('payments')->where('id', $payment['id'])->update([
                'payment_status' => $targetStatus,
                'updated_at'     => $now,
            ]);

            return [
                'status'     => $targetStatus,
                'message'    => "Status pembayaran diperbarui menjadi {$targetStatus}.",
                'booking_id' => $booking['id'],
            ];
        }

        throw new RuntimeException('Status callback tidak dikenali: ' . $targetStatus);
    }

    private function generatePaymentAccount(string $method): string
    {
        return match ($method) {
            'virtual_account' => '8801' . random_int(1000000000, 9999999999),
            'qris'            => 'QRIS-TIKETIN-' . random_int(100000, 999999),
            'e_wallet'        => 'EWALLET-TIKETIN-' . random_int(100000, 999999),
            default           => 'BCA 123-456-7890 a.n. PT TIKETIN INDONESIA',
        };
    }
}
