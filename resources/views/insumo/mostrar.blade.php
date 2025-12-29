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
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($insumosMes as $insumo)
                        <tr>
                            <td>{{$insumo->nombre}}</td>
                            <td>{{$insumo->cantidad}}</td>
                            <td>{{$insumo->precio}}</td>
                            <td>{{$insumo->fecha_pagado->format('Y-m-d')}}</td>
                            <td>
                                <div class="caja-botones">
                                    <a href="{{route('insumo.editar', $insumo)}}" class="boton-editar">Editar</a>
                                    <form action="{{route('insumo.delete', $insumo)}}" method="POST">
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
        <br>
        <h4>Total: {{$insumosTotal}}</h4>
    </div>
@endsection