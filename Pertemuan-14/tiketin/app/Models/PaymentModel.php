<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_id',
        'payment_reference',
        'payment_method',
        'amount',
        'payment_status',
        'payment_account',
        'paid_at',
    ];

    public function getManagedPayments(?int $organizerId = null): array
    {
        $builder = $this->select('payments.*, bookings.booking_code, bookings.customer_name, bookings.customer_email, events.event_name, events.organizer_id')
            ->join('bookings', 'bookings.id = payments.booking_id')
            ->join('events', 'events.id = bookings.event_id')
            ->orderBy('payments.created_at', 'DESC');

        if ($organizerId !== null) {
            $builder->where('events.organizer_id', $organizerId);
        }

        return $builder->findAll();
    }
}
