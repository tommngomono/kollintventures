<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'investment_id',
        'company_id',
        'allocated_amount',
        'shares_allocated',
        'share_price_at_allocation',
        'allocated_at',
        'allocated_by',
        'allocation_notes',
    ];

    protected $casts = [
        'allocated_amount' => 'decimal:2',
        'share_price_at_allocation' => 'decimal:4',
        'allocated_at' => 'datetime',
    ];

    public function investment()
    {
        return $this->belongsTo(Investment::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function allocatedBy()
    {
        return $this->belongsTo(User::class, 'allocated_by');
    }

    /**
     * Calculate current value based on current share price
     */
    public function getCurrentValue()
    {
        $currentSharePrice = $this->company->getCurrentSharePrice();
        if (!$currentSharePrice) {
            return $this->allocated_amount; // Fallback to original amount
        }
        
        return $this->shares_allocated * $currentSharePrice->share_price;
    }

    /**
     * Calculate growth percentage
     */
    public function getGrowthPercentage()
    {
        $currentValue = $this->getCurrentValue();
        if ($this->allocated_amount <= 0) {
            return 0;
        }
        
        return (($currentValue - $this->allocated_amount) / $this->allocated_amount) * 100;
    }

    /**
     * Calculate profit/loss
     */
    public function getProfitLoss()
    {
        return $this->getCurrentValue() - $this->allocated_amount;
    }
}
