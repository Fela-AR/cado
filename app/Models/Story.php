<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'image',
        'video_url',
        'type',
        'duration',
        'is_active',
        'expires_at',
        'user_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
        'duration' => 'integer',
        'images' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function store()
    {
        // Assuming user has a store relationship
        return $this->user->store ?? null;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where(function($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    });
    }
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeActiveByUser($query, $userId)
    {
        return $query->active()->where('user_id', $userId);
    }

    public function getIsExpiredAttribute()
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

   public function getImagesAttribute()
    {
        if ($this->type === 'image' && $this->image) {
            $decoded = json_decode($this->image, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decoded;
            }

            return [$this->image];
        }
        return [];
    }
    
    public function getFirstImageAttribute()
    {
        $images = $this->images;
        return !empty($images) ? $images[0] : null;
    }
    

    public function getVideoPathAttribute()
    {
        if ($this->type === 'video') {
            return $this->image; 
        }
        return null;
    }
}
