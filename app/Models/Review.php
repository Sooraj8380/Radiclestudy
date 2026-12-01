<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $table = 'reviews';

    protected $fillable = [
        'video_path',
        'original_name',
        'file_size',
        'status',
    ];

    /**
     * Get the full URL to the video file.
     */
    public function getVideoUrlAttribute(): string
    {
        return asset($this->video_path);
    }

    /**
     * Scope a query to only include active reviews.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
