@extends('principal.principal')
<link rel="stylesheet" href="{{asset('css/cliente.css')}}">
@section('titulo', 'mostrar insumos')
@section('contenido')
    <div class="body">
        <h1>Lista de insumos</h1>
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
                        <th>Nombre</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>jaboncillo</td>
                        <td>1</td>
                        <td>350</td>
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