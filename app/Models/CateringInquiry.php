<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringInquiry extends Model
{
    protected $table = 'catering_inquiries';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'event_type',
        'event_date',
        'guests',
        'event_location',
        'requirements',
        'status',
    ];
}
