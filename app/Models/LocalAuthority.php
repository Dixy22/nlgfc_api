<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class LocalAuthority extends Model
{
    //
    use AuthorizesRequests;
    protected $table = 'local_authorities';

    protected $fillable = [
        'name',
        'profile',
        'slug'
    ];

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function LAReports()
    {
        return $this->hasMany(LAReport::class);
    }

    public function LANews()
    {
        return $this->hasMany(LANews::class);
    }

    public function LAProjectsStats()
    {
        return $this->hasMany(LAProjectsStat::class);
    }
}
