<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'account_type',
        'entity_type',
        'company_name',
        'first_name',
        'last_name',
        'country',
        'city',
        'address',
        'phone',
        'messenger',
        'messenger_nickname',
        'business_model',
        'campaign_targets',
        'verticals',
        'referral_source',
        'commentary',
        'google_id',
        'avatar',
        'password',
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
     * Whether this user may access the admin panel.
     */
    public function isAdmin(): bool
    {
        return in_array($this->email, (array) config('auth.admin_emails', []), true);
    }

    /**
     * Where this user should land after authenticating.
     */
    public function homeRoute(): string
    {
        return $this->isAdmin() ? route('admin.signups') : route('dashboard');
    }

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
            'campaign_targets' => 'array',
        ];
    }
}
