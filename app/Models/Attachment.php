<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'description',
        'file_path',
        'file_type',
        'file_size',
        'youtube_url',
        'youtube_id',
        'name',  // Added for compatibility with frontend
        'path'   // Added for compatibility with frontend
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    /**
     * Get formatted file size
     */
    public function getFormattedFileSizeAttribute()
    {
        $bytes = $this->file_size;

        if ($bytes == 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $pow = floor(log($bytes) / log(1024));

        return round($bytes / (1024 ** $pow), 2) . ' ' . $units[$pow];
    }

    /**
     * Scope for images
     */
    public function scopeImages($query)
    {
        return $query->where('type', 'image');
    }

    /**
     * Scope for videos (includes both uploaded and YouTube videos)
     */
    public function scopeVideos($query)
    {
        return $query->where('type', 'video');
    }

    /**
     * Get type in Arabic
     */
    public function getTypeArabicAttribute()
    {
        return $this->type === 'image' ? 'صورة' : 'فيديو';
    }

    /**
     * Get name attribute (compatibility with frontend)
     */
    public function getNameAttribute()
    {
        return $this->title;
    }

    /**
     * Get path attribute (compatibility with frontend)
     */
    public function getPathAttribute()
    {
        return $this->file_path;
    }

    /**
     * Check if this is a YouTube video
     */
    public function getIsYoutubeAttribute()
    {
        return !empty($this->youtube_url) || !empty($this->youtube_id);
    }

    /**
     * Get YouTube video ID from URL
     */
    public static function extractYoutubeId($url)
    {
        if (empty($url)) {
            return null;
        }

        // Handle different YouTube URL formats
        $patterns = [
            '/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/watch\?.*v=([a-zA-Z0-9_-]{11})/',
            '/youtu\.be\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/'
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    /**
     * Get YouTube thumbnail URL
     */
    public function getYoutubeThumbnailAttribute()
    {
        if (!$this->youtube_id) {
            return null;
        }

        return "https://img.youtube.com/vi/{$this->youtube_id}/maxresdefault.jpg";
    }

    /**
     * Get YouTube embed URL
     */
    public function getYoutubeEmbedUrlAttribute()
    {
        if (!$this->youtube_id) {
            return null;
        }

        return "https://www.youtube.com/embed/{$this->youtube_id}";
    }

    /**
     * Get display URL for the attachment
     */
    public function getDisplayUrlAttribute()
    {
        if ($this->is_youtube) {
            return $this->youtube_url;
        }

        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }

    /**
     * Get embed code for videos
     */
    public function getEmbedCodeAttribute()
    {
        if ($this->type !== 'video') {
            return null;
        }

        if ($this->is_youtube) {
            return '<iframe width="100%" height="315" src="' . $this->youtube_embed_url . '" frameborder="0" allowfullscreen></iframe>';
        }

        if ($this->file_path) {
            $url = asset('storage/' . $this->file_path);
            return '<video controls width="100%" height="315"><source src="' . $url . '" type="video/' . $this->file_type . '">Your browser does not support the video tag.</video>';
        }

        return null;
    }

    /**
     * Boot method to handle model events
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($attachment) {
            // If it's a YouTube video, extract the ID
            if ($attachment->type === 'video' && $attachment->youtube_url) {
                $attachment->youtube_id = self::extractYoutubeId($attachment->youtube_url);
            }
        });

        static::updating(function ($attachment) {
            // If it's a YouTube video, extract the ID
            if ($attachment->type === 'video' && $attachment->youtube_url) {
                $attachment->youtube_id = self::extractYoutubeId($attachment->youtube_url);
            }
        });
    }
}
