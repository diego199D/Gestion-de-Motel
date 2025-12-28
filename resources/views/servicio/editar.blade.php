@extends('principal.principal')
<link rel="stylesheet" href="{{asset('css/cliente.css')}}">
@section('titulo', 'editar servicio')
@section('contenido')
    <div class="body">
        <h1>Editar Servicio</h1>
        <a href="" class="boton-volver"><span class="material-symbols-outlined">arrow_back_ios</span>Volver</a>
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
                
                <input type="submit" value="Editar" class="boton-subir">
            </form>
        </div>       
    </div>
@endsection