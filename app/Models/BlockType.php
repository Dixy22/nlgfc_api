<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlockType extends Model
{
    protected $fillable = ['type_key','display_name','schema_json'];
    protected $casts = ['schema_json' => 'array'];
}
