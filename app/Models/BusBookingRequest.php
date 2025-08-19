<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusBookingRequest extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_id', 
        'route_id', 
        'boarding_point_id',
        'vehicle_id',
        'payment_id',
        'fee',
        'paid_fee', 
        'status',
        'payment_status',
        'paid_date',
        'role',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
    public function route()
    {
        return $this->belongsTo(\App\Models\BusRoute::class, 'route_id');
    }

    public function boardingPoint()
    {
        return $this->belongsTo(\App\Models\BoardingPoint::class, 'boarding_point_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(\App\Models\Vehicle::class, 'vehicle_id');
    }

    public function feeReduction()
    {
        return $this->hasOne(\App\Models\BusFeeReduction::class, 'booking_request_id');
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }


}
