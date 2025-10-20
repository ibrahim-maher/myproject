<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Journalism extends Model
{
    use HasFactory;

    protected $table = 'journalisms';

    protected $fillable = [
        'newspaper',
        'description',
        'file_path',
        'file_type',
        'published_at',
        'is_local'
    ];

    protected $casts = [
        'published_at' => 'date',
        'is_local' => 'boolean'
    ];

    public function getTypeArabicAttribute()
    {
        return $this->is_local ? 'الصحافة المحلية' : 'الصحافة العربية';
    }

    public function scopeLocal($query)
    {
        return $query->where('is_local', true);
    }

    public function scopeArabic($query)
    {
        return $query->where('is_local', false);
    }
}
