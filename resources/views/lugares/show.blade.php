<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lugar['titulo'] }}</title>
</head>
<body>

    <h1>{{ $lugar['titulo'] }}</h1>

    <p><strong>Departamento:</strong> {{ $lugar['departamento'] }}</p>

    <p><strong>Categoría:</strong> {{ $lugar['categoria'] }}</p>

    <p><strong>Descripción:</strong> {{ $lugar['descripcion'] }}</p>

    <p><strong>Precio:</strong> ${{ number_format($lugar['precio'], 2) }}</p>

    <p><strong>Horario:</strong> {{ $lugar['horario'] }}</p>

    <p><strong>Ubicación:</strong> {{ $lugar['ubicacion'] }}</p>

    <br>

    <a href="/lugares">← Volver al catálogo</a>

</body>
</html>
