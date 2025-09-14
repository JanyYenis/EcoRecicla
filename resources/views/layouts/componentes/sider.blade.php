<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <ul class="sidebar-menu">
        @role('super_admin')
            <li>
                <a href="{{ route('home') }}" class="active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('clientes.index') }}">
                    <i class="fas fa-users"></i>
                    <span>Clientes</span>
                </a>
            </li>
            <li>
                <a href="{{ route('recolectores.index') }}">
                    <i class="fas fa-user-shield"></i>
                    <span>Recolectores</span>
                </a>
            </li>
            <li>
                <a href="{{ route('vehiculos.index') }}">
                    <i class="fas fa-truck"></i>
                    <span>Vehículos</span>
                </a>
            </li>
            <li>
                <a href="{{ route('rutas.index') }}">
                    <i class="fas fa-route"></i>
                    <span>Rutas</span>
                </a>
            </li>
            <li>
                <a href="{{ route('materiales.index') }}">
                    <i class="fas fa-boxes"></i>
                    <span>Materiales</span>
                </a>
            </li>
            <li>
                <a href="{{ route('precios.index') }}">
                    <i class="fas fa-tags"></i>
                    <span>Listas de Precios</span>
                </a>
            </li>
            <li>
                <a href="{{ route('recolecciones.index') }}">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Recolecciones</span>
                </a>
            </li>
            <li>
                <a href="{{ route('reportes.index') }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reportes</span>
                </a>
            </li>
            {{-- <li>
                <a href="#">
                    <i class="fas fa-cog"></i>
                    <span>Configuración</span>
                </a>
            </li> --}}
        @endrole
        @role('recolector')
            <li>
                <a href="{{ route('recolector.index') }}" class="active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Inicio</span>
                </a>
            </li>
            <li>
                <a href="{{ route('recolector.perfil') }}">
                    <i class="fas fa-users"></i>
                    <span>Perfil</span>
                </a>
            </li>
            <li>
                <a href="{{ route('recolector.reporte') }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Reporte</span>
                </a>
            </li>
        @endrole
    </ul>
</div>
