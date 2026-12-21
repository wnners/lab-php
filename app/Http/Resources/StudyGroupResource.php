<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudyGroupResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'description' => $this->description,
            'course' => (int) $this->course,
            'students_count' => (int) $this->students_count,
            'start_year' => (int) $this->start_year,
            'is_budget' => $this->is_budget ? 'yes' : 'no',
            'specialty' => [
                'id' => $this->specialty_id,
                'code' => $this->whenLoaded('specialty', fn () => $this->specialty->code),
                'name' => $this->whenLoaded('specialty', fn () => $this->specialty->name),
            ],
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
