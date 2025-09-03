<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, AuthorizesRequests;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
        'is_nlgfc',
        'local_authority_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function localAuthority()
    {
        return $this->belongsTo(LocalAuthority::class);
    }

    // app/Models/User.php
    protected static function booted()
    {
        static::saving(function (User $user) {
            if ($user->is_nlgfc) {
                $user->local_authority_id = null;
            }
        });
    }

    public function scopeNlgfc($query)
    {
        return $query->where('is_nlgfc', true);
    }

    public function scopeLocalAuthorities($query)
    {
        return $query->where('is_nlgfc', false);
    }

    public function vacancies()
    {
        return $this->hasMany(Vacancy::class);
    }

    public function LANews()
    {
        return $this->hasMany(LANews::class);
    }

    public function reports()
    {
        return $this->hasMany(LAReport::class);
    }

    public function projectsStats()
    {
        return $this->hasMany(LAProjectsStat::class);
    }
}
