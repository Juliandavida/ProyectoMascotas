# Nuevas funciones

## Recuperar contraseña
- Enlace "¿Olvidaste tu contraseña?" en el login (`/olvide-contrasena`).
- En desarrollo `MAIL_MAILER=log`: el correo no se envía, el enlace queda escrito en `storage/logs/laravel.log`.
  Para enviarlo de verdad, configura SMTP en el `.env` (`MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`).

## Listados con DataTables
- Menú **Listados** (administrador y personal): tabla de mascotas y tabla de solicitudes de adopción, con búsqueda, orden y paginación.

## Gráficos
- Panel principal (administrador y personal): gráfico de dona (mascotas por estado) y de barras (solicitudes por estado), con Chart.js.

## Informe en PDF
- Botón "Descargar informe PDF" en **Listados** (`/informes/mascotas`). Se genera sin librerías externas (`app/Support/SimplePdf.php`).

## API propia (solo lectura, pública)
- `GET /api/mascotas` (filtros opcionales: `?especie=Perro&buscar=luna`)
- `GET /api/mascotas/{id}`
- `GET /api/estadisticas`

## API de terceros
- El panel consume la API pública Dog CEO (`https://dog.ceo/api/breeds/image/random`) desde `ExternalApiController`
  y muestra una foto aleatoria en la tarjeta "Compañero del día".
