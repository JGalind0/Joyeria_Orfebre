<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Procesar compra
    public function procesarCompra(Request $request)
    {
        // Lógica de compra
        return redirect('/perfil')->with('success', 'Compra procesada con éxito');
    }

    // Procesar pago
    public function procesarPago(Request $request)
    {
        // Lógica de pago
        return redirect('/perfil')->with('success', 'Pago realizado con éxito');
    }
}
