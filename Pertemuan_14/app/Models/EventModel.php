<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table          = 'events';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'organizer_id',
        'category_id',
        'event_name',
        'slug',
        'description',
        'poster',
        'event_date',
        'start_time',
        'end_time',
        'venue',
        'address',
        'status',
        'is_featured',
    ];

    public function getPublishedEvents(?string $search = null, ?string $categorySlug = null, ?int $limit = null): array
    {
        $builder = $this->select('events.*, event_categories.category_name, event_categories.slug as category_slug, event_categories.icon as category_icon, users.name as organizer_name')
            ->join('event_categories', 'event_categories.id = events.category_id')
            ->join('users', 'users.id = events.organizer_id')
            ->where('events.status', 'published')
            ->orderBy('events.is_featured', 'DESC')
            ->orderBy('events.event_date', 'ASC');

        if ($search) {
            $builder->groupStart()
                ->like('events.event_name', $search)
                ->orLike('events.venue', $search)
                ->orLike('events.description', $search)
                ->groupEnd();
        }
        if ($categorySlug) {
            $builder->where('event_categories.slug', $categorySlug);
        }
        if ($limit) {
            $builder->limit($limit);
        }

        $events = $builder->findAll();

        return $this->attachTicketSummary($events);
    }

    public function findPublishedBySlug(string $slug): ?array
    {
        $event = $this->select('events.*, event_categories.category_name, event_categories.slug as category_slug, users.name as organizer_name, users.email as organizer_email')
            ->join('event_categories', 'event_categories.id = events.category_id')
            ->join('users', 'users.id = events.organizer_id')
            ->where('events.slug', $slug)
            ->where('events.status', 'published')
            ->first();

        if (! $event) {
            return null;
        }

        $ticketModel = new TicketCategoryModel();
        $tickets = $ticketModel->where('event_id', $event['id'])
            ->where('status', 'active')
            ->orderBy('price', 'ASC')
            ->findAll();

        foreach ($tickets as &$t) {
            $t['available'] = max(0, (int) $t['quota'] - (int) $t['reserved_qty'] - (int) $t['sold_qty']);
        }
        $event['tickets'] = $tickets;

        return $event;
    }

    public function getManagedEvents(?int $organizerId = null): array
    {
        $builder = $this->select('events.*, event_categories.category_name, users.name as organizer_name')
            ->join('event_categories', 'event_categories.id = events.category_id')
            ->join('users', 'users.id = events.organizer_id')
            ->orderBy('events.created_at', 'DESC');

        if ($organizerId !== null) {
            $builder->where('events.organizer_id', $organizerId);
        }

        return $this->attachTicketSummary($builder->findAll());
    }

    private function attachTicketSummary(array $events): array
    {
        if (empty($events)) {
            return [];
        }

        $ids = array_column($events, 'id');
        $db  = db_connect();
        $rows = $db->table('ticket_categories')
            ->select('event_id, MIN(price) as min_price, SUM(quota) as total_quota, SUM(reserved_qty) as total_reserved, SUM(sold_qty) as total_sold')
            ->whereIn('event_id', $ids)
            ->where('deleted_at IS NULL', null, false)
            ->groupBy('event_id')
            ->get()
            ->getResultArray();

        $summaryMap = [];
        foreach ($rows as $row) {
            $summaryMap[$row['event_id']] = $row;
        }

        foreach ($events as &$e) {
            $s = $summaryMap[$e['id']] ?? null;
            $e['min_price']      = $s ? (float) $s['min_price'] : 0;
            $e['total_quota']    = $s ? (int) $s['total_quota'] : 0;
            $e['total_reserved'] = $s ? (int) $s['total_reserved'] : 0;
            $e['total_sold']     = $s ? (int) $s['total_sold'] : 0;
            $e['total_available'] = max(0, $e['total_quota'] - $e['total_reserved'] - $e['total_sold']);
        }

        return $events;
    }
}
