<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScheduleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'starts_at' => $this->starts_at->toIso8601String(),
            'capacity' => $this->capacity,
            'seats_left' => $this->when(
                isset($this->taken_count),
                fn () => max(0, $this->capacity - $this->taken_count)
            ),
            'class' => new YogaClassResource($this->whenLoaded('yogaClass')),
        ];
    }
}
