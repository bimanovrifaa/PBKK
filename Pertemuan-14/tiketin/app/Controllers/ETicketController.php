<?php

namespace App\Controllers;

use App\Models\ETicketModel;
use App\Services\QRCodeService;
use App\Services\TicketService;

class ETicketController extends BaseController
{
    public function index()
    {
        $userId  = (int) session()->get('user_id');
        $tickets = (new ETicketModel())->getCustomerTickets($userId);

        $qrService = new QRCodeService();
        foreach ($tickets as &$t) {
            $t['qr_uri'] = $qrService->generateSvgDataUri($t['qr_token']);
        }

        return view('customer/tickets', [
            'title'   => 'Tiket Saya (E-Ticket) – TIKETIN',
            'tickets' => $tickets,
        ]);
    }

    public function downloadPdf(string $ticketCode)
    {
        $ticket = (new ETicketModel())->findDetailedByCode($ticketCode);
        if (! $ticket) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('E-Ticket tidak ditemukan.');
        }

        $role   = (string) session()->get('user_role');
        $userId = (int) session()->get('user_id');
        if ($role === 'customer' && (int) $ticket['user_id'] !== $userId) {
            return redirect()->to('/customer/tickets')->with('error', 'Anda tidak memiliki akses ke e-ticket ini.');
        }
        if ($role === 'organizer' && (int) $ticket['organizer_id'] !== $userId) {
            return redirect()->to('/admin/tickets')->with('error', 'E-Ticket ini bukan milik acara Anda.');
        }

        $pdfBinary = (new TicketService())->generateTicketPdf($ticket);

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="TIKETIN-' . $ticket['ticket_code'] . '.pdf"')
            ->setBody($pdfBinary);
    }

    public function adminIndex()
    {
        $organizerId = session()->get('user_role') === 'organizer' ? (int) session()->get('user_id') : null;

        return view('admin/tickets/list', [
            'title'   => 'Daftar E-Ticket – TIKETIN',
            'tickets' => (new ETicketModel())->getManagedTickets($organizerId),
        ]);
    }
}
