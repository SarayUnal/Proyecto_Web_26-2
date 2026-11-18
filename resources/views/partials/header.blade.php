
<!-- Header -->
<header id="header" class="sige-page-header">

   <div class="logo">
    <a href="{{ route('home') }}" class="sige-logo">
        <span class="sige-logo__monogram">S</span>
        <span>SIGE</span>
    </a>

    <p class="header-subtitle">
        Sistema Integral de Gestión Estudiantil
    </p>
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

        </div>
    @endif

    @auth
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
