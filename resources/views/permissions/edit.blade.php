<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar permiso</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #F5EBDD;
            padding: 30px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: #FFFAF3;
            padding: 30px;
            border-radius: 10px;
        }

        h1 { color: #561C24; }

        label {
            display: block;
            margin-top: 15px;
            color: #561C24;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
            border: 1px solid #D8C2AC;
            border-radius: 7px;
            background: #fffdf9;
            color: #3E2925;
        }

        button, a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        button {
            background: #7B2635;
            color: #FFFAF3;
        }

        a {
            background: #E8D8C4;
            color: #561C24;
        }

        .error {
            color: #9B2525;
            background: #FCE8E8;
            border: 1px solid #E9BABA;
            padding: 12px 15px;
            border-radius: 8px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Editar permiso</h1>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('permissions.update', $permission) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Nombre del permiso</label>
        <input type="text" id="name" name="name"
               value="{{ old('name', $permission->name) }}"
               maxlength="100" required>

        <label for="description">Descripción</label>
        <textarea id="description" name="description"
                  maxlength="255" rows="4">{{ old('description', $permission->description) }}</textarea>

        <button type="submit">Actualizar permiso</button>
        <a href="{{ route('permissions.index') }}">Volver</a>
    </form>
</div>

</body>
</html>
