<template>
    <!-- CARGANDO: esqueletos con la forma del contenido -->
    <div v-if="estado === 'cargando'" class="estado-carga" aria-busy="true" aria-live="polite">
        <span class="visually-hidden">Cargando…</span>

        <!-- Tarjetas (proyectos, certificaciones) -->
        <div v-if="variante === 'tarjetas'" class="row g-4">
            <div v-for="n in cantidad" :key="n" class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <div class="esqueleto-img placeholder-glow"><span class="placeholder w-100 h-100"></span></div>
                    <div class="card-body placeholder-glow">
                        <span class="placeholder col-8 mb-3 placeholder-lg"></span>
                        <div class="d-flex gap-2 mb-3">
                            <span class="placeholder col-3"></span>
                            <span class="placeholder col-2"></span>
                            <span class="placeholder col-3"></span>
                        </div>
                        <span class="placeholder col-12"></span>
                        <span class="placeholder col-10"></span>
                        <span class="placeholder col-7"></span>
                        <span class="placeholder col-12 mt-3 placeholder-lg rounded"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista / línea del tiempo -->
        <div v-else class="d-flex flex-column gap-3">
            <div v-for="n in cantidad" :key="n" class="bg-white rounded-3 shadow-sm p-4 placeholder-glow">
                <span class="placeholder col-3 mb-3 rounded-pill"></span>
                <span class="placeholder col-7 placeholder-lg d-block mb-2"></span>
                <span class="placeholder col-5 d-block mb-3"></span>
                <span class="placeholder col-12"></span>
                <span class="placeholder col-9"></span>
            </div>
        </div>

        <p v-if="lento" class="text-center text-muted small mt-4 mb-0">
            <span class="spinner-border spinner-border-sm me-2" role="status"></span>
            Despertando el servidor, puede tardar unos segundos…
        </p>
    </div>

    <!-- ERROR: no se pudo cargar -->
    <div v-else-if="estado === 'error'" class="text-center py-5">
        <i class="bi bi-cloud-slash display-5 d-block mb-3 text-danger opacity-75"></i>
        <p class="fw-semibold mb-1">No fue posible cargar {{ que }}.</p>
        <p class="text-muted small mb-3">El servidor no respondió. Intenta de nuevo en unos segundos.</p>
        <button type="button" class="btn btn-outline-dark btn-sm px-4" @click="$emit('reintentar')">
            <i class="bi bi-arrow-clockwise me-1"></i> Reintentar
        </button>
    </div>

    <!-- VACÍO: cargó bien pero no hay registros -->
    <div v-else-if="estado === 'vacio'" class="text-center text-muted py-5">
        <i class="bi display-5 d-block mb-3 opacity-50" :class="icono"></i>
        {{ mensajeVacio }}
    </div>
</template>

<script>
// Muestra el estado de una sección que carga datos del backend.
// estado: 'cargando' | 'error' | 'vacio'  (cuando hay datos, no se usa este componente)
export default {
    name: 'EstadoCarga',
    props: {
        estado: { type: String, required: true },
        variante: { type: String, default: 'tarjetas' },   // 'tarjetas' | 'lista'
        cantidad: { type: Number, default: 3 },             // cuántos esqueletos mostrar
        que: { type: String, default: 'la información' },   // "No se pudo cargar {que}"
        mensajeVacio: { type: String, default: 'Aún no hay registros.' },
        icono: { type: String, default: 'bi-inbox' },
        lento: { type: Boolean, default: false }            // muestra el aviso de servidor dormido
    },
    emits: ['reintentar']
}
</script>

<style scoped>
.esqueleto-img {
    height: 200px;
}
.esqueleto-img .placeholder {
    display: block;
    cursor: default;
}
.placeholder {
    cursor: default;
}
</style>
