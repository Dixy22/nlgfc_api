<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageVersion extends Model
{
    public $timestamps = false; // only created_at
    protected $fillable = ['page_id','label','status','is_current_published','created_by','created_at'];
    protected $casts = ['is_current_published' => 'boolean', 'created_at' => 'datetime'];

    public function page() { return $this->belongsTo(Page::class); }
    public function blocks() { return $this->hasMany(Block::class)->orderBy('sort_index'); }
}
