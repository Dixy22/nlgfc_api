<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LAProjectsStat extends Model
{
    //
    protected $fillable = ['total_projects', 'no_of_beneficiaries', 'total_funds_disbursed', 'project_id', 'local_authority_id', 'user_id'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function localAuthority()
    {
        return $this->belongsTo(LocalAuthority::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope method for retrieving project stats from a specific authority
    // This authority is for the user retrieving the data
    public function scopeByAuthority(Builder $query)
    {
        $authorityId = Auth::id() ? Auth::user()?->local_authority_id : null;

        // If user has an authority ID, filter by it
        if ($authorityId) {
            return $query->where('local_authority_id', $authorityId);
        }

        // If user is from NLGFC (no authority ID), return all project stats
        return $query;
    }
}
