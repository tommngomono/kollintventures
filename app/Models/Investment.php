<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Investment extends Model
{
    use HasFactory;

    protected $fillable = [
        'investor_id',
        'company_id',
        'amount',
        'type',
        'equity_percentage',
        'investment_date',
        'status',
        'terms',
        'documents',
        'shares_purchased',
        'price_per_share',
        'company_valuation_at_investment',
        'investment_notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'equity_percentage' => 'decimal:2',
            'price_per_share' => 'decimal:2',
            'company_valuation_at_investment' => 'decimal:2',
            'investment_date' => 'date',
            'documents' => 'array',
        ];
    }

    /**
     * Get the investor
     */
    public function investor()
    {
        return $this->belongsTo(User::class, 'investor_id');
    }

    /**
     * Get the company
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get formatted investment amount
     */
    public function getFormattedAmountAttribute()
    {
        return 'KSh ' . number_format($this->amount, 2);
    }

    /**
     * Get formatted price per share
     */
    public function getFormattedPricePerShareAttribute()
    {
        return $this->price_per_share ? 'KSh ' . number_format($this->price_per_share, 2) : 'N/A';
    }

    /**
     * Get formatted company valuation at investment
     */
    public function getFormattedValuationAttribute()
    {
        return $this->company_valuation_at_investment ? 'KSh ' . number_format($this->company_valuation_at_investment, 2) : 'N/A';
    }

    /**
     * Calculate total investment value based on current share price
     */
    public function getCurrentValueAttribute()
    {
        if (!$this->shares_purchased || !$this->company || !$this->company->share_price) {
            return $this->amount;
        }
        return $this->shares_purchased * $this->company->share_price;
    }

    /**
     * Get formatted current value
     */
    public function getFormattedCurrentValueAttribute()
    {
        return 'KSh ' . number_format($this->current_value, 2);
    }

    /**
     * Calculate return on investment percentage
     */
    public function getReturnOnInvestmentAttribute()
    {
        if ($this->amount <= 0) {
            return 0;
        }
        return (($this->current_value - $this->amount) / $this->amount) * 100;
    }

    /**
     * Get formatted ROI
     */
    public function getFormattedRoiAttribute()
    {
        $roi = $this->return_on_investment;
        $sign = $roi >= 0 ? '+' : '';
        return $sign . number_format($roi, 2) . '%';
    }

    /**
     * Get investment allocations
     */
    public function allocations()
    {
        return $this->hasMany(InvestmentAllocation::class);
    }

    /**
     * Check if this is a general deposit
     */
    public function isGeneralDeposit()
    {
        return $this->type === 'general_deposit';
    }

    /**
     * Get total allocated amount
     */
    public function getTotalAllocatedAmount()
    {
        return $this->allocations()->sum('allocated_amount');
    }

    /**
     * Get remaining unallocated amount
     */
    public function getRemainingAmount()
    {
        return $this->amount - $this->getTotalAllocatedAmount();
    }

    /**
     * Calculate current value based on allocations
     */
    public function getCurrentValueFromAllocations()
    {
        if (!$this->isGeneralDeposit() || $this->allocations->isEmpty()) {
            return $this->amount; // Fallback to original amount
        }

        return $this->allocations->sum(function ($allocation) {
            return $allocation->getCurrentValue();
        });
    }

    /**
     * Calculate growth percentage from allocations
     */
    public function getGrowthPercentageFromAllocations()
    {
        if (!$this->isGeneralDeposit() || $this->amount <= 0) {
            return 0;
        }

        $currentValue = $this->getCurrentValueFromAllocations();
        return (($currentValue - $this->amount) / $this->amount) * 100;
    }
}
