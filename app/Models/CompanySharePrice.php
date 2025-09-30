<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanySharePrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'share_price',
        'effective_date',
        'notes',
        'updated_by',
    ];

    protected $casts = [
        'share_price' => 'decimal:4',
        'effective_date' => 'date',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
