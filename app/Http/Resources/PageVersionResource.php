<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PageVersionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'pageId'  => $this->page_id,
            'label'   => $this->label,
            'status'  => $this->status,
            'title'   => $this->page->title,
            'slug'    => $this->page->slug,
            'blocks'  => BlockResource::collection($this->blocks()->with('type')->get()),
        ];
    }
}
