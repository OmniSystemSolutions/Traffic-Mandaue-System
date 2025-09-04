<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Violation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'is_checklist',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_checklist' => 'boolean',
    ];

    public function ticketViolations()
    {
        return $this->hasMany(TicketViolation::class);
    }
}
