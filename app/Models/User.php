<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'subscription_plan',
        'trial_started_at',
        'trial_ends_at',
        'subscription_started_at',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'trial_started_at' => 'datetime',
            'trial_ends_at' => 'datetime',
            'subscription_started_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    // Role checking methods
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    // Subscription checking methods
    public function isFreePlan(): bool
    {
        return $this->subscription_plan === 'free';
    }

    public function isPremiumPlan(): bool
    {
        return $this->subscription_plan === 'premium';
    }

    public function isBusinessPlan(): bool
    {
        return $this->subscription_plan === 'business';
    }

    public function isTrialExpired(): bool
    {
        return $this->trial_ends_at && now()->greaterThan($this->trial_ends_at);
    }

    public function canAccessContent(): bool
    {
        if ($this->isFreePlan() && $this->isTrialExpired()) {
            return false;
        }
        return true;
    }

    public function getPasswordLimit(): int
    {
        if ($this->isFreePlan()) {
            return 3;
        }
        return PHP_INT_MAX; // Unlimited for premium and business
    }

    public function getPersonalInfoLimit(): int
    {
        return match($this->subscription_plan) {
            'free' => 1,
            'premium' => 50,
            'business' => 999999,
            default => 1,
        };
    }
    
    public function getPersonalInfoLimitDisplay(): string
    {
        return match($this->subscription_plan) {
            'free' => '1',
            'premium' => '50',
            'business' => 'Unlimited',
            default => '1',
        };
    }

    // Relationships
    public function passwords()
    {
        return $this->hasMany(Password::class);
    }

    public function personalInformation()
    {
        return $this->hasMany(PersonalInformation::class);
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function assignedTickets()
    {
        return $this->hasMany(SupportTicket::class, 'assigned_to');
    }

    public function ticketReplies()
    {
        return $this->hasMany(TicketReply::class);
    }

    public function ownedTeams()
    {
        return $this->hasMany(Team::class, 'owner_id');
    }

    public function teamMemberships()
    {
        return $this->hasMany(TeamMember::class);
    }

    public function teams()
    {
        return $this->belongsToMany(Team::class, 'team_members')->withTimestamps();
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function sharedPasswords()
    {
        return $this->hasMany(PasswordShare::class, 'shared_by');
    }

    public function receivedPasswordShares()
    {
        return $this->hasMany(PasswordShare::class, 'shared_with');
    }

    public function customBranding()
    {
        return $this->hasOne(CustomBranding::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
