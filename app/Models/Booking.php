<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'ticket_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'visit_date',
        'quantity',
        'total_price',
        'status',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'quantity' => 'integer',
        'total_price' => 'decimal:2',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
