<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    //
    protected $fillable = ['name', 'category', 'subcategory', 'description', 'logo', 'bg_image', 'components', 'page_id'];

    // public function page()
    // {
    //     return $this->belongsTo(Page::class);
    // }
}
