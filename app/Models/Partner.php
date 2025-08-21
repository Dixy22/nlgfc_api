<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Partner extends Model
{
    use AuthorizesRequests;

    //
    protected $table = 'partners';
    protected $fillable = ['name', 'logo'];
}
