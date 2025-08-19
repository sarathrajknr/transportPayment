<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportAttendance extends Model
{
    use HasFactory;

    protected $table = 'transport_attendances';

    protected $fillable = ['student_id', 'bus_id', 'date', 'status', 'time', 'finalized',];
}
