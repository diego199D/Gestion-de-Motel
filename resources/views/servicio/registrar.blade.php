@extends('principal.principal')
<link rel="stylesheet" href="{{asset('css/cliente.css')}}">
@section('titulo', 'registrar servicios')
@section('contenido')
    <div class="body">
        <h1>Ingresar Servicios</h1>
        <div class="formulario">
            <form action="{{route('servicio.store')}}" method="POST">
                @csrf
                <div class="formulario-fila">
                    <label>Fecha: </label>
                    <input type="date" name="fecha">
                </div>

                <div class="formulario-fila">
                    <label>tipo: </label>
                    <select name="nombre">
                        <option value="" selected disabled>Seleccione uno</option>
                        <option value="agua">Agua</option>
                        <option value="luz">Luz</option>
                        <option value="internet">Internet</option>
                    </select>
                </div> 

                <div class="formulario-fila">
                    <label>Precio: </label>
                    <input type="number" name="precio" autocomplete="off" required>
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
                    @foreach($serviciosHoy as $servicio)
                        <tr>
                            <td>{{$servicio->nombre}}</td>
                            <td>{{$servicio->precio}}</td>
                            <td>{{$servicio->fecha_pagado->format('Y-m-d')}}</td>
                            <td>
                                <div class="caja-botones">
                                    <a href="{{route('servicio.editar', $servicio)}}" class="boton-editar">Editar</a>
                                    <form action="{{route('servicio.delete', $servicio)}}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit", onClick=" return confirm('Seguro que desea eliminar?')" class="boton-eliminar">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                <tbody>
            </table>
        </div>
    </div>
@endsection