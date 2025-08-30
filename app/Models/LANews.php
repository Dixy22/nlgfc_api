<?php

namespace App\Models;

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
}
