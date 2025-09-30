<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'founder_id',
        'name',
        'description',
        'industry',
        'stage',
        'founded_date',
        'website_url',
        'funding_goal',
        'funding_raised',
        'monthly_revenue',
        'annual_revenue',
        'revenue_growth_rate',
        'investment_percentage',
        'min_investment',
        'financial_documents',
        'legal_documents',
        'pitch_deck',
        'business_plan',
        'status',
        'exhibition_date',
        'total_shares',
        'share_price',
        'available_shares',
        'sold_shares',
        'current_valuation',
        'last_valuation_update',
        'last_valuation_by',
        'employee_count',
        'social_links',
        'metrics',
        'is_featured',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'metrics' => 'array',
            'team_members' => 'array',
            'financial_documents' => 'array',
            'legal_documents' => 'array',
            'business_documents' => 'array',
            'valuation' => 'decimal:2',
            'total_funding' => 'decimal:2',
            'funding_goal' => 'decimal:2',
            'funding_raised' => 'decimal:2',
            'monthly_revenue' => 'decimal:2',
            'annual_revenue' => 'decimal:2',
            'revenue_growth_rate' => 'decimal:2',
            'investment_percentage' => 'decimal:2',
            'min_investment' => 'decimal:2',
            'founded_date' => 'date',
            'exhibition_date' => 'datetime',
            'documents_updated_at' => 'datetime',
            'revenue_updated_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_public' => 'boolean',
            'is_exhibition_project' => 'boolean',
            'share_price' => 'decimal:2',
            'current_valuation' => 'decimal:2',
            'last_valuation_update' => 'datetime',
        ];
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($company) {
            if (empty($company->slug)) {
                $company->slug = Str::slug($company->name);
            }
        });
    }

    /**
     * Get the application that created this company
     */
    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Get the founder
     */
    public function founder()
    {
        return $this->belongsTo(User::class, 'founder_id');
    }

    /**
     * Get the investments for this company
     */
    public function investments()
    {
        return $this->hasMany(Investment::class);
    }

    /**
     * Get interested investors
     */
    public function interestedInvestors()
    {
        return $this->hasMany(InvestorInterest::class);
    }

    /**
     * Get required skills for this project
     */
    public function requiredSkills()
    {
        return $this->belongsToMany(Skill::class, 'company_skills')
                    ->withPivot(['required_level', 'is_required', 'description'])
                    ->withTimestamps();
    }

    /**
     * Get team applications for this company
     */
    public function teamApplications()
    {
        return $this->hasMany(TeamApplication::class);
    }

    /**
     * Get documents for this company
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Get financial documents
     */
    public function financialDocuments()
    {
        return $this->documents()->where('file_type', 'financial');
    }

    /**
     * Get legal documents
     */
    public function legalDocuments()
    {
        return $this->documents()->where('file_type', 'legal');
    }

    /**
     * Get business documents
     */
    public function businessDocuments()
    {
        return $this->documents()->where('file_type', 'business');
    }

    /**
     * Get documents that require action
     */
    public function documentsRequiringAction()
    {
        return $this->documents()->where('requires_action', true)->where('status', '!=', 'completed');
    }

    /**
     * Get communications related to this project
     */
    public function communications()
    {
        return $this->hasMany(Communication::class);
    }

    /**
     * Check if project is in exhibition
     */
    public function isExhibitionProject(): bool
    {
        return $this->is_exhibition_project;
    }

    /**
     * Get funding progress percentage
     */
    public function getFundingProgressAttribute(): float
    {
        if (!$this->funding_goal || $this->funding_goal == 0) {
            return 0;
        }
        
        return min(100, ($this->funding_raised / $this->funding_goal) * 100);
    }

    /**
     * Scope for exhibition projects
     */
    public function scopeExhibition($query, $year = null)
    {
        $query = $query->where('is_exhibition_project', true);
        
        if ($year) {
            $query->where('exhibition_year', $year);
        }
        
        return $query;
    }

    /**
     * Scope for specific stage
     */
    public function scopeInStage($query, $stage)
    {
        return $query->where('stage', $stage);
    }

    /**
     * Get route key name for model binding
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Relationship with company valuations
     */
    public function valuations()
    {
        return $this->hasMany(CompanyValuation::class)->orderBy('effective_date', 'desc');
    }

    /**
     * Get the user who last updated the valuation
     */
    public function lastValuationBy()
    {
        return $this->belongsTo(User::class, 'last_valuation_by');
    }

    /**
     * Calculate shares available for investment
     */
    public function getSharesAvailableAttribute()
    {
        return $this->available_shares - $this->sold_shares;
    }

    /**
     * Calculate total equity percentage sold
     */
    public function getTotalEquitySoldAttribute()
    {
        return $this->total_shares > 0 ? ($this->sold_shares / $this->total_shares) * 100 : 0;
    }

    /**
     * Calculate remaining equity percentage available
     */
    public function getRemainingEquityPercentageAttribute()
    {
        return $this->total_shares > 0 ? (($this->available_shares - $this->sold_shares) / $this->total_shares) * 100 : 0;
    }

    /**
     * Check if company can accept more investments
     */
    public function canAcceptInvestments()
    {
        return $this->shares_available > 0 && $this->remaining_equity_percentage > 0;
    }

    /**
     * Calculate shares for a given investment amount
     */
    public function calculateSharesForAmount($amount)
    {
        if ($this->share_price <= 0) {
            return 0;
        }
        return floor($amount / $this->share_price);
    }

    /**
     * Calculate equity percentage for given shares
     */
    public function calculateEquityPercentage($shares)
    {
        if ($this->total_shares <= 0) {
            return 0;
        }
        return ($shares / $this->total_shares) * 100;
    }

    /**
     * Update share structure after investment
     */
    public function updateSharesAfterInvestment($sharesPurchased)
    {
        $this->increment('sold_shares', $sharesPurchased);
        $this->decrement('available_shares', $sharesPurchased);
    }

    /**
     * Get formatted share price
     */
    public function getFormattedSharePriceAttribute()
    {
        return 'KSh ' . number_format($this->share_price, 2);
    }

    /**
     * Get formatted current valuation
     */
    public function getFormattedCurrentValuationAttribute()
    {
        return $this->current_valuation ? 'KSh ' . number_format($this->current_valuation, 2) : 'Not set';
    }

    public function sharePrices()
    {
        return $this->hasMany(CompanySharePrice::class);
    }

    public function investmentAllocations()
    {
        return $this->hasMany(InvestmentAllocation::class);
    }

    /**
     * Get the current share price for this company
     */
    public function getCurrentSharePrice()
    {
        return $this->sharePrices()
            ->where('effective_date', '<=', now())
            ->orderBy('effective_date', 'desc')
            ->first();
    }

    /**
     * Get share price at a specific date
     */
    public function getSharePriceAt($date)
    {
        return $this->sharePrices()
            ->where('effective_date', '<=', $date)
            ->orderBy('effective_date', 'desc')
            ->first();
    }
}
