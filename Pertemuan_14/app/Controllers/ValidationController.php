<?php

namespace App\Controllers;

use App\Models\CheckInModel;
use App\Models\EventModel;
use App\Models\EventOfficerModel;
use App\Services\TicketService;

class ValidationController extends BaseController
{
    public function index()
    {
        $role   = (string) session()->get('user_role');
        $userId = (int) session()->get('user_id');

        if ($role === 'officer') {
            $events = (new EventOfficerModel())->getAssignedEvents($userId);
        } elseif ($role === 'organizer') {
            $events = (new EventModel())->getManagedEvents($userId);
        } else {
            $events = (new EventModel())->getManagedEvents(null);
        }

        $selectedEventId = $this->request->getGet('event_id') ? (int) $this->request->getGet('event_id') : null;
        $organizerScope  = $role === 'organizer' ? $userId : null;
        $recentCheckIns  = (new CheckInModel())->getRecentCheckIns($selectedEventId, $organizerScope, 30);

        return view('officer/checkin', [
            'title'           => 'Validasi QR & Check-in – TIKETIN',
            'events'          => $events,
            'selectedEventId' => $selectedEventId,
            'recentCheckIns'  => $recentCheckIns,
        ]);
    }

    public function validateQr()
    {
        $tokenOrCode     = (string) $this->request->getPost('qr_token');
        $selectedEventId = $this->request->getPost('event_id') ? (int) $this->request->getPost('event_id') : null;

        $result = (new TicketService())->validateAndCheckIn(
            $tokenOrCode,
            (int) session()->get('user_id'),
            (string) session()->get('user_role'),
            $selectedEventId
        );

        if ($this->request->isAJAX() || str_contains($this->request->getHeaderLine('Accept'), 'application/json')) {
            return $this->response->setJSON([
                'result'     => $result,
                'csrf_token' => csrf_hash(),
            ]);
        }

        $flashKey = $result['valid'] ? 'success' : 'error';
        return redirect()->back()->with($flashKey, $result['message'])->with('scan_result', $result);
    }
}
