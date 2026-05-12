<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Table extends Model
{
    use HasFactory;

    protected $fillable = ['number', 'capacity', 'location'];

    protected $casts = [
        'number' => 'integer',
        'capacity' => 'integer',
    ];

    public function reservations(): BelongsToMany
    {
        return $this->belongsToMany(Reservation::class)->using(ReservationTable::class);
    }
}
