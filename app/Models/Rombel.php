<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rombel extends Model
{
    protected $fillable = ['nama_rombel'];

    public function murids(): HasMany
    {
        return $this->hasMany(Murid::class);
    }
}