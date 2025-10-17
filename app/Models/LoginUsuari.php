<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginUsuari extends Model
{
    protected $table = 'login_usuaris';

    protected $fillable = [
        'user_id',
        'metode_login',
        'provider_id'
    ];

    public function usuari()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
