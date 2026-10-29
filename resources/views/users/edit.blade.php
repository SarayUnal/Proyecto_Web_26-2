
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar usuario</title>
</head>
<body>

    <h1>Editar usuario</h1>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="id_rol">Rol:</label>
        <select name="id_rol" id="id_rol" required>
            @foreach ($roles as $role)
                <option value="{{ $role->id }}"
                    {{ old('id_rol', $user->id_rol) == $role->id ? 'selected' : '' }}>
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
               value="{{ old('descripcion', $user->descripcion) }}"
               required>

        @error('descripcion')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Actualizar usuario</button>
        <a href="{{ route('users.index') }}">Cancelar</a>
    </form>

</body>
</html>
