<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\TransportAttendance;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'admission_no',
        'branch',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function attendanceForToday()
    {
        return $this->hasOne(TransportAttendance::class, 'student_id', 'id')
            ->whereDate('date', today()->toDateString());
    }

    public function studentInfo()
    {
        return $this->hasOne(\App\Models\Student::class, 'user_id');
    }
    
    public function busBookingRequest()
    {
        return $this->hasOne(BusBookingRequest::class, 'student_id');
    }
}
