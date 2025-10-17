<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producte extends Model
{
    protected $table = 'productes';

    protected $fillable = [
        'nom',
        'icona',
        'completat',
        'etiquetes',
        'categoria_id',
        'llista_compra_id'
    ];

    protected $casts = [
        'completat' => 'boolean',
        'etiquetes' => 'array'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function llistaCompra()
    {
        return $this->belongsTo(LlistaCompra::class, 'llista_compra_id');
    }
}
