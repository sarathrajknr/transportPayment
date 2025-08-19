<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoardingPoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'fee_group_id',
        'academic_year_id',
        'assigned_date',
        'latitude',
        'longitude',
    ];

    public function feeGroup()
    {
        return $this->belongsTo(FeeGroup::class,'fee_group_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    // 🔁 Many-to-Many relationship
    public function routes()
    {
        return $this->belongsToMany(BusRoute::class, 'boarding_point_route', 'boarding_point_id', 'route_id');
    }
}
