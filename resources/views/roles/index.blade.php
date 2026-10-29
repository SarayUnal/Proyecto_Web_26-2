<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGE | Gestión de roles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.roles-theme')
</head>
<body class="roles-page">
    @include('partials.roles-header')

    <main class="roles-main container py-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h1 class="roles-title h2 mb-1">Roles del sistema</h1>
                <p class="text-secondary mb-0">Administra los roles registrados en la plataforma.</p>
            </div>
            <a href="{{ route('roles.create') }}" class="btn btn-sige">+ Nuevo rol</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        <section class="roles-card">
            <div class="table-responsive">
                <table class="roles-table table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Nombre del rol</th>
                            <th>Fecha de creación</th>
                            <th class="text-center pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $rol)
                            <tr>
                                <td class="ps-4">{{ $rol->id }}</td>
                                <td><span class="roles-badge">{{ $rol->nombre }}</span></td>
                                <td>
                                    {{ $rol->created_at
                                        ? $rol->created_at->format('d/m/Y')
                                        : 'Sin fecha' }}
                                </td>
                                <td class="text-center pe-4">
                                    <a href="{{ route('roles.edit', $rol->id) }}"
                                       class="btn btn-sm btn-sige-outline me-1">
                                        Editar
                                    </a>

                                    <form action="{{ route('roles.destroy', $rol->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este rol?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-5">
                                    Todavía no hay roles registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    @include('partials.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
