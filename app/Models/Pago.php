<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $table = 'pagos';
    protected $fillable = ['numero_tarjeta','nombre_titular','fecha_vencimiento','codigo_seguridad','fecha_registro'];
    public $timestamps = false;
}
