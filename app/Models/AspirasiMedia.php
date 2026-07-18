<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AspirasiMedia extends Model
{
    protected $table = 'aspirasi_media';
    protected $fillable = ['aspirasi_id', 'file_path', 'file_type'];

    public function aspirasi(): BelongsTo
    {
        return $this->belongsTo(Aspirasi::class);
    }
}
