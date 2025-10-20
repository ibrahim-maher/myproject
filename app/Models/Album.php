<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
        'type',
        'artist',           // Add this
        'release_year',
        'is_active',
        'is_featured',      // Add this
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'release_year' => 'integer',
        'type' => 'integer'
    ];

    // Relationships
    public function songs()
    {
        return $this->hasMany(Song::class);
    }

    // Convert string type to integer for database
    public function setTypeAttribute($value)
    {
        if (is_string($value)) {
            $typeMap = [
                1 => 'national',
                2 => 'emotional',
                3 => 'patriotic',
                4 => 'heritage',
                5 => 'kids',
            ];

            $this->attributes['type'] = $typeMap[$value] ?? 1;
        } else {
            $this->attributes['type'] = $value;
        }
    }

    // Accessors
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

    public function getTypeStringAttribute()
    {
        $types = [
            1 => 'national',
            2 => 'emotional',
            3 => 'patriotic',
            4 => 'heritage',
            5 => 'kids',
        ];

        return $types[$this->type] ?? 'national';
    }

    public function getCoverImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByType($query, $type)
    {
        if (is_string($type)) {
            $typeMap = [
                1 => 'national',
                2 => 'emotional',
                3 => 'patriotic',
                4 => 'heritage',
                5 => 'kids',
            ];

            $type = $typeMap[$type] ?? 1;
        }

        return $query->where('type', $type);
    }
}
