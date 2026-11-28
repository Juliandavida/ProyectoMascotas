# Sistema de gestión de refugio y adopción de mascotas

Aplicación web desarrollada con **Laravel** para administrar un refugio de animales: registro de mascotas con
fotografía, historial clínico, catálogo público, solicitudes de adopción, entrega y certificados de adopción.

## Funcionalidades

| Módulo | Descripción |
|---|---|
| Autenticación | Registro (siempre como adoptante) e inicio/cierre de sesión. |
| Roles | `admin`, `staff` (personal) y `adopter` (adoptante), con control de acceso por middleware. |
| Usuarios (admin) | Listado, búsqueda, filtro por rol y edición. No permite cambiar el propio rol ni dejar el sistema sin administradores. |
| Mascotas | CRUD con foto de portada, **galería de hasta 10 fotos adicionales** (subida múltiple, cambio de portada y eliminación), búsqueda y filtro por estado. |
| Historial clínico | Un historial por mascota, con listado y búsqueda (con/sin historial). |
| Catálogo público | Mascotas disponibles con filtros por especie, sexo, tamaño y nombre; la ficha muestra un carrusel con todas las fotos. |
| Solicitudes de adopción | El adoptante solicita; el refugio aprueba o rechaza (con observaciones). |
| Entrega y certificado | Al confirmar la entrega se genera un certificado con código único, imprimible o exportable a PDF. |
| Panel | Estadísticas para administración y personal; resumen personal para el adoptante. |
| Perfil | Cualquier usuario edita su nombre, correo y contraseña. |

### Reglas de negocio importantes

- Un adoptante **no puede tener dos solicitudes activas** (pendiente, aprobada o adoptada) para la misma mascota.
  Si una fue rechazada, puede volver a intentarlo.
- Al **aprobar** una solicitud, la mascota pasa a *reservada* y las demás solicitudes pendientes de esa mascota se
  **rechazan automáticamente**.
- Una aprobación se puede **cancelar** antes de la entrega: la mascota vuelve a estar disponible.
- Al **confirmar la entrega** la mascota y la solicitud pasan a *adoptada* y se emite el certificado.
- Las operaciones críticas (aprobar, cancelar, entregar, solicitar) se ejecutan en **transacciones con bloqueo de filas**.
- No se puede **eliminar** una mascota con solicitudes pendientes, aprobadas o completadas.
- El estado de una mascota con adopción aprobada o completada **no se puede cambiar manualmente**.
- Un adoptante solo puede ver **sus propios certificados**.

## Permisos por rol

| Sección | Invitado | Adoptante | Personal | Administrador |
|---|:-:|:-:|:-:|:-:|
| Catálogo público | ✔ | ✔ | ✔ | ✔ |
| Solicitar adopción / Mis solicitudes | | ✔ | | |
| Mascotas, historial clínico, solicitudes, certificados | | | ✔ | ✔ |
| Usuarios | | | | ✔ |
| Panel y perfil | | ✔ | ✔ | ✔ |

## Requisitos

- PHP 8.2 o superior y Composer
- Base de datos MySQL/MariaDB (recomendado) o SQLite
- Node.js solo si compilas recursos con Vite (las vistas usan Bootstrap por CDN)

## Instalación

```bash
git clone <URL-DEL-REPOSITORIO> refugio
cd refugio

composer install
cp .env.example .env
php artisan key:generate
```

Configura la base de datos en `.env` y el idioma:

```env
DB_CONNECTION=mysql
DB_DATABASE=refugio
DB_USERNAME=root
DB_PASSWORD=

APP_LOCALE=es
APP_FALLBACK_LOCALE=es
```

Después:

```bash
php artisan migrate
php artisan storage:link                                   # necesario para ver las fotos de las mascotas
php artisan db:seed --class=UsuariosInicialesSeeder        # crea usuarios de ejemplo
php artisan serve
```

Abre <http://127.0.0.1:8000>.

### Usuarios de ejemplo (creados por el seeder)

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@refugio.test | Refugio12345 |
| Personal | personal@refugio.test | Refugio12345 |
| Adoptante | adoptante@refugio.test | Refugio12345 |

> **Cambia estas contraseñas** (desde *Mi perfil*) antes de publicar el sistema. El registro público solo crea
> adoptantes: para crear personal o administradores, un administrador cambia el rol desde *Usuarios*.

## Pruebas

```bash
php artisan test
```

Las pruebas automáticas (`tests/Feature/RefugioTest.php`) cubren permisos por rol, solicitudes duplicadas,
aprobación, entrega, cancelación, certificados, eliminación de mascotas, administración de usuarios y perfil.
El plan de pruebas manuales está en [`docs/PRUEBAS.md`](docs/PRUEBAS.md).

## Estructura principal

```
app/Http/Controllers/
    AuthController.php                  registro e inicio de sesión
    DashboardController.php             panel con estadísticas
    ProfileController.php               perfil del usuario
    AdminUserController.php             administración de usuarios
    PetController.php                   CRUD de mascotas
    PetPhotoController.php              galería de fotos de la mascota
    PublicPetController.php             catálogo público
    ClinicalHistoryController.php       historial clínico
    AdoptionApplicationController.php   solicitudes, entrega y certificados
app/Http/Middleware/CheckRole.php       control de acceso por rol
app/Models/                             User, Pet, PetPhoto, ClinicalHistory, AdoptionApplication, AdoptionCertificate
resources/views/                        vistas Blade (layout con menú lateral por rol)
lang/es/                                mensajes de validación en español
routes/web.php                          rutas
tests/Feature/RefugioTest.php           pruebas automáticas
```

## Evidencias para la entrega

Capturas recomendadas (una por cada punto):

1. Registro e inicio de sesión.
2. Panel del administrador con estadísticas y panel del adoptante.
3. Gestión de usuarios (listado, filtro por rol, edición).
4. Mascotas: listado con filtros, formulario con fotografía y galería de fotos en la edición.
5. Historial clínico: listado y detalle.
6. Catálogo público con filtros y ficha de una mascota con el carrusel de fotos.
7. Solicitud de adopción y mensaje al intentar duplicarla.
8. Revisión de la solicitud (aprobar / rechazar / cancelar aprobación).
9. Confirmación de entrega y certificado generado.
10. "Mis solicitudes" del adoptante con el botón *Ver certificado*.
11. Mi perfil.
12. Resultado de `php artisan test`.
13. Vista en celular (modo responsive del navegador).
