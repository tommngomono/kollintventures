<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_name',
        'idea_description',
        'problem_solving',
        'target_market',
        'business_model',
        'stage',
        'funding_needed',
        'funding_usage',
        'investment_percentage',
        'min_investment',
        'team_members',
        'industry',
        'competitive_advantage',
        'traction',
        'website_url',
        'demo_url',
        'documents',
        'status',
        'feedback',
        'admin_notes',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
        'company_id',
    ];

    protected function casts(): array
    {
        return [
            'team_members' => 'array',
            'documents' => 'array',
            'funding_needed' => 'decimal:2',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns the application
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the reviewer
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get the company created from this application
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Check if application is submitted
     */
    public function isSubmitted(): bool
    {
        return $this->status !== 'draft';
    }

    /**
     * Check if application is accepted
     */
    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }
}
