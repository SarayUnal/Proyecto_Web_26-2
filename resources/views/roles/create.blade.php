<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGE | Crear rol</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.roles-theme')
</head>
<body class="roles-page">
    @include('partials.roles-header')

    <main class="roles-main container py-5">
        <div class="mb-4">
            <h1 class="roles-title h2 mb-1">Registrar rol</h1>
            <p class="text-secondary mb-0">Agrega un rol para organizar los permisos del sistema.</p>
        </div>

        <section class="roles-card mx-auto p-4 p-md-5" style="max-width: 680px;">
            <form action="{{ route('roles.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="roles-form-label form-label" for="nombre">Nombre del rol</label>
                    <input
                        class="roles-form-control form-control @error('nombre') is-invalid @enderror"
                        type="text"
                        id="nombre"
                        name="nombre"
                        value="{{ old('nombre') }}"
                        required
                        autofocus
                    >
                    @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2">
                    <button class="btn btn-sige" type="submit">Guardar rol</button>
                    <a class="btn btn-sige-outline" href="{{ route('roles.index') }}">Cancelar</a>
                </div>
            </form>
        </section>
    </main>

    @include('partials.footer')
</body>
</html>
