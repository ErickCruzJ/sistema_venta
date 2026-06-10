<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Oferta extends Model
{
    protected $fillable =[
        'nombre',
        'descripcion',
        'tipo',
        'descuento',
        'cantidad_compra',
        'cantidad_paga',
        'fecha_inicio',
        'fecha_fin',
        'activa'
    ];
    public function productos()
    {
        return $this->belongsToMany(Producto::class);
    }
}
