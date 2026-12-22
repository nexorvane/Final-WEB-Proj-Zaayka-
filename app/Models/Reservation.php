<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservations';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'guests',
        'reservation_date',
        'reservation_time',
        'special_requests',
        'status',
    ];
}
