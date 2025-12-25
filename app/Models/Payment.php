<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
        'payment_id',
        'payhere_order_id',
        'subscription_plan',
        'billing_cycle',
        'amount',
        'currency',
        'status',
        'status_code',
        'status_message',
        'md5sig',
        'payment_data',
        'card_holder_name',
        'card_no',
        'paid_at',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_data' => 'array',
        'paid_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Status check methods
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function isFailed()
    {
        return $this->status === 'failed';
    }

    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }

    public function isRefunded()
    {
        return $this->status === 'refunded';
    }

    // Helper methods
    public function markAsCompleted($paymentData = [])
    {
        $this->update([
            'status' => 'completed',
            'paid_at' => now(),
            'payment_data' => array_merge($this->payment_data ?? [], $paymentData),
        ]);
    }

    public function markAsFailed($message = null)
    {
        $this->update([
            'status' => 'failed',
            'status_message' => $message,
        ]);
    }

    public function markAsCancelled()
    {
        $this->update([
            'status' => 'cancelled',
        ]);
    }

    // Generate unique order ID
    public static function generateOrderId()
    {
        return 'PWMS-' . strtoupper(uniqid()) . '-' . time();
    }

    // Format amount for display
    public function getFormattedAmountAttribute()
    {
        return $this->currency . ' ' . number_format($this->amount, 2);
    }

    // Get status badge color
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'completed' => 'green',
            'pending' => 'yellow',
            'failed' => 'red',
            'cancelled' => 'gray',
            'refunded' => 'orange',
            default => 'gray',
        };
    }
}

