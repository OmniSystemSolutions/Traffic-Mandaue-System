<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    public function isResolved()
    {
        return $this->status === 'resolved';
    }
    use HasFactory;

    protected $fillable = [
        'ticket_no',
        'status',
        'driver_id',
        'user_id',
        'vehicle_plate_no',
        'make',
        'color',
        'registered_owner',
        'registered_address',
        'disposition',
        'date_time',
        'issued_at',
    ];  

    protected $casts = [
        'issued_at' => 'datetime',
        'date_time' => 'datetime',
        'disposition' => 'integer',
    ];

    public function ticketViolations()
    {
        return $this->hasMany(TicketViolation::class);
    }

    public function violations()
    {
        return $this->belongsToMany(Violation::class, 'ticket_violations', 'ticket_id', 'violation_id')
                    ->withPivot('penalty_price');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get total penalty amount for this ticket (sum of ticket_violations.penalty_price).
     */
    public function totalPenalty()
    {
        return $this->ticketViolations()->sum('penalty_price');
    }

    public function isPaid()
    {
        return $this->status === 'paid';
    }

    public function isUnpaid()
    {
        return $this->status === 'unpaid';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function latestPayment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
