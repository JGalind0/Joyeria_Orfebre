@extends('layouts.app')

@section('content')
    <h2>Mi Carrito</h2>
    @if(isset($carrito) && count($carrito) > 0)
        <ul>
            @foreach($carrito as $item)
                <li>{{ $item->nombre }} - Cantidad: {{ $item->cantidad }} - ${{ $item->total }}</li>
            @endforeach
        </ul>
        <button>Finalizar Compra</button>
    @else
        <p>No tienes productos en el carrito.</p>
    @endif
@endsection
