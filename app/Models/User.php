<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'class_id',
        'photo',
        'phone',
        'bio',
        'avatar',  // ← AJOUTER CETTE LIGNE
        'level_id',
        'stream_id',
        'school_year',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ========== VÉRIFICATION DES RÔLES ==========
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isProfesseur()
    {
        return $this->role === 'professeur';
    }

    public function isEtudiant()
    {
        return $this->role === 'etudiant';
    }

    // ========== RELATIONS ==========
    public function videos()
    {
        return $this->hasMany(\App\Models\Video::class, 'professor_id');
    }

    public function homeworks()
    {
        return $this->hasMany(\App\Models\Homework::class, 'professor_id');
    }

    public function submissions()
    {
        return $this->hasMany(\App\Models\HomeworkSubmission::class, 'student_id');
    }

    public function comments()
    {
        return $this->hasMany(\App\Models\Comment::class);
    }

    public function notifications()
    {
        return $this->hasMany(\App\Models\Notification::class);
    }
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function classes()
    {
        return $this->belongsToMany(\App\Models\SchoolClass::class, 'class_user');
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
