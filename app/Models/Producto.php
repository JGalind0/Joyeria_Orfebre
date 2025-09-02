<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $fillable = ['nombre','descripcion','precio','imagen','cantidad','activo','categoria'];
    public $timestamps = false;

    public function carrito() { return $this->hasMany(Carrito::class, 'producto_id'); }
    public function compras() { return $this->hasMany(Compra::class,  'producto_id'); }
}
