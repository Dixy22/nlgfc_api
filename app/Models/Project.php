<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'components',
        'logo',
        'bg_image',
        'website',
        'project_status_id',
        'funding_type_id',
        'page_id'
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function status()
    {
        return $this->belongsTo(ProjectStatus::class, 'project_status_id');
    }

    public function fundingType()
    {
        return $this->belongsTo(FundingType::class, 'funding_type_id');
    }

    public function laProjectsStats()
    {
        return $this->hasMany(LAProjectsStat::class);
    }

    public function scopeByAuthority($query)
    {
        $authorityId = auth()->user()?->local_authority_id;

        // If user has an authority ID, filter projects that have stats for that authority
        if ($authorityId) {
            return $query->whereHas('laProjectsStats', function ($q) use ($authorityId) {
                $q->where('local_authority_id', $authorityId);
            });
        }

        // If user is from NLGFC (no authority ID), return all projects
        return $query;
    }
}
