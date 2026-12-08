<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    /** Pipeline order. "rejected" is a terminal side-exit. */
    public const STAGES = [
        'applied' => 'Masuk',
        'screening' => 'Screening',
        'interview' => 'Interview',
        'offer' => 'Penawaran',
        'hired' => 'Diterima',
        'rejected' => 'Tidak lanjut',
    ];

    public const TONES = ['applied' => 'neutral', 'screening' => 'brand', 'interview' => 'warn', 'offer' => 'brand', 'hired' => 'ok', 'rejected' => 'danger'];

    /** What the candidate sees for each stage. */
    public const CANDIDATE_COPY = [
        'applied' => 'Lamaran diterima dan menunggu ditinjau tim rekrutmen.',
        'screening' => 'CV dan surat lamaran sedang ditinjau.',
        'interview' => 'Kamu diundang interview. Cek jadwal di bawah.',
        'offer' => 'Selamat! Penawaran kerja sedang disiapkan.',
        'hired' => 'Kamu resmi bergabung. Tim HR akan menghubungi untuk onboarding.',
        'rejected' => 'Terima kasih sudah melamar. Kali ini kami melanjutkan dengan kandidat lain.',
    ];

    protected $fillable = ['vacancy_id', 'user_id', 'phone', 'portfolio_url', 'experience_years', 'expected_salary', 'cover_letter', 'stage', 'rating', 'interview_at', 'created_at'];

    protected function casts(): array
    {
        return ['interview_at' => 'datetime'];
    }

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(ApplicationEvent::class)->latest()->latest('id');
    }

    public function stageLabel(): string
    {
        return self::STAGES[$this->stage] ?? $this->stage;
    }

    public function tone(): string
    {
        return self::TONES[$this->stage] ?? 'neutral';
    }

    /** Index of the stage in the forward pipeline (rejected = -1). */
    public function step(): int
    {
        $i = array_search($this->stage, array_keys(self::STAGES), true);

        return $this->stage === 'rejected' ? -1 : (int) $i;
    }
}
