<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'date',
        'vehicle_id',
        'issues',
        'fuelType',
        'quantity',
        'amount',
        'place',
        'doneBy',
        'opinion',
        'supervisorcomments',
        'admincomments',
        'busmangercomments',
        'invoice',
    ];

    /**
     * Get the vehicle associated with the service log.
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
