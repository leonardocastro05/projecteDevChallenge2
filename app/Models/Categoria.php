<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categories';

    protected $fillable = ['nom', 'llista_compra_id'];

    public function llistaCompra()
    {
        return $this->belongsTo(LlistaCompra::class, 'llista_compra_id');
    }

    public function productes()
    {
        return $this->hasMany(Producte::class, 'categoria_id');
    }
}
