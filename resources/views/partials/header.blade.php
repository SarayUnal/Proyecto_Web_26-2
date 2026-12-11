
<!-- Header -->
<header id="header" class="sige-page-header">

    <div class="logo">
        <a href="{{ route('inicio') }}" class="sige-logo">
            <span class="sige-logo__monogram">I</span>
            <span>INTEGRA</span>
        </a>

        <p class="header-subtitle">
            Sistema Integral de Gestión y Seguimiento Estudiantil
        </p>
    </div>

    @auth

        <!-- Buscador exclusivo de Dirección -->
        @if (auth()->user()->role && auth()->user()->role->nombre == 'Dirección')
            <div class="header-options">

                <div class="search-box">
                    <span class="search-box__label">Buscar estudiante</span>

                    <div class="search-box__actions">
                        <a class="search-box__button" href="{{ route('search') }}">
                            <i class="fa fa-search" aria-hidden="true"></i>
                            <span>Buscar</span>
                        </a>

                        <a class="search-box__button" href="{{ route('inicio') }}">
                            <i class="fa fa-home" aria-hidden="true"></i>
                            <span>Volver al inicio</span>
                        </a>
                    </div>
                </div>

            </div>
        @endif

        <!-- Cerrar sesión -->
        <div class="logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    <i class="fa fa-sign-out" aria-hidden="true"></i>
                    Cerrar sesión
                </button>
            </form>
        </div>

    @endauth

</header>
