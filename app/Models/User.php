<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Role Check Methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isDonor()
    {
        return $this->role === 'donor';
    }

    public function isHospital()
    {
        return $this->role === 'hospital';
    }

    // Relationships
    public function donor()
    {
        return $this->hasOne(Donor::class);
    }

    public function hospital()
    {
        return $this->hasOne(Hospital::class);
    }
}
