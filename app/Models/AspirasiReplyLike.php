<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AspirasiReplyLike extends Model
{
    protected $fillable = ['reply_id', 'user_id', 'guest_token'];

    public function reply(): BelongsTo
    {
        return $this->belongsTo(AspirasiReply::class, 'reply_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
