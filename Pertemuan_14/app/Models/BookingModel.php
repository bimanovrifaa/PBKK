<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_code',
        'user_id',
        'event_id',
        'booking_date',
        'customer_name',
        'customer_email',
        'customer_phone',
        'subtotal',
        'admin_fee',
        'discount',
        'total_amount',
        'status',
        'expired_at',
    ];

    public function findDetailedByCode(string $code): ?array
    {
        $booking = $this->select('bookings.*, events.event_name, events.slug as event_slug, events.event_date, events.start_time, events.end_time, events.venue, events.address, events.organizer_id')
            ->join('events', 'events.id = bookings.event_id')
            ->where('bookings.booking_code', $code)
            ->first();

        if (! $booking) {
            return null;
        }

        $db = db_connect();
        $booking['items'] = $db->table('booking_items')
            ->select('booking_items.*, ticket_categories.ticket_name')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
            ->where('booking_items.booking_id', $booking['id'])
            ->get()
            ->getResultArray();

        $booking['payments'] = $db->table('payments')
            ->where('booking_id', $booking['id'])
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        $booking['tickets'] = $db->table('e_tickets')
            ->select('e_tickets.*, ticket_categories.ticket_name')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
            ->where('booking_items.booking_id', $booking['id'])
            ->get()
            ->getResultArray();

        return $booking;
    }

    public function getCustomerBookings(int $userId): array
    {
        return $this->select('bookings.*, events.event_name, events.event_date, events.venue')
            ->join('events', 'events.id = bookings.event_id')
            ->where('bookings.user_id', $userId)
            ->orderBy('bookings.created_at', 'DESC')
            ->findAll();
    }

    public function getManagedBookings(?int $organizerId = null, ?string $status = null): array
    {
        $builder = $this->select('bookings.*, events.event_name, events.organizer_id, users.name as user_name')
            ->join('events', 'events.id = bookings.event_id')
            ->join('users', 'users.id = bookings.user_id')
            ->orderBy('bookings.created_at', 'DESC');

        if ($organizerId !== null) {
            $builder->where('events.organizer_id', $organizerId);
        }
        if ($status) {
            $builder->where('bookings.status', $status);
        }

        return $builder->findAll();
    }
}
