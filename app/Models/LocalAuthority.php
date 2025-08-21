<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocalAuthority extends Model
{
    //
    protected $table = 'local_authorities';

    protected $fillable = [
        'name',
        'profile',
    ];

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function LAReports()
    {
        return $this->hasMany(LAReport::class);
    }
}
