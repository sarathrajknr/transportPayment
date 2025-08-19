<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentTransport extends Model
{
    use HasFactory;
   protected $table = 'students_transport';
     protected $fillable = ['name', 'adm_no', 'password', 'branch', 'bus_id'];
}
