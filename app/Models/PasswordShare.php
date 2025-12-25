<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordShare extends Model
{
    protected $fillable = [
        'password_id',
        'shared_by',
        'shared_with',
        'permission',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Check if share is expired
    public function isExpired(): bool
    {
        return $this->expires_at && now()->greaterThan($this->expires_at);
    }

    // Check if share is valid
    public function isValid(): bool
    {
        return $this->is_active && !$this->isExpired();
    }

    // Relationships
    public function password()
    {
        return $this->belongsTo(Password::class);
    }

    public function sharedBy()
    {
        return $this->belongsTo(User::class, 'shared_by');
    }

    public function sharedWith()
    {
        return $this->belongsTo(User::class, 'shared_with');
    }

    // Additional relationships for easier access
    public function sharedByUser()
    {
        return $this->belongsTo(User::class, 'shared_by');
    }

    public function sharedWithUser()
    {
        return $this->belongsTo(User::class, 'shared_with');
    }
}
