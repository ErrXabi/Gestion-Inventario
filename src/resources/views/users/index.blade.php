@extends('layout')

@section('content')
    <h2>Perfil de {{ $user->name }}</h2>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo electrónico</th>
                <th>Telefono</th>
                <th>Direccion</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email}}</td>
                <td>{{ $user->profile->telefono}}</td>
                <td>{{ $user->profile->direccion}}</td>
            </tr>
        </tbody>
    </table>
@endsection
