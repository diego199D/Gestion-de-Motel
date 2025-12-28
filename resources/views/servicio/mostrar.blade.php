@extends('principal.principal')
<link rel="stylesheet" href="{{asset('css/cliente.css')}}">
@section('titulo', 'mostrar servicios')
@section('contenido')
    <div class="body">
        <h1>Servicios pagados</h1>
        <div class="formulario">
            <form action="">
                <div class="formulario-fila">
                    <label>Mes: </label>
                    <input type="month" name="mes">
                </div>                
                <input type="submit" value="Consultar" class="boton-subir">
            </form>
        </div>

        <div class="tabla-mostrar">
            <table>
                <thead>
                    <tr>
                        <th>Servicio</th>
                        <th>Precio</th>
                        <th>Fecha Pagado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>agua</td>
                        <td>335</td>
                        <td>15/01/2024</td>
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