<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable =[
        'nombre',
        'descripcion',
        'precio',
        'stock'
    ];
    public function categorias()
    {
        return $this->belongsToMany(Categoria::class);
    }
    public function ofertas()
    {
        return $this->belongsToMany(Oferta::class);
    }
    public function detalleVentas()
    {
        return $this->hasMany(DetalleVenta::class);
    }
}
