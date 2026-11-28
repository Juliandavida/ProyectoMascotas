# Plan de pruebas manuales

Usa tres cuentas: **admin**, **staff** y **adoptante** (ver README). Marca cada caso como ✔ / ✘.

## 1. Acceso y permisos

| # | Caso | Resultado esperado | ✔/✘ |
|---|---|---|---|
| 1.1 | Sin sesión, abrir `/dashboard` | Redirige a `/login` | |
| 1.2 | Registrar una cuenta nueva | Se crea como **adoptante** y entra al panel | |
| 1.3 | Login con contraseña incorrecta | Mensaje de credenciales incorrectas | |
| 1.4 | Adoptante abre `/adopciones`, `/certificados`, `/usuarios`, `/historiales`, `/mascotas` | **403** en todas | |
| 1.5 | Staff abre `/usuarios` | **403** | |
| 1.6 | Menú lateral de cada rol | Solo muestra enlaces permitidos | |
| 1.7 | Adoptante abre el certificado de otro (`/mis-adopciones/ID/certificado`) | **403** | |

## 2. Usuarios (administrador)

| # | Caso | Resultado esperado | ✔/✘ |
|---|---|---|---|
| 2.1 | Buscar por nombre y por correo | Filtra correctamente | |
| 2.2 | Filtrar por rol | Solo ese rol | |
| 2.3 | Cambiar el rol de un adoptante a personal | Se guarda | |
| 2.4 | Admin intenta cambiar su propio rol | Error: no puedes cambiar tu propio rol | |
| 2.5 | Quitar el rol al único administrador | Error: no puedes quitar el último administrador | |

## 3. Mascotas e historial clínico

| # | Caso | Resultado esperado | ✔/✘ |
|---|---|---|---|
| 3.1 | Registrar mascota con foto | Aparece en la lista y en el catálogo | |
| 3.2 | Fecha de nacimiento futura | Error de validación | |
| 3.3 | Buscar y filtrar por estado | Funciona | |
| 3.4 | Subir archivo que no es imagen o > 5 MB | Error de validación | |
| 3.5 | `/historiales` → crear historial a una mascota | Se crea y aparece "Registrado" | |
| 3.6 | Filtro "Sin historial" | Solo mascotas sin historial | |
| 3.7 | Eliminar mascota sin solicitudes | Se elimina | |
| 3.8 | Eliminar mascota con solicitudes activas | Error, no se elimina | |
| 3.9 | Editar mascota → galería → subir 3 fotos a la vez | Las 3 aparecen en la galería | |
| 3.10 | Subir un PDF o un archivo de más de 5 MB | Error de validación, no se sube | |
| 3.11 | Pulsar la estrella en una foto | Esa foto pasa a ser la portada y la anterior ocupa su lugar | |
| 3.12 | Eliminar una foto de la galería | Desaparece (y su archivo se borra) | |
| 3.13 | Llegar a 10 fotos adicionales | Se oculta el formulario y avisa del máximo | |
| 3.14 | Catálogo → ficha de la mascota con varias fotos | Carrusel con flechas e indicadores que funcionan | |
| 3.15 | Ficha de una mascota con una sola foto | Se muestra la foto sin carrusel | |

## 4. Proceso de adopción

| # | Caso | Resultado esperado | ✔/✘ |
|---|---|---|---|
| 4.1 | Adoptante solicita una mascota disponible | Aparece "Pendiente" en *Mis solicitudes* | |
| 4.2 | Experiencia de menos de 10 caracteres | Error en español | |
| 4.3 | Solicitar de nuevo la misma mascota | Mensaje "ya tienes una solicitud activa" | |
| 4.4 | En el catálogo, mascota ya solicitada | Muestra "Ya enviaste una solicitud" | |
| 4.5 | Dos adoptantes solicitan la misma mascota; admin aprueba a uno | La mascota queda *Reservada* y la otra solicitud se rechaza sola | |
| 4.6 | Rechazar con observaciones | El adoptante ve las observaciones | |
| 4.7 | Revisar una solicitud ya revisada (otra pestaña) | Error "ya fue revisada" | |
| 4.8 | Aprobar y luego **Cancelar aprobación** | Mascota vuelve a *Disponible* | |
| 4.9 | Aprobar y **Confirmar entrega** | Mascota *Adoptada*, certificado generado | |
| 4.10 | Editar mascota adoptada | El estado aparece bloqueado | |
| 4.11 | Doble clic rápido en "Enviar solicitud" | Solo se crea una solicitud | |

## 5. Certificados

| # | Caso | Resultado esperado | ✔/✘ |
|---|---|---|---|
| 5.1 | Admin: `/certificados` buscar por código, adoptante, mascota | Filtra | |
| 5.2 | Ver certificado desde Certificados | "Volver" regresa a Certificados | |
| 5.3 | Adoptante ve su certificado | Botón "Volver a mis solicitudes" | |
| 5.4 | Imprimir / guardar como PDF | Los botones no salen en el PDF | |

## 6. Panel y perfil

| # | Caso | Resultado esperado | ✔/✘ |
|---|---|---|---|
| 6.1 | Panel admin/staff | Contadores coinciden con los datos reales | |
| 6.2 | Clic en un contador | Lleva al listado ya filtrado | |
| 6.3 | Panel adoptante | Muestra solo sus solicitudes | |
| 6.4 | Perfil: cambiar nombre y correo | Se guarda | |
| 6.5 | Perfil: correo ya usado por otro | Error | |
| 6.6 | Cambiar contraseña con la actual incorrecta | Error | |
| 6.7 | Cambiar contraseña correctamente y volver a entrar | Funciona con la nueva | |

## 7. Diseño adaptable

Con el navegador en modo responsive (F12 → icono de celular) revisa a **1366 px, 768 px y 390 px**:

| # | Caso | Resultado esperado | ✔/✘ |
|---|---|---|---|
| 7.1 | Menú lateral en celular | Solo íconos, con nombre al dejar el cursor/pulsar | |
| 7.2 | Tablas largas | Se desplazan horizontalmente sin romper la página | |
| 7.3 | Formularios y filtros | Se apilan en una columna | |
| 7.4 | Panel con contadores | 2 por fila en celular | |
| 7.5 | Catálogo y login | Se ven completos sin scroll horizontal | |
