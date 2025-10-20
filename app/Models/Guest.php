<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Guest extends Model
{
    use HasFactory;

    protected $table = 'guest';
    public $timestamps = false; // No timestamps in the existing table

    protected $fillable = [
        'name',
        'email',
        'comment',
        'datetime',
        'country',
        'view',
        'published'
    ];

    protected $casts = [
        'view' => 'integer',
        'published' => 'boolean'
    ];

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('view', 0);
    }

    public function scopeRead($query)
    {
        return $query->where('view', 1);
    }

    public function scopePublished($query)
    {
        return $query->where('published', 1);
    }

    public function scopeUnpublished($query)
    {
        return $query->where('published', 0);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('id', 'desc');
    }

    public function scopeByCountry($query, $country)
    {
        return $query->where('country', $country);
    }

    // Methods
    public function markAsRead()
    {
        $this->update(['view' => 1]);
    }

    public function markAsUnread()
    {
        $this->update(['view' => 0]);
    }

    public function publish()
    {
        $this->update(['published' => 1]);
    }

    public function unpublish()
    {
        $this->update(['published' => 0]);
    }

    // Accessors
    public function getIsReadAttribute()
    {
        return $this->view == 1;
    }

    public function getIsUnreadAttribute()
    {
        return $this->view == 0;
    }

    public function getIsPublishedAttribute()
    {
        return $this->published == 1;
    }

    // Helper methods for backward compatibility with Visitor model
    public function getMessageAttribute()
    {
        return $this->comment;
    }

    public function getCreatedAtAttribute()
    {
        return $this->datetime ? Carbon::parse($this->datetime) : null;
    }

    public function getUpdatedAtAttribute()
    {
        return $this->created_at;
    }

    public function getStatusTextAttribute()
    {
        return $this->is_read ? 'مقروء' : 'غير مقروء';
    }

    public function getPublishStatusTextAttribute()
    {
        return $this->is_published ? 'منشور' : 'غير منشور';
    }

    public function getStatusBadgeAttribute()
    {
        return $this->is_read ? 'success' : 'warning';
    }

    public function getPublishBadgeAttribute()
    {
        return $this->is_published ? 'success' : 'secondary';
    }

    // Helper method to get shortened message
    public function getShortMessageAttribute()
    {
        return str_limit($this->comment, 100);
    }

    // Helper method to get message word count
    public function getWordCountAttribute()
    {
        return str_word_count($this->comment);
    }

    // Helper method to get character count
    public function getCharacterCountAttribute()
    {
        return strlen($this->comment);
    }
}
