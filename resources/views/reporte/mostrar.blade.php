@extends('principal.principal')
@section('titulo', 'reportes')
@section('contenido')
    <div class="body">
        <h1>Reportes</h1>
        <form action="{{route('reporte')}}" class="formulario" method="GET">
            <div class="formulario-fila">
                <label>Mes: </label>
                <input type="month" name="mes">       
                <input type="submit" class="boton-subir" value="Consultar">         
            </div>            
        </form>
        <h4>Mes Calculado: {{$mesAnio}}</h4>

        <div class="contenedor-targetas">
            <div class="targeta celeste">
                <h1>{{$cantClientes}}</h1>
                <h4>Clientes totales</h4>
            </div>

            <div class="targeta celeste">
                <h1>{{number_format($promedioClientes, 1)}}</h1>
                <h4>Clientes al dia</h4>
            </div>
 
            <div class="targeta amarillo">
                <h1>{{number_format($dineroTotal, 1)}} bs</h1>
                <h4>Ingreso total</h4>
            </div>

            <div class="targeta amarillo">
                <h1>{{number_format($promedioDinero, 1)}} bs</h1>
                <h4>Al dia</h4>
            </div>

            <div class="targeta rojo">
                <h1>{{number_format($totalInsumos, 1)}}</h1>
                <h4>Gasto en insumos</h4>
            </div>

            <div class="targeta rojo">
                <h1>{{number_format($totalServicios, 1)}}</h1>
                <h4>Gasto en servicios</h4>
            </div>

            <div class="targeta rojo">
                <h1>{{$clientesAC}}</h1>
                <h4>Cantidad clientes A/C</h4>
            </div>

            <div class="targeta verde">
                <h1>{{number_format($gananciaTotal, 1)}}</h1>
                <h4>Ganancia</h4>
            </div>

        </div>
    </div>
@endsection