-- 001 · v1.2.0 · Galería del carrusel de proyectos
-- Ya aplicada en local y en Railway. Se conserva como registro; es seguro volver a correrla.

ALTER TABLE proyectos ADD COLUMN IF NOT EXISTS imagenes JSONB NOT NULL DEFAULT '[]'::jsonb;
