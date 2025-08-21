<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ExecutiveManagement extends Model
{
    use AuthorizesRequests;

    //
    protected $fillable = [
        'name',
        'position',
        'image',
        'status',
        'sort_order',
        'bio',
    ];
}
