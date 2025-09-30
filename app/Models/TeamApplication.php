<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_id',
        'status',
        'message',
        'response_message',
        'skills_offered',
        'commitment_level',
        'hours_per_week',
        'admin_notes',
        'reviewed_at',
        'reviewed_by',
        'responded_at',
        'admin_reviewed_at',
        'admin_reviewed_by',
    ];

    protected function casts(): array
    {
        return [
            'skills_offered' => 'array',
            'reviewed_at' => 'datetime',
            'responded_at' => 'datetime',
            'admin_reviewed_at' => 'datetime',
        ];
    }

    /**
     * Get the user who applied
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the company
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the admin who reviewed
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Accept the application
     */
    public function accept($adminId = null, $notes = null)
    {
        $this->update([
            'status' => 'accepted',
            'reviewed_at' => now(),
            'reviewed_by' => $adminId,
            'admin_notes' => $notes,
        ]);
    }

    /**
     * Reject the application
     */
    public function reject($adminId = null, $notes = null)
    {
        $this->update([
            'status' => 'rejected',
            'reviewed_at' => now(),
            'reviewed_by' => $adminId,
            'admin_notes' => $notes,
        ]);
    }

    /**
     * Scope for pending applications
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for accepted applications
     */
    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }
}
