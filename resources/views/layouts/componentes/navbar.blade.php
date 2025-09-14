<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container-fluid">
        <button class="mobile-menu-toggle" id="mobileMenuToggle">
            <i class="fas fa-bars"></i>
        </button>

        <a class="navbar-brand" href="#">
            <img src="{{ asset('build/img/logo_blanco.png') }}" width="12.5%">
            EcoRecicla
        </a>

        <div class="navbar-nav ms-auto">
            <div class="user-info">
                <div class="user-avatar">
                    {{ auth()->user()->name[0].auth()->user()->name[1] }}
                </div>
                <div>
                    <div class="fw-bold">{{ auth()->user()->name }}</div>
                    <small class="opacity-75">{{ auth()->user()->email }}</small>
                </div>
                <div class="dropdown">
                    <button class="btn btn-link text-white p-0 ms-2" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @role('super_admin')
                            <li>
                                <a class="dropdown-item" href="{{ route('perfil.index') }}">
                                    <i class="fas fa-user me-2"></i>
                                    Perfil
                                </a>
                            </li>
                        @endrole
                        {{-- <li>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-cog me-2"></i>
                                Configuración
                            </a>
                        </li> --}}
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a href="{{ route('logout') }}" onclick="event.preventDefault();
                                document.getElementById('logout-form').submit();" class="dropdown-item">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Cerrar Sesión
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>
