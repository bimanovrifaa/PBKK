<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Services\BookingService;
use App\Services\PaymentService;
use App\Services\QRCodeService;

class BookingController extends BaseController
{
    public function index()
    {
        (new BookingService())->expireOverdueBookings();

        $userId   = (int) session()->get('user_id');
        $bookings = (new BookingModel())->getCustomerBookings($userId);

        return view('customer/bookings', [
            'title'    => 'Riwayat Pemesanan – TIKETIN',
            'bookings' => $bookings,
        ]);
    }

    public function store()
    {
        $rules = [
            'event_id'       => 'required|integer',
            'customer_name'  => 'required|min_length[3]|max_length[120]',
            'customer_email' => 'required|valid_email',
            'customer_phone' => 'required|min_length[8]|max_length[30]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $quantities = (array) $this->request->getPost('qty');
        $items      = [];
        foreach ($quantities as $ticketCategoryId => $qty) {
            if ((int) $qty > 0) {
                $items[] = [
                    'ticket_category_id' => (int) $ticketCategoryId,
                    'quantity'           => (int) $qty,
                ];
            }
        }

        try {
            $bookingService = new BookingService();
            $booking        = $bookingService->createBooking(
                (int) session()->get('user_id'),
                (int) $this->request->getPost('event_id'),
                $items,
                [
                    'customer_name'  => (string) $this->request->getPost('customer_name'),
                    'customer_email' => (string) $this->request->getPost('customer_email'),
                    'customer_phone' => (string) $this->request->getPost('customer_phone'),
                ]
            );

            return redirect()->to('/customer/bookings/' . $booking['booking_code'])
                ->with('success', 'Pemesanan berhasil dibuat! Silakan pilih metode pembayaran sebelum batas waktu berakhir.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(string $code)
    {
        (new BookingService())->expireOverdueBookings();

        $booking = (new BookingModel())->findDetailedByCode($code);
        if (! $booking) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Booking tidak ditemukan.');
        }

        // Authorization: customer can only view their own booking
        $role   = (string) session()->get('user_role');
        $userId = (int) session()->get('user_id');
        if ($role === 'customer' && (int) $booking['user_id'] !== $userId) {
            return redirect()->to('/customer/bookings')->with('error', 'Anda tidak memiliki akses ke booking ini.');
        }
        if ($role === 'organizer' && (int) $booking['organizer_id'] !== $userId) {
            return redirect()->to('/admin/bookings')->with('error', 'Booking ini bukan milik acara Anda.');
        }

        $qrService = new QRCodeService();
        foreach ($booking['tickets'] as &$t) {
            $t['qr_uri'] = $qrService->generateSvgDataUri($t['qr_token']);
        }

        return view('customer/booking_detail', [
            'title'          => 'Detail Pemesanan ' . $booking['booking_code'] . ' – TIKETIN',
            'booking'        => $booking,
            'paymentMethods' => PaymentService::ALLOWED_METHODS,
        ]);
    }

    public function cancel(string $code)
    {
        $booking = (new BookingModel())->where('booking_code', $code)->first();
        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/customer/bookings')->with('error', 'Booking tidak ditemukan.');
        }

        $ok = (new BookingService())->cancelBooking((int) $booking['id'], (int) session()->get('user_id'));
        if (! $ok) {
            return redirect()->back()->with('error', 'Booking tidak dapat dibatalkan.');
        }

        return redirect()->to('/customer/bookings/' . $code)->with('success', 'Booking dibatalkan dan kuota tiket telah dilepaskan.');
    }

    public function adminIndex()
    {
        (new BookingService())->expireOverdueBookings();

        $organizerId = session()->get('user_role') === 'organizer' ? (int) session()->get('user_id') : null;
        $status      = $this->request->getGet('status');

        return view('admin/bookings/index', [
            'title'        => 'Data Pemesanan – TIKETIN',
            'bookings'     => (new BookingModel())->getManagedBookings($organizerId, $status),
            'activeStatus' => $status,
        ]);
    }
}
