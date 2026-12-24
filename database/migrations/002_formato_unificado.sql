-- 002 · v1.4.0 · Formato unificado de proyectos y certificaciones
-- Correr en local y en Railway ANTES de desplegar el backend de la v1.4.0.
-- Es seguro volver a correrla: no borra ni modifica datos existentes.

BEGIN;

-- Proyectos: datos del encabezado del detalle y texto breve de la tarjeta.
-- "descripcion" se conserva y ahora guarda el detalle completo por secciones ("## Título").
ALTER TABLE proyectos
    ADD COLUMN IF NOT EXISTS categoria VARCHAR(60),   -- "Sistema empresarial"
    ADD COLUMN IF NOT EXISTS periodo   VARCHAR(60),   -- "2025 – 2026"
    ADD COLUMN IF NOT EXISTS estado    VARCHAR(40),   -- "En producción"
    ADD COLUMN IF NOT EXISTS resumen   TEXT;          -- texto breve de la tarjeta

-- La imagen por defecto apuntaba a un servicio que ya no existe.
ALTER TABLE proyectos ALTER COLUMN url_imagen DROP DEFAULT;

-- Certificaciones (tabla files): tarjeta y detalle.
ALTER TABLE files
    ADD COLUMN IF NOT EXISTS etiqueta   VARCHAR(60),  -- "C2 Proficient", "Curso completado"
    ADD COLUMN IF NOT EXISTS resumen    TEXT,         -- texto breve de la tarjeta
    ADD COLUMN IF NOT EXISTS duracion   VARCHAR(60),  -- "40 horas"
    ADD COLUMN IF NOT EXISTS evaluacion VARCHAR(100), -- "76/100"
    ADD COLUMN IF NOT EXISTS nivel      VARCHAR(60);  -- "C2"

COMMIT;
