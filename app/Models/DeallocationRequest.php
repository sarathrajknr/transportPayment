<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeallocationRequest extends Model
{
    protected $fillable = [
        'student_id', 'boarding_point_id', 'route_id', 'from_date', 'to_date', 'reason', 'status'
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function boardingPoint()
    {
        return $this->belongsTo(BoardingPoint::class);
    }

    public function route()
    {
        return $this->belongsTo(BusRoute::class);
    }
}
