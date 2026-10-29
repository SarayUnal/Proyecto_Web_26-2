<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGE | Editar rol</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.roles-theme')
</head>
<body class="roles-page">
    @include('partials.roles-header')

    <main class="roles-main container py-5">
        <div class="mb-4">
            <h1 class="roles-title h2 mb-1">Editar rol</h1>
            <p class="text-secondary mb-0">Actualiza el nombre del rol seleccionado.</p>
        </div>

        <section class="roles-card mx-auto p-4 p-md-5" style="max-width: 680px;">
            <form action="{{ route('roles.update', $rol->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="roles-form-label form-label" for="nombre">Nombre del rol</label>
                    <input
                        class="roles-form-control form-control @error('nombre') is-invalid @enderror"
                        type="text"
                        id="nombre"
                        name="nombre"
                        value="{{ old('nombre', $rol->nombre) }}"
                        required
                        autofocus
                    >
                    @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2">
                    <button class="btn btn-sige" type="submit">Actualizar rol</button>
                    <a class="btn btn-sige-outline" href="{{ route('roles.index') }}">Cancelar</a>
                </div>
            </form>
        </section>
    </main>

    @include('partials.footer')
</body>
</html>
