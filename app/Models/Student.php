<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model {
    use HasFactory;

    protected $fillable = [
        'user_id',
        'parent_phone',
        'semester',
        'branch',
        'boarding_point_id',
    ];

    public function user() {
        return $this->belongsTo(User::class,'student_id');
    }

    public function boardingPoint() {
        return $this->belongsTo(BoardingPoint::class);
    }
}
