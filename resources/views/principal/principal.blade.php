<!DOCTYPE html>
<html lang="es" translate="no">
<head>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />

    <link rel="stylesheet" href="{{ asset('css/principal.css') }}">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('titulo')</title>
</head>
<body>
    <div class="hamburguesa" id="btn-menu">
        <span class="material-symbols-outlined" translate="no">menu</span>
    </div>
    <div class="sidebar">
        <div class="titulo">
            <a href=""></a><h1>MOTEL MIL AMORES</h1></a>
        </div>

        <div class="pestanas">       
            <div class="pestanas_unidad">
                <span class="material-symbols-outlined" translate="no">dashboard_2</span>                
                <a href="#"><h4>DASHBOARD</h4></a>
            </div>
            <div class="pestanas_unidad {{ request()->routeIs('planilla.index') ? 'activa' : '' }}">
                <span class="material-symbols-outlined" translate="no">add_home</span>
                <a href="{{route('planilla.index')}}"><h4>INGRESAR CLIENTES </h4></a>
            </div>
            <div class="pestanas_unidad {{ request()->routeIs('planilla.buscar') ? 'activa' : '' }}">
                <span class="material-symbols-outlined">table_view</span>
                <a href="{{route('planilla.buscar')}}"><h4>VER CLIENTES</h4></a>
            </div>
            <div class="pestanas_unidad {{ request()->routeIs('insumo.index') ? 'activa' : '' }}">
                <span class="material-symbols-outlined">add_shopping_cart</span>
                <a href="{{route('insumo.index')}}"><h4>INGRESO DE INSUMOS</h4></a>
            </div>
            <div class="pestanas_unidad {{ request()->routeIs('insumo.buscar') ? 'activa' : '' }}">
                <span class="material-symbols-outlined">inventory_2</span>
                <a href="{{route('insumo.buscar')}}"><h4>VER INSUMOS</h4></a>
            </div>
            <div class="pestanas_unidad {{ request()->routeIs('servicio.index') ? 'activa' : '' }}">
                <span class="material-symbols-outlined">water_damage</span>
                <a href="{{route('servicio.index')}}"><h4>INGRESAR SERVICIOS</h4></a>
            </div>
            <div class="pestanas_unidad {{ request()->routeIs('servicio.buscar') ? 'activa' : '' }}">
                <span class="material-symbols-outlined">calendar_view_day</span>
                <a href="{{route('servicio.buscar')}}"><h4>VER SERVICIOS</h4></a>
            </div>
            <div class="pestanas_unidad {{ request()->routeIs('reporte.index') ? 'activa' : '' }}">
                <span class="material-symbols-outlined">analytics</span>
                <a href="{{route('reporte.index')}}"><h4>REPORTES</h4></a>
            </div>
        </div>
    </div>
    <div class="cuerpo">
        @yield('contenido')
    </div>
</body>
<script>
    const btnMenu = document.getElementById('btn-menu');
    const sidebar = document.querySelector('.sidebar');

    btnMenu.addEventListener('click', () => {
        sidebar.classList.toggle('activo');
    });

    // Opcional: Cerrar si haces clic fuera del menú
    document.addEventListener('click', (event) => {
        if (!sidebar.contains(event.target) && !btnMenu.contains(event.target)) {
            sidebar.classList.remove('activo');
        }
    });
</script>

</html>