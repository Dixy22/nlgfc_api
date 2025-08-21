<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Vacancy extends Model
{
    use AuthorizesRequests;

    //
    protected $table = 'vacancies';
    protected $fillable = [
        'title',
        'slug',
        'description',
        'department_id',
        'user_id',
        'location',
        'expiry_date',
        'status',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
