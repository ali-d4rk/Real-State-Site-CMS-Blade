<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'   => $this->id,
            'sub_category' => $this->sub_category,
            'price' => $this->price,
            'title' => $this->title,
            'address' => $this->address,
            'description' => $this->description,
            'area' => $this->area,
            'payment' => $this->payment,
            'contact_status' => $this->contact_status,
            'safety' => $this->safety,
            'bedrooms' => $this->bedrooms,
            'bathrooms' => $this->bathrooms,
            'floor' => $this->floor,
            'parking' => $this->parking,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'images' => ImageResource::collection($this->whenLoaded('images')),
            'created_at' => $this->created_at?->diffForHumans(),
            'updated_at' => $this->updated_at?->toDateString(),
        ];
    }
}
