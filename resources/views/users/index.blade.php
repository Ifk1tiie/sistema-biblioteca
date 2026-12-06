<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #E8D8C4;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: #fffaf3;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            color: #6D2932;
        }

        a, button {
            display: inline-block;
            padding: 9px 13px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn {
            background: #6D2932;
            color: #fffaf3;
            margin-bottom: 20px;
        }

        .edit {
            background: #C7B7A3;
            color: #fffaf3;
        }

        .delete {
            background: #8f3540;
            color: #fffaf3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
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

        .success {
            color: green;
            margin-bottom: 15px;
        }

        .error {
            color: red;
            margin-bottom: 15px;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .actions form {
            margin: 0;
        }
            body { color: #561C24; } .container { border: 1px solid #ddcbbb; border-radius: 16px; box-shadow: 0 12px 32px rgba(86,28,36,.08); } th { color: #fffaf3; } td { border-color: #ddcbbb; } a, button { border-radius: 9px; } @media (max-width:700px) { body { padding:14px; } .container { padding:16px; overflow-x:auto; } }
    </style>
</head>
<body>

<div class="container">

    <h1>Administración de usuarios</h1>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    <a href="{{ route('users.create') }}" class="btn">
        Registrar usuario
    </a>

    <a href="{{ route('dashboard') }}" class="btn">
        Volver al panel
    </a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo electrónico</th>
                <th>Roles</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>

                    <td>
                        @forelse ($user->roles as $role)
                            {{ $role->name }}@if (!$loop->last), @endif
                        @empty
                            Sin rol asignado
                        @endforelse
                    </td>

                    <td>
                        <div class="actions">
                            <a href="{{ route('users.edit', $user) }}"
                               class="edit">
                                Editar
                            </a>

                            <form action="{{ route('users.destroy', $user) }}"
                                  method="POST"
                                  onsubmit="return confirm('¿Estás seguro de eliminar este usuario?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay usuarios registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $users->links() }}

</div>

</body>
</html>
