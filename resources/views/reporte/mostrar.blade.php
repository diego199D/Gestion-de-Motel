@extends('principal.principal')
@section('titulo', 'reportes')
@section('contenido')
    <div class="body">
        <h1>Reportes</h1>
        <form action="" class="formulario">
            <div class="formulario-fila">
                <label>Mes: </label>
                <input type="month" name="mes">       
                <input type="submit" class="boton-subir" value="Consultar">         
            </div>            
        </form>
        <div class="contenedor-targetas">
            <div class="targeta celeste">
                <h1>100</h1>
                <h4>Clientes totales</h4>
            </div>

            <div class="targeta celeste">
                <h1>10</h1>
                <h4>Clientes al dia</h4>
            </div>

            <div class="targeta amarillo">
                <h1>10000 bs</h1>
                <h4>Ingreso total</h4>
            </div>

            <div class="targeta amarillo">
                <h1>300 bs</h1>
                <h4>Al dia</h4>
            </div>

            <div class="targeta rojo">
                <h1>900</h1>
                <h4>Gasto en insumos y servicios</h4>
            </div>

            <div class="targeta verde">
                <h1>7000</h1>
                <h4>Ganancia</h4>
            </div>

        </div>
    </div>
@endsection