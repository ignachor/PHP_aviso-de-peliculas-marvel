# Proyecto PHP Marvel Countdown

## Descripcion
Aplicacion PHP simple que consulta una API externa para mostrar la proxima pelicula del MCU (Marvel Cinematic Universe), su poster y un mensaje de cuenta regresiva para el estreno.

## Objetivo
- Obtener datos en tiempo real desde `https://whenisthenextmcufilm.com/api`.
- Renderizar una pagina unica con estilo visual moderno.
- Ejecutar facilmente el proyecto con Docker Compose.

## Arquitectura General
- Tipo: aplicacion server-rendered (SSR) muy simple.
- Patron: separacion por secciones (`head`, `main`, `styles`) y funciones auxiliares.
- Flujo:
1. `index.php` carga constantes y funciones.
2. Se consulta la API con `get_data()`.
3. Se renderiza `sections/head.php`.
4. Se renderiza `sections/main.php` usando los datos recibidos.

## Estructura del Proyecto
```text
PHP/
|-- docker-compose.yml
|-- index.php
|-- functions.php
|-- docs/
|   |-- ARCHITECTURE.md
|   |-- README.md
|   `-- TECHNOLOGIES.md
`-- sections/
    |-- consts.php
    |-- head.php
    |-- main.php
    `-- styles.php
```

## Archivos Clave
- `index.php`: punto de entrada y orquestacion del render.
- `functions.php`: logica utilitaria para obtener/parsing de datos y texto de estreno.
- `sections/consts.php`: constantes globales del proyecto (URL de API).
- `sections/head.php`: metadatos HTML e inclusion de estilos.
- `sections/main.php`: estructura principal del contenido visible.
- `sections/styles.php`: estilos CSS inline (tematica superheroe).
- `docker-compose.yml`: servicio Docker para ejecutar la app con Apache + PHP.

## Documentacion en `docs/`
- `README.md`: vision general, instalacion y operacion.
- `ARCHITECTURE.md`: arquitectura interna y responsabilidades por archivo.
- `TECHNOLOGIES.md`: stack tecnologico y componentes usados.

## Requisitos
- Docker Desktop instalado.
- Docker Compose habilitado (`docker compose`).

## Como Ejecutar
1. Levantar contenedor:
```bash
docker compose up -d
```
2. Abrir en navegador:
```text
http://localhost:8080
```
3. Detener contenedor:
```bash
docker compose down
```

## Flujo de Datos
1. `get_data(API_URL)` usa `file_get_contents`.
2. La respuesta JSON se parsea con `json_decode(..., true)`.
3. El arreglo se consume en el HTML con `title`, `poster_url` y `days_until`.
4. `get_until_day()` transforma `days_until` en un mensaje legible.

## Estilos y UX
- Layout responsive con CSS Grid.
- Fondo con gradientes y textura.
- Tipografia display para titulos.
- Tarjeta principal con elevacion y acentos de color.
- Componente de poster con hover.

## Consideraciones Tecnicas
- No usa base de datos.
- No usa JavaScript de frontend.
- No hay framework PHP (proyecto PHP puro).
- Si la API falla o devuelve datos invalidos, hoy no existe manejo explicito de errores.

## Mejoras Recomendadas
1. Agregar manejo de errores HTTP y JSON en `get_data()`.
2. Corregir encoding UTF-8 en todos los archivos para tildes y caracteres especiales.
3. Extraer CSS a archivo estatico (`assets/styles.css`) para cache del navegador.
4. Agregar tests basicos de funciones (`get_until_day`).
5. Agregar `README.md` raiz con atajo hacia `docs/`.
