<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isAdmin = $request->user()?->role === 'admin';

        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'books_count' => $this->whenCounted('books'),


            $this->mergeWhen($isAdmin, [
                'name_ar' => $this->name_ar,
                'name_en' => $this->name_en,
            ]),
        ];
    }
}
