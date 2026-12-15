<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class YogaClass extends Model
{
    use HasFactory;

    protected $table = 'classes';

    public const LEVELS = ['beginner', 'intermediate', 'advanced'];

    protected $fillable = ['instructor_id', 'title', 'description', 'level', 'duration', 'price', 'image'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'class_id');
    }

    public const LEVEL_LABELS = [
        'beginner' => 'Algaja',
        'intermediate' => 'Kesktase',
        'advanced' => 'Edasijõudnu',
    ];

    public function levelLabel(): string
    {
        return __(self::LEVEL_LABELS[$this->level] ?? $this->level);
    }

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        // картинки из public/images (демо-данные) и загрузки администратора (storage)
        return str_starts_with($this->image, 'images/')
            ? asset($this->image)
            : Storage::disk('public')->url($this->image);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['q'] ?? null, fn ($q, $s) => $q->where(
                fn ($w) => $w->where('title', 'like', "%{$s}%")->orWhere('description', 'like', "%{$s}%")
            ))
            ->when($filters['level'] ?? null, fn ($q, $v) => $q->where('level', $v))
            ->when($filters['instructor_id'] ?? null, fn ($q, $v) => $q->where('instructor_id', $v))
            ->when(isset($filters['max_price']), fn ($q) => $q->where('price', '<=', $filters['max_price']));
    }
}
