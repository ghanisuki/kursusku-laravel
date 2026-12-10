<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    public const LEVELS = ['Pemula', 'Menengah', 'Lanjut'];

    protected $fillable = [
        'code', 'name', 'description', 'fee', 'quota', 'start_date', 'status',
        'cover_path', 'icon_path', 'instructor', 'duration', 'level', 'learning_points',
    ];

    protected function casts(): array
    {
        return ['start_date' => 'date'];
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(Participant::class, 'enrollments')
            ->withPivot('status')
            ->withTimestamps();
    }

    /** URL cover, atau null jika belum ada (tampilkan cover default). */
    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => $this->cover_path ? asset($this->cover_path) : null);
    }

    /** URL icon, atau null jika belum ada (tampilkan icon inisial). */
    protected function iconUrl(): Attribute
    {
        return Attribute::get(fn () => $this->icon_path ? asset($this->icon_path) : null);
    }

    /** Inisial nama course (maksimal 2 huruf) untuk icon dan cover default. */
    protected function initials(): Attribute
    {
        return Attribute::get(function () {
            $letters = collect(preg_split('/\s+/', trim((string) $this->name)) ?: [])
                ->filter()
                ->take(2)
                ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                ->implode('');

            return $letters !== '' ? $letters : '?';
        });
    }

    /** Poin materi: satu baris teks = satu poin. */
    protected function learningList(): Attribute
    {
        return Attribute::get(fn () => collect(preg_split('/\r\n|\r|\n/', (string) $this->learning_points))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all());
    }
}
