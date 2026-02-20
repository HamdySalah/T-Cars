<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CarResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'brand' => $this->brand,
            'model' => $this->model,
            'year' => $this->year,
            'price' => $this->price,
            'status' => $this->status,
            'description' => $this->description,
            'city' => [
                'id' => $this->whenLoaded('city', fn() => $this->city->id),
                'name' => $this->whenLoaded('city', fn() => $this->city->name),
            ],
            'user' => [
                'id' => $this->whenLoaded('user', fn() => $this->user->id),
                'name' => $this->whenLoaded('user', fn() => $this->user->name),
                'phone' => $this->whenLoaded('user', fn() => $this->user->phone),
            ],
            'images' => $this->whenLoaded('images', function () {
                return $this->images->map(fn($img) => [
                    'id' => $img->id,
                    'url' => asset('storage/' . $img->image_path),
                ]);
            }),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}