@extends('principal.principal')
<link rel="stylesheet" href="{{asset('css/cliente.css')}}">
@section('titulo', 'registrar servicios')
@section('contenido')
    <div class="body">
        <h1>Ingresar Servicios</h1>
        <div class="formulario">
            <form action="">
                <div class="formulario-fila">
                    <label>Fecha: </label>
                    <input type="date" name="fecha">
                </div>

                <div class="formulario-fila">
                    <label>tipo: </label>
                    <select name="tipo">
                        <option value="agua">Agua</option>
                        <option value="luz">Luz</option>
                        <option value="internet">Internet</option>
                    </select>
                </div>

                <div class="formulario-fila">
                    <label>Precio: </label>
                    <input type="number" name="precio" autocomplete="off">
                </div>
                
                <input type="submit" value="Subir" class="boton-subir">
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