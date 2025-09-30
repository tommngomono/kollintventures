<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestorInterest extends Model
{
    use HasFactory;

    protected $fillable = [
        'investor_id',
        'company_id',
        'status',
        'notes',
    ];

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
}
