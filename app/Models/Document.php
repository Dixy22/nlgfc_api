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

    public function scopeByAuthority($query)
    {
        $authorityId = auth()->user()?->local_authority_id;

        // If user has an authority ID, filter by users from that authority
        if ($authorityId) {
            return $query->whereHas('user', function ($q) use ($authorityId) {
                $q->where('local_authority_id', $authorityId);
            });
        }

        // If user is from NLGFC (no authority ID), return all documents
        return $query;
    }
}
