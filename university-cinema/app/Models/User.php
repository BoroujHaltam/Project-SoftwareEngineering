<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'Users';

    protected $primaryKey = 'User_ID';

    public $timestamps = false;

    protected $fillable = [
        'Name',
        'Email',
        'Password_Hash',
        'Role',
    ];

    protected $hidden = [
        'Password_Hash',
    ];

    protected function casts(): array
    {
        return [
            'Password_Hash' => 'hashed',
        ];
    }

    public function getAuthPassword()
    {
        return $this->Password_Hash;
    }
}


