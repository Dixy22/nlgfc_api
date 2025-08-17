<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    protected $fillable = ['page_version_id','block_type_id','sort_index','props_json','key'];
    protected $casts = ['props_json' => 'array'];

    public function version() { return $this->belongsTo(PageVersion::class, 'page_version_id'); }
    public function type() { return $this->belongsTo(BlockType::class, 'block_type_id'); }
}
