<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class ProcurementNotice extends Model
{
    //
    protected $fillable = ['title', 'slug', 'description', 'type', 'reference', 'closing_date', 'status', 'user_id'];
}
