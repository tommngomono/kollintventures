<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramDonation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'program_type',
        'amount',
        'message',
        'status',
        'payment_method',
        'transaction_id',
        'donated_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'donated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
