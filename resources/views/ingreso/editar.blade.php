@extends('principal.principal')
<link rel="stylesheet" href="{{asset('css/cliente.css')}}">
@section('titulo', 'editar cliente')
@section('contenido')
    <div class="body">
        <h1>Editar cliente</h1>
        <a href="" class="boton-volver"><span class="material-symbols-outlined">arrow_back_ios</span>Volver</a>
        <div class="formulario">
            <form action="">
                <div class="formulario-fila">
                    <label>Fecha: </label>
                    <input type="date" name="fecha">
                </div>

                <div class="formulario-fila">
                    <label>Hora de entrada: </label>
                    <input type="time" name="entrada">
                </div>
                
                <div class="formulario-fila">
                    <label>Hora de salida: </label>
                    <input type="time" name="salida">
                </div>

                <div class="formulario-fila">
                    <label>Precio: </label>
                    <input type="number" name="precio" autocomplete="off">
                </div>

                <div class="formulario-fila">
                    <label>A/C: </label>
                    <input type="checkbox" name="ac">
                </div>
                
                <input type="submit" value="Editar" class="boton-subir">
            </form>
        </div>        
    </div>
@endsection