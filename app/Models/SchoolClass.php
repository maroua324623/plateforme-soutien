<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    protected $fillable = [
        'name',
        'level',
        'description'
    ];

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class);
    }

    public function homeworks(): HasMany
    {
        return $this->hasMany(Homework::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'class_user');
    }
}
