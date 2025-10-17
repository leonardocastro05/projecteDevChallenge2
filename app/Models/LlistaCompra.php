<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LlistaCompra extends Model
{
    protected $table = 'llista_compra';

    protected $fillable = ['nom', 'propietari_id'];

    public function propietari()
    {
        return $this->belongsTo(User::class, 'propietari_id');
    }

    public function usuarisCompartits()
    {
        return $this->belongsToMany(
            User::class,
            'llista_compra_usuaris',
            'llista_compra_id',
            'usuari_id'
        )->withTimestamps();
    }

    public function categories()
    {
        return $this->hasMany(Categoria::class, 'llista_compra_id');
    }

    public function productes()
    {
        return $this->hasMany(Producte::class, 'llista_compra_id');
    }

    public function teAcces(User $usuari)
    {
        return $this->propietari_id === $usuari->id ||
            $this->usuarisCompartits->contains($usuari->id);
    }
}
