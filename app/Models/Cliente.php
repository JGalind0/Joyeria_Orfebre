<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $fillable = ['nombre','apellido','direccion','email','contrasena'];
    public $timestamps = false;

    public function carrito()  { return $this->hasMany(Carrito::class, 'cliente_id'); }
    public function compras()  { return $this->hasMany(Compra::class,  'cliente_id'); }
}
