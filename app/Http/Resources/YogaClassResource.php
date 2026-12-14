<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class YogaClassResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'level' => $this->level,
            'level_label' => $this->levelLabel(),
            'duration' => $this->duration,
            'price' => (float) $this->price,
            'image_url' => $this->imageUrl(),
            'instructor' => new InstructorResource($this->whenLoaded('instructor')),
            'schedules' => ScheduleResource::collection($this->whenLoaded('schedules')),
        ];
    }
}
