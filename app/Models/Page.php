<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Redberry\PageBuilderPlugin\Traits\HasPageBuilder;
use Redberry\PageBuilderPlugin\Models\PageBuilderBlock;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Page extends Model
{
    use HasPageBuilder, AuthorizesRequests;

    protected $fillable = ['title', 'slug']; // whatever you need

    protected $casts = [
        'blocks' => 'array', //  $page->blocks returns an array
    ];

    public function blocks(): MorphMany
    {
        return $this->morphMany(PageBuilderBlock::class, 'page_builder_blockable');
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
