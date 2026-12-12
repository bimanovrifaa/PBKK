<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PaymentModel;
use App\Services\BookingService;
use App\Services\PaymentService;

class PaymentController extends BaseController
{
    public function store()
    {
        $bookingCode = (string) $this->request->getPost('booking_code');
        $method      = (string) $this->request->getPost('payment_method');

        $booking = (new BookingModel())->where('booking_code', $bookingCode)->first();
        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/customer/bookings')->with('error', 'Booking tidak ditemukan.');
        }

        try {
            $payment = (new PaymentService())->initiatePayment((int) $booking['id'], $method);

            return redirect()->to('/customer/bookings/' . $bookingCode)
                ->with('success', 'Instruksi pembayaran dibuat (Ref: ' . $payment['payment_reference'] . '). Silakan selesaikan pembayaran.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Sandbox Payment Simulator button for local testing / demo of Payment Gateway flow.
     */
    public function simulate(string $paymentReference)
    {
        $payment = (new PaymentModel())->where('payment_reference', $paymentReference)->first();
        if (! $payment) {
            return redirect()->back()->with('error', 'Transaksi pembayaran tidak ditemukan.');
        }

        $booking = (new BookingModel())->find($payment['booking_id']);
        $role    = (string) session()->get('user_role');
        $userId  = (int) session()->get('user_id');

        if ($role === 'customer' && (int) $booking['user_id'] !== $userId) {
            return redirect()->to('/customer/bookings')->with('error', 'Akses ditolak.');
        }

        try {
            $result = (new PaymentService())->simulateOrVerifyPayment($paymentReference, 'paid', $userId);
            return redirect()->to('/customer/bookings/' . $booking['booking_code'])
                ->with('success', $result['message']);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Payment Gateway Webhook endpoint (POST /webhooks/payment).
     * Requires HMAC-SHA256 signature in X-Tiketin-Signature header.
     */
    public function webhook()
    {
        $rawBody   = (string) $this->request->getBody();
        $signature = $this->request->getHeaderLine('X-Tiketin-Signature');

        try {
            $result = (new PaymentService())->handleWebhook($rawBody, $signature ?: null);
            return $this->response->setJSON(['ok' => true, 'data' => $result]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(400)->setJSON([
                'ok'    => false,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function index()
    {
        (new BookingService())->expireOverdueBookings();
        $organizerId = session()->get('user_role') === 'organizer' ? (int) session()->get('user_id') : null;

        return view('admin/payments/index', [
            'title'    => 'Data Pembayaran – TIKETIN',
            'payments' => (new PaymentModel())->getManagedPayments($organizerId),
        ]);
    }

    public function verifyManual(string $paymentReference)
    {
        try {
            $result = (new PaymentService())->simulateOrVerifyPayment(
                $paymentReference,
                'paid',
                (int) session()->get('user_id')
            );
            return redirect()->to('/admin/payments')->with('success', $result['message']);
        } catch (\Throwable $e) {
            return redirect()->to('/admin/payments')->with('error', $e->getMessage());
        }
    }
}
