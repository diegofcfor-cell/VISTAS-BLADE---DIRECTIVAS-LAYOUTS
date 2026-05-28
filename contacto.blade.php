@extends('layouts.app')

@section('titulo', 'Contacto')

@section('contenido')

<h2>Contacto</h2>

@isset($email)
    <p>Email: {{ $email }}</p>
@endisset

<form>
    <input type="text" placeholder="Nombre"><br>
    <textarea placeholder="Mensaje"></textarea><br>
    <button>Enviar</button>
</form>

@endsection
