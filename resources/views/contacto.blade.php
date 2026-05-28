@extends('layouts.app')

@section('titulo', 'Contacto')

@section('contenido')

    <h2>Contacto</h2>
    <p>Puede comunicarse con nosotros mediante el siguiente correo:</p>

    @isset($email)
        <p>Email: {{ $email }}</p>
    @endisset

    <form>
        <input type="text" placeholder="Nombre"><br><br>
        <textarea placeholder="Mensaje"></textarea><br><br>
        <button>Enviar</button>
    </form>

@endsection