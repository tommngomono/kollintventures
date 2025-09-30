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
        'phone',
        'country',
        'city',
        'bio',
        'linkedin_url',
        'twitter_url',
        'website_url',
        'profile_image',
        'is_active',
        'is_verified',
        'email_verification_token',
        'email_verified_at',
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
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
        ];
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Check if user is an entrepreneur
     */
    public function isEntrepreneur(): bool
    {
        return $this->hasRole('entrepreneur');
    }

    /**
     * Check if user is an investor
     */
    public function isInvestor(): bool
    {
        return $this->hasRole('investor');
    }

    /**
     * Check if user is an admin
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Check if user is skilled personnel
     */
    public function isSkilledPersonnel(): bool
    {
        return $this->hasRole('skilled_personnel');
    }

    /**
     * Get user's applications
     */
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Get user's companies
     */
    public function companies()
    {
        return $this->hasMany(Company::class, 'founder_id');
    }

    /**
     * Get user's investments (for investors)
     */
    public function investments()
    {
        return $this->hasMany(Investment::class, 'investor_id');
    }


    /**
     * Get user's talk registrations
     */
    public function talkRegistrations()
    {
        return $this->hasMany(TalkRegistration::class);
    }

    /**
     * Get investor interests (for investors)
     */
    public function investorInterests()
    {
        return $this->hasMany(InvestorInterest::class, 'investor_id');
    }

    /**
     * Get user's skills
     */
    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'user_skills')
                    ->withPivot(['proficiency_level', 'years_experience', 'description'])
                    ->withTimestamps();
    }

    /**
     * Get team applications sent by user
     */
    public function teamApplications()
    {
        return $this->hasMany(TeamApplication::class);
    }

    /**
     * Get communications sent by user
     */
    public function sentCommunications()
    {
        return $this->hasMany(Communication::class, 'sender_id');
    }

    /**
     * Get communications received by user
     */
    public function receivedCommunications()
    {
        return $this->hasMany(Communication::class, 'recipient_id');
    }

    /**
     * Check if user is a super admin
     */
    public function isSuperAdmin(): bool
    {
        return $this->email === 'admin@kollintventures.com' && in_array($this->role, ['admin', 'super_admin']);
    }
}
