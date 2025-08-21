<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LAReport extends Model
{
    //
    protected $fillable = [
        'local_authority_id',
        'title',
        'type',
        'file',
        'period',
        'description',
    ];

    public function localAuthority()
    {
        return $this->belongsTo(LocalAuthority::class);
    }
}
