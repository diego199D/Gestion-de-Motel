@extends('principal.principal')
<link rel="stylesheet" href="{{asset('css/cliente.css')}}">
@section('titulo', 'registrar cliente')
@section('contenido')
    <div class="body">
        <h1>Ingresar clientes</h1>
        <div class="formulario">
            <form action="{{route('planilla.store')}}" method="POST">
                @csrf
                <div class="formulario-fila">
                    <label>Fecha: </label>
                    <input type="date" name="fecha_ingresado" value="{{$diaUltimo}}">
                </div>

                <div class="formulario-fila">
                    <label>Pieza: </label>
                    <input type="number" name="pieza" required>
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
                    <input type="number" name="precio" autocomplete="off" required>
                </div>

                <div class="formulario-fila">
                    <label>A/C: </label>
                    <input type="checkbox" name="ac">
                </div>
                
                <input type="submit" value="Subir" class="boton-subir">
            </form>
        </div>

        <div class="tabla-mostrar">
            <table>
                <thead>
                    <tr>
                        <th>Pieza</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th>AC</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody> 
                    @foreach($planillasHoy as $planilla)
                        <tr>                        
                            <td>{{$planilla->pieza}}</td>  
                            <td>{{$planilla->entrada->format('g:i a')}}</td>
                            <td>{{$planilla->salida->format('g:i a')}}</td>
                            <td>{{$planilla->ac}}</td>
                            <td>{{$planilla->precio}}</td>
                            <td>
                                <div class="caja-botones">
                                    <a href="{{route('planilla.editar', $planilla)}}" class="boton-editar">Editar</a>
                                    <form action="{{route('planilla.delete', $planilla)}}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onClick="return confirm('Seguro que desea borrar?')" class="boton-eliminar">Eliminar</button>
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