<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['slug','title','meta_description'];

    public function versions() { return $this->hasMany(PageVersion::class); }
    public function publishedVersion() {
        return $this->hasOne(PageVersion::class)->where('is_current_published', true);
    }
}
