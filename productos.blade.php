@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')

<h2>Productos</h2>

@forelse($productos as $producto)
    <div>
        <h3>{{ $producto['nombre'] }}</h3>
        <p>Precio: {{ $producto['precio'] }}</p>

        @if($producto['stock'] > 0)
            <p>Stock: {{ $producto['stock'] }}</p>
        @else
            <p>Sin stock</p>
        @endif
    </div>

@empty
    <p>No hay productos</p>
@endforelse

@endsection
