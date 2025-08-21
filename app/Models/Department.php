<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Department extends Model
{
    use AuthorizesRequests;

    //
    protected $fillable = [
        'name',
        'description',
    ];

    public function divisions()
    {
        return $this->hasMany(Division::class);
    }
}
