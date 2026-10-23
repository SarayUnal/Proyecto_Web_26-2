```blade
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Roles</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                Gestión de Roles
            </a>
        </div>
    </nav>

    <main class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Roles del sistema</h2>
                <p class="text-muted mb-0">
                    Administra los roles registrados en la plataforma.
                </p>
            </div>

            <a href="{{ route('roles.create') }}" class="btn btn-primary">
                + Nuevo rol
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Nombre del rol</th>
                                <th>Fecha de creación</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($roles as $rol)
                                <tr>
                                    <td class="ps-4">{{ $rol->id }}</td>

                                    <td>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                            {{ $rol->nombre }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $rol->created_at
                                            ? $rol->created_at->format('d/m/Y')
                                            : 'Sin fecha' }}
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('roles.edit', $rol->id) }}"
                                           class="btn btn-sm btn-outline-warning me-1">
                                            Editar
                                        </a>

                                        <form action="{{ route('roles.destroy', $rol->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('¿Estás seguro de eliminar este rol?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <p class="text-muted mb-2">
                                            Todavía no hay roles registrados.
                                        </p>

                                        <a href="{{ route('roles.create') }}"
                                           class="btn btn-primary btn-sm">
                                            Registrar primer rol
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>


    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
```
