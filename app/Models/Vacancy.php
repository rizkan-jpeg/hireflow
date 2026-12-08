<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Vacancy extends Model
{
    public const DEPARTMENTS = ['Engineering', 'Design', 'Product', 'Marketing', 'Operations', 'Finance'];
    public const TYPES = ['full_time' => 'Penuh waktu', 'contract' => 'Kontrak', 'internship' => 'Magang'];
    public const MODES = ['onsite' => 'Di kantor', 'hybrid' => 'Hybrid', 'remote' => 'Remote'];
    public const STATUSES = ['draft' => 'Draf', 'open' => 'Dibuka', 'closed' => 'Ditutup'];

    protected $fillable = ['title', 'department', 'location', 'type', 'work_mode', 'salary_min', 'salary_max', 'summary', 'responsibilities', 'requirements', 'status', 'closes_at'];

    protected function casts(): array
    {
        return ['closes_at' => 'date'];
    }

    protected static function booted(): void
    {
        static::saving(function (Vacancy $v) {
            if (! $v->slug || $v->isDirty('title')) {
                $base = Str::slug($v->title);
                $slug = $base;
                for ($i = 2; static::where('slug', $slug)->where('id', '!=', $v->id ?? 0)->exists(); $i++) {
                    $slug = "$base-$i";
                }
                $v->slug = $slug;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function scopePublished($q)
    {
        return $q->where('status', 'open')->where(fn ($q) => $q->whereNull('closes_at')->orWhereDate('closes_at', '>=', today()));
    }

    public function isAcceptingApplications(): bool
    {
        return $this->status === 'open' && (! $this->closes_at || $this->closes_at->gte(today()));
    }

    public function salaryLabel(): ?string
    {
        if (! $this->salary_min) {
            return null;
        }
        $fmt = fn ($n) => rtrim(rtrim(number_format($n / 1_000_000, 1, ',', '.'), '0'), ',');

        return 'Rp '.$fmt($this->salary_min).($this->salary_max ? '–'.$fmt($this->salary_max) : '').' jt / bln';
    }

    /** Text field with one item per line → array. */
    public function lines(string $field): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->{$field}))));
    }
}
