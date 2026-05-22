<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'gender',
        'email',
        'password',
        'office_id',
        'role_id', // ✅ add this if you store role_id in users table
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Each user belongs to one role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
