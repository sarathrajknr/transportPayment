<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RouteDetail extends Model
{
    use HasFactory;
    
    protected $fillable = ['route_id', 'boarding_point_id', 'status'];

    public function route()
    {
        return $this->belongsTo(BusRoute::class,'route_id');
    }

    public function boardingPoint()
    {
        return $this->belongsTo(BoardingPoint::class,'boarding_point_id');
    }
}
