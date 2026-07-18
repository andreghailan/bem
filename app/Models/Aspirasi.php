<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aspirasi extends Model
{
    protected $table = 'aspirasi';
    protected $fillable = [
        'user_id', 'title', 'body', 'is_anonymous', 'guest_name',
        'status', 'likes_count', 'views_count',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tags(): HasMany
    {
        return $this->hasMany(AspirasiTag::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(AspirasiMedia::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(AspirasiReply::class)->whereNull('parent_id')->orderBy('created_at');
    }

    public function allReplies(): HasMany
    {
        return $this->hasMany(AspirasiReply::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(AspirasiLike::class);
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->is_anonymous) {
            return 'Anonim';
        }
        if ($this->user) {
            return $this->user->name;
        }
        return $this->guest_name ?? 'Anonim';
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu',
            'in_progress' => 'Ditindaklanjuti',
            'resolved' => 'Selesai',
            'irrelevant' => 'Tidak Relevan',
            default => 'Menunggu',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-700',
            'in_progress' => 'bg-blue-100 text-blue-700',
            'resolved' => 'bg-green-100 text-green-700',
            'irrelevant' => 'bg-red-100 text-red-700',
            default => 'bg-gray-100 text-gray-700',
        };
    }
}
