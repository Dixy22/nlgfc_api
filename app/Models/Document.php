<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Document extends Model
{
    use AuthorizesRequests;

    //
    protected $table = 'documents';

    protected $fillable = [
        'name',
        'files',
        'user_id',
        'description',
        'document_category_id',
    ];

    protected $casts = ['files' => 'array'];





    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
