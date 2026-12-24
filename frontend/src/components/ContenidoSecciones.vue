<template>
    <!-- Pinta el texto estructurado ("## Título", párrafos y viñetas) sin usar HTML del administrador -->
    <section v-for="(seccion, i) in secciones" :key="i" class="detalle-seccion">
        <h3 class="detalle-seccion-titulo">{{ seccion.titulo }}</h3>
        <template v-for="(bloque, j) in seccion.bloques" :key="j">
            <p v-if="bloque.tipo === 'parrafo'" class="detalle-texto">{{ bloque.texto }}</p>
            <ul v-else class="detalle-texto">
                <li v-for="(item, k) in bloque.items" :key="k">{{ item }}</li>
            </ul>
        </template>
    </section>
</template>

<script>
export default {
    name: 'ContenidoSecciones',
    props: {
        secciones: { type: Array, required: true } // resultado de parsearSecciones()
    }
}
</script>
