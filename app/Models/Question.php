<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'tryout_package_id',
        'category',
        'sub_category',
        'question_text',
        'image_path',
        'explanation_text',
        'legal_reference',
        'youtube_video_id',
        'status',
    ];

    /**
     * Paket tryout tempat soal ini terdaftar.
     */
    public function tryoutPackage(): BelongsTo
    {
        return $this->belongsTo(TryoutPackage::class, 'tryout_package_id');
    }

    /**
     * Opsi jawaban A sampai E untuk soal ini.
     */
    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class, 'question_id')
            ->orderBy('option_label');
    }

    /**
     * Jawaban peserta pada berbagai sesi ujian untuk soal ini.
     */
    public function examAnswers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class, 'question_id');
    }

    /**
     * Laporan kesalahan soal dari peserta.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(QuestionReport::class, 'question_id');
    }

    /**
     * Filter hanya soal berstatus published.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Filter soal berdasarkan kategori SKD (TWK, TIU, TKP).
     */
    public function scopeCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', strtoupper($category));
    }

    /**
     * URL penuh gambar soal di storage publik.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/' . $this->image_path) : null;
    }
}
