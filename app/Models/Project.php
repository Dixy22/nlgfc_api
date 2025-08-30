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
}
