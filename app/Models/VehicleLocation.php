<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleLocation extends Model
{
    use HasFactory;
    protected $fillable = [
        'vehicle_id',
        'latitude',
        'longitude',
        'recorded_at',
        'device_status',
    ];

    /**
     * Relationship to the vehicle.
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }
}
