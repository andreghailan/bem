<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AspirasiReply extends Model
{
    protected $fillable = [
        'aspirasi_id', 'user_id', 'guest_name', 'body',
        'is_official', 'parent_id', 'likes_count',
    ];

    protected $casts = ['is_official' => 'boolean'];

    public function aspirasi(): BelongsTo
    {
        return $this->belongsTo(Aspirasi::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(AspirasiReply::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(AspirasiReply::class, 'parent_id')->orderBy('created_at');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(AspirasiReplyLike::class, 'reply_id');
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->user) {
            return $this->user->name;
        }
        return $this->guest_name ?? 'Anonim';
    }
}
