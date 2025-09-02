<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketViolation extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'violation_id',
        'penalty_price',
    ];

    protected $casts = [
        'penalty_price' => 'decimal:2',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function violation()
    {
        return $this->belongsTo(Violation::class);
    }
}
