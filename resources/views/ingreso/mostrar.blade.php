@extends('principal.principal')
<link rel="stylesheet" href="{{asset('css/cliente.css')}}">
@section('titulo', 'mostrar clientes')
@section('contenido')
    <div class="body">
        <h1>Lista de clientes</h1>
        <div class="formulario">
            <form action="{{route('planilla.buscar')}}" method="GET">
                <div class="formulario-fila">
                    <label>Fecha: </label>
                    <input type="date" name="fecha">
                </div>                
                <input type="submit" value="Consultar" class="boton-subir">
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
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($planillasDia as $planilla)
                        <tr>
                            <td>{{$planilla->pieza}}</td>
                            <td>{{$planilla->entrada->format('g:i a')}}</td>
                            <td>{{$planilla->salida->format('g:i a')}}</td>
                            <td>{{$planilla->ac}}</td>
                            <td>{{$planilla->precio}}</td>
                            <td>{{$planilla->fecha_ingresado->format("Y-m-d")}}</td>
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
            <br>
            <h4>TOTAL:</h4>
            <h4>{{$cantidadTotal}}  bs</h4>
        </div>
    </div>
@endsection