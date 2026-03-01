# Arquitectura y Funcionamiento

## Vista General
La aplicacion es una pagina PHP server-side que:
1. Consulta una API publica de Marvel.
2. Transforma parcialmente la informacion.
3. Renderiza HTML + CSS en una sola respuesta.

## Flujo de Ejecucion
1. El navegador solicita `index.php`.
2. `index.php` incluye:
- `sections/consts.php`
- `functions.php`
3. `index.php` ejecuta `get_data(API_URL)` y guarda en `$data`.
4. Se imprime `sections/head.php`.
5. Se imprime `sections/main.php` con los datos en pantalla.

## Modulos y Responsabilidades
### `index.php`
- Punto de entrada.
- Gestiona el orden de carga de componentes.
- Delega logica de negocio y presentacion en otros archivos.

### `functions.php`
- `get_data(string $url): array`
- Hace request HTTP con `file_get_contents`.
- Convierte JSON a array asociativo.
- `get_until_day(int $data): string`
- Devuelve un texto segun cantidad de dias al estreno.

### `sections/consts.php`
- Define `API_URL`.

### `sections/head.php`
- Define metadatos SEO y viewport.
- Inserta estilos con `require_once __DIR__ . "/styles.php"`.

### `sections/main.php`
- Muestra poster, titulo y textos principales.
- Usa `htmlspecialchars` para salida segura en contenido dinamico.

### `sections/styles.php`
- Contiene CSS inline para toda la interfaz.
- Implementa layout responsive y tema visual.

### `docker-compose.yml`
- Declara un servicio:
- `php:8.2-apache`
- Expone `8080:80`
- Monta el proyecto en `/var/www/html`

## Contrato de Datos Externo
Se consumen estas propiedades de la API:
1. `title` (string)
2. `poster_url` (string URL)
3. `days_until` (int)

## Seguridad y Robustez
- Actualmente se escapan campos visibles con `htmlspecialchars` en `main.php`.
- Falta manejo robusto de errores:
1. Error de red al consultar API.
2. JSON invalido o estructura inesperada.
3. Timeouts de request.

## Escalabilidad del Proyecto
- Para este alcance, la estructura por includes es suficiente.
- Si crece el proyecto, conviene migrar a:
1. Router simple.
2. Separacion por capas (servicio API, vista, controlador).
3. Assets estaticos (`css/`, `img/`, `js/`) fuera de `sections/`.

