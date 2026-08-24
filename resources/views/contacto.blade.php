<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto</title>
</head>
<body>

    <h1>Contacto</h1>

    @if ($errors->any())
        <div>
            <strong>Por favor corregí los siguientes errores:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <p>¿Tenés alguna consulta? Escribinos.</p>

    <form method="POST" action="/contacto">

        @csrf

        <div>
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre">
        </div>

        <br>

        <div>
            <label for="email">Correo electrónico:</label>
            <input type="email" id="email" name="email">
        </div>

        <br>

        <div>
            <label for="mensaje">Mensaje:</label>
            <textarea id="mensaje" name="mensaje"></textarea>
        </div>

        <br>

        <button type="submit">Enviar mensaje</button>

    </form>

    <br>

    <a href="/lugares">← Volver al catálogo</a>

</body>
</html>
