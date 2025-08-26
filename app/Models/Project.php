<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Project extends Model
{
    use AuthorizesRequests;

    //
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

    // Relationship for project status
    public function status()
    {
        return $this->belongsTo(ProjectStatus::class, 'project_status_id');
    }

    // Relationship for funding type
    public function fundingType()
    {
        return $this->belongsTo(FundingType::class, 'funding_type_id');
    }
}
