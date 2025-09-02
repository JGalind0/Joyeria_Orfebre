<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Mostrar productos
    public function productos()
    {
        return view('admin_productos');
    }

    // Crear administrador
    public function crear(Request $request)
    {
        // Lógica para crear un admin
        return back()->with('success', 'Administrador creado correctamente');
    }
}
