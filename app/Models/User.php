<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; //

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relacions
    public function llistesPropia()
    {
        return $this->hasMany(LlistaCompra::class, 'propietari_id');
    }

    public function llistesCompartides()
    {
        return $this->belongsToMany(
            LlistaCompra::class,
            'llista_compra_usuaris',
            'usuari_id',
            'llista_compra_id'
        )->withTimestamps();
    }

    public function metodesLogin()
    {
        return $this->hasMany(LoginUsuari::class, 'user_id');
    }
}
