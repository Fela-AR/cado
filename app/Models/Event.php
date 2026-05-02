<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    
     protected $fillable = [
        'title', 'slug', 'description', 'short_description', 
        'image', 'start_date', 'end_date', 'location', 
        'event_type', 'is_active', 'featured', 'sort_order'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'featured' => 'boolean'
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now());
    }

    public function scopeOngoing($query)
    {
        return $query->where('start_date', '<=', now())
                     ->where('end_date', '>=', now());
    }

    public function getStatusAttribute()
    {
        $today = now();
        if ($this->start_date > $today) {
            return 'Upcoming';
        } elseif ($this->end_date < $today) {
            return 'Ended';
        } else {
            return 'Ongoing';
        }
    }
}
