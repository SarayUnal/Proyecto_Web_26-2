<!-- Header -->
<header id="header" class="sige-page-header">

    <div class="logo">
        <a href="{{ route('home') }}">
            SIGE
        </a>
        <p class="header-subtitle">Sistema Integral de Gestión Estudiantil</p>
    </div>

    @if (request()->routeIs('home'))
    <div class="header-options">

        <!-- Buscador -->
        <div class="search-box">
            <span class="search-box__label">Buscar estudiante</span>
            <a class="search-box__button" href="{{ route('search') }}">
                <i class="fa fa-search" aria-hidden="true"></i>
                <span>Buscar</span>
            </a>
        </div>

        <!-- Cerrar sesión -->
        <div class="logout">
            <a href="#">
                <i class="fa fa-sign-out" aria-hidden="true"></i>
                Cerrar sesión
            </a>
        </div>

    </div>
    @endif

</header>
