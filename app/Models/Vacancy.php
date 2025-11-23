<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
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

        // If user is from NLGFC (no authority ID), return all vacancies
        return $query;
    }
}
