<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{

    public function produks()
{
    return $this->hasMany(Produk::class);
}

public function profile()
{
    return $this->hasOne(Profile::class);
}

    use Notifiable;

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password'];
}

