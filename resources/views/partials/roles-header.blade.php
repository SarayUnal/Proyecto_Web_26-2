<header class="roles-header">
    <div class="container roles-header__content">
        <a class="roles-brand" href="{{ route('home') }}">
            <span class="roles-brand__name">SIGE</span>
            <span class="roles-brand__subtitle">Sistema Integral de Gestión Estudiantil</span>
        </a>

        <a class="roles-header__link" href="{{ $headerLinkRoute ?? route('roles.index') }}">
            {{ $headerLinkText ?? 'Gestión de roles' }}
        </a>
    </div>
</header>
