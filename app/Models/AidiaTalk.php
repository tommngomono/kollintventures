<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AidiaTalk extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'speaker_name',
        'speaker_title',
        'speaker_company',
        'speaker_bio',
        'speaker_image',
        'scheduled_at',
        'duration_minutes',
        'venue',
        'meeting_link',
        'type',
        'cover_image',
        'topics',
        'target_audience',
        'max_attendees',
        'status',
        'recording_url',
        'resources',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'topics' => 'array',
            'resources' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($talk) {
            if (empty($talk->slug)) {
                $talk->slug = Str::slug($talk->title);
            }
        });
    }


    /**
     * Get the registrations for this talk
     */
    public function registrations()
    {
        return $this->hasMany(TalkRegistration::class, 'talk_id');
    }

    /**
     * Get registered users
     */
    public function registeredUsers()
    {
        return $this->belongsToMany(User::class, 'talk_registrations', 'talk_id', 'user_id')
                    ->withPivot('status', 'questions')
                    ->withTimestamps();
    }

    /**
     * Check if talk is upcoming
     */
    public function isUpcoming(): bool
    {
        return $this->scheduled_at->isFuture();
    }

    /**
     * Check if talk is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Get route key name for model binding
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
