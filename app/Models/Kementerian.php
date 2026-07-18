<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kementerian extends Model
{
    protected $table = 'kementerian';
    protected $fillable = ['name', 'slug', 'logo', 'description'];

    public function departemen(): HasMany
    {
        return $this->hasMany(Departemen::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
