<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Models\EventOfficerModel;
use App\Models\UserModel;
use App\Services\BookingService;

class EventController extends BaseController
{
    public function index()
    {
        (new BookingService())->expireOverdueBookings();

        $categoryModel = new EventCategoryModel();
        $eventModel    = new EventModel();

        $search         = $this->request->getGet('q');
        $activeCategory = $this->request->getGet('kategori');

        return view('events/index', [
            'title'          => 'Daftar Event – TIKETIN',
            'categories'     => $categoryModel->findAll(),
            'events'         => $eventModel->getPublishedEvents($search, $activeCategory),
            'search'         => $search,
            'activeCategory' => $activeCategory,
        ]);
    }

    public function show(string $slug)
    {
        (new BookingService())->expireOverdueBookings();

        $eventModel = new EventModel();
        $event      = $eventModel->findPublishedBySlug($slug);

        if (! $event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Acara tidak ditemukan.');
        }

        return view('events/show', [
            'title' => $event['event_name'] . ' – TIKETIN',
            'event' => $event,
        ]);
    }

    // --- Admin / Organizer Management ---

    public function adminIndex()
    {
        $organizerId = session()->get('user_role') === 'organizer' ? (int) session()->get('user_id') : null;
        $eventModel  = new EventModel();

        return view('admin/events/index', [
            'title'  => 'Kelola Acara – TIKETIN',
            'events' => $eventModel->getManagedEvents($organizerId),
        ]);
    }

    public function create()
    {
        $categoryModel = new EventCategoryModel();
        $userModel     = new UserModel();

        return view('admin/events/form', [
            'title'      => 'Tambah Acara Baru – TIKETIN',
            'event'      => null,
            'categories' => $categoryModel->findAll(),
            'organizers' => $userModel->getAllWithRoles('organizer'),
            'officers'   => $userModel->getAllWithRoles('officer'),
            'assigned'   => [],
        ]);
    }

    public function store()
    {
        $rules = [
            'event_name'  => 'required|min_length[3]|max_length[200]',
            'category_id' => 'required|integer',
            'event_date'  => 'required|valid_date[Y-m-d]',
            'start_time'  => 'required',
            'end_time'    => 'required',
            'venue'       => 'required|max_length[180]',
            'address'     => 'required',
            'status'      => 'required|in_list[draft,published,archived]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $posterPath = $this->handlePosterUpload();
        if ($posterPath === false) {
            return redirect()->back()->withInput()->with('error', 'Poster harus berupa gambar JPG/PNG/WEBP maksimal 2MB.');
        }

        $role        = (string) session()->get('user_role');
        $organizerId = $role === 'organizer'
            ? (int) session()->get('user_id')
            : (int) ($this->request->getPost('organizer_id') ?: session()->get('user_id'));

        $name = trim((string) $this->request->getPost('event_name'));
        $slug = url_title($name, '-', true) . '-' . substr(bin2hex(random_bytes(3)), 0, 5);

        $eventModel = new EventModel();
        $eventId    = $eventModel->insert([
            'organizer_id' => $organizerId,
            'category_id'  => (int) $this->request->getPost('category_id'),
            'event_name'   => $name,
            'slug'         => $slug,
            'description'  => (string) $this->request->getPost('description'),
            'poster'       => $posterPath,
            'event_date'   => $this->request->getPost('event_date'),
            'start_time'   => $this->request->getPost('start_time'),
            'end_time'     => $this->request->getPost('end_time'),
            'venue'        => trim((string) $this->request->getPost('venue')),
            'address'      => trim((string) $this->request->getPost('address')),
            'status'       => $this->request->getPost('status'),
            'is_featured'  => $this->request->getPost('is_featured') ? 1 : 0,
        ], true);

        $this->syncOfficers((int) $eventId, (array) $this->request->getPost('officer_ids'));
        ActivityLogModel::record((int) session()->get('user_id'), 'event_created', "Acara '{$name}' berhasil dibuat.");

        return redirect()->to('/admin/events/' . $eventId . '/tickets')
            ->with('success', 'Acara berhasil dibuat! Silakan tambahkan kategori tiket untuk acara ini.');
    }

    public function edit(int $id)
    {
        $event = $this->findAuthorizedEvent($id);
        if (! $event) {
            return redirect()->to('/admin/events')->with('error', 'Acara tidak ditemukan atau bukan kewenangan Anda.');
        }

        $categoryModel = new EventCategoryModel();
        $userModel     = new UserModel();
        $assignedRows  = (new EventOfficerModel())->where('event_id', $id)->findAll();

        return view('admin/events/form', [
            'title'      => 'Edit Acara – TIKETIN',
            'event'      => $event,
            'categories' => $categoryModel->findAll(),
            'organizers' => $userModel->getAllWithRoles('organizer'),
            'officers'   => $userModel->getAllWithRoles('officer'),
            'assigned'   => array_column($assignedRows, 'officer_id'),
        ]);
    }

    public function update(int $id)
    {
        $event = $this->findAuthorizedEvent($id);
        if (! $event) {
            return redirect()->to('/admin/events')->with('error', 'Acara tidak ditemukan atau bukan kewenangan Anda.');
        }

        $posterPath = $this->handlePosterUpload();
        if ($posterPath === false) {
            return redirect()->back()->withInput()->with('error', 'Poster harus berupa gambar JPG/PNG/WEBP maksimal 2MB.');
        }

        $data = [
            'category_id' => (int) $this->request->getPost('category_id'),
            'event_name'  => trim((string) $this->request->getPost('event_name')),
            'description' => (string) $this->request->getPost('description'),
            'event_date'  => $this->request->getPost('event_date'),
            'start_time'  => $this->request->getPost('start_time'),
            'end_time'    => $this->request->getPost('end_time'),
            'venue'       => trim((string) $this->request->getPost('venue')),
            'address'     => trim((string) $this->request->getPost('address')),
            'status'      => $this->request->getPost('status'),
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
        ];

        if ($posterPath !== null) {
            $data['poster'] = $posterPath;
        }
        if (session()->get('user_role') === 'super_admin' && $this->request->getPost('organizer_id')) {
            $data['organizer_id'] = (int) $this->request->getPost('organizer_id');
        }

        (new EventModel())->update($id, $data);
        $this->syncOfficers($id, (array) $this->request->getPost('officer_ids'));
        ActivityLogModel::record((int) session()->get('user_id'), 'event_updated', "Acara '{$data['event_name']}' diperbarui.");

        return redirect()->to('/admin/events')->with('success', 'Data acara berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $event = $this->findAuthorizedEvent($id);
        if (! $event) {
            return redirect()->to('/admin/events')->with('error', 'Acara tidak ditemukan atau bukan kewenangan Anda.');
        }

        (new EventModel())->delete($id);
        ActivityLogModel::record((int) session()->get('user_id'), 'event_deleted', "Acara '{$event['event_name']}' diarsipkan/dihapus.");

        return redirect()->to('/admin/events')->with('success', 'Acara berhasil dihapus.');
    }

    private function findAuthorizedEvent(int $id): ?array
    {
        $event = (new EventModel())->find($id);
        if (! $event) {
            return null;
        }
        if (session()->get('user_role') === 'organizer' && (int) $event['organizer_id'] !== (int) session()->get('user_id')) {
            return null;
        }
        return $event;
    }

    /**
     * Validate MIME type & save uploaded poster with random filename (PRD Section 7.3).
     * Returns relative path string, null if no file uploaded, or false if invalid.
     */
    private function handlePosterUpload(): string|null|false
    {
        $file = $this->request->getFile('poster');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        if (! $file->isValid() || $file->getSize() > 2 * 1024 * 1024 || ! in_array($file->getMimeType(), $allowedMimes, true)) {
            return false;
        }

        $uploadDir = FCPATH . 'uploads/posters';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);

        return 'uploads/posters/' . $newName;
    }

    private function syncOfficers(int $eventId, array $officerIds): void
    {
        $model = new EventOfficerModel();
        $model->where('event_id', $eventId)->delete();
        $now = date('Y-m-d H:i:s');
        foreach ($officerIds as $oid) {
            $oid = (int) $oid;
            if ($oid > 0) {
                $model->insert([
                    'event_id'    => $eventId,
                    'officer_id'  => $oid,
                    'assigned_at' => $now,
                ]);
            }
        }
    }
}
