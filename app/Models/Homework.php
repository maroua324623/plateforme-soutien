<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Homework extends Model
{
    protected $table = 'homeworks';

    protected $fillable = [
        'title',
        'description',
        'file_path',
        'due_date',
        'class_id',
        'professor_id',
        'level_id',
        'stream_id',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function professor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'professor_id');
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(HomeworkSubmission::class);
    }
    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function stream()
    {
        return $this->belongsTo(Stream::class);
    }
}
