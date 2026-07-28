<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, MustVerifyEmailTrait;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'class_id',
        'photo',
        'phone',
        'bio',
        'avatar',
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
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isProfesseur(): bool
    {
        return $this->role === 'professeur';
    }

    public function isEtudiant(): bool
    {
        return $this->role === 'etudiant';
    }

    // ========== RELATIONS (Maroua) ==========
    public function videos()
    {
        return $this->hasMany(Video::class, 'professor_id');
    }

    public function homeworks()
    {
        return $this->hasMany(Homework::class, 'professor_id');
    }

    public function submissions()
    {
        return $this->hasMany(HomeworkSubmission::class, 'student_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function classes()
    {
        return $this->belongsToMany(SchoolClass::class, 'class_user');
    }

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function stream()
    {
        return $this->belongsTo(Stream::class);
    }

    // ========== RELATIONS ADMIN (Amie) ==========
    // isVerified() est déjà fourni par MustVerifyEmailTrait

    // ========== MÉTHODES UTILITAIRES ==========
    public function getLevelAndStreamAttribute()
    {
        $level = $this->level?->name ?? 'Non défini';
        $stream = $this->stream?->name ?? '';
        return $stream ? $level . ' - ' . $stream : $level;
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->photo) {
            return Storage::url($this->photo);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=4f46e5&color=fff&size=100';
    }
}
