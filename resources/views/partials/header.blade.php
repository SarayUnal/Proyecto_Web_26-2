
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
        @php
            $usuarioAutenticado = auth()->user();
            $rolAutenticado = $usuarioAutenticado->role->nombre ?? null;
            $nombreAutenticado = $usuarioAutenticado->login;

            if ($rolAutenticado === 'Estudiante' && $usuarioAutenticado->student) {
                $estudiante = $usuarioAutenticado->student;
                $nombreAutenticado = trim(implode(' ', array_filter([
                    $estudiante->nombre,
                    $estudiante->primer_apellido,
                    $estudiante->segundo_apellido,
                ])));
            } elseif ($rolAutenticado === 'Profesor' && $usuarioAutenticado->teacher) {
                $profesor = $usuarioAutenticado->teacher;
                $nombreAutenticado = trim(implode(' ', array_filter([
                    $profesor->first_name,
                    $profesor->second_name,
                    $profesor->last_name,
                ])));
            } elseif ($rolAutenticado === 'Dirección' && $usuarioAutenticado->direction) {
                $nombreAutenticado = $usuarioAutenticado->direction->nombre;
            }
        @endphp

        <!-- Buscador exclusivo de Dirección -->
        @if ($rolAutenticado === 'Dirección')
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
            <span class="authenticated-user">
                <i class="fa fa-user-circle" aria-hidden="true"></i>
                <span>{{ $nombreAutenticado }}</span>
            </span>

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
