<template>
    <!-- Ventana de detalle única para proyectos y certificaciones -->
    <div class="modal fade show d-block detalle-fondo" tabindex="-1" role="dialog" aria-modal="true" :aria-label="titulo" @click.self="$emit('cerrar')">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable detalle-dialogo">
            <div class="modal-content border-0 shadow-lg">
                <header class="detalle-encabezado">
                    <div class="flex-grow-1">
                        <h2 class="detalle-titulo">{{ titulo }}</h2>
                        <p v-if="meta" class="detalle-meta">{{ meta }}</p>
                        <div v-if="chips.length" class="d-flex flex-wrap gap-2 mt-2">
                            <span v-for="chip in chips" :key="chip" class="detalle-chip">{{ chip }}</span>
                        </div>
                    </div>
                    <button ref="cerrar" type="button" class="btn-close ms-3" aria-label="Cerrar" @click="$emit('cerrar')"></button>
                </header>

                <div class="modal-body detalle-cuerpo">
                    <slot />
                </div>

                <footer class="modal-footer border-0 pt-0">
                    <slot name="pie" />
                    <button type="button" class="btn btn-light border px-4" @click="$emit('cerrar')">Cerrar</button>
                </footer>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ModalDetalle',
    props: {
        titulo: { type: String, required: true },
        meta: { type: String, default: '' },      // "Categoría · Periodo · Estado" o "Institución · Fecha"
        chips: { type: Array, default: () => [] } // tecnologías
    },
    emits: ['cerrar'],
    mounted() {
        document.body.style.overflow = 'hidden';
        document.addEventListener('keydown', this.alPresionar);
        this.$refs.cerrar.focus();
    },
    beforeUnmount() {
        document.body.style.overflow = '';
        document.removeEventListener('keydown', this.alPresionar);
    },
    methods: {
        alPresionar(evento) {
            if (evento.key === 'Escape') this.$emit('cerrar');
        }
    }
}
</script>

<style scoped>
.detalle-fondo { background: rgba(0, 0, 0, 0.6); }
.detalle-dialogo { max-width: 960px; }
@media (max-width: 992px) {
    .detalle-dialogo { max-width: none; margin: 0.75rem; }
}
.detalle-encabezado {
    display: flex;
    align-items: flex-start;
    padding: 1.5rem 1.75rem 1.25rem;
    border-bottom: 1px solid #e9ecef;
}
.detalle-titulo {
    font-size: 1.4rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    color: #212529;
}
.detalle-meta {
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 0;
}
.detalle-chip {
    font-size: 0.78rem;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 6px;
    background: #f1f3f5;
    color: #343a40;
}
.detalle-cuerpo { padding: 1.5rem 1.75rem; }

/* Las secciones del contenido (vienen por slot) comparten jerarquía */
.detalle-cuerpo :deep(.detalle-seccion) { margin-bottom: 1.5rem; }
.detalle-cuerpo :deep(.detalle-seccion:last-child) { margin-bottom: 0; }
.detalle-cuerpo :deep(.detalle-seccion-titulo) {
    font-size: 1rem;
    font-weight: 700;
    color: #212529;
    margin-bottom: 0.5rem;
}
.detalle-cuerpo :deep(.detalle-texto) {
    color: #343a40;
    white-space: pre-line;
    margin-bottom: 0.5rem;
}
.detalle-cuerpo :deep(ul.detalle-texto) {
    white-space: normal;
    padding-left: 1.25rem;
}
</style>
