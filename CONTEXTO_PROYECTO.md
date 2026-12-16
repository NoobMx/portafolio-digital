# Portafolio Digital — Contexto del proyecto

> Documento de contexto para trabajar el proyecto con Claude (Proyecto de Claude) y para el repositorio.
> Mantener actualizado junto con `CHANGELOG.md`.
> Última actualización: 2026-12-15 · Versión actual: **v1.2.0**

---

## 1. Qué es

Portafolio profesional en línea de **Roberto Alexis Mejía Osorio** (Desarrollador Full-Stack).

- **Página pública:** presenta perfil, habilidades, trayectoria, proyectos (con carrusel), certificaciones y CV.
- **Panel de administración (con login):** permite mantener todo el contenido sin tocar código.
- **Objetivo:** conseguir oportunidades laborales o clientes y, al mismo tiempo, demostrar habilidades full-stack con un proyecto real desplegado en la nube.

---

## 2. Stack y entornos

| Capa | Tecnología |
|---|---|
| Frontend | Vue 3 + Vite 8, vue-router 5 (history), axios, Bootstrap 5, Bootstrap Icons, SweetAlert2 |
| Backend | PHP 8.2+ sin framework, PDO (pgsql) |
| Base de datos | PostgreSQL |
| Producción | Railway, plan **Free** (5 USD de uso al mes, sin cobro). API: `https://portafolio-digital-production.up.railway.app/`. Servicios: backend PHP + Postgres con `postgres-volume`. Si se acaban los créditos, los servicios se detienen hasta el siguiente mes. |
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
- El backend usa las variables de Railway (`PGHOST`, `PGPORT`, `PGDATABASE`, `PGUSER`, `PGPASSWORD`). Si no existen, usa los valores locales fijos en `backend/config/conexion.php`.
- BD local: `personal_projectV2`.

---

## 3. Estructura

```
portafolio-digital/
├── backend/
│   ├── composer.json            # php ^8.2, ext-pdo_pgsql
│   ├── config/conexion.php      # clase DataBase -> getConnection()
│   ├── controllers/AuthController.php
│   ├── models/                  # Proyecto, Experiencia, File, Usuario
│   └── public/                  # endpoints (único folder expuesto)
│       ├── auth.php  proyectos.php  experiencia.php  files.php  index.php
└── frontend/
    └── src/
        ├── main.js  App.vue  router.js  style.css
        └── components/
            ├── Portafolio.vue   # vista pública  (ruta /)
            ├── Login.vue        # login          (ruta /login)
            └── Home.vue         # admin          (ruta /admin, 3 pestañas)
```

Sobrantes por limpiar: `Home_old.vue`, `Portafolio_old.vue`, `models/File_old.php`, `public/files_old.php`, `config/conexion_local.php` (si sigue), tabla `certificaciones`.

---

## 4. API

Sin router: cada archivo de `public/` es un endpoint. Respuestas JSON `{ success, data }` o `{ success, message }`. CORS `*`.

| Endpoint | Métodos | Uso |
|---|---|---|
| `auth.php` | POST | `{user, password}` → valida con `password_verify` |
| `proyectos.php` | GET, POST, PUT, DELETE (`?id=`) | CRUD de proyectos + galería `imagenes` |
| `experiencia.php` | GET (`?id=` opcional), POST | Listar y crear |
| `files.php` | GET (`?categoria=`, `&single=true`), POST, PUT, DELETE (`?id=`) | CRUD de archivos |
| `index.php` | GET | Prueba de conexión |

---

## 5. Base de datos (esquema vigente)

Sin llaves foráneas; tablas independientes.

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
    descripcion TEXT NOT NULL,
    tecnologias VARCHAR(150) NOT NULL,           -- "Vue 3, PHP 8, PostgreSQL"
    url_imagen  VARCHAR(255) DEFAULT 'https://via.placeholder.com/300x200',  -- portada
    url_github  VARCHAR(255),
    imagenes    JSONB NOT NULL DEFAULT '[]'::jsonb  -- galería del carrusel (v1.2.0)
);

CREATE TABLE files (
    id_file       SERIAL PRIMARY KEY,
    nombre        VARCHAR(150) NOT NULL,
    categoria     VARCHAR(50)  NOT NULL,         -- cv | certificacion | reconocimiento | foto_perfil
    formato       VARCHAR(10)  NOT NULL,         -- pdf | png | jpg
    emisor        VARCHAR(100),
    fecha_emision DATE,
    url           TEXT NOT NULL,
    url_miniatura TEXT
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

-- Legado: creada pero sin uso (las certificaciones viven en files). Candidata a eliminar.
CREATE TABLE certificaciones ( ... );
```

Reglas de datos:
- CV y foto de perfil: `files.php?categoria=cv|foto_perfil&single=true` devuelve el registro **más reciente** de esa categoría.
- Las imágenes son **URLs** (no se suben archivos). Los links de Google Drive (`/file/d/ID/view`) se convierten a `drive.google.com/thumbnail?id=ID&sz=w800` con `urlImagenDirecta()`.
- Carrusel = `url_imagen` (portada) + `imagenes` (sin repetidas).

---

## 6. Flujos

1. **Visitante:** `Portafolio.vue` hace 5 GET al cargar (proyectos, CV, experiencia, certificaciones, foto de perfil).
2. **Login:** `Login.vue` → POST `auth.php` → guarda `{id, nickname, name}` en `localStorage` → `/admin`.
3. **Admin:** `Home.vue` con pestañas Proyectos / Experiencia / Archivos.
4. **Protección de `/admin`:** solo revisa `localStorage` (no hay token ni sesión en servidor).

---

## 7. Convenciones de UI (admin)

- Encabezado de cada pestaña: `container mt-5 pt-2` → `h2.h3.fw-bold.text-dark.mb-1` + subtítulo `p.text-muted.small` + botón a la derecha.
- Botón de alta: `btn btn-add-project shadow-sm fw-medium px-4` con `<i class="bi bi-plus-lg me-2">`.
- Modal de proyecto: `modal-lg`, botón para maximizar (`modal-fullscreen`).

---

## 8. Pendientes / deuda técnica (backlog)

| # | Prioridad | Tema |
|---|---|---|
| 1 | Alta | **API sin autenticación**: POST/PUT/DELETE abiertos en producción. Agregar token o sesión. |
| 2 | Alta | **Experiencia**: `experiencia.php` solo crea. Editar desde el admin probablemente duplica y eliminar falla. Agregar PUT y DELETE y ajustar `Home.vue`. (Sin verificar) |
| 3 | Media | Contraseña local fija en `conexion.php` y en el historial de Git → mover a `.env` y cambiar contraseña. |
| 4 | Media | URL de la API repetida en 3 componentes → `import.meta.env.VITE_API_URL`. |
| 5 | Baja | Limpiar archivos `_old`, `conexion_local.php` y tabla `certificaciones`. |
| 6 | Baja | Organizar migraciones SQL en `database/migrations/`. |
| 7 | Alta | Sacar respaldo de la BD de Railway con `pg_dump` y evaluar migración (Vercel/Netlify + Neon/Supabase). |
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
