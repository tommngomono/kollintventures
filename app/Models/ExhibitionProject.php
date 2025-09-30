<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExhibitionProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'exhibition_id',
        'user_id',
        'participant_name',
        'participant_email',
        'participant_phone',
        'is_student',
        'institution_name',
        'course_of_study',
        'year_of_study',
        'project_title',
        'project_description',
        'project_category',
        'demo_link',
        'video_demo_link',
        'team_members',
        'status',
        'admin_notes',
        'reviewed_at',
        'reviewed_by',
        'additional_info',
    ];

    protected $casts = [
        'is_student' => 'boolean',
        'team_members' => 'array',
        'additional_info' => 'array',
        'reviewed_at' => 'datetime',
    ];

    /**
     * Get the exhibition this project belongs to
     */
    public function exhibition()
    {
        return $this->belongsTo(Exhibition::class);
    }

    /**
     * Get the user who submitted this project
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the admin who reviewed this project
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Check if project is approved
     */
    public function isApproved()
    {
        return $this->status === 'approved';
    }

    /**
     * Check if project is pending
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if project is rejected
     */
    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'approved' => 'success',
            'rejected' => 'danger',
            'pending' => 'warning',
            default => 'secondary'
        };
    }

    /**
     * Get formatted team members
     */
    public function getFormattedTeamMembersAttribute()
    {
        if (!$this->team_members) {
            return 'Solo Project';
        }
        
        return implode(', ', $this->team_members);
    }

    /**
     * Get participant type
     */
    public function getParticipantTypeAttribute()
    {
        return $this->is_student ? 'Student' : 'Individual/Professional';
    }
}
