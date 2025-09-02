<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    protected $table = 'carrito';
    protected $fillable = ['cliente_id','producto_id','imagen','descripcion','unidades','cantidad','precio','total'];
    public $timestamps = false;

    public function cliente() { return $this->belongsTo(Cliente::class, 'cliente_id'); }
    public function producto(){ return $this->belongsTo(Producto::class,'producto_id'); }
}
