<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Post extends Model
{
    use AuthorizesRequests;

    //
    protected $fillable = ['title', 'content', 'slug', 'image', 'status', 'user_id', 'category_id', 'local_authority_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function localAuthority()
    {
        return $this->belongsTo(LocalAuthority::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes for easy querying
    public function scopeNlgfcPosts($query)
    {
        return $query->whereNull('local_authority_id');
    }

    public function scopeAuthorityPosts($query)
    {
        return $query->whereNotNull('local_authority_id');
    }
}
