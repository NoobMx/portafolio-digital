<template>
    <!-- Tarjeta única para proyectos y certificaciones: mismas proporciones, jerarquía y acción -->
    <article class="tarjeta card h-100 border-0 shadow-sm" @click="$emit('abrir')">
        <div class="tarjeta-img">
            <img v-if="imagen && !imagenRota" :src="imagen" :alt="titulo" loading="lazy" @error="imagenRota = true">
            <div v-else class="tarjeta-img-vacia"><i class="bi" :class="iconoVacio"></i></div>
            <span v-if="contador > 1" class="tarjeta-contador"><i class="bi bi-images me-1"></i>{{ contador }}</span>
        </div>

        <div class="card-body d-flex flex-column">
            <h3 class="tarjeta-titulo clamp-2">{{ titulo }}</h3>
            <!-- Cada renglón reserva su espacio aunque venga vacío: así todas las tarjetas miden lo mismo -->
            <div class="tarjeta-fila-etiqueta">
                <span v-if="etiqueta" class="tarjeta-etiqueta" :class="'etiqueta-' + colorEtiqueta">{{ etiqueta }}</span>
            </div>
            <p class="tarjeta-meta clamp-1">{{ meta }}</p>
            <p class="tarjeta-meta clamp-1">{{ meta2 }}</p>
            <p class="tarjeta-resumen clamp-3">{{ resumen }}</p>
            <button type="button" class="tarjeta-accion mt-auto" @click.stop="$emit('abrir')">
                {{ accion }} <span aria-hidden="true">→</span>
            </button>
        </div>
    </article>
</template>

<script>
export default {
    name: 'TarjetaPortafolio',
    props: {
        imagen: { type: String, default: '' },
        titulo: { type: String, required: true },
        etiqueta: { type: String, default: '' },          // categoría del proyecto o nivel de la certificación
        colorEtiqueta: { type: String, default: 'azul' }, // 'azul' | 'verde'
        meta: { type: String, default: '' },              // información secundaria: "Python · Odoo" o "Curso · Tecnológico de Monterrey"
        meta2: { type: String, default: '' },             // segundo renglón: "2025 – 2026 · En producción" o "Junio de 2026 · 42 horas"
        resumen: { type: String, default: '' },
        accion: { type: String, default: 'Ver detalles' },
        contador: { type: Number, default: 0 },           // número de imágenes (se muestra si hay más de una)
        iconoVacio: { type: String, default: 'bi-image' }
    },
    emits: ['abrir'],
    data() {
        return { imagenRota: false };
    },
    watch: {
        imagen() { this.imagenRota = false; }
    }
}
</script>

<style scoped>
.tarjeta {
    border-radius: 14px;
    overflow: hidden;
    cursor: pointer;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.tarjeta:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.12) !important;
}
.tarjeta-img {
    position: relative;
    flex-shrink: 0;
    aspect-ratio: 16 / 9;
    background-color: #eef0f3;
}
/* La imagen se recorta al marco 16:9; nunca cambia el alto de la tarjeta */
.tarjeta-img img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.tarjeta-img-vacia {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: #adb5bd;
}
.tarjeta-contador {
    position: absolute;
    right: 10px;
    bottom: 10px;
    background: rgba(33, 37, 41, 0.8);
    color: #fff;
    font-size: 0.75rem;
    padding: 2px 8px;
    border-radius: 6px;
}
.tarjeta-titulo {
    font-size: 1.1rem;
    font-weight: 700;
    line-height: 1.3;
    min-height: 2.6em; /* dos renglones: un título largo no cambia el alto de la tarjeta */
    color: #212529;
    margin-bottom: 0.5rem;
}
.tarjeta-fila-etiqueta {
    min-height: 1.6rem;
    margin-bottom: 0.5rem;
}
.tarjeta-etiqueta {
    display: inline-block;
    font-size: 0.78rem;
    font-weight: 600;
    padding: 2px 10px;
    border-radius: 6px;
}
.etiqueta-azul { background: #e7f1ff; color: #0a58ca; }
.etiqueta-verde { background: #e3f6ec; color: #146c43; }
.tarjeta-meta {
    font-size: 0.82rem;
    line-height: 1.5;
    min-height: 1.5em;
    color: #6c757d;
    margin-bottom: 0;
}
.tarjeta-resumen {
    margin-top: 0.35rem;
    font-size: 0.95rem;
    line-height: 1.5;
    min-height: 4.5em; /* tres renglones */
    color: #343a40;
    margin-bottom: 0.75rem;
}
.tarjeta-accion {
    align-self: flex-start;
    background: none;
    border: none;
    padding: 0;
    font-size: 0.9rem;
    font-weight: 500;
    color: #0d6efd;
}
.tarjeta-accion:hover { text-decoration: underline; }
.tarjeta-accion:focus-visible { outline: 2px solid #0d6efd; outline-offset: 3px; border-radius: 4px; }
.clamp-1,
.clamp-2,
.clamp-3 {
    display: -webkit-box;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.clamp-1 { -webkit-line-clamp: 1; line-clamp: 1; }
.clamp-2 { -webkit-line-clamp: 2; line-clamp: 2; }
.clamp-3 { -webkit-line-clamp: 3; line-clamp: 3; }
</style>
