@extends('principal.principal')
<link rel="stylesheet" href="{{asset('css/cliente.css')}}">
@section('titulo', 'editar insumo')
@section('contenido')
    <div class="body">
        <h1>Editar Insumo</h1>
        <a href="{{route('insumo.index')}}" class="boton-volver"><span class="material-symbols-outlined">arrow_back_ios</span>Volver</a>
        <div class="formulario">
            <form action="{{route('insumo.update', $insumo)}}" method="POST">
                @csrf
                @method('PUT')
                <div class="formulario-fila">
                    <label>Fecha: </label>
                    <input type="date" name="fecha" value="{{$insumo->fecha_pagado->format('Y-m-d')}}">
                </div>

                <div class="formulario-fila">
                    <label>Nombre: </label>
                    <input type="text" name="nombre" autocomplete="off" value="{{$insumo->nombre}}">
                </div>
                
                <div class="formulario-fila">
                    <label>Cantidad: </label>
                    <input type="number" name="cantidad" autocomplete="off" value="{{$insumo->cantidad}}">
                </div> 

                <div class="formulario-fila">
                    <label>Precio: </label>
                    <input type="number" name="precio" autocomplete="off" value="{{$insumo->precio}}">
                </div>
                
                <input type="submit" value="Editar" class="boton-subir">
            </form>
        </div>        
    </div>
@endsection