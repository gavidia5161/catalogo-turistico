<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo Turístico de El Salvador</title>
</head>
<body>

    <h1>Catálogo Turístico de El Salvador</h1>

    <p>Explorá algunos de los destinos turísticos de nuestro país.</p>

    @foreach ($lugares as $lugar)
        <article>
            <h2>{{ $lugar['titulo'] }}</h2>

            <p>

                <strong>Departamento:</strong> 
                {{ $lugar['departamento']}}
            </p>

            <p>
                <strong>Categoría:</strong>
                {{ $lugar['categoria'] }}
            </p>

            <p>
                <strong>Precio:</strong>
                ${{ number_format($lugar['precio'], 2) }}
            </p>

            <a href="/lugares/{{ $lugar['id'] }}">
                Ver detalles
            </a>
        </article>

        <hr>
    @endforeach 

</body>
</html>
