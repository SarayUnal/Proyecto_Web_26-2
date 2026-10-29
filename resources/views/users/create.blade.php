<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGE | Registrar usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.roles-theme')
</head>
<body class="roles-page">


    <main class="roles-main container py-5">
        <div class="mb-4">
            <h1 class="roles-title h2 mb-1">Registrar usuario</h1>
            <p class="text-secondary mb-0">Asigna un rol y una descripción para el nuevo usuario.</p>
        </div>

        <section class="roles-card mx-auto p-4 p-md-5" style="max-width: 680px;">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="roles-form-label form-label" for="id_rol">Rol</label>
                    <select
                        class="roles-form-control form-select @error('id_rol') is-invalid @enderror"
                        name="id_rol"
                        id="id_rol"
                        required
                    >
                        <option value="">Selecciona un rol</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}"
                                {{ old('id_rol') == $role->id ? 'selected' : '' }}>
                                {{ $role->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_rol')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="roles-form-label form-label" for="descripcion">Descripción</label>
                    <input
                        class="roles-form-control form-control @error('descripcion') is-invalid @enderror"
                        type="text"
                        name="descripcion"
                        id="descripcion"
                        value="{{ old('descripcion') }}"
                        required
                    >
                    @error('descripcion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2">
                    <button class="btn btn-sige" type="submit">Guardar usuario</button>
                    <a class="btn btn-sige-outline" href="{{ route('users.index') }}">Cancelar</a>
                </div>
            </form>
        </section>
    </main>

    @include('partials.footer')
</body>
</html>
