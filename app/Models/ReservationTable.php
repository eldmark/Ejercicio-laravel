<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ReservationTable extends Pivot
{
    protected $table = 'reservation_table';

    protected $fillable = [
        'reservation_id',
        'table_id',
    ];

    protected $casts = [
        'reservation_id' => 'integer',
        'table_id' => 'integer',
    ];
}
