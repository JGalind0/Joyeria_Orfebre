<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    // Mostrar carrito
    public function index()
    {
        return view('carrito');
    }

    // Agregar al carrito
    public function add(Request $request)
    {
        // Aquí va tu lógica de agregar productos
        return back()->with('success', 'Producto agregado al carrito');
    }
}
