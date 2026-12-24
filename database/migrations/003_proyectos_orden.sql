-- 003 · v1.5.0 · Orden manual de los proyectos
-- Correr en local y en Railway ANTES de desplegar el backend de la v1.5.0.
-- Es seguro volver a correrla: no borra ni modifica datos existentes.

-- 1 aparece primero. Con el mismo orden, el proyecto más reciente va antes,
-- así que al aplicarla la lista se ve igual que antes hasta que se asignen los números.
ALTER TABLE proyectos ADD COLUMN IF NOT EXISTS orden INTEGER NOT NULL DEFAULT 0;
