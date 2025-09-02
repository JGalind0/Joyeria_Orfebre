@extends('layouts.app')

@section('content')
    <h2>Mi Perfil</h2>
    @if(session('cliente_id'))
        <p>Bienvenido, {{ session('cliente_nombre') }}</p>
        <a href="{{ url('/historial') }}">Ver Historial de Compras</a>
    @else
        <p>No has iniciado sesión.</p>
    @endif
@endsection
