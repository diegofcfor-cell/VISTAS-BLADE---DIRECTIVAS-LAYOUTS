@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')

    <h2>Lista de productos</h2>
    <p>Estos productos fueron enviados desde la ruta hacia la vista.</p>

    @forelse($productos as $producto)
        <div class="producto">
            <h3>{{ $producto['nombre'] }}</h3>
            <p>Precio: ${{ $producto['precio'] }}</p>

            @if($producto['stock'] > 0)
                <p class="con-stock">Stock disponible: {{ $producto['stock'] }}</p>
            @else
                <p class="sin-stock">Sin stock</p>
            @endif
            
            @if($producto['precio'] > 3000)
                <p style="color:blue">⭐ Producto destacado!</p>
            @endif
        </div>
    @empty
        <p>🚫 Actualmente  no hay productos disponibles</p>
         <p>¡Vuelve pronto para ver nuestras novedades!</p>
    @endforelse

@endsection