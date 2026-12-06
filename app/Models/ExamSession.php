<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamSession extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'package_id',
        'session_type',
        'subtest_category',
        'question_ids',
        'started_at',
        'expires_at',
        'finished_at',
        'score_twk',
        'score_tiu',
        'score_tkp',
        'total_score',
        'is_passed',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'question_ids' => 'array',
            'started_at' => 'datetime',
            'expires_at' => 'datetime',
            'finished_at' => 'datetime',
            'score_twk' => 'integer',
            'score_tiu' => 'integer',
            'score_tkp' => 'integer',
            'total_score' => 'integer',
            'is_passed' => 'boolean',
        ];
    }

    /**
     * Cek apakah sesi ini merupakan latihan per subtes tunggal.
     */
    public function isSubtest(): bool
    {
        return $this->session_type === 'subtest';
    }

    /**
     * Cek apakah sesi ini merupakan Latihan Kilat 10 Soal Campuran.
     */
    public function isQuickPractice(): bool
    {
        return $this->session_type === 'quick_practice';
    }

    /**
     * Cek apakah sesi menyimpan daftar ID soal dinamis di kolom question_ids.
     */
    public function usesStoredQuestionIds(): bool
    {
        return $this->isSubtest() || $this->isQuickPractice();
    }

    /**
     * Peserta yang mengerjakan sesi ujian.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Paket tryout yang dikerjakan pada sesi ini.
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(TryoutPackage::class, 'package_id');
    }

    /**
     * Daftar jawaban peserta dalam sesi ini.
     */
    public function answers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class, 'session_id');
    }
}
