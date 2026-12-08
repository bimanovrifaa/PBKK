<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\EventModel;
use App\Models\TicketCategoryModel;

class TicketController extends BaseController
{
    public function index(int $eventId)
    {
        $event = $this->findAuthorizedEvent($eventId);
        if (! $event) {
            return redirect()->to('/admin/events')->with('error', 'Acara tidak ditemukan atau bukan kewenangan Anda.');
        }

        $tickets = (new TicketCategoryModel())
            ->where('event_id', $eventId)
            ->orderBy('price', 'ASC')
            ->findAll();

        return view('admin/tickets/index', [
            'title'   => 'Kategori Tiket: ' . $event['event_name'],
            'event'   => $event,
            'tickets' => $tickets,
        ]);
    }

    public function store(int $eventId)
    {
        $event = $this->findAuthorizedEvent($eventId);
        if (! $event) {
            return redirect()->to('/admin/events')->with('error', 'Akses ditolak.');
        }

        $rules = [
            'ticket_name'   => 'required|min_length[2]|max_length[120]',
            'price'         => 'required|numeric|greater_than_equal_to[0]',
            'quota'         => 'required|integer|greater_than[0]',
            'max_per_order' => 'required|integer|greater_than[0]',
            'status'        => 'required|in_list[active,inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new TicketCategoryModel();
        $model->insert([
            'event_id'      => $eventId,
            'ticket_name'   => trim((string) $this->request->getPost('ticket_name')),
            'description'   => trim((string) $this->request->getPost('description')),
            'price'         => (float) $this->request->getPost('price'),
            'quota'         => (int) $this->request->getPost('quota'),
            'reserved_qty'  => 0,
            'sold_qty'      => 0,
            'max_per_order' => (int) $this->request->getPost('max_per_order'),
            'sale_start'    => $this->request->getPost('sale_start') ?: null,
            'sale_end'      => $this->request->getPost('sale_end') ?: null,
            'status'        => $this->request->getPost('status'),
        ]);

        ActivityLogModel::record((int) session()->get('user_id'), 'ticket_category_created', "Kategori tiket ditambahkan pada acara #{$eventId}.");

        return redirect()->to('/admin/events/' . $eventId . '/tickets')->with('success', 'Kategori tiket berhasil ditambahkan.');
    }

    public function update(int $eventId, int $ticketId)
    {
        $event = $this->findAuthorizedEvent($eventId);
        if (! $event) {
            return redirect()->to('/admin/events')->with('error', 'Akses ditolak.');
        }

        $model  = new TicketCategoryModel();
        $ticket = $model->where('id', $ticketId)->where('event_id', $eventId)->first();
        if (! $ticket) {
            return redirect()->back()->with('error', 'Kategori tiket tidak ditemukan.');
        }

        $newQuota = (int) $this->request->getPost('quota');
        $minQuota = (int) $ticket['reserved_qty'] + (int) $ticket['sold_qty'];
        if ($newQuota < $minQuota) {
            return redirect()->back()->with('error', "Kuota tidak boleh kurang dari jumlah tiket terjual + reservasi ({$minQuota}).");
        }

        $model->update($ticketId, [
            'ticket_name'   => trim((string) $this->request->getPost('ticket_name')),
            'description'   => trim((string) $this->request->getPost('description')),
            'price'         => (float) $this->request->getPost('price'),
            'quota'         => $newQuota,
            'max_per_order' => (int) $this->request->getPost('max_per_order'),
            'sale_start'    => $this->request->getPost('sale_start') ?: null,
            'sale_end'      => $this->request->getPost('sale_end') ?: null,
            'status'        => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/events/' . $eventId . '/tickets')->with('success', 'Kategori tiket berhasil diperbarui.');
    }

    public function delete(int $eventId, int $ticketId)
    {
        $event = $this->findAuthorizedEvent($eventId);
        if (! $event) {
            return redirect()->to('/admin/events')->with('error', 'Akses ditolak.');
        }

        (new TicketCategoryModel())->where('event_id', $eventId)->delete($ticketId);
        return redirect()->to('/admin/events/' . $eventId . '/tickets')->with('success', 'Kategori tiket dihapus.');
    }

    private function findAuthorizedEvent(int $eventId): ?array
    {
        $event = (new EventModel())->find($eventId);
        if (! $event) {
            return null;
        }
        if (session()->get('user_role') === 'organizer' && (int) $event['organizer_id'] !== (int) session()->get('user_id')) {
            return null;
        }
        return $event;
    }
}
