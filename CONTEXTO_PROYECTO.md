# Portafolio Digital — Contexto del proyecto

> Documento de contexto para trabajar el proyecto con Claude (Proyecto de Claude) y para el repositorio.
> Mantener actualizado junto con `CHANGELOG.md`.
> Última actualización: 2026-12-28 · Versión actual: **v1.9.2**

---

## 1. Qué es

Portafolio profesional en línea de **Roberto Alexis Mejía Osorio** (Ingeniero en Software · Backend e Integración de Sistemas).

- **Página pública:** presenta perfil, habilidades, trayectoria, proyectos (con carrusel), casos técnicos, certificaciones y CV.
- **Panel de administración (con login):** permite mantener todo el contenido sin tocar código. Incluye un módulo privado de **seguimiento laboral** (empresas, oportunidades y bitácora) que no se muestra en la página pública.
- **Objetivo:** conseguir oportunidades laborales o clientes y, al mismo tiempo, demostrar habilidades full-stack con un proyecto real desplegado en la nube.

---

## 2. Stack y entornos

| Capa | Tecnología |
|---|---|
| Frontend | Vue 3 + Vite 8, vue-router 5 (history), axios, Bootstrap 5, Bootstrap Icons, SweetAlert2 |
| Backend | PHP 8.2+ sin framework, PDO (pgsql) |
| Base de datos | PostgreSQL |
| Producción | Railway, plan **Free** (5 USD de uso al mes, sin cobro). API: `https://portafolio-digital-production.up.railway.app/`. Servicios: backend PHP + Postgres con `postgres-volume`. Si se acaban los créditos, los servicios se detienen hasta el siguiente mes. |
| BD en producción | PostgreSQL **18** (`postgres-ssl:18`), base `railway`. Con **Serverless** obligatorio en el plan Free: se duerme sin tráfico y el backend reintenta la conexión ~20 s mientras despierta. |

**Arranque local** (dos terminales):

```bash
# Terminal 1 — backend
cd backend
php -S localhost:9000 -t public

# Terminal 2 — frontend
cd frontend
npm install   # solo la primera vez o si cambió package.json
npm run dev   # abrir en http://localhost:5173 (no 127.0.0.1)
```

- El frontend elige la API solo: en `localhost` usa `http://localhost:9000/`, en otro dominio usa Railway (`basePath` en cada componente).
- El frontend en producción está en **Vercel** (`https://portafolio-digital-phi.vercel.app`). `frontend/vercel.json` entrega `index.html` para cualquier ruta sin archivo propio; sin él, abrir o recargar `/admin` o `/login` da 404 (en local lo resuelve Vite).
- El backend usa las variables de Railway (`PGHOST`, `PGPORT`, `PGDATABASE`, `PGUSER`, `PGPASSWORD`). Si no existen, lee `backend/config/local.php`.
- `local.php` es la configuración **de cada PC** (contiene la contraseña local y `jwt_secret`) y Git lo ignora. Plantilla: `local.example.php`.
- La clave que firma los tokens es `JWT_SECRET` en Railway y `jwt_secret` en `local.php` (32 caracteres o más, distinta en cada entorno). Generarla: `php -r "echo bin2hex(random_bytes(32));"`.
- BD local: `personal_projectV2`.

**Preparar una PC nueva:**

1. Instalar Node LTS, PostgreSQL local y las **Command Line Tools de PostgreSQL 18** (en el instalador, solo ese componente; sirven para respaldar Railway).
   - **PHP 8.2+** (en esta configuración: PHP 8.4, ZIP *VS17 x64 Non Thread Safe* de windows.php.net, extraído en `C:\php`):
     ```powershell
     cd C:\php
     copy php.ini-development php.ini
     ```
     En `php.ini` quitar el `;` del inicio de estas líneas:
     ```ini
     extension_dir = "ext"
     extension=pdo_pgsql
     extension=pgsql
     extension=openssl
     extension=mbstring
     ```
     Agregar PHP al PATH del usuario (en **PowerShell**, no en CMD) y abrir una terminal nueva (o reiniciar VS Code):
     ```powershell
     [Environment]::SetEnvironmentVariable("Path", [Environment]::GetEnvironmentVariable("Path","User") + ";C:\php", "User")
     ```
     Verificar: `php -v` y `php -m | findstr pgsql` (deben salir `pdo_pgsql` y `pgsql`). Si falta `libpq.dll`, copiarlo de `C:\Program Files\PostgreSQL\18\bin\` a `C:\php`.
2. `git clone https://NoobMx@github.com/NoobMx/portafolio-digital.git` y, dentro del repo, `git config user.name` / `user.email` **sin `--global`** (la PC tiene también una cuenta de Git laboral).
3. Copiar `backend/config/local.example.php` como `local.php` y poner la contraseña de Postgres de esa PC.
4. Respaldar Railway y cargarlo en local (usar los clientes **18**, PowerShell con `&`):
   ```powershell
   & "C:\Program Files\PostgreSQL\18\bin\pg_dump.exe" -h HOST.proxy.rlwy.net -p PUERTO -U postgres -d railway --no-owner --no-acl -f database\respaldo_railway.sql
   & "C:\Program Files\PostgreSQL\18\bin\createdb.exe" -U postgres personal_projectV2
   & "C:\Program Files\PostgreSQL\18\bin\psql.exe" -U postgres -d personal_projectV2 -f database\respaldo_railway.sql
   ```
   Host y puerto: Railway → Postgres → Connect → Public Network. Los respaldos `database/respaldo_*.sql` no se suben a Git.
5. `cd frontend` → `npm install`.

**Rutina en cualquier PC:** `git pull` al empezar; `git add` / `commit` / `push` al terminar.

---

## 3. Estructura

```
portafolio-digital/
├── backend/
│   ├── composer.json            # php ^8.2, ext-pdo_pgsql
│   ├── config/
│   │   ├── auth.php             # JWT: crearToken(), validarToken(), requerirAuth()
│   │   ├── conexion.php         # clase DataBase -> getConnection() (con reintentos)
│   │   ├── entrada.php          # funciones compartidas del seguimiento laboral (cabeceras, limpieza de datos)
│   │   ├── local.example.php    # plantilla de configuración local
│   │   └── local.php            # config de ESTA PC (ignorado por Git)
│   ├── controllers/AuthController.php
│   ├── models/                  # Proyecto, Experiencia, File, Caso, Usuario, Empresa, Oportunidad, Evento
│   └── public/                  # endpoints (único folder expuesto)
│       ├── auth.php  proyectos.php  experiencia.php  files.php  casos.php  index.php
│       └── empresas.php  oportunidades.php  eventos.php   # seguimiento laboral (privado)
└── frontend/
    └── src/
        ├── main.js  App.vue  router.js  style.css
        ├── sesion.js            # token del login: guardarlo, mandarlo con axios, volver al login en un 401
        ├── utils/secciones.js   # texto estructurado de proyectos ("## Título", párrafos, viñetas)
        └── components/
            ├── EstadoCarga.vue        # estados cargando / vacío / error (reutilizable)
            ├── TarjetaPortafolio.vue  # tarjeta única de proyectos y certificaciones
            ├── ModalDetalle.vue       # ventana de detalle única (encabezado, chips, cuerpo, pie)
            ├── ContenidoSecciones.vue # pinta las secciones del texto estructurado
            ├── CarruselImagenes.vue   # carrusel de la galería
            ├── Portafolio.vue   # vista pública  (ruta /)
            ├── Login.vue        # login          (ruta /login)
            ├── Home.vue         # admin          (ruta /admin, 5 pestañas)
            └── SeguimientoLaboral.vue  # pestaña "Seguimiento laboral" del admin (recibe `basePath`)
database/
├── migrations/                  # SQL numerados (sí se suben a Git)
└── respaldo_*.sql               # respaldos locales (ignorados por Git)
```

Sobrantes por limpiar: tabla `certificaciones` (solo en BDs locales antiguas). Los archivos `_old` se borraron después de la v1.9.0.

---

## 4. API

Sin router: cada archivo de `public/` es un endpoint. Respuestas JSON `{ success, data }` o `{ success, message }`. CORS `*`.

**Autenticación (v1.9.0):** `auth.php` entrega un JWT (HS256, 8 horas). Los endpoints privados llaman a `requerirAuth()` (`config/auth.php`), que lee `Authorization: Bearer <token>` y responde **401** si falta, fue alterado o venció. En los endpoints de contenido público el GET queda abierto y `requerirAuth()` va después del bloque GET; en los marcados **Privado** va al inicio. Siempre después del bloque `OPTIONS`.

| Endpoint | Métodos | Uso |
|---|---|---|
| `auth.php` | POST | `{user, password}` → valida con `password_verify` y devuelve `token` y `user` |
| `proyectos.php` | GET, POST, PUT, DELETE (`?id=`) | CRUD de proyectos: `categoria`, `periodo`, `estado`, `resumen`, `descripcion` por secciones y galería `imagenes` |
| `experiencia.php` | GET (`?id=` opcional), POST; PUT y DELETE vía POST con `_method` | CRUD de trayectoria |
| `files.php` | GET (`?categoria=`, `&single=true`), POST, PUT, DELETE (`?id=`) | CRUD de archivos; en credenciales también `etiqueta`, `resumen`, `duracion`, `evaluacion`, `nivel`, `tipo_credencial`, `area`, `descripcion`, `fecha_inicio`, `fecha_fin`, `url_verificacion`. `url` es opcional en certificaciones y reconocimientos |
| `casos.php` | GET, POST, PUT, DELETE (`?id=`) | CRUD de casos técnicos |
| `empresas.php` | GET, POST, PUT, DELETE (`?id=`) | **Privado.** Empresas objetivo. El GET agrega `total_oportunidades` y `estado_reciente` |
| `oportunidades.php` | GET, POST, PUT, DELETE (`?id=`) | **Privado.** Oportunidades. El GET agrega `empresa`, `clasificacion`, `total_eventos`, `total_entrevistas` y `siguiente_accion` |
| `eventos.php` | GET (`?id_oportunidad=`), POST, DELETE (`?id=`) | **Privado.** Bitácora. El POST acepta además `estado` y `proximo_seguimiento` para actualizar la oportunidad en la misma operación |
| `index.php` | GET | Prueba de conexión |

---

## 5. Base de datos (esquema vigente)

Sin llaves foráneas; tablas independientes. La excepción son las tres del seguimiento laboral (v1.8.0), enlazadas con `ON DELETE CASCADE`.

```sql
CREATE TABLE usuarios (
    id_usuario    SERIAL PRIMARY KEY,
    nickname      VARCHAR(50)  UNIQUE NOT NULL,
    e_mail        VARCHAR(100) UNIQUE NOT NULL,
    name_complete VARCHAR(150) NOT NULL,
    psw           VARCHAR(255) NOT NULL          -- hash bcrypt
);

CREATE TABLE proyectos (
    id_proyecto SERIAL PRIMARY KEY,
    titulo      VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,                   -- detalle completo: texto con secciones "## Título"
    tecnologias VARCHAR(150) NOT NULL,           -- "Vue 3, PHP 8, PostgreSQL"
    url_imagen  VARCHAR(255),                    -- portada (sin valor por defecto desde v1.4.0)
    url_github  VARCHAR(255),
    imagenes    JSONB NOT NULL DEFAULT '[]'::jsonb,  -- galería del carrusel (v1.2.0)
    categoria   VARCHAR(60),                     -- etiqueta de la tarjeta (v1.4.0)
    periodo     VARCHAR(60),                     -- "2025 – 2026" (v1.4.0)
    estado      VARCHAR(40),                     -- "En producción" (v1.4.0)
    resumen     TEXT,                            -- texto breve de la tarjeta (v1.4.0)
    orden       INTEGER NOT NULL DEFAULT 0       -- posición en el portafolio, 1 = primero (v1.5.0)
);

CREATE TABLE files (
    id_file       SERIAL PRIMARY KEY,
    nombre        VARCHAR(150) NOT NULL,
    categoria     VARCHAR(50)  NOT NULL,         -- cv | certificacion | reconocimiento | foto_perfil
    formato       VARCHAR(10)  NOT NULL,         -- pdf | png | jpg
    emisor        VARCHAR(100),
    fecha_emision DATE,
    url           TEXT NOT NULL,                 -- puede ir vacío ('') en credenciales sin documento digitalizado
    url_miniatura TEXT,
    etiqueta      VARCHAR(60),                   -- "C2 Proficient", "Curso completado" (v1.4.0)
    resumen       TEXT,                          -- texto breve de la tarjeta (v1.4.0)
    duracion      VARCHAR(60),                   -- (v1.4.0)
    evaluacion    VARCHAR(100),                  -- (v1.4.0)
    nivel         VARCHAR(60),                   -- (v1.4.0)
    tipo_credencial  VARCHAR(40),                -- "Acreditación", "Curso", "Constancia" (v1.7.0)
    area             VARCHAR(60),                -- grupo del filtro (v1.7.0)
    descripcion      TEXT,                       -- texto del detalle (v1.7.0)
    fecha_inicio     DATE,                       -- periodo cursado (v1.7.0)
    fecha_fin        DATE,
    url_verificacion TEXT                        -- (v1.7.0)
);

CREATE TABLE experiencia (
    id_experiencia      SERIAL PRIMARY KEY,
    tipo                VARCHAR(50)  NOT NULL,   -- experiencia | educacion
    titulo              VARCHAR(150) NOT NULL,
    institucion_empresa VARCHAR(150) NOT NULL,
    fecha_inicio        DATE NOT NULL,
    fecha_fin           DATE,                    -- NULL si es actual
    descripcion         TEXT,
    actual              BOOLEAN DEFAULT FALSE,
    orden               INTEGER DEFAULT 0
);

CREATE TABLE casos_tecnicos (                    -- (v1.6.0)
    id_caso     SERIAL PRIMARY KEY,
    titulo      VARCHAR(150) NOT NULL,
    etiqueta    VARCHAR(60),                     -- "Diagnóstico en producción"
    tecnologias VARCHAR(150),
    descripcion TEXT NOT NULL,                   -- texto plano: párrafos y viñetas ("- ")
    orden       INTEGER NOT NULL DEFAULT 0       -- 1 = primero
);

-- Seguimiento laboral (v1.8.0). Módulo privado del admin.
CREATE TABLE empresas (
    id_empresa        SERIAL PRIMARY KEY,
    nombre            VARCHAR(150) NOT NULL,
    sitio_web         VARCHAR(255),
    sector            VARCHAR(100),
    ubicacion         VARCHAR(120),
    clasificacion     CHAR(1) NOT NULL DEFAULT 'B',  -- prioridad: A | B | C (con CHECK)
    canal_contacto    VARCHAR(80),
    contacto_nombre   VARCHAR(120),                  -- un contacto por empresa
    contacto_puesto   VARCHAR(120),
    contacto_email    VARCHAR(150),
    contacto_telefono VARCHAR(40),
    notas             TEXT,
    creado_en         TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE oportunidades (
    id_oportunidad      SERIAL PRIMARY KEY,
    id_empresa          INTEGER NOT NULL REFERENCES empresas(id_empresa) ON DELETE CASCADE,
    puesto              VARCHAR(150) NOT NULL,
    descripcion         TEXT,
    url_vacante         TEXT,
    salario_min         NUMERIC(10,2),               -- mensual, MXN
    salario_max         NUMERIC(10,2),
    salario_tipo        VARCHAR(10),                 -- bruto | neto | NULL
    modalidad           VARCHAR(20),                 -- Presencial | Híbrido | Remoto
    ubicacion           VARCHAR(120),
    fuente              VARCHAR(80),
    estado              VARCHAR(30) NOT NULL DEFAULT 'Identificada',
    fecha_postulacion   DATE,
    proximo_seguimiento DATE,
    creado_en           TIMESTAMP NOT NULL DEFAULT NOW(),
    actualizado_en      TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE seguimiento_eventos (
    id_evento        SERIAL PRIMARY KEY,
    id_oportunidad   INTEGER NOT NULL REFERENCES oportunidades(id_oportunidad) ON DELETE CASCADE,
    fecha            DATE NOT NULL DEFAULT CURRENT_DATE,
    tipo             VARCHAR(30) NOT NULL,           -- Correo | Llamada | Mensaje | Entrevista | Prueba técnica | Respuesta | Nota
    descripcion      TEXT,
    siguiente_accion TEXT
);

-- Legado: existe solo en BDs locales antiguas, NO en producción (las certificaciones viven en files). Candidata a eliminar.
CREATE TABLE certificaciones ( ... );
```

Reglas de datos:
- CV y foto de perfil: `files.php?categoria=cv|foto_perfil&single=true` devuelve el registro **más reciente** de esa categoría.
- Las imágenes son **URLs** (no se suben archivos). Los links de Google Drive (`/file/d/ID/view`) se convierten a `drive.google.com/thumbnail?id=ID&sz=w800` con `urlImagenDirecta()`.
- Carrusel = `url_imagen` (portada) + `imagenes` (sin repetidas).
- Migraciones: `database/migrations/NNN_descripcion.sql`, con `IF NOT EXISTS` para poder repetirlas. `001` (imagenes) ya está aplicada en local y en Railway; `002` (formato unificado, v1.4.0) también; `003` (orden de proyectos, v1.5.0) también; `004` (casos técnicos, v1.6.0) también; `005` (credenciales, v1.7.0) también; `006` (seguimiento laboral, v1.8.0) se corre antes de desplegar esa versión.
- Los proyectos se listan con `ORDER BY orden ASC, id_proyecto DESC`.

---

## 6. Flujos

1. **Visitante:** `Portafolio.vue` hace 6 GET al cargar (proyectos, CV, experiencia, certificaciones, casos técnicos, foto de perfil).
2. **Login:** `Login.vue` → POST `auth.php` → `guardarSesion()` guarda el token y `{id, nickname, name}` en `localStorage` → `/admin`.
3. **Admin:** `Home.vue` con pestañas Proyectos / Experiencia / Archivos / Casos técnicos / Seguimiento laboral (esta última en `SeguimientoLaboral.vue`, que carga sus datos al abrirse).
4. **Protección de `/admin`:** el router revisa con `haySesion()` que exista un token sin vencer (solo para decidir la pantalla). Quien valida de verdad es el servidor: cada petición lleva el token y, si responde 401, `sesion.js` borra la sesión y manda a `/login`.

---

## 7. Convenciones de UI (admin)

- Encabezado de cada pestaña: `container mt-5 pt-2` → `h2.h3.fw-bold.text-dark.mb-1` + subtítulo `p.text-muted.small` + botón a la derecha.
- Botón de alta: `btn btn-add-project shadow-sm fw-medium px-4` con `<i class="bi bi-plus-lg me-2">`.
- Modal de proyecto: `modal-lg`, botón para maximizar (`modal-fullscreen`).

## 7.1 Estados de carga (v1.3.0)

- Toda sección que pide datos al backend maneja 4 estados: `cargando` → `listo` | `vacio` | `error`.
- Vista pública: `<EstadoCarga :estado="estado.X" variante="tarjetas|lista" :lento="servidorLento" que="..." mensaje-vacio="..." icono="bi-..." @reintentar="cargarX" />`, y el contenido real con `v-else` cuando el estado es `listo`.
- Admin: filas esqueleto (`placeholder-glow`) en el `<tbody>` y `EstadoCarga estado="error"` dentro de una fila con `colspan`.
- Carga centralizada en `cargarSeccion()` (pública) y `cargarTabla()` (admin): solo muestran esqueleto si la lista está vacía y usan `timeout: 45000`.
- Aviso "Despertando el servidor…" tras 4 s (Railway Free duerme backend y BD).
- Los errores del backend llegan en `response.data.message`.

## 7.2 Formato unificado de tarjetas y detalle (v1.4.0)

- Proyectos y certificaciones usan `TarjetaPortafolio` (imagen 16:9, título, etiqueta, meta, resumen de 3 renglones, acción) y `ModalDetalle` (título, meta, chips, secciones, pie con botón principal + Cerrar). Cualquier catálogo nuevo debe reutilizarlos.
- Etiqueta azul = categoría de proyecto; verde = etiqueta de certificación. Tema claro.
- Detalle de proyecto: estructura fija definida en `SECCIONES_PROYECTO` (`utils/secciones.js`): Descripción general, Mi contribución, Implementación, Resultados, Galería y referencias. Solo se muestran las secciones con texto.
- La descripción se guarda en `proyectos.descripcion` como texto plano con encabezados `## Título`; renglones que empiezan con `- ` son viñetas. **Nunca se usa `v-html`** ni se guarda HTML. El admin edita cada sección en su propio campo (`separarSecciones` / `unirSecciones`).
- Texto sin encabezados (proyectos anteriores) = "Descripción general". Sin `resumen`, la tarjeta usa el primer párrafo.
- **Credenciales** (v1.7.0): sección "Certificaciones y formación complementaria". Todas viven en `files` con `categoria = 'certificacion'`; se distinguen por `tipo_credencial` y se agrupan y filtran por `area` (orden fijo en `AREAS_CREDENCIAL`, `Portafolio.vue`). Tarjeta: "Tipo · Institución" y "Fecha · Duración"; la etiqueta solo para resultados relevantes (p. ej. "C2 Proficient"); las puntuaciones van solo en el detalle. Fechas con precisión de mes.
- Tarjetas de proyecto: segundo renglón "Periodo · Estado".
- **Casos técnicos** (v1.6.0): franja opcional entre Proyectos y Certificaciones, con tarjetas anchas de texto (sin imagen ni ventana de detalle). Si no hay casos o falla la carga, la franja no se muestra. La descripción usa `bloquesDeTexto()` (párrafos y viñetas, sin encabezados).

## 7.3 Seguimiento laboral (v1.8.0)

- Tres niveles: **empresa → oportunidades → bitácora**. El estado vive en la oportunidad; la empresa muestra el de su oportunidad más reciente ("Identificada" si no tiene ninguna).
- Estados: Identificada, Investigando, Contactada, Postulada, Entrevista, Evaluación técnica, Oferta, Rechazada, Descartada, Sin respuesta. Los tres últimos son **cerrados**: no cuentan como activos ni aparecen en "Próximos seguimientos".
- Las listas de estados, modalidades y tipos de actividad están en dos lugares que deben coincidir: constantes de `models/Oportunidad.php` y `models/Evento.php` (validación) y constantes al inicio de `SeguimientoLaboral.vue`.
- Indicadores: "Postulaciones" = oportunidades con fecha de postulación o en estado Postulada, Entrevista, Evaluación técnica u Oferta. "Entrevistas" = actividades de tipo Entrevista en las bitácoras.
- Los filtros se aplican en el navegador (no hay parámetros de filtro en la API).
- `SeguimientoLaboral.vue` repite los estilos de tabla y botones de `Home.vue` porque allá están con `scoped`.

---

## 8. Pendientes / deuda técnica (backlog)

| # | Prioridad | Tema |
|---|---|---|
| 1 | Media | Autenticación resuelta en la v1.9.0 (JWT). Queda: `auth.php` acepta intentos de login ilimitados, y un token no se puede revocar antes de sus 8 horas (salvo cambiando `JWT_SECRET`, que cierra todas las sesiones). |
| 3 | Media | La contraseña local ya salió del código (v1.2.1), pero **sigue en el historial de Git** → cambiarla en la PC original y/o hacer privado el repo. |
| 4 | Media | URL de la API repetida en 3 componentes → `import.meta.env.VITE_API_URL`. |
| 5 | Baja | Borrar la tabla `certificaciones` de las BDs locales antiguas. |
| 7 | Media | Respaldo de Railway hecho (2026-12-16). Pendiente evaluar migración (Vercel/Netlify + Neon/Supabase). |
| 8 | Media | `npm install` reporta 8 vulnerabilidades (7 high, 1 critical). Revisar con `npm audit`; **no** usar `--force`. |
---

## 9. Cómo documentar cada cambio (instrucciones para Claude)

En cada sesión de trabajo:

1. Leer este archivo y `CHANGELOG.md` antes de proponer cambios.
2. Explicar qué se va a hacer y mostrar los bloques de código modificados.
3. Al terminar, agregar una entrada a `CHANGELOG.md` con:
   - Versión según SemVer: **MAJOR** (cambio que rompe), **MINOR** (función nueva), **PATCH** (corrección).
   - Fecha (AAAA-MM-DD).
   - Secciones: `Agregado`, `Cambiado`, `Corregido`, `Eliminado`, `Base de datos`, `Despliegue`.
   - Archivos tocados.
4. Si cambia la BD: crear un SQL numerado (`database/migrations/NNN_descripcion.sql`), agregarlo a la sección 5 de este documento y avisar que debe correrse **en local y en Railway antes** de desplegar el backend.
5. Actualizar el backlog (sección 8) y la versión actual al inicio de este documento.
6. Sugerir el mensaje de commit (`feat:`, `fix:`, `refactor:`, `docs:`, `chore:`) y el tag (`git tag vX.Y.Z`).
