<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProcurementNotice extends Model
{
    //
    use AuthorizesRequests;
    protected $fillable = ['title', 'slug', 'description', 'type', 'reference', 'closing_date', 'status', 'user_id'];
}
