-- 005 · v1.7.0 · Certificaciones y formación complementaria
-- Correr en local y en Railway ANTES de desplegar el backend de la v1.7.0.
-- Es seguro volver a correrla: no borra ni modifica datos existentes.

-- Todas las credenciales siguen en "files" con categoria = 'certificacion'.
-- Duración, evaluación y nivel ya existen desde la migración 002.
ALTER TABLE files
    ADD COLUMN IF NOT EXISTS tipo_credencial  VARCHAR(40),  -- "Acreditación", "Curso", "Constancia"
    ADD COLUMN IF NOT EXISTS area             VARCHAR(60),  -- grupo del filtro: "Idiomas", "Formación tecnológica"
    ADD COLUMN IF NOT EXISTS descripcion      TEXT,         -- texto del detalle: párrafos y viñetas ("- ")
    ADD COLUMN IF NOT EXISTS fecha_inicio     DATE,         -- periodo cursado (opcional)
    ADD COLUMN IF NOT EXISTS fecha_fin        DATE,
    ADD COLUMN IF NOT EXISTS url_verificacion TEXT;         -- enlace para verificar la credencial (opcional)
