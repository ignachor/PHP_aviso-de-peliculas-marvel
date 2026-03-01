# Tecnologias Utilizadas

## Backend
### PHP 8.2
- Uso: renderizado del HTML en servidor y logica de negocio minima.
- Donde se usa: `index.php`, `functions.php`, `sections/*.php`.

### Apache HTTP Server (imagen oficial con PHP)
- Uso: servidor web dentro del contenedor.
- Donde se define: `docker-compose.yml` con imagen `php:8.2-apache`.

## Contenedores y Entorno
### Docker
- Uso: empaquetar y ejecutar la app en entorno aislado.

### Docker Compose
- Uso: orquestar el servicio PHP/Apache.
- Configuracion actual:
1. Puerto host `8080` mapeado a `80` del contenedor.
2. Volumen bind del proyecto a `/var/www/html`.
3. Politica de reinicio `unless-stopped`.

## Frontend
### HTML5
- Uso: estructura de la pagina en `sections/head.php` y `sections/main.php`.

### CSS3
- Uso: estilos visuales y layout responsive en `sections/styles.php`.
- Tecnicas usadas:
1. CSS variables (`:root`).
2. CSS Grid para distribucion.
3. Gradientes y capas visuales.
4. Media queries para adaptacion movil.

### Google Fonts
- Fuente display: `Bangers`.
- Fuente de texto: `Inter`.
- Carga via `@import` en CSS.

## Integraciones Externas
### API publica MCU
- Endpoint: `https://whenisthenextmcufilm.com/api`
- Uso: obtener titulo, poster y dias para el estreno.
- Campo clave consumido:
1. `title`
2. `poster_url`
3. `days_until`

## Herramientas de Desarrollo
- Powershell: ejecucion local de comandos.
- Docker CLI: validacion y ejecucion del proyecto.

## Estado Actual del Stack
- Framework backend: no aplica (PHP nativo).
- Base de datos: no aplica.
- ORM: no aplica.
- Test runner: no configurado.
- CI/CD: no configurado.
