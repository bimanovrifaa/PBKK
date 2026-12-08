<?php

namespace App\Models;

use CodeIgniter\Model;

class EventOfficerModel extends Model
{
    protected $table         = 'event_officers';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['event_id', 'officer_id', 'assigned_at'];

    public function getAssignedEvents(int $officerId): array
    {
        return $this->select('events.*, event_categories.category_name')
            ->join('events', 'events.id = event_officers.event_id')
            ->join('event_categories', 'event_categories.id = events.category_id')
            ->where('event_officers.officer_id', $officerId)
            ->where('events.deleted_at IS NULL', null, false)
            ->orderBy('events.event_date', 'ASC')
            ->findAll();
    }

    public function isAssigned(int $eventId, int $officerId): bool
    {
        return $this->where('event_id', $eventId)
            ->where('officer_id', $officerId)
            ->countAllResults() > 0;
    }
}
