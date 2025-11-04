<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TagResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name_uk' => $this->getTranslation('name', 'uk'),
            'name_en' => $this->getTranslation('name', 'en'),
            'slug' => $this->slug,
            'usage_count' => $this->whenLoaded('movies', $this->movies->count()) + $this->whenLoaded('persons', $this->persons->count()),
        ];
    }
}
