<template>
    <div class="carrusel-contenedor">
        <div class="carrusel" tabindex="0" @keydown.left="cambiar(-1)" @keydown.right="cambiar(1)">
            <div class="carrusel-pista" :style="{ transform: `translateX(-${indice * 100}%)` }">
                <div v-for="(img, i) in imagenes" :key="img + i" class="carrusel-slide">
                    <img :src="img" :alt="alt + ' - imagen ' + (i + 1)">
                </div>
            </div>
            <template v-if="imagenes.length > 1">
                <button type="button" class="carrusel-btn izq" aria-label="Anterior" @click="cambiar(-1)"><i class="bi bi-chevron-left"></i></button>
                <button type="button" class="carrusel-btn der" aria-label="Siguiente" @click="cambiar(1)"><i class="bi bi-chevron-right"></i></button>
                <span class="carrusel-contador">{{ indice + 1 }} / {{ imagenes.length }}</span>
            </template>
        </div>
        <div v-if="imagenes.length > 1" class="carrusel-miniaturas">
            <img v-for="(img, i) in imagenes" :key="'m' + i" :src="img" :class="{ activa: i === indice }" :alt="'Miniatura ' + (i + 1)" @click="indice = i">
        </div>
    </div>
</template>

<script>
export default {
    name: 'CarruselImagenes',
    props: {
        imagenes: { type: Array, required: true }, // URLs listas para usarse en <img>
        alt: { type: String, default: 'Imagen' }
    },
    data() {
        return { indice: 0 };
    },
    watch: {
        imagenes() { this.indice = 0; }
    },
    methods: {
        cambiar(dir) {
            const total = this.imagenes.length;
            this.indice = (this.indice + dir + total) % total;
        }
    }
}
</script>

<style scoped>
.carrusel-contenedor {
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #e9ecef;
}
.carrusel {
    position: relative;
    overflow: hidden;
    background: #111;
    outline: none;
}
.carrusel-pista {
    display: flex;
    transition: transform 0.4s ease;
}
.carrusel-slide {
    flex: 0 0 100%;
    height: 420px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.carrusel-slide img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain; /* Se ve la imagen completa, sin recortes */
}
.carrusel-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 40px;
    height: 40px;
    border: none;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.85);
    color: #212529;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    transition: background 0.2s ease;
}
.carrusel-btn:hover { background: #fff; }
.carrusel-btn.izq { left: 12px; }
.carrusel-btn.der { right: 12px; }
.carrusel-contador {
    position: absolute;
    bottom: 10px;
    right: 12px;
    background: rgba(0, 0, 0, 0.6);
    color: #fff;
    font-size: 0.8rem;
    padding: 2px 10px;
    border-radius: 12px;
}
.carrusel-miniaturas {
    display: flex;
    gap: 8px;
    padding: 10px 12px;
    overflow-x: auto;
    background: #f8f9fa;
}
.carrusel-miniaturas img {
    width: 72px;
    height: 48px;
    object-fit: cover;
    border-radius: 6px;
    cursor: pointer;
    opacity: 0.55;
    border: 2px solid transparent;
    transition: opacity 0.2s ease;
}
.carrusel-miniaturas img:hover { opacity: 0.85; }
.carrusel-miniaturas img.activa {
    opacity: 1;
    border-color: #0d6efd;
}
@media (max-width: 576px) {
    .carrusel-slide { height: 240px; }
}
</style>
