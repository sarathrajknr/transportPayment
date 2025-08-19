<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusFeeReduction extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_id',
        'booking_request_id',
        'reduction_amount',
        'reason',
        'reduction_date',
        'status',
        'admin_id'
    ];

    public function busBookingRequest()
    {
        return $this->belongsTo(\App\Models\BusBookingRequest::class);
    }
}
