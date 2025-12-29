@extends('principal.principal')
<link rel="stylesheet" href="{{asset('css/cliente.css')}}">
@section('titulo', 'registrar insumos')
@section('contenido')
    <div class="body"> 
        <h1>Ingresar Insumos</h1>
        <div class="formulario">
            <form action="{{route('insumo.store')}}" method="POST">
                @csrf
                <div class="formulario-fila">
                    <label>Fecha: </label>
                    <input type="date" name="fecha">
                </div>

                <div class="formulario-fila">
                    <label>Nombre: </label>
                    <input type="text" name="nombre" autocomplete="off" required>
                </div>
                
                <div class="formulario-fila">
                    <label>Cantidad: </label>
                    <input type="number" name="cantidad" autocomplete="off" required>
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
                        <th>Nombre</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($insumosHoy as $insumo)
                        <tr>
                            <td>{{$insumo->nombre}}</td>
                            <td>{{$insumo->cantidad}}</td>
                            <td>{{$insumo->precio}}</td>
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
                </tbody>
            </table>
        </div>
        <br>
        <h4>Total: {{$cantidadTotal}}</h4>
    </div>
@endsection