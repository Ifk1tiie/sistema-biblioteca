<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administración de permisos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #E8D8C4;
            padding: 30px;
        }

        .container {
            background: #fffaf3;
            padding: 25px;
            border-radius: 10px;
        }

        h1 { color: #6D2932; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddcbbb;
            text-align: left;
        }

        th {
            background: #6D2932;
            color: #fffaf3;
        }

        a, button {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        .add {
            background: #6D2932;
            color: #fffaf3;
        }

        .edit {
            background: #C7B7A3;
            color: #561C24;
        }

        .delete {
            background: #8f3540;
            color: #fffaf3;
        }

        .success { color: green; }
            body { color: #561C24; } .container { border: 1px solid #ddcbbb; border-radius: 16px; box-shadow: 0 12px 32px rgba(86,28,36,.08); } th { color: #fffaf3; } td { border-color: #ddcbbb; } a, button { border-radius: 9px; } @media (max-width:700px) { body { padding:14px; } .container { padding:16px; overflow-x:auto; } }
    </style>
</head>
<body>

<div class="container">
    <h1>Administración de permisos</h1>

    <a href="{{ route('permissions.create') }}" class="add">Crear permiso</a>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($permissions as $permission)
                <tr>
                    <td>{{ $permission->id }}</td>
                    <td>{{ $permission->name }}</td>
                    <td>{{ $permission->description }}</td>
                    <td>
                        <a href="{{ route('permissions.edit', $permission) }}"
                           class="edit">Editar</a>

                        <form action="{{ route('permissions.destroy', $permission) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete"
                                onclick="return confirm('¿Eliminar este permiso?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No hay permisos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $permissions->links() }}
</div>

</body>
</html>
