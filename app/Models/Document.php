<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{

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


    public function DocumentCategory()
    {
        return $this->belongsTo(DocumentCategory::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
