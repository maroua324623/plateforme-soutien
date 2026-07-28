<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Stream extends Model
{
    protected $fillable = ['name', 'code'];

    public function levels(): BelongsToMany
    {
        return $this->belongsToMany(Level::class);
    }
}
