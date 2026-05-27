@extends('layout')
@section('title', 'Categorías')
@section('content')

<h3 class="mt-4">Listado de Categorías</h3>

<div class="text-end">
    <a href="{{ url('categorias/create') }}" class="btn btn-primary">Nuevo</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach($datos as $categoria)
            <tr>
                <td>
                    {{ $categoria->nombre }}
                </td>

                <td>
                    {{ $categoria->descripcion }}
                </td>

                <td>
                    Editar - Eliminar
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@stop()
