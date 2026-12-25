-- 006 · v1.8.0 · Seguimiento laboral (módulo privado del admin)
-- Correr en local y en Railway ANTES de desplegar el backend de la v1.8.0.
-- Es seguro volver a correrla: no borra ni modifica datos existentes.
-- A diferencia del resto del esquema, estas tablas SÍ usan llaves foráneas:
-- al borrar una empresa se borran sus oportunidades, y con ellas su bitácora.

CREATE TABLE IF NOT EXISTS empresas (
    id_empresa        SERIAL PRIMARY KEY,
    nombre            VARCHAR(150) NOT NULL,
    sitio_web         VARCHAR(255),
    sector            VARCHAR(100),               -- giro: "Logística", "Fintech"
    ubicacion         VARCHAR(120),
    clasificacion     CHAR(1) NOT NULL DEFAULT 'B' CHECK (clasificacion IN ('A', 'B', 'C')),  -- prioridad
    canal_contacto    VARCHAR(80),                -- "LinkedIn", "Correo de RH", "Portal de empleo"
    contacto_nombre   VARCHAR(120),               -- un contacto por empresa
    contacto_puesto   VARCHAR(120),
    contacto_email    VARCHAR(150),
    contacto_telefono VARCHAR(40),
    notas             TEXT,
    creado_en         TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS oportunidades (
    id_oportunidad      SERIAL PRIMARY KEY,
    id_empresa          INTEGER NOT NULL REFERENCES empresas(id_empresa) ON DELETE CASCADE,
    puesto              VARCHAR(150) NOT NULL,
    descripcion         TEXT,
    url_vacante         TEXT,
    salario_min         NUMERIC(10,2),            -- mensual, MXN
    salario_max         NUMERIC(10,2),
    salario_tipo        VARCHAR(10),              -- 'bruto' | 'neto' | NULL si no se conoce
    modalidad           VARCHAR(20),              -- 'Presencial' | 'Híbrido' | 'Remoto'
    ubicacion           VARCHAR(120),
    fuente              VARCHAR(80),              -- "LinkedIn", "OCC", "Referido"
    estado              VARCHAR(30) NOT NULL DEFAULT 'Identificada',
    fecha_postulacion   DATE,
    proximo_seguimiento DATE,
    creado_en           TIMESTAMP NOT NULL DEFAULT NOW(),
    actualizado_en      TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS seguimiento_eventos (
    id_evento        SERIAL PRIMARY KEY,
    id_oportunidad   INTEGER NOT NULL REFERENCES oportunidades(id_oportunidad) ON DELETE CASCADE,
    fecha            DATE NOT NULL DEFAULT CURRENT_DATE,
    tipo             VARCHAR(30) NOT NULL,        -- 'Correo' | 'Llamada' | 'Mensaje' | 'Entrevista' | 'Prueba técnica' | 'Respuesta' | 'Nota'
    descripcion      TEXT,                        -- resultado de la actividad
    siguiente_accion TEXT
);

CREATE INDEX IF NOT EXISTS idx_oportunidades_empresa ON oportunidades (id_empresa);
CREATE INDEX IF NOT EXISTS idx_oportunidades_seguimiento ON oportunidades (proximo_seguimiento);
CREATE INDEX IF NOT EXISTS idx_eventos_oportunidad ON seguimiento_eventos (id_oportunidad);
