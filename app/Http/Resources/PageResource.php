<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'slug'   => $this->slug,
            'title'  => $this->title,
            'blocks' => BlockResource::collection(
                $this->publishedVersion?->blocks()->with('type')->get() ?? collect()
            ),
        ];
    }
}

