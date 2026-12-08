<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportService
{
    /**
     * Dashboard statistics scoped by optional organizer_id (null = Super Admin global view).
     */
    public function getDashboardStats(?int $organizerId = null): array
    {
        $db = db_connect();

        // Total events
        $eventQ = $db->table('events')->where('deleted_at IS NULL', null, false);
        if ($organizerId !== null) {
            $eventQ->where('organizer_id', $organizerId);
        }
        $totalEvents = $eventQ->countAllResults();

        // Tickets sold & available
        $ticketQ = $db->table('ticket_categories')
            ->select('COALESCE(SUM(ticket_categories.quota), 0) as total_quota, COALESCE(SUM(ticket_categories.sold_qty), 0) as total_sold, COALESCE(SUM(ticket_categories.reserved_qty), 0) as total_reserved')
            ->join('events', 'events.id = ticket_categories.event_id')
            ->where('ticket_categories.deleted_at IS NULL', null, false)
            ->where('events.deleted_at IS NULL', null, false);
        if ($organizerId !== null) {
            $ticketQ->where('events.organizer_id', $organizerId);
        }
        $ticketRow = $ticketQ->get()->getRowArray();

        // Paid bookings & revenue
        $bookQ = $db->table('bookings')
            ->select('COUNT(bookings.id) as total_transactions, COALESCE(SUM(CASE WHEN bookings.status = "paid" THEN bookings.total_amount ELSE 0 END), 0) as total_revenue, SUM(CASE WHEN bookings.status = "paid" THEN 1 ELSE 0 END) as paid_transactions')
            ->join('events', 'events.id = bookings.event_id');
        if ($organizerId !== null) {
            $bookQ->where('events.organizer_id', $organizerId);
        }
        $bookRow = $bookQ->get()->getRowArray();

        // Check-ins count
        $checkInQ = $db->table('e_tickets')
            ->select('COUNT(e_tickets.id) as total_issued, SUM(CASE WHEN e_tickets.status = "used" THEN 1 ELSE 0 END) as total_checked_in')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->join('events', 'events.id = bookings.event_id');
        if ($organizerId !== null) {
            $checkInQ->where('events.organizer_id', $organizerId);
        }
        $checkInRow = $checkInQ->get()->getRowArray();

        // Revenue by Event (for chart & popular events)
        $popQ = $db->table('events')
            ->select('events.id, events.event_name, events.event_date, events.venue, COALESCE(SUM(CASE WHEN bookings.status = "paid" THEN bookings.total_amount ELSE 0 END), 0) as revenue, COUNT(CASE WHEN bookings.status = "paid" THEN bookings.id END) as paid_orders')
            ->join('bookings', 'bookings.event_id = events.id', 'left')
            ->where('events.deleted_at IS NULL', null, false)
            ->groupBy('events.id')
            ->orderBy('revenue', 'DESC')
            ->limit(6);
        if ($organizerId !== null) {
            $popQ->where('events.organizer_id', $organizerId);
        }
        $popularEvents = $popQ->get()->getResultArray();

        // Recent bookings
        $recentQ = $db->table('bookings')
            ->select('bookings.*, events.event_name')
            ->join('events', 'events.id = bookings.event_id')
            ->orderBy('bookings.created_at', 'DESC')
            ->limit(8);
        if ($organizerId !== null) {
            $recentQ->where('events.organizer_id', $organizerId);
        }
        $recentBookings = $recentQ->get()->getResultArray();

        $totalQuota     = (int) ($ticketRow['total_quota'] ?? 0);
        $totalSold      = (int) ($ticketRow['total_sold'] ?? 0);
        $totalReserved  = (int) ($ticketRow['total_reserved'] ?? 0);
        $totalAvailable = max(0, $totalQuota - $totalSold - $totalReserved);

        return [
            'total_events'       => $totalEvents,
            'total_quota'        => $totalQuota,
            'tickets_sold'       => $totalSold,
            'tickets_available'  => $totalAvailable,
            'total_transactions' => (int) ($bookRow['total_transactions'] ?? 0),
            'paid_transactions'  => (int) ($bookRow['paid_transactions'] ?? 0),
            'total_revenue'      => (float) ($bookRow['total_revenue'] ?? 0),
            'total_issued'       => (int) ($checkInRow['total_issued'] ?? 0),
            'total_checked_in'   => (int) ($checkInRow['total_checked_in'] ?? 0),
            'popular_events'     => $popularEvents,
            'recent_bookings'    => $recentBookings,
        ];
    }

    /**
     * Fetch report dataset by type ('sales', 'events', 'payments', 'categories', 'attendees').
     */
    public function getReportData(string $type, ?int $organizerId = null, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $db = db_connect();

        switch ($type) {
            case 'events':
                $q = $db->table('events')
                    ->select('events.event_name, event_categories.category_name, events.event_date, events.venue, events.status, COALESCE(SUM(ticket_categories.quota), 0) as quota, COALESCE(SUM(ticket_categories.sold_qty), 0) as sold_qty')
                    ->join('event_categories', 'event_categories.id = events.category_id')
                    ->join('ticket_categories', 'ticket_categories.event_id = events.id AND ticket_categories.deleted_at IS NULL', 'left')
                    ->where('events.deleted_at IS NULL', null, false)
                    ->groupBy('events.id')
                    ->orderBy('events.event_date', 'DESC');
                if ($organizerId !== null) {
                    $q->where('events.organizer_id', $organizerId);
                }
                return [
                    'title'   => 'Laporan Daftar Acara',
                    'headers' => ['Nama Acara', 'Kategori', 'Tanggal', 'Lokasi', 'Status', 'Kuota', 'Terjual'],
                    'rows'    => $q->get()->getResultArray(),
                ];

            case 'payments':
                $q = $db->table('payments')
                    ->select('payments.payment_reference, bookings.booking_code, events.event_name, bookings.customer_name, payments.payment_method, payments.amount, payments.payment_status, payments.paid_at')
                    ->join('bookings', 'bookings.id = payments.booking_id')
                    ->join('events', 'events.id = bookings.event_id')
                    ->orderBy('payments.created_at', 'DESC');
                if ($organizerId !== null) {
                    $q->where('events.organizer_id', $organizerId);
                }
                if ($dateFrom) {
                    $q->where('payments.created_at >=', $dateFrom . ' 00:00:00');
                }
                if ($dateTo) {
                    $q->where('payments.created_at <=', $dateTo . ' 23:59:59');
                }
                return [
                    'title'   => 'Laporan Transaksi Pembayaran',
                    'headers' => ['Referensi', 'Kode Booking', 'Acara', 'Pemesan', 'Metode', 'Nominal', 'Status', 'Waktu Bayar'],
                    'rows'    => $q->get()->getResultArray(),
                ];

            case 'categories':
                $q = $db->table('ticket_categories')
                    ->select('events.event_name, ticket_categories.ticket_name, ticket_categories.price, ticket_categories.quota, ticket_categories.reserved_qty, ticket_categories.sold_qty, (ticket_categories.price * ticket_categories.sold_qty) as gross_revenue')
                    ->join('events', 'events.id = ticket_categories.event_id')
                    ->where('ticket_categories.deleted_at IS NULL', null, false)
                    ->orderBy('events.event_name', 'ASC');
                if ($organizerId !== null) {
                    $q->where('events.organizer_id', $organizerId);
                }
                return [
                    'title'   => 'Laporan Penjualan per Kategori Tiket',
                    'headers' => ['Acara', 'Kategori Tiket', 'Harga', 'Kuota', 'Reservasi', 'Terjual', 'Pendapatan Kotor'],
                    'rows'    => $q->get()->getResultArray(),
                ];

            case 'attendees':
                $q = $db->table('e_tickets')
                    ->select('e_tickets.ticket_code, bookings.booking_code, events.event_name, ticket_categories.ticket_name, e_tickets.attendee_name, e_tickets.attendee_email, e_tickets.status, e_tickets.issued_at')
                    ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
                    ->join('bookings', 'bookings.id = booking_items.booking_id')
                    ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
                    ->join('events', 'events.id = bookings.event_id')
                    ->orderBy('e_tickets.issued_at', 'DESC');
                if ($organizerId !== null) {
                    $q->where('events.organizer_id', $organizerId);
                }
                return [
                    'title'   => 'Laporan Daftar Peserta & Kehadiran',
                    'headers' => ['Kode Tiket', 'Kode Booking', 'Acara', 'Kategori', 'Nama Peserta', 'Email', 'Status', 'Diterbitkan'],
                    'rows'    => $q->get()->getResultArray(),
                ];

            case 'sales':
            default:
                $q = $db->table('bookings')
                    ->select('bookings.booking_code, events.event_name, bookings.customer_name, bookings.booking_date, bookings.subtotal, bookings.admin_fee, bookings.total_amount, bookings.status')
                    ->join('events', 'events.id = bookings.event_id')
                    ->orderBy('bookings.booking_date', 'DESC');
                if ($organizerId !== null) {
                    $q->where('events.organizer_id', $organizerId);
                }
                if ($dateFrom) {
                    $q->where('bookings.booking_date >=', $dateFrom . ' 00:00:00');
                }
                if ($dateTo) {
                    $q->where('bookings.booking_date <=', $dateTo . ' 23:59:59');
                }
                return [
                    'title'   => 'Laporan Penjualan Tiket',
                    'headers' => ['Kode Booking', 'Acara', 'Pemesan', 'Tanggal', 'Subtotal', 'Biaya Admin', 'Total', 'Status'],
                    'rows'    => $q->get()->getResultArray(),
                ];
        }
    }

    /**
     * Export report to PDF binary via Dompdf.
     */
    public function exportPdf(array $report): string
    {
        $html = view('admin/reports_pdf', [
            'title'       => $report['title'],
            'headers'     => $report['headers'],
            'rows'        => $report['rows'],
            'generatedAt' => date('d M Y H:i:s'),
        ]);

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->output();
    }

    /**
     * Export report to Excel (.xlsx) binary via PhpSpreadsheet.
     */
    public function exportExcel(array $report): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan TIKETIN');

        // Title
        $sheet->setCellValue('A1', 'TIKETIN - ' . $report['title']);
        $sheet->setCellValue('A2', 'Dicetak pada: ' . date('d M Y H:i:s'));

        // Headers
        $col = 1;
        foreach ($report['headers'] as $header) {
            $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . '4';
            $sheet->setCellValue($cell, $header);
            $sheet->getStyle($cell)->getFont()->setBold(true);
            $col++;
        }

        // Data rows
        $rowIdx = 5;
        foreach ($report['rows'] as $row) {
            $col = 1;
            foreach ($row as $value) {
                $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . $rowIdx;
                $sheet->setCellValue($cell, $value ?? '-');
                $col++;
            }
            $rowIdx++;
        }

        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');

        return (string) ob_get_clean();
    }
}
