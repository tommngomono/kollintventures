<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get users with this skill
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_skills')
                    ->withPivot(['proficiency_level', 'years_experience', 'description'])
                    ->withTimestamps();
    }

    /**
     * Get companies requiring this skill
     */
    public function companies()
    {
        return $this->belongsToMany(Company::class, 'company_skills')
                    ->withPivot(['required_level', 'is_required', 'description'])
                    ->withTimestamps();
    }

    /**
     * Scope for active skills
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for specific category
     */
    public function scopeInCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
