<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contacto extends Model
{
    protected $table = 'tabla_contactos';
    protected $fillable = ['nombre','email','mensaje','fecha_creacion'];
    public $timestamps = false;
}
