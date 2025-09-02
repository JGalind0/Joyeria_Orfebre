<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $table = 'compras';
    protected $fillable = ['cliente_id','producto_id','imagen','nombre','descripcion','cantidad','total','fecha'];
    public $timestamps = false;

    public function cliente() { return $this->belongsTo(Cliente::class, 'cliente_id'); }
    public function producto(){ return $this->belongsTo(Producto::class,'producto_id'); }
}
