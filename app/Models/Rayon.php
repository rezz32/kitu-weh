<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rayon extends Model
{
    protected $fillable = ['nama_rayon'];

    public function murids(): HasMany
    {
        return $this->hasMany(Murid::class);
    }
}
