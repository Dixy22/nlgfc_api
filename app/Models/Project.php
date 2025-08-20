<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    //
    protected $fillable = ['name', 'slug', 'category', 'status', 'subcategory', 'description', 'logo', 'bg_image', 'components', 'website', 'page_id'];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }
}
