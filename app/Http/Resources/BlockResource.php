<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BlockResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'    => $this->id,                                 // ← add this
            'type'  => $this->whenLoaded('type', fn() => $this->type->type_key),
            'props' => $this->props_json ?? (object)[],
            'key'   => $this->key,
            'sort'  => $this->sort_index,
        ];
    }
}
