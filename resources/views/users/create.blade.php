
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar usuario</title>
</head>
<body>

    <h1>Registrar usuario</h1>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <label for="id_rol">Rol:</label>
        <select name="id_rol" id="id_rol" required>
            <option value="">Selecciona un rol</option>

            @foreach ($roles as $role)
                <option value="{{ $role->id }}"
                    {{ old('id_rol') == $role->id ? 'selected' : '' }}>
                    {{ $role->nombre }}
                </option>
            @endforeach
        </select>

        @error('id_rol')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label for="descripcion">Descripción:</label>
        <input type="text"
               name="descripcion"
               id="descripcion"
               value="{{ old('descripcion') }}"
               required>

        @error('descripcion')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Guardar usuario</button>
        <a href="{{ route('users.index') }}">Cancelar</a>
    </form>

</body>
</html>
