<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isAdmin = $request->user()?->role === 'admin';

        return [
            'id'                 => $this->id,
            'name'               => $this->name,
            'author'             => $this->author,
            'description'        => $this->description,
            'price'              => (float) $this->price,
            'available_quantity' => $this->available_quantity,
            'image_url'          => $this->image_url,
            'category'           => new CategoryResource($this->whenLoaded('category')),


            $this->mergeWhen($isAdmin, [
                'freeQuantity'     => $this->freeQuantity,
                'reservedQuantity' => $this->reservedQuantity ?? 0,
                'name_ar'          => $this->name_ar,
                'name_en'          => $this->name_en,
                'author_ar'        => $this->author_ar,
                'author_en'        => $this->author_en,
                'description_ar'   => $this->description_ar,
                'description_en'   => $this->description_en,
            ]),
        ];
    }
}
