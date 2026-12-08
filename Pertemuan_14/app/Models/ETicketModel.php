<?php

namespace App\Models;

use CodeIgniter\Model;

class ETicketModel extends Model
{
    protected $table         = 'e_tickets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_item_id',
        'ticket_code',
        'attendee_name',
        'attendee_email',
        'qr_token',
        'status',
        'issued_at',
    ];

    public function getCustomerTickets(int $userId): array
    {
        return $this->select('e_tickets.*, bookings.booking_code, bookings.status as booking_status, ticket_categories.ticket_name, ticket_categories.price, events.event_name, events.event_date, events.start_time, events.end_time, events.venue, events.address')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
            ->join('events', 'events.id = bookings.event_id')
            ->where('bookings.user_id', $userId)
            ->orderBy('e_tickets.issued_at', 'DESC')
            ->findAll();
    }

    public function findDetailedByCode(string $ticketCode): ?array
    {
        return $this->select('e_tickets.*, bookings.booking_code, bookings.user_id, bookings.status as booking_status, bookings.customer_phone, ticket_categories.ticket_name, ticket_categories.price, events.id as event_id, events.event_name, events.event_date, events.start_time, events.end_time, events.venue, events.address, events.organizer_id')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
            ->join('events', 'events.id = bookings.event_id')
            ->where('e_tickets.ticket_code', $ticketCode)
            ->first();
    }

    public function getManagedTickets(?int $organizerId = null): array
    {
        $builder = $this->select('e_tickets.*, bookings.booking_code, ticket_categories.ticket_name, events.event_name, events.event_date, events.organizer_id')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
            ->join('events', 'events.id = bookings.event_id')
            ->orderBy('e_tickets.issued_at', 'DESC');

        if ($organizerId !== null) {
            $builder->where('events.organizer_id', $organizerId);
        }

        return $builder->findAll();
    }
}
