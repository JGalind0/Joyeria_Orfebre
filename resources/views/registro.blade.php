@extends('layouts.app')

@section('content')
    <h2>Registro de Usuario</h2>
    <form method="POST" action="{{ route('registro') }}">
        @csrf
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br>

        <label>Apellido:</label>
        <input type="text" name="apellido" required><br>

        <label>Dirección:</label>
        <input type="text" name="direccion" required><br>

        <label>Email:</label>
        <input type="email" name="email" required><br>

        <label>Contraseña:</label>
        <input type="password" name="password" required><br>

        <label>Confirmar Contraseña:</label>
        <input type="password" name="password_confirmation" required><br>

        <button type="submit">Registrarse</button>
    </form>
@endsection
