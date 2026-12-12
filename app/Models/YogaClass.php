<?php

namespace App\Models;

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
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }
}