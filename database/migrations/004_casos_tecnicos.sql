-- 004 · v1.6.0 · Casos técnicos
-- Correr en local y en Railway ANTES de desplegar el backend de la v1.6.0.
-- Es seguro volver a correrla: no borra ni modifica datos existentes.

CREATE TABLE IF NOT EXISTS casos_tecnicos (
    id_caso     SERIAL PRIMARY KEY,
    titulo      VARCHAR(150) NOT NULL,
    etiqueta    VARCHAR(60),                -- "Diagnóstico en producción"
    tecnologias VARCHAR(150),               -- "Odoo 17, Python"
    descripcion TEXT NOT NULL,              -- texto plano: párrafos y viñetas ("- ")
    orden       INTEGER NOT NULL DEFAULT 0  -- 1 = primero
);
