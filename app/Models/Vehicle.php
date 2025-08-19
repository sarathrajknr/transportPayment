<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'busNo',
        'registrationNo',
        'capacity',
        'driver_name',
        'driver_phone_number',
        'driver_email',
        'bus_coordinator_name',
        'bus_coordinator_phone_number',
        'bus_coordinator_email',
        'route_id',
        'otherDetails',
        'vehicleMaker',
        'insuranceFromDate',
        'insuranceToDate',
        'fitnessFromDate',
        'fitnessToDate',
        'taxFromDate',
        'taxToDate',
        'permitFromDate',
        'permitToDate',
        'pollutionFromDate',
        'pollutionToDate',
        'taxType',
        'hasRC',
        'rcBook',
        'device_id',
        'status',
        'rc_file',
    ];

    /**
     * Relationship to the bus route.
     */
    public function route()
    {
        return $this->belongsTo(\App\Models\BusRoute::class, 'route_id');
    }

    public function bookings()
    {
        return $this->hasMany(BusBookingRequest::class, 'vehicle_id');
    }
    public function locations()
    {
        return $this->hasMany(VehicleLocation::class);
    }
    public function latestLocation()
    {
        return $this->hasOne (VehicleLocation::class)->latestofMany('recorded_at');
    }
}
