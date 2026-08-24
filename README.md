# Catálogo Turístico de El Salvador

## Descripción

Este proyecto consiste en una aplicación web desarrollada con Laravel que permite consultar un catálogo de lugares turísticos de El Salvador.

La aplicación utiliza archivos JSON como fuente de datos, aplicando el patrón arquitectónico MVC (Modelo-Vista-Controlador) para organizar el flujo de información.

Los usuarios pueden:

- Explorar los lugares turísticos disponibles.
- Consultar el detalle de cada destino.
- Enviar un formulario de contacto para solicitar información.
- Recibir mensajes de validación cuando los datos ingresados en el formulario no son correctos.

## Funcionalidades

### Catálogo de lugares turísticos

La aplicación muestra una lista de lugares turísticos obtenidos desde el archivo `storage/app/lugares.json`.

Cada lugar muestra información básica como:

- Título
- Departamento
- Categoría
- Precio

### Detalle de un lugar

Cada destino cuenta con una vista individual donde se muestra información adicional:

- Título
- Departamento
- Categoría
- Descripción
- Precio
- Horario
- Ubicación

### Formulario de contacto

La aplicación incluye un formulario de contacto mediante el cual el usuario puede ingresar:

- Nombre
- Correo electrónico
- Mensaje

El formulario utiliza validación de Laravel para comprobar que los campos sean obligatorios y que el correo electrónico tenga un formato válido.

## Implementación del patrón MVC

La aplicación está organizada utilizando el patrón arquitectónico MVC (Modelo-Vista-Controlador), separando la obtención de datos, la lógica de la aplicación y la presentación de la información.

### Modelo

El modelo `Lugar`, ubicado en `app/Models/Lugar.php`, se encarga de trabajar con los datos almacenados en el archivo JSON.

El método `obtenerTodos()` obtiene todos los lugares turísticos y convierte el contenido JSON en un arreglo de PHP.

El método `buscarPorId($id)` permite localizar un lugar específico a partir de su identificador.

### Controladores

El `LugarController` se encarga de recibir las peticiones relacionadas con los lugares turísticos.

- `index()` obtiene todos los lugares mediante el modelo y los envía a la vista del catálogo.
- `show($id)` busca un lugar específico y envía sus datos a la vista de detalle.
- Si el lugar solicitado no existe, se devuelve una respuesta HTTP 404.

El `ContactoController` gestiona el formulario de contacto.

- `index()` muestra el formulario.
- `enviar()` recibe los datos enviados mediante POST y aplica las reglas de validación de Laravel.

### Vistas

Las vistas están desarrolladas con Blade y se encuentran dentro de `resources/views/`.

- `lugares/index.blade.php`: muestra el listado de lugares turísticos.
- `lugares/show.blade.php`: muestra el detalle de un lugar.
- `contacto.blade.php`: contiene el formulario de contacto y muestra los errores de validación.

### Rutas

Las rutas de la aplicación se encuentran en `routes/web.php`.

Las principales rutas son:

- `GET /lugares` → muestra el catálogo.
- `GET /lugares/{id}` → muestra el detalle de un lugar.
- `GET /contacto` → muestra el formulario de contacto.
- `POST /contacto` → procesa el formulario de contacto.

## Flujo de una petición

El flujo de una petición en la aplicación sigue las diferentes capas del patrón MVC.

### Ejemplo: listado de lugares

Cuando el usuario visita `/lugares`, ocurre el siguiente flujo:

1. El navegador realiza una petición HTTP `GET` a `/lugares`.
2. La ruta definida en `routes/web.php` dirige la petición al método `index()` de `LugarController`.
3. `LugarController` solicita al modelo `Lugar` todos los lugares mediante `obtenerTodos()`.
4. El modelo lee el archivo `storage/app/lugares.json` y convierte su contenido en un arreglo de PHP.
5. El controlador recibe los datos y los envía a `lugares/index.blade.php`.
6. La vista Blade recorre los lugares y genera el HTML que se muestra al usuario.

El flujo puede representarse de la siguiente manera:

```text
Navegador
    ↓
GET /lugares
    ↓
routes/web.php
    ↓
LugarController@index
    ↓
Lugar::obtenerTodos()
    ↓
storage/app/lugares.json
    ↓
lugares/index.blade.php
    ↓
Respuesta HTML
    ↓
Navegador
```

## Flujo del formulario de contacto

El formulario de contacto utiliza dos rutas diferentes según el tipo de petición HTTP.

### Mostrar el formulario

Cuando el usuario visita `/contacto` mediante una petición `GET`:

```text
Navegador
    ↓
GET /contacto
    ↓
routes/web.php
    ↓
ContactoController@index
    ↓
contacto.blade.php
    ↓
Formulario HTML
    ↓
Navegador
```

## Fuente de datos JSON

Los lugares turísticos utilizados por la aplicación se almacenan en el archivo:

`storage/app/lugares.json`

El archivo contiene datos de prueba creados específicamente para este proyecto. Cada lugar cuenta con un identificador y diferentes propiedades:

- `id`
- `titulo`
- `departamento`
- `categoria`
- `descripcion`
- `precio`
- `horario`
- `ubicacion`

El modelo `Lugar` utiliza `storage_path()` para localizar el archivo y `file_get_contents()` para leer su contenido. Posteriormente, `json_decode()` convierte los datos JSON en un arreglo de PHP que puede ser utilizado por los controladores y las vistas.

Esta implementación permite utilizar un archivo JSON como fuente de datos sin necesidad de utilizar una base de datos para este proyecto.

## Instalación

Para ejecutar el proyecto localmente, se requiere tener instalado PHP, Composer y Node.js.

### 1. Clonar el repositorio

```bash
git clone URL_DEL_REPOSITORIO
cd catalogo-turistico
```

### 2. Instalar las dependencias de PHP

```bash
composer install
```

### 3. Instalar las dependencias de JavaScript

```bash
npm install
```

### 4. Crear el archivo de entorno

```bash
cp .env.example .env
```

### 5. Generar la clave de la aplicación

```bash
php artisan key:generate
```

### 6. Ejecutar el servidor de desarrollo

```bash
php artisan serve
```

La aplicación estará disponible normalmente en:

`http://localhost:8000`

### 7. Fuente de datos

El archivo `storage/app/lugares.json` contiene los datos de prueba utilizados por el catálogo.

La aplicación utiliza este archivo JSON como fuente de datos, por lo que no es necesario configurar una base de datos para ejecutar el proyecto.

## Capturas de pantalla

### Catálogo de lugares turísticos

La aplicación muestra el listado de destinos turísticos cargados desde el archivo JSON.

![Catálogo turístico](screenshots/catalogo.png)

### Detalle de un lugar

Al seleccionar un destino, se muestra su información detallada.

![Detalle del lugar](screenshots/detalle.png)

### Formulario de contacto

El usuario puede completar el formulario para solicitar información.

![Formulario de contacto](screenshots/contacto.png)

### Validación del formulario

Si el usuario envía el formulario con datos incorrectos o campos vacíos, Laravel muestra los errores de validación.

![Validación del formulario](screenshots/validacion.png)

### Envío exitoso del formulario

Cuando los datos ingresados son válidos, el controlador procesa la petición y muestra un mensaje confirmando la recepción.

![Envío exitoso del formulario](screenshots/mensaje_test.png)
