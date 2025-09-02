@extends('layouts.app')

@section('content')
    <h2>Contáctanos</h2>
    <form method="POST" action="{{ route('contacto.enviar') }}">
        @csrf
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br>

        <label>Email:</label>
        <input type="email" name="email" required><br>

        <label>Mensaje:</label>
        <textarea name="mensaje" required></textarea><br>

        <button type="submit">Enviar</button>
    </form>
@endsection
