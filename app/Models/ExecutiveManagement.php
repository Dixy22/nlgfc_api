<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExecutiveManagement extends Model
{
    protected $fillable = [
        'name',
        'position',
        'image',
        'status',
        'sort_order',
        'bio',
    ];

    /**
     * Cast attributes to native types
     */
    protected $casts = [
        'sort_order' => 'integer',
    ];
}
