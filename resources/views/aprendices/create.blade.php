@extends('layouts.app')

@section('content')
<h1>Crear Aprendiz</h1>

<form action="{{ route('aprendices.store') }}" method="POST">
    @csrf

    <p>
        <label>Nombres:</label><br>
        <input type="text" name="nombres" required>
    </p>

    <p>
        <label>Apellidos:</label><br>
        <input type="text" name="apellidos" required>
    </p>

    <p>
        <label>Correo:</label><br>
        <input type="email" name="correo" required>
    </p>

    <p>
        <label>Teléfono:</label><br>
        <input type="text" name="telefono">
    </p>

    <p>
        <label>Ficha:</label><br>
        <input type="text" name="ficha" required>
    </p>

    <button type="submit">Guardar</button>
</form>

@endsection