@extends('principal.principal')
<link rel="stylesheet" href="{{asset('css/cliente.css')}}">
@section('titulo', 'mostrar clientes')
@section('contenido')
    <div class="body">
        <h1>Lista de clientes</h1>
        <div class="formulario">
            <form action="{{route('planilla.buscar')}}">
                <div class="formulario-fila">
                    <label>Fecha: </label>
                    <input type="date" name="fecha">
                </div>                
                <input type="submit" value="Consultar" class="boton-subir">
            </form>
        </div>

        <div class="tabla-mostrar">
            <table>
                <thead>
                    <tr>
                        <th>Pieza</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th>AC</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>5</td>
                        <td>2:33</td>
                        <td>4:50</td>
                        <td>si</td>
                        <td>60</td>
                        <td>
                            <button>editar</button>
                            <button>eliminar</button>
                        </td>
                    </tr>
                <tbody>
            </table>
        </div>
    </div>
@endsection