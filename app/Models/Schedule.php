<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = ['class_id', 'starts_at', 'capacity'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime'];
    }

    public function yogaClass(): BelongsTo
    {
        return $this->belongsTo(YogaClass::class, 'class_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function seatsTaken(): int
    {
        return $this->bookings()->where('status', Booking::CONFIRMED)->count();
    }

    public function seatsLeft(): int
    {
        return max(0, $this->capacity - $this->seatsTaken());
    }
}
