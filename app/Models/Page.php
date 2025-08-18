<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Redberry\PageBuilderPlugin\Traits\HasPageBuilder;

class Page extends Model
{
    use HasPageBuilder;

    protected $fillable = ['title', 'slug']; // whatever you need
}
