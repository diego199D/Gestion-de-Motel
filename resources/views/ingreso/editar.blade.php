@extends('principal.principal')
<link rel="stylesheet" href="{{asset('css/cliente.css')}}">
@section('titulo', 'editar cliente')
@section('contenido')
    <div class="body">
        <h1>Editar cliente</h1>
        <a href="{{route('planilla.index')}}" class="boton-volver"><span class="material-symbols-outlined">arrow_back_ios</span>Volver</a>
        <div class="formulario">
            <form action="{{route('planilla.update', $planilla)}}" method="POST">
                @csrf
                @method('PUT')                                
                <div class="formulario-fila">
                    <label>Fecha: </label>
                    <input type="date" name="fecha" value="{{$planilla->fecha_ingresado->format('Y-m-d')}}">
                </div>

                <div class="formulario-fila">
                    <label>Pieza: </label>
                    <input type="number" name="pieza" autocomplete="off" value="{{$planilla->pieza}}">
                </div>

                <div class="formulario-fila">
                    <label>Hora de entrada: </label>
                    <input type="time" name="entrada" value="{{$planilla->entrada->format('H:i')}}">
                </div>
                
                <div class="formulario-fila">
                    <label>Hora de salida: </label>
                    <input type="time" name="salida" value="{{$planilla->salida->format('H:i')}}">
                </div>

                <div class="formulario-fila">
                    <label>Precio: </label>
                    <input type="number" name="precio" autocomplete="off" value="{{$planilla->precio}}">
                </div>

                <div class="formulario-fila">
                    <label>A/C: </label>
                    <input type="checkbox" name="ac" value="{{$planilla->ac}}">
                </div>
                
                <input type="submit" value="Editar" class="boton-subir">
            </form>
        </div>        
    </div>
@endsection