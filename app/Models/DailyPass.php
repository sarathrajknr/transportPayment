<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyPass extends Model
{
    use HasFactory;
     protected $fillable = [
        'passenger_name',
        'phone_number',
        'date',
        'vehicle_id',
        'route_id',
        'destination',
        'remarks',
     ];
     public function vehicle(){
        return $this->belongsTo(\App\Models\Vehicle::class,'vehicle_id');
     }
     public function route(){
        return $this->belongsTo(\App\Models\BusRoute::class,'route_id');
     }
}
