<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Project extends Model
{
    use AuthorizesRequests;

    //
    protected $fillable = ['name', 'slug', 'category', 'status', 'subcategory', 'description', 'logo', 'bg_image', 'components', 'website', 'page_id'];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }
}
