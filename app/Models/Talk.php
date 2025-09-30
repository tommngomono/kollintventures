<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Talk extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'host_name',
        'host_title',
        'host_company',
        'host_bio',
        'host_image',
        'topic',
        'location',
        'scheduled_at',
        'duration_minutes',
        'max_attendees',
        'status',
        'registration_link',
        'tags',
        'is_featured',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'tags' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Get the user who created the talk
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the host image URL
     */
    public function getHostImageUrlAttribute()
    {
        return $this->host_image ? Storage::url($this->host_image) : null;
    }

    /**
     * Get formatted scheduled date
     */
    public function getFormattedScheduledDateAttribute()
    {
        return $this->scheduled_at->format('M j, Y \a\\t g:i A');
    }

    /**
     * Get formatted duration
     */
    public function getFormattedDurationAttribute()
    {
        $hours = floor($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;
        
        if ($hours > 0) {
            return $hours . 'h' . ($minutes > 0 ? ' ' . $minutes . 'm' : '');
        }
        return $minutes . ' minutes';
    }

    /**
     * Check if talk is upcoming
     */
    public function getIsUpcomingAttribute()
    {
        return $this->scheduled_at->isFuture() && in_array($this->status, ['published']);
    }

    /**
     * Check if talk is past
     */
    public function getIsPastAttribute()
    {
        return $this->scheduled_at->isPast();
    }

    /**
     * Scope for published talks
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope for upcoming talks
     */
    public function scopeUpcoming($query)
    {
        return $query->where('scheduled_at', '>', now())->where('status', 'published');
    }

    /**
     * Scope for featured talks
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for talks by topic
     */
    public function scopeByTopic($query, $topic)
    {
        return $query->where('topic', 'like', '%' . $topic . '%');
    }
}
