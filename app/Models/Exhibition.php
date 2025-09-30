<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Exhibition extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'theme',
        'location',
        'exhibition_date',
        'registration_deadline',
        'max_participants',
        'status',
        'is_featured',
        'requirements',
        'prizes',
        'contact_email',
        'contact_phone',
        'tags',
        'created_by',
    ];

    protected $casts = [
        'exhibition_date' => 'datetime',
        'registration_deadline' => 'datetime',
        'is_featured' => 'boolean',
        'tags' => 'array',
    ];

    /**
     * Get the creator of the exhibition
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all projects for this exhibition
     */
    public function projects()
    {
        return $this->hasMany(ExhibitionProject::class);
    }

    /**
     * Get approved projects for this exhibition
     */
    public function approvedProjects()
    {
        return $this->hasMany(ExhibitionProject::class)->where('status', 'approved');
    }

    /**
     * Get pending projects for this exhibition
     */
    public function pendingProjects()
    {
        return $this->hasMany(ExhibitionProject::class)->where('status', 'pending');
    }

    /**
     * Check if registration is open
     */
    public function isRegistrationOpen()
    {
        return $this->status === 'published' && 
               $this->registration_deadline > now() && 
               $this->exhibition_date > now();
    }

    /**
     * Check if exhibition is upcoming
     */
    public function isUpcoming()
    {
        return $this->exhibition_date > now();
    }

    /**
     * Check if exhibition is past
     */
    public function isPast()
    {
        return $this->exhibition_date < now();
    }

    /**
     * Get participants count
     */
    public function getParticipantsCountAttribute()
    {
        return $this->projects()->count();
    }

    /**
     * Get approved participants count
     */
    public function getApprovedParticipantsCountAttribute()
    {
        return $this->approvedProjects()->count();
    }

    /**
     * Check if exhibition is full
     */
    public function isFull()
    {
        return $this->max_participants && $this->approved_participants_count >= $this->max_participants;
    }

    /**
     * Get formatted exhibition date
     */
    public function getFormattedDateAttribute()
    {
        return $this->exhibition_date->format('M j, Y');
    }

    /**
     * Get formatted registration deadline
     */
    public function getFormattedDeadlineAttribute()
    {
        return $this->registration_deadline->format('M j, Y g:i A');
    }
}
