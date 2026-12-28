# Changelog — Portafolio Digital

Formato basado en [Keep a Changelog](https://keepachangelog.com/es-ES/1.1.0/) y versionado [SemVer](https://semver.org/lang/es/).

---

## [Sin publicar]

### Pendiente
- Límite de intentos en el login (`auth.php` acepta intentos ilimitados).
- Mover la URL de la API a `VITE_API_URL`.
- Borrar la tabla `certificaciones` de las BDs locales antiguas.

---

## [1.9.2] — 2026-12-28

### Corregido
- Producción: abrir o recargar directamente `/admin` o `/login` daba 404 en Vercel. `frontend/vercel.json` entrega `index.html` para esas rutas y Vue Router decide qué mostrar.

### Despliegue
- 2026-12-28: configurada la variable `JWT_SECRET` en Railway; el login con JWT ya funciona en producción.

### Archivos
- Nuevo: `frontend/vercel.json`

---

## [1.9.1] — 2026-12-24

### Eliminado
- Archivos sobrantes `backend/models/File_old.php`, `frontend/src/components/Home_old.vue` y `Portafolio_old.vue`, y el código anterior que había quedado comentado en `router.js`, `Home.vue` y `Login.vue`.

---

## [1.9.0] — 2026-12-24

### Agregado
- **Autenticación de la API con JWT** (HS256, sin librerías). El login entrega un token con vigencia de 8 horas y el servidor lo exige en cada petición privada; antes el login solo se revisaba en el navegador.
- `backend/config/auth.php`: `crearToken()`, `validarToken()` y `requerirAuth()`, que responde 401 si el token falta, fue alterado o ya venció. Solo acepta el algoritmo HS256.
- `frontend/src/sesion.js`: guarda el token, lo manda en la cabecera `Authorization: Bearer` de todas las peticiones de axios y regresa al login cuando el servidor responde 401.

### Cambiado
- **Seguimiento laboral** (`empresas.php`, `oportunidades.php`, `eventos.php`): todo exige sesión, también la lectura.
- **Contenido público** (`proyectos.php`, `files.php`, `casos.php`, `experiencia.php`): la lectura sigue abierta; crear, editar y eliminar exigen sesión.
- Entrar a `/admin` sin sesión, o con el token vencido, lleva a `/login` (antes a la página pública).

### Eliminado
- `backend/public/files_old.php`: era un endpoint antiguo que seguía expuesto (salió en el commit de la v1.8.0).

### Despliegue
- Variable `JWT_SECRET` en Railway (32 caracteres o más), **antes** de subir el backend. En local, `'jwt_secret'` en `backend/config/local.php`. Sin la clave, el login responde 500.
- Al desplegar hay que iniciar sesión de nuevo: las sesiones anteriores no tienen token.

### Archivos
- Nuevos: `backend/config/auth.php`, `frontend/src/sesion.js`
- Modificados: `backend/controllers/AuthController.php`, `backend/config/local.example.php`, `backend/public/proyectos.php`, `files.php`, `casos.php`, `experiencia.php`, `empresas.php`, `oportunidades.php`, `eventos.php`, `frontend/src/main.js`, `router.js`, `components/Login.vue`, `components/Home.vue`

---

## [1.8.0] — 2026-12-24

### Agregado
- **Seguimiento laboral:** quinta pestaña del panel de administración, privada (no aparece en la página pública). Lleva las empresas objetivo, las oportunidades de cada una y la bitácora de contactos.
- **Empresas:** nombre, sitio web, sector, ubicación, prioridad A/B/C, canal de contacto, un contacto (nombre, puesto, correo, teléfono) y notas. Su estado es el de su oportunidad más reciente; sin oportunidades aparece como "Identificada".
- **Oportunidades:** puesto, descripción, enlace de la vacante, salario mínimo y máximo (bruto, neto o sin definir), modalidad, ubicación, fuente, estado, fecha de postulación y próximo seguimiento. Estados: Identificada, Investigando, Contactada, Postulada, Entrevista, Evaluación técnica, Oferta, Rechazada, Descartada, Sin respuesta.
- **Bitácora por oportunidad:** cada actividad (Correo, Llamada, Mensaje, Entrevista, Prueba técnica, Respuesta, Nota) guarda fecha, resultado y siguiente acción. Al registrarla se puede cambiar el estado de la oportunidad y la fecha del próximo seguimiento; al pasar a "Postulada" se anota la fecha de postulación si no había una.
- **Próximos seguimientos:** lista de oportunidades activas con fecha de seguimiento, de la más urgente a la más lejana, con aviso de vencidos.
- **Indicadores:** empresas, oportunidades activas, postulaciones y entrevistas.
- **Filtros:** búsqueda por texto, prioridad, estado (incluye "Solo activas"), modalidad, fuente y salario mínimo.

### Cambiado
- La barra del admin se pliega en pantallas menores a 1200 px (antes 992 px) para que quepan las cinco pestañas en un renglón.
- Encabezado de la página pública: el título pasa de "Desarrollador Full-Stack" a **"Ingeniero en Software | Backend e Integración de Sistemas"** y el texto introductorio habla de soluciones para sistemas empresariales, integración de aplicaciones y automatización de procesos.

### Base de datos
`database/migrations/006_seguimiento_laboral.sql` — correr en local y en Railway **antes** de desplegar el backend. Crea `empresas`, `oportunidades` y `seguimiento_eventos`. Son las primeras tablas con llaves foráneas (`ON DELETE CASCADE`): borrar una empresa borra sus oportunidades y la bitácora de cada una.

### Seguridad
- Los tres endpoints nuevos quedan **sin autenticación**, igual que el resto de la API. No cargar datos reales en producción hasta que la API exija sesión o token (pendiente a cargo de Roberto).

### Archivos
- Nuevos: `database/migrations/006_seguimiento_laboral.sql`, `backend/config/entrada.php`, `backend/models/Empresa.php`, `backend/models/Oportunidad.php`, `backend/models/Evento.php`, `backend/public/empresas.php`, `backend/public/oportunidades.php`, `backend/public/eventos.php`, `frontend/src/components/SeguimientoLaboral.vue`
- Modificados: `frontend/src/components/Home.vue`, `frontend/src/components/Portafolio.vue`

---

## [1.7.0] — 2026-12-24

### Agregado
- La sección pasa a llamarse **"Certificaciones y formación complementaria"** y tiene **filtros por área** (Todas, Idiomas, Formación tecnológica, Otras áreas de formación) con el número de credenciales de cada una. Los filtros solo aparecen si hay más de un área.
- Credenciales agrupadas por área y, dentro de cada una, de la más reciente a la más antigua.
- Tarjeta de credencial: "Tipo · Institución" y "Fecha de emisión · Duración". Las puntuaciones quedan solo en el detalle.
- Detalle de credencial: descripción propia (párrafos y viñetas), tipo, nivel, puntuación, duración, periodo cursado y botón "Verificar credencial".
- Admin de archivos: Tipo de credencial, Área, Descripción para el detalle, periodo cursado y URL de verificación.
- Tarjetas de proyecto: segundo renglón con "Periodo · Estado".

### Cambiado
- El enlace al documento es **opcional** en certificaciones y reconocimientos (sigue siendo obligatorio para CV y foto de perfil). Sin enlace, no se muestra "Ver documento original".
- Las fechas largas se escriben "Junio de 2022".
- El título de la tarjeta reserva dos renglones para que todas midan lo mismo aunque el título sea largo.

### Base de datos
`database/migrations/005_credenciales.sql` — correr en local y en Railway **antes** de desplegar el backend:
```sql
ALTER TABLE files
    ADD COLUMN IF NOT EXISTS tipo_credencial  VARCHAR(40),
    ADD COLUMN IF NOT EXISTS area             VARCHAR(60),
    ADD COLUMN IF NOT EXISTS descripcion      TEXT,
    ADD COLUMN IF NOT EXISTS fecha_inicio     DATE,
    ADD COLUMN IF NOT EXISTS fecha_fin        DATE,
    ADD COLUMN IF NOT EXISTS url_verificacion TEXT;
```
Duración, puntuación (`evaluacion`) y nivel ya existían desde la migración 002, como texto ("42 horas", "8.67/10").

### Contenido (producción)
- 2026-12-24: publicado el caso técnico "Bloqueo recurrente de la tienda en línea de Odoo 17".
- 2026-12-24: cargadas 6 credenciales: EF SET Certificate (Idiomas); Programación con Python, Tester y Evaluador de procesos (Formación tecnológica); Desarrollador de contenido digital y Creación de modelos 3D (Otras áreas de formación). Se borraron las dos de ejemplo (Inglés B2 de Cambridge y PHP 8 de Udemy).

### Archivos
- Nuevo: `database/migrations/005_credenciales.sql`
- Modificados: `Portafolio.vue`, `Home.vue`, `TarjetaPortafolio.vue`, `backend/models/File.php`, `backend/public/files.php`

---

## [1.6.0] — 2026-12-24

### Agregado
- **Casos técnicos:** franja propia en la vista pública, entre Proyectos y Certificaciones, para problemas concretos resueltos en producción. Cada caso muestra título, etiqueta, tecnologías y descripción (párrafos y viñetas). La franja solo aparece si hay al menos un caso.
- Admin: pestaña "Casos técnicos" para crear, editar, ordenar y eliminar casos.
- API `casos.php` (GET, POST, PUT, DELETE) y modelo `Caso.php`.

### Base de datos
`database/migrations/004_casos_tecnicos.sql` — correr en local y en Railway **antes** de desplegar el backend:
```sql
CREATE TABLE IF NOT EXISTS casos_tecnicos (
    id_caso     SERIAL PRIMARY KEY,
    titulo      VARCHAR(150) NOT NULL,
    etiqueta    VARCHAR(60),
    tecnologias VARCHAR(150),
    descripcion TEXT NOT NULL,
    orden       INTEGER NOT NULL DEFAULT 0
);
```

### Archivos
- Nuevos: `backend/models/Caso.php`, `backend/public/casos.php`, `database/migrations/004_casos_tecnicos.sql`
- Modificados: `Portafolio.vue`, `Home.vue`, `frontend/src/utils/secciones.js`

---

## [1.5.0] — 2026-12-24

### Agregado
- **Orden manual de los proyectos:** campo "Orden" en el admin (1 aparece primero). La vista pública y la tabla del admin se ordenan por ese número; con el mismo orden, el más reciente va antes. Un proyecto nuevo se propone al final.
- La tabla de proyectos del admin muestra el orden en lugar del ID.

### Cambiado
- El resumen de la tarjeta muestra hasta **tres renglones** (antes dos) en proyectos y certificaciones; todas las tarjetas siguen midiendo lo mismo.
- Límite del resumen en el admin: 240 caracteres (antes 160).

### Base de datos
`database/migrations/003_proyectos_orden.sql` — correr en local y en Railway **antes** de desplegar el backend:
```sql
ALTER TABLE proyectos ADD COLUMN IF NOT EXISTS orden INTEGER NOT NULL DEFAULT 0;
```

### Contenido (producción)
- 2026-12-24: cargadas las redacciones definitivas de los 6 proyectos (4 actualizados, 2 nuevos: Portfolio Digital y Migración de bases de datos).

### Archivos
- Nuevo: `database/migrations/003_proyectos_orden.sql`
- Modificados: `Home.vue`, `TarjetaPortafolio.vue`, `backend/models/Proyecto.php`, `backend/public/proyectos.php`

---

## [1.4.0] — 2026-12-24

### Agregado
- **Formato visual unificado** para proyectos y certificaciones: misma tarjeta (`TarjetaPortafolio.vue`) y misma ventana de detalle (`ModalDetalle.vue`).
- Tarjeta: imagen 16:9, título, etiqueta de categoría, información secundaria, resumen de dos renglones y acción "Ver detalles →" / "Ver credencial →". Todas miden lo mismo.
- Detalle de proyecto con estructura fija: encabezado (Categoría · Periodo · Estado y tecnologías) y secciones Descripción general, Mi contribución, Implementación, Resultados y Galería y referencias (con el carrusel).
- Detalle de certificación: institución, fecha de emisión, duración, evaluación, nivel, vista previa y botón "Ver documento original".
- Texto estructurado: la descripción se guarda como texto plano con encabezados `## Título`; párrafos y viñetas (`- `) se pintan con componentes de Vue, sin HTML (`utils/secciones.js`, `ContenidoSecciones.vue`).
- Admin de proyectos: Categoría, Periodo, Estado, Resumen para la tarjeta y un campo por cada sección del detalle.
- Admin de archivos: Etiqueta, Nivel, Duración, Evaluación y Resumen (solo para certificaciones y reconocimientos).
- Carpeta `database/migrations/` con las migraciones numeradas.

### Cambiado
- El carrusel pasó a su propio componente (`CarruselImagenes.vue`) y se muestra dentro de "Galería y referencias".
- Si un proyecto o certificación no tiene imagen (o no carga), la tarjeta muestra un ícono en lugar de una imagen externa de relleno.
- Los proyectos anteriores siguen funcionando: su descripción aparece como "Descripción general" y, mientras no tengan resumen, la tarjeta usa el inicio de la descripción.

### Corregido
- Guardar un archivo sin fecha de emisión ya no falla (se guarda como `NULL`).

### Base de datos
`database/migrations/002_formato_unificado.sql` — correr en local y en Railway **antes** de desplegar el backend:
```sql
ALTER TABLE proyectos
    ADD COLUMN IF NOT EXISTS categoria VARCHAR(60),
    ADD COLUMN IF NOT EXISTS periodo   VARCHAR(60),
    ADD COLUMN IF NOT EXISTS estado    VARCHAR(40),
    ADD COLUMN IF NOT EXISTS resumen   TEXT;
ALTER TABLE proyectos ALTER COLUMN url_imagen DROP DEFAULT;
ALTER TABLE files
    ADD COLUMN IF NOT EXISTS etiqueta   VARCHAR(60),
    ADD COLUMN IF NOT EXISTS resumen    TEXT,
    ADD COLUMN IF NOT EXISTS duracion   VARCHAR(60),
    ADD COLUMN IF NOT EXISTS evaluacion VARCHAR(100),
    ADD COLUMN IF NOT EXISTS nivel      VARCHAR(60);
```

### Archivos
- Nuevos: `frontend/src/utils/secciones.js`, `frontend/src/components/TarjetaPortafolio.vue`, `ModalDetalle.vue`, `ContenidoSecciones.vue`, `CarruselImagenes.vue`, `database/migrations/001_proyectos_imagenes.sql`, `002_formato_unificado.sql`
- Modificados: `Portafolio.vue`, `Home.vue`, `backend/models/Proyecto.php`, `File.php`, `backend/public/proyectos.php`, `files.php`

---

## [1.3.1] — 2026-12-24

### Corregido
- Experiencia: editar un registro desde el admin creaba un **duplicado** y eliminar fallaba. `experiencia.php` ahora atiende `_method: PUT` y `_method: DELETE` (como los manda `Home.vue`) usando `update()` y `delete()` del modelo, que ya existían.

### Archivos
- `backend/public/experiencia.php`

---

## [1.3.0] — 2026-12-16

### Agregado
- Componente reutilizable `EstadoCarga.vue` con tres estados: **cargando** (esqueletos con la forma del contenido), **vacío** (ícono + mensaje) y **error** (mensaje + botón "Reintentar").
- Vista pública: estados de carga en Trayectoria, Proyectos y Certificaciones. Si el backend tarda más de 4 s, aparece "Despertando el servidor, puede tardar unos segundos…".
- Botón de CV con estado "Cargando CV…"; si no hay CV registrado, el botón no se muestra.
- Admin: filas esqueleto mientras cargan las tablas y fila de error con "Reintentar". Al recargar después de guardar no vuelve a mostrar el esqueleto.
- Login: botón "Verificando…" con spinner mientras responde el servidor y aviso de servidor despertando.

### Corregido
- Login: muestra el mensaje que envía el backend (`message`), por ejemplo "El servicio se está iniciando…", en lugar del genérico.
- El mensaje "Aún no hay certificaciones" ya no aparece mientras se están cargando.
- Peticiones con tiempo límite de 45 s: si el servidor no responde, se muestra el estado de error en lugar de cargar sin fin.

### Archivos
- `frontend/src/components/EstadoCarga.vue` (nuevo), `Portafolio.vue`, `Home.vue`, `Login.vue`

---

## [1.2.1] — 2026-12-16

### Corregido
- Conexión a la BD con reintentos (hasta ~20 s) para esperar a que Postgres despierte en Railway Free. Si la contraseña o la BD son incorrectas, falla de inmediato.
- El error de conexión ya no expone la dirección interna de la BD; el detalle va a los logs del servidor.

### Cambiado
- Configuración local por PC en `backend/config/local.php` (ignorado por Git). Plantilla: `local.example.php`. La contraseña local ya no está en el código.
- `.gitignore` en la raíz del repo (`local.php` y respaldos de BD).

### Despliegue
- 2026-12-15: Railway cambiado del plan de prueba al plan Free (5 USD de uso al mes).
- 2026-12-15: Postgres había quedado detenido al terminar la prueba; se volvió a desplegar ("Deploy database"). Datos intactos en `postgres-volume`.
- 2026-12-16: Railway Free no permite desactivar Serverless en Postgres (requiere plan de pago); se resuelve con los reintentos de conexión.

---

## [1.2.0] — 2026-10-26

### Agregado
- Carrusel de imágenes en el modal de detalle de proyecto: flechas, contador, miniaturas y teclado.
- Indicador de cantidad de imágenes en la tarjeta del proyecto.
- Galería del carrusel en el admin: agregar por URL, reordenar con flechas y quitar.

### Cambiado
- Botones "Nuevo Registro" y "Agregar Archivo" con el estilo de "Nuevo Proyecto" (`btn-add-project`).
- Encabezados de las pestañas Experiencia y Archivos igualados al de Proyectos (título, subtítulo, contenedor y espaciado).
- Título "Gestionar Experiencia y Educación" → "Experiencia y Educación".

### Base de datos
```sql
ALTER TABLE proyectos ADD COLUMN imagenes JSONB NOT NULL DEFAULT '[]'::jsonb;
```
Correr en local y en Railway **antes** de desplegar el backend.

### Archivos
- `backend/models/Proyecto.php`, `backend/public/proyectos.php`
- `frontend/src/components/Portafolio.vue`, `frontend/src/components/Home.vue`

---

## [1.1.0] — 2026-10-26

### Agregado
- Modal de detalle de proyecto ("Ver más") en la vista pública.
- Foto de perfil administrable: categoría `foto_perfil` en `files` y conversión automática de links de Google Drive.
- Botón para maximizar el modal de proyectos en el admin.

### Cambiado
- Tarjetas de proyectos de tamaño uniforme: imagen de 200px, título en 2 líneas, descripción en 3 líneas, máximo 3 tecnologías visibles.
- Modal de proyectos del admin más ancho (`modal-lg`); descripción con más renglones.
- La foto de perfil siempre se ve circular y del mismo tamaño.

### Corregido
- `backend/public/index.php`: usaba `$database` en lugar de `$db`.

### Archivos
- `frontend/src/components/Portafolio.vue`, `frontend/src/components/Home.vue`, `backend/public/index.php`

---

## [1.0.0] — 2026-10 (primer despliegue)

### Agregado
- Primera versión en producción (Railway).
- Vista pública, login y panel de administración (proyectos, experiencia y archivos).
- `conexion.php` con variables de entorno de Railway y valores locales de respaldo.
