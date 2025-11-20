@extends('layouts.app')

@section('content')
<h1>Lista de Aprendices</h1>

@if (session('success'))
    <p>{{ session('success') }}</p>
@endif

<p><a href="{{ route('aprendices.create') }}">+ Crear aprendiz</a></p>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Nombres</th>
        <th>Apellidos</th>
        <th>Correo</th>
        <th>Teléfono</th>
        <th>Ficha</th>
    </tr>

    @foreach ($aprendices as $aprendiz)
    <tr>
        <td>{{ $aprendiz->id }}</td>
        <td>{{ $aprendiz->nombres }}</td>
        <td>{{ $aprendiz->apellidos }}</td>
        <td>{{ $aprendiz->correo }}</td>
        <td>{{ $aprendiz->telefono }}</td>
        <td>{{ $aprendiz->ficha }}</td>
    </tr>
    @endforeach
</table>
@endsection