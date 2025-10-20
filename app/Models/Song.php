<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    use HasFactory;

    protected $fillable = [
        'album_id',
        'title',
        'lyrics',
        'audio_file',
        'download_file',
        'duration',
        'track_number',
        'type',
        'collection_type'
    ];

    protected $casts = [
        'type' => 'integer',
        'duration' => 'integer',
        'track_number' => 'integer'
    ];

    // Relationships
    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    // Mutators
    public function setCollectionTypeAttribute($value)
    {
        $this->attributes['collection_type'] = $value;

        // Also set type integer for backward compatibility
        $typeMap = [
            'national' => 1,
            'emotional' => 2,
            'patriotic' => 3,
            'heritage' => 4,
            'kids' => 5,
        ];

        $this->attributes['type'] = $typeMap[$value] ?? 1;
    }

    // Accessors
    public function getFormattedDurationAttribute()
    {
        if (!$this->duration) return null;

        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;
        return sprintf('%d:%02d', $minutes, $seconds);
    }

    public function getTypeArabicAttribute()
    {
        $types = [
            1 => 'الأعمال الوطنية',
            2 => 'الأعمال العاطفية',
            3 => 'الأعمال القومية',
            4 => 'الأعمال التراثية',
            5 => 'أغاني أطفال',
        ];
        return $types[$this->type] ?? 'غير محدد';
    }

    public function getCollectionTypeAttribute($value)
    {
        // If collection_type is already set, return it
        if ($value) {
            return $value;
        }

        // Otherwise, convert from type integer for backward compatibility
        $types = [
            1 => 'national',
            2 => 'emotional',
            3 => 'patriotic',
            4 => 'heritage',
            5 => 'kids',
        ];

        return $types[$this->type] ?? 'national';
    }

    public function getCollectionTypeArabicAttribute()
    {
        return $this->type_arabic;
    }

    public function getAudioFileUrlAttribute()
    {
        return $this->audio_file ? asset('storage/' . $this->audio_file) : null;
    }

    public function getDownloadFileUrlAttribute()
    {
        return $this->download_file ? asset('storage/' . $this->download_file) : null;
    }

    // Scopes
    public function scopeByCollectionType($query, $type)
    {
        return $query->where('collection_type', $type);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }
}
