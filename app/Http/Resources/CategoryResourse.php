<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResourse extends JsonResource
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
            'name' => $this->name,
            'image' => $this->image,
        ];    
        }

    // public function with($request)
    // {
    //     return [
    //         'status' => 'success',
    //         'message' => 'Category retrieved successfully',
    //         'data' => $this->resource,
    //     ];
    // }
}
