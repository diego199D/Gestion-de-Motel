@extends('principal.principal')
<link rel="stylesheet" href="{{asset('css/cliente.css')}}">
@section('titulo', 'registrar insumos')
@section('contenido')
    <div class="body">
        <h1>Ingresar Insumos</h1>
        <div class="formulario">
            <form action="">
                <div class="formulario-fila">
                    <label>Fecha: </label>
                    <input type="date" name="fecha">
                </div>

                <div class="formulario-fila">
                    <label>Nombre: </label>
                    <input type="text" name="nombre" autocomplete="off">
                </div>
                
                <div class="formulario-fila">
                    <label>Cantidad: </label>
                    <input type="number" name="cantidad" autocomplete="off">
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