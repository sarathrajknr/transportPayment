<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_id',
        'booking_request_id',
        'type',
        'pay_role',
        'initiated_by',
        'status',
        'amount',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'paid_date',
        'refund_status',
        'refund_amount',
        'refund_id',
        'refund_reason',
        'notes'
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function bookingRequest()
    {
        return $this->belongsTo(BusBookingRequest::class, 'booking_request_id');
    }

    public function webhookLogs()
    {
        return $this->hasMany(WebhookLog::class, 'payment_id');
    }
    



    public function getStatusLabelAttribute()
    {
        switch ($this->status) {
            case 'not_received':
                return 'Not Received';
            case 'received':
                return 'Received';
            case 'pending':
                return 'Pending';
            default:
                return 'Unknown';
        }
    }

    public function getTypeLabelAttribute()
    {
        return $this->type === 'online' ? 'Online' : 'Offline';
    }

    public function getFormattedAmountAttribute()
    {
        return '₹' . number_format($this->amount, 2);
    }

    public function getPaidDateFormattedAttribute()
    {
        return $this->paid_date ? $this->paid_date->format('d-m-Y H:i:s') : 'N/A';
    }

    public function getRazorpayDetailsAttribute()
    {
        return [
            'order_id' => $this->razorpay_order_id,
            'payment_id' => $this->razorpay_payment_id,
            'signature' => $this->razorpay_signature,
        ];
    }

   // Add these methods after your existing methods (after line 84)

/**
 * Get decoded notes as array
 */
public function getNotesDataAttribute()
{
    return $this->notes ? json_decode($this->notes, true) : [];
}

/**
 * Get failure details from notes
 */
public function getFailureDetailsAttribute()
{
    $notes = $this->notes_data;
    return $notes['failure_details'] ?? null;
}

/**
 * Get formatted failure reason from notes
 */
public function getFailureReasonAttribute()
{
    $failure = $this->failure_details;
    if (!$failure) return null;
    
    $code = $failure['error_code'] ?? '';
    $description = $failure['error_description'] ?? '';
    
    return $code ? "{$code}: {$description}" : ($description ?: 'Payment failed');
}

/**
 * Check if payment has failure details
 */
public function hasFailureDetails()
{
    $failure = $this->failure_details;
    return !empty($failure);
}

/**
 * Get success details from notes
 */
public function getSuccessDetailsAttribute()
{
    $notes = $this->notes_data;
    return $notes['success_details'] ?? null;
}

/**
 * Get complete Razorpay data from notes
 */
public function getRazorpayDataAttribute()
{
    $notes = $this->notes_data;
    return $notes['payment_entity'] ?? [];
}

/**
 * Check if payment has detailed logs
 */
public function hasDetailedLogs()
{
    $notes = $this->notes_data;
    return isset($notes['payment_entity']) || isset($notes['failure_details']);
}

/**
 * Get webhook source information
 */
public function getWebhookSourceAttribute()
{
    $notes = $this->notes_data;
    return $notes['source'] ?? 'unknown';
}

// Add these new methods to your existing Payment model:
public function adminInitiator()
{
    return $this->belongsTo(User::class, 'initiated_by')->where('pay_role', 'admin');
}

public function studentInitiator()
{
    return $this->belongsTo(Student::class, 'initiated_by')->where('pay_role', 'student');
}

public function getInitiatorAttribute()
{
    if ($this->pay_role === 'admin') {
        return $this->adminInitiator;
    } elseif ($this->pay_role === 'student') {
        return $this->studentInitiator;
    }
    return null;
}

public function scopeByPayRole($query, $role)
{
    return $query->where('pay_role', $role);
}

public function scopeStudentInitiated($query)
{
    return $query->where('pay_role', 'student');
}
}
