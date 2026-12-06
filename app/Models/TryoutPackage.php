<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TryoutPackage extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'description',
        'type',
        'duration_minutes',
        'is_free',
        'price',
        'start_at',
        'end_at',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'is_free' => 'boolean',
            'price' => 'integer',
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Seluruh butir soal dalam paket tryout.
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'tryout_package_id');
    }

    /**
     * Hanya soal berstatus published yang siap dikonsumsi API peserta.
     */
    public function publishedQuestions(): HasMany
    {
        return $this->hasMany(Question::class, 'tryout_package_id')
            ->where('status', 'published');
    }

    /**
     * Riwayat sesi ujian pada paket ini.
     */
    public function examSessions(): HasMany
    {
        return $this->hasMany(ExamSession::class, 'package_id');
    }

    /**
     * Filter paket yang aktif.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Filter paket gratis.
     */
    public function scopeFree(Builder $query): Builder
    {
        return $query->where('is_free', true);
    }
}
