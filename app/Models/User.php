<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'google_id',
        'password',
        'role',
        'formasi_target',
        'xp_points',
        'current_streak',
        'last_activity_date',
        'league_tier',
        'is_premium',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'xp_points' => 'integer',
            'current_streak' => 'integer',
            'last_activity_date' => 'date',
            'is_premium' => 'boolean',
        ];
    }

    /**
     * Sesi ujian CAT milik pengguna.
     */
    public function examSessions(): HasMany
    {
        return $this->hasMany(ExamSession::class, 'user_id');
    }

    /**
     * Laporan soal keliru yang dikirim pengguna.
     */
    public function questionReports(): HasMany
    {
        return $this->hasMany(QuestionReport::class, 'user_id');
    }

    /**
     * Cek apakah pengguna memiliki peran admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
