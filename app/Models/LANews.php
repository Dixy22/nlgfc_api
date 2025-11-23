<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LANews extends Model
{
    //

    protected $fillable = [
        'title',
        'slug',
        'content',
        'status',
        'image',
        'local_authority_id',
        'user_id',
    ];

    public function local_authority()
    {
        return $this->belongsTo(LocalAuthority::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope method for retrieving news from a specific authority
    // This authority is for the user retrieving the data
    public function scopeByAuthority(Builder $query)
    {
        $user = Auth::user();
        
        if (!$user) {
            return $query;
        }

        $authorityId = $user->local_authority_id;

        // If user has an authority ID, filter by it
        if ($authorityId) {
            return $query->where('local_authority_id', $authorityId);
        }

        // If user is from NLGFC (no authority ID), return all news
        return $query;
    }
}
