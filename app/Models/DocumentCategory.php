<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DocumentCategory extends Model
{
    //
    use AuthorizesRequests;

    protected $fillable = ['name', 'parent_id', 'order'];

    public function parent()
    {
        return $this->belongsTo(DocumentCategory::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(DocumentCategory::class, 'parent_id')->orderBy('order');
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    // Helper method to get only main categories (no parent)
    public function scopeMainCategories($query)
    {
        return $query->whereNull('parent_id');
    }
}
