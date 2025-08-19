<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusRoute extends Model
{
    use HasFactory;
    

    protected $fillable = ['title', 'status'];

    /**
     * A route has many boarding points.
     */
    public function boardingPoints()
    {
        return $this->belongsToMany(BoardingPoint::class, 'boarding_point_route', 'route_id', 'boarding_point_id');
    }
}
