// Texto estructurado de los proyectos.
// La descripción se guarda como texto plano con encabezados "## Título":
//
//   ## Descripción general
//   Qué problema resuelve...
//
//   ## Mi contribución
//   - Punto uno
//   - Punto dos
//
// Nunca se guarda ni se interpreta HTML: los componentes de Vue pintan
// cada bloque como texto, así que es seguro por diseño.

export const SECCIONES_PROYECTO = [
    { clave: 'general', titulo: 'Descripción general', ayuda: 'Qué problema resuelve y en qué contexto se utiliza.' },
    { clave: 'contribucion', titulo: 'Mi contribución', ayuda: 'Qué desarrollaste, qué reestructuraste y qué responsabilidades asumiste.' },
    { clave: 'implementacion', titulo: 'Implementación', ayuda: 'Componentes técnicos y funcionalidades importantes.' },
    { clave: 'resultados', titulo: 'Resultados', ayuda: 'Métricas verificables y alcance real.' },
    { clave: 'referencias', titulo: 'Galería y referencias', ayuda: 'Notas sobre las capturas, documentación pública o repositorio.' }
];

const ENCABEZADO = /^##\s+(.+?)\s*$/;
const VINETA = /^\s*[-•*]\s+(.*)$/;

const normalizar = (texto) => texto.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();

function claveDeTitulo(titulo) {
    const buscado = normalizar(titulo);
    const seccion = SECCIONES_PROYECTO.find(s => normalizar(s.titulo) === buscado);
    return seccion ? seccion.clave : null;
}

// Divide el texto en secciones crudas: [{ titulo, texto }]
// Lo que esté antes del primer encabezado cuenta como "Descripción general".
function dividir(texto) {
    const secciones = [];
    let actual = { titulo: SECCIONES_PROYECTO[0].titulo, lineas: [] };
    for (const linea of (texto || '').replace(/\r\n/g, '\n').split('\n')) {
        const encabezado = linea.match(ENCABEZADO);
        if (encabezado) {
            secciones.push(actual);
            actual = { titulo: encabezado[1], lineas: [] };
        } else {
            actual.lineas.push(linea);
        }
    }
    secciones.push(actual);
    return secciones
        .map(s => ({ titulo: s.titulo, texto: s.lineas.join('\n').trim() }))
        .filter(s => s.texto);
}

// Convierte el texto de una sección en bloques: párrafos y listas con viñetas
function bloquesDe(texto) {
    const bloques = [];
    let parrafo = [];
    let lista = [];
    const cerrar = () => {
        if (parrafo.length) bloques.push({ tipo: 'parrafo', texto: parrafo.join('\n') });
        if (lista.length) bloques.push({ tipo: 'lista', items: lista });
        parrafo = [];
        lista = [];
    };
    for (const linea of texto.split('\n')) {
        const vineta = linea.match(VINETA);
        if (vineta) {
            if (parrafo.length) cerrar();
            lista.push(vineta[1]);
        } else if (!linea.trim()) {
            cerrar();
        } else {
            if (lista.length) cerrar();
            parrafo.push(linea.trim());
        }
    }
    cerrar();
    return bloques;
}

// Texto libre sin secciones (casos técnicos): solo párrafos y viñetas
export function bloquesDeTexto(texto) {
    return bloquesDe((texto || '').replace(/\r\n/g, '\n').trim());
}

// Para la vista pública: [{ clave, titulo, bloques }]
export function parsearSecciones(texto) {
    return dividir(texto).map(s => ({
        clave: claveDeTitulo(s.titulo),
        titulo: s.titulo,
        bloques: bloquesDe(s.texto)
    }));
}

// Para el formulario del admin: { general, contribucion, implementacion, resultados, referencias }
// Un encabezado que no sea de la estructura fija se conserva dentro de "Descripción general".
export function separarSecciones(texto) {
    const campos = Object.fromEntries(SECCIONES_PROYECTO.map(s => [s.clave, '']));
    for (const seccion of dividir(texto)) {
        const clave = claveDeTitulo(seccion.titulo);
        if (clave) {
            campos[clave] = [campos[clave], seccion.texto].filter(Boolean).join('\n\n');
        } else {
            campos.general = [campos.general, `## ${seccion.titulo}\n${seccion.texto}`].filter(Boolean).join('\n\n');
        }
    }
    return campos;
}

// Del formulario del admin al texto que se guarda en la base de datos
export function unirSecciones(campos) {
    return SECCIONES_PROYECTO
        .map(s => ({ titulo: s.titulo, texto: (campos[s.clave] || '').trim() }))
        .filter(s => s.texto)
        .map(s => `## ${s.titulo}\n${s.texto}`)
        .join('\n\n');
}

// Primer párrafo de la descripción general: respaldo cuando el proyecto no tiene resumen
export function primerParrafo(texto) {
    const general = parsearSecciones(texto)[0];
    const bloque = general && general.bloques[0];
    if (!bloque) return '';
    return bloque.tipo === 'parrafo' ? bloque.texto.replace(/\n/g, ' ') : bloque.items.join(' · ');
}
