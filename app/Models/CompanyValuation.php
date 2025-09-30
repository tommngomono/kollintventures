<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CompanyValuation extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'valuation_amount',
        'share_price',
        'total_shares',
        'available_shares',
        'valuation_notes',
        'supporting_document_path',
        'supporting_document_name',
        'valuation_type',
        'valued_by',
        'effective_date',
    ];

    protected function casts(): array
    {
        return [
            'valuation_amount' => 'decimal:2',
            'share_price' => 'decimal:2',
            'effective_date' => 'datetime',
        ];
    }

    /**
     * Get the company
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the admin who valued the company
     */
    public function valuedBy()
    {
        return $this->belongsTo(User::class, 'valued_by');
    }

    /**
     * Get the supporting document URL
     */
    public function getSupportingDocumentUrlAttribute()
    {
        return $this->supporting_document_path ? Storage::url($this->supporting_document_path) : null;
    }

    /**
     * Get formatted valuation amount
     */
    public function getFormattedValuationAttribute()
    {
        return 'KSh ' . number_format($this->valuation_amount, 2);
    }

    /**
     * Get formatted share price
     */
    public function getFormattedSharePriceAttribute()
    {
        return 'KSh ' . number_format($this->share_price, 2);
    }

    /**
     * Calculate equity percentage for available shares
     */
    public function getAvailableEquityPercentageAttribute()
    {
        return $this->total_shares > 0 ? ($this->available_shares / $this->total_shares) * 100 : 0;
    }

    /**
     * Scope for latest valuation
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('effective_date', 'desc');
    }

    /**
     * Scope for specific company
     */
    public function scopeForCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }
}
