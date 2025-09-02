<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Mostrar formulario de login
     */
    public function showLogin()
    {
        return view('login');
    }

    /**
     * Procesar login de cliente
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string'
        ]);

        $cliente = Cliente::where('email', $request->email)->first();

        // ⚠️ Por ahora tu BD guarda contraseñas en texto plano
        if ($cliente && ($cliente->contrasena === $request->password)) {
            session([
                'cliente_id'     => $cliente->id,
                'cliente_nombre' => $cliente->nombre
            ]);
            return redirect('/perfil')->with('success', 'Bienvenido ' . $cliente->nombre);
        }

        // 🔒 Recomendado a futuro con contraseñas encriptadas:
        // if ($cliente && Hash::check($request->password, $cliente->contrasena)) { ... }

        return back()->withErrors(['email' => 'Credenciales inválidas']);
    }

    /**
     * Mostrar formulario de registro
     */
    public function showRegister()
    {
        return view('registro');
    }

    /**
     * Registrar nuevo cliente
     */
    public function register(Request $request)
    {
        $request->validate([
            'nombre'    => 'required|string|max:255',
            'apellido'  => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:clientes',
            'password'  => 'required|string|min:6|confirmed',
        ]);

        // ⚠️ Guardando en texto plano (igual que tu SQL actual)
        // Recomendado: usar Hash::make($request->password)
        $cliente = Cliente::create([
            'nombre'     => $request->nombre,
            'apellido'   => $request->apellido,
            'direccion'  => $request->direccion,
            'email'      => $request->email,
            'contrasena' => $request->password,
        ]);

        session([
            'cliente_id'     => $cliente->id,
            'cliente_nombre' => $cliente->nombre
        ]);

        return redirect('/perfil')->with('success', 'Registro exitoso');
    }

    /**
     * Cerrar sesión
     */
    public function logout()
    {
        session()->flush();
        return redirect('/login')->with('success', 'Sesión cerrada correctamente');
    }
}
