<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Instructor extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'bio', 'photo', 'specialization'];

    public function classes(): HasMany
    {
        return $this->hasMany(YogaClass::class);
    }

    public function photoUrl(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        return str_starts_with($this->photo, 'images/')
            ? asset($this->photo)
            : Storage::disk('public')->url($this->photo);
    }
}
