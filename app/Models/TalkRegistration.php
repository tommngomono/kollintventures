<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TalkRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'talk_id',
        'user_id',
        'status',
        'questions',
    ];

    /**
     * Get the talk
     */
    public function talk()
    {
        return $this->belongsTo(AidiaTalk::class, 'talk_id');
    }

    /**
     * Get the user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
