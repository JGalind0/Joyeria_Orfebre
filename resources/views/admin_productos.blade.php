@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Administrar Productos</h2>
    <form method="POST" action="{{ route('admin.crear') }}">
        @csrf
        <div>
            <label>Nombre producto:</label>
            <input type="text" name="nombre" required>
        </div>
        <div>
            <label>Precio:</label>
            <input type="number" name="precio" required>
        </div>
        <button type="submit">Crear Producto</button>
    </form>
</div>
@endsection
