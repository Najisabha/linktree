<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'status',
        'approved_at',
        'role',
        'plan_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }

    public function page(): ?Page
    {
        return $this->pages()->first();
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function userRequests(): HasMany
    {
        return $this->hasMany(UserRequest::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(UserComment::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isApproved(): bool
    {
        return $this->approved_at !== null;
    }

    public function isPendingApproval(): bool
    {
        return ! $this->isApproved() && $this->status !== false;
    }

    public function isActive(): bool
    {
        return $this->status !== false && $this->isApproved();
    }

    public function maxPages(): int
    {
        return $this->plan?->max_pages ?? 1;
    }

    public function maxLinks(): int
    {
        return $this->plan?->max_links ?? 10;
    }

    public function hasAnalytics(): bool
    {
        return (bool) ($this->plan?->analytics ?? true);
    }
}
