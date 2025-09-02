@extends('layouts.app')

@section('content')
    <h2>Nuestros Productos</h2>
    <div class="productos">
        {{-- Aquí puedes recorrer productos desde BD --}}
        @foreach($productos ?? [] as $producto)
            <div class="producto">
                <img src="{{ asset('images/' . $producto->imagen) }}" alt="{{ $producto->nombre }}">
                <h3>{{ $producto->nombre }}</h3>
                <p>{{ $producto->descripcion }}</p>
                <span>${{ $producto->precio }}</span>
            </div>
        @endforeach
    </div>
@endsection
