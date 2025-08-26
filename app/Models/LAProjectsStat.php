<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LAProjectsStat extends Model
{
    //
    protected $fillable = ['total_projects', 'no_of_beneficiaries', 'total_funds_disbursed', 'project_id', 'local_authority_id'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function localAuthority()
    {
        return $this->belongsTo(LocalAuthority::class);
    }
}
