<template>
    <div>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="#">Mi Portafolio Profesional</a>

                <div class="navbar-nav ms-auto">
                    <router-link to="/login" class="btn btn-outline-light btn-sm">Admin</router-link>
                </div>
            </div>
        </nav>

        <div class="bg-light py-5 border-bottom mb-5">
            <div class="container py-5">
                <div class="row align-items-center">
                    <div class="col-lg-6 text-center text-lg-start mb-4 mb-lg-0">
                        <p class="text-primary fw-bold mb-1">¡Hola Mundo! Mi nombre es:</p>
                        <h1 class="display-4 fw-bold mb-3">ROBERTO ALEXIS MEJIA OSORIO</h1>
                        <h2 class="h4 fw-light text-muted mb-4">Desarrollador Full-Stack</h2>
                        <p class="lead mb-4">
                            Construyo aplicaciones web modernas, conectando interfaces interactivas e intuitivas con bases de datos robustas y seguras.
                        </p>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                            <a href="#proyectos" class="btn btn-primary btn-lg px-4 me-md-2">Ver Proyectos</a>
                            <!-- Botón dinámico del CV usando la tabla files -->
                            <a v-if="urlCV" :href="urlCV" target="_blank" class="btn btn-outline-secondary btn-lg px-4">Ver / Descargar CV</a>
                            <button v-else-if="cargandoCV" type="button" class="btn btn-outline-secondary btn-lg px-4" disabled>
                                <span class="spinner-border spinner-border-sm me-2" role="status"></span>Cargando CV…
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-6 text-center">
                        <img 
                            :src="urlFotoPerfil"
                            alt="Mi Foto de Perfil"
                            class="foto-perfil shadow-lg rounded-circle"
                        >
                    </div>
                </div>
            </div>
        </div>

        <div class="container mb-5 py-4">
            <div class="row g-5">
                <div class="col-md-6">
                    <h3 class="fw-bold mb-3 border-bottom pb-2">Sobre Mí</h3>
                    <p class="text-justify">
                        Soy un apasionado de la tecnología y el desarrollo de software. Mi viaje en la programación comenzó con la curiosidad de entender cómo funcionaban las aplicaciones que usaba a diario, lo que me llevó a estudiar y especializarme en el entorno Full-Stack.
                    </p>
                    <p class="text-justify">
                        Me enfoco en escribir código limpio, eficiente y escalable. Disfruto resolver problemas lógicos complejos en el backend tanto como diseñar interfaces fluidas y agradables para el usuario en el frontend. Siempre estoy buscando aprender nuevas herramientas y adoptar las mejores prácticas de la industria.
                    </p>
                </div>

                <div class="col-md-6">
                    <h3 class="fw-bold mb-3 border-bottom pb-2">Habilidades Técnicas</h3>
                    <p class="text-muted small mb-3">Estas son las tecnologías con las que trabajo habitualmente en mis proyectos:</p>
                    <div class="mb-3">
                        <h5 class="h6 fw-bold text-secondary">Frontend:</h5>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-primary px-3 py-2 fs-6 shadow-sm">Vue.js 3</span>
                            <span class="badge bg-dark px-3 py-2 fs-6 shadow-sm" style="background-color: #563d7c !important;">Bootstrap 5</span>
                            <span class="badge bg-warning text-dark px-3 py-2 fs-6 shadow-sm">JavaScript (ES6+)</span>
                            <span class="badge bg-info text-dark px-3 py-2 fs-6 shadow-sm">HTML5 & CSS3</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <h5 class="h6 fw-bold text-secondary">Backend & Bases de Datos:</h5>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-dark px-3 py-2 fs-6 shadow-sm" style="background-color: #777bb4 !important;">PHP 8</span>
                            <span class="badge bg-secondary px-3 py-2 fs-6 shadow-sm" style="background-color: #336791 !important;">PostgreSQL</span>
                            <span class="badge bg-success px-3 py-2 fs-6 shadow-sm">Node.js</span>
                            <span class="badge bg-light text-dark border px-3 py-2 fs-6 shadow-sm">PDO SQL</span>
                        </div>
                    </div>

                    <div>
                        <h5 class="h6 fw-bold text-secondary">Herramientas & Entorno:</h5>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-dark px-3 py-2 fs-6 shadow-sm">Git & GitHub</span>
                            <span class="badge bg-info text-dark px-3 py-2 fs-6 shadow-sm">Postman</span>
                            <span class="badge bg-primary px-3 py-2 fs-6 shadow-sm" style="background-color: #007acc !important;">VS Code</span>
                        </div>
                    </div>
                </div>

                <section id="trayectoria" class="py-5 bg-light">
                    <div class="container py-4">
                        <h2 class="text-center fw-bold mb-5">Mi Trayectoria</h2>
                        
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <EstadoCarga
                                    v-if="estado.experiencia !== 'listo'"
                                    :estado="estado.experiencia"
                                    variante="lista"
                                    :lento="servidorLento"
                                    que="la trayectoria"
                                    mensaje-vacio="Aún no hay trayectoria registrada."
                                    icono="bi-briefcase"
                                    @reintentar="cargarExperiencia"
                                />
                                <div v-else class="timeline">
                                    <!-- Aquí está tu Experiencia y Educación intacta -->
                                    <div class="timeline-item" v-for="item in listaExperiencia" :key="item.id_experiencia">
                                        <div class="timeline-icon" :class="item.tipo === 'experiencia' ? 'bg-primary' : 'bg-success'">
                                            <i class="bi" :class="item.tipo === 'experiencia' ? 'bi-briefcase-fill' : 'bi-mortarboard-fill'"></i>
                                        </div>
                                        <div class="timeline-content shadow-sm">
                                            <span class="badge rounded-pill text-bg-dark mb-2">
                                                {{ formatearFecha(item.fecha_inicio) }} - {{ item.actual ? 'Presente' : formatearFecha(item.fecha_fin) }}
                                            </span>
                                        <h4 class="fw-bold mb-1">{{ item.titulo }}</h4>
                                        <h6 class="text-muted mb-3"><i class="bi bi-building me-1"></i> {{ item.institucion_empresa }}</h6>
                                        <p class="mb-0 text-secondary">{{ item.descripcion }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <div id="proyectos" class="container mb-5 pt-4">
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="border-bottom pb-2">Proyectos Destacados</h2>
                </div>
            </div>

            <EstadoCarga
                v-if="estado.proyectos !== 'listo'"
                :estado="estado.proyectos"
                variante="tarjetas"
                :lento="servidorLento"
                que="los proyectos"
                mensaje-vacio="Aún no hay proyectos publicados."
                icono="bi-folder2-open"
                @reintentar="cargarProyectos"
            />
            <div v-else class="row g-4">
                <div v-for="proyecto in listaProyectos" :key="proyecto.id_proyecto" class="col-12 col-md-6 col-lg-4">
                    <TarjetaPortafolio
                        :imagen="urlImagenDirecta(proyecto.url_imagen)"
                        :titulo="proyecto.titulo"
                        :etiqueta="proyecto.categoria || ''"
                        color-etiqueta="azul"
                        :meta="tecnologiasLista(proyecto.tecnologias).join(' · ')"
                        :resumen="resumenProyecto(proyecto)"
                        accion="Ver detalles"
                        :contador="imagenesProyecto(proyecto).length"
                        icono-vacio="bi-code-square"
                        @abrir="proyectoSeleccionado = proyecto"
                    />
                </div>
            </div>
        </div>

        <!-- CASOS TÉCNICOS: franja opcional, solo aparece si hay casos registrados -->
        <div v-if="listaCasos.length" id="casos" class="container mb-5 pt-4">
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="border-bottom pb-2">Casos técnicos</h2>
                    <p class="text-muted mb-0">Problemas concretos que diagnostiqué y resolví en sistemas en producción.</p>
                </div>
            </div>

            <div class="row g-4">
                <div v-for="caso in listaCasos" :key="caso.id_caso" class="col-12" :class="{ 'col-lg-6': listaCasos.length > 1 }">
                    <article class="caso h-100">
                        <div class="caso-icono"><i class="bi bi-tools"></i></div>
                        <div class="flex-grow-1">
                            <h3 class="caso-titulo">{{ caso.titulo }}</h3>
                            <div v-if="caso.etiqueta" class="mb-2">
                                <span class="caso-etiqueta">{{ caso.etiqueta }}</span>
                            </div>
                            <p v-if="caso.tecnologias" class="caso-meta">{{ tecnologiasLista(caso.tecnologias).join(' · ') }}</p>
                            <template v-for="(bloque, i) in bloquesDeTexto(caso.descripcion)" :key="i">
                                <p v-if="bloque.tipo === 'parrafo'" class="caso-texto">{{ bloque.texto }}</p>
                                <ul v-else class="caso-texto caso-lista">
                                    <li v-for="(item, k) in bloque.items" :key="k">{{ item }}</li>
                                </ul>
                            </template>
                        </div>
                    </article>
                </div>
            </div>
        </div>

        <!-- NUEVA SECCIÓN: CERTIFICACIONES Y CATÁLOGO -->
        <div id="certificaciones" class="container mb-5 pt-4">
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="border-bottom pb-2">Certificaciones y Credenciales</h2>
                </div>
            </div>

            <EstadoCarga
                v-if="estado.certificaciones !== 'listo'"
                :estado="estado.certificaciones"
                variante="tarjetas"
                :lento="servidorLento"
                que="las certificaciones"
                mensaje-vacio="Aún no hay certificaciones registradas."
                icono="bi-patch-exclamation"
                @reintentar="cargarCertificaciones"
            />
            <div v-else class="row g-4">
                <div v-for="cert in listaCertificaciones" :key="cert.id_file" class="col-12 col-md-6 col-lg-4">
                    <TarjetaPortafolio
                        :imagen="urlImagenDirecta(cert.url_miniatura)"
                        :titulo="cert.nombre"
                        :etiqueta="cert.etiqueta || ''"
                        color-etiqueta="verde"
                        :meta="[cert.emisor, formatearFechaLarga(cert.fecha_emision)].filter(Boolean).join(' · ')"
                        :resumen="cert.resumen || ''"
                        accion="Ver credencial"
                        icono-vacio="bi-patch-check"
                        @abrir="certSeleccionada = cert"
                    />
                </div>
            </div>
        </div>

        <!-- DETALLE DE PROYECTO -->
        <ModalDetalle
            v-if="proyectoSeleccionado"
            :titulo="proyectoSeleccionado.titulo"
            :meta="[proyectoSeleccionado.categoria, proyectoSeleccionado.periodo, proyectoSeleccionado.estado].filter(Boolean).join(' · ')"
            :chips="tecnologiasLista(proyectoSeleccionado.tecnologias)"
            @cerrar="proyectoSeleccionado = null"
        >
            <ContenidoSecciones :secciones="seccionesProyecto" />

            <section v-if="tieneGaleria" class="detalle-seccion">
                <h3 class="detalle-seccion-titulo">Galería y referencias</h3>
                <template v-for="(bloque, i) in referenciasProyecto" :key="i">
                    <p v-if="bloque.tipo === 'parrafo'" class="detalle-texto">{{ bloque.texto }}</p>
                    <ul v-else class="detalle-texto">
                        <li v-for="(item, k) in bloque.items" :key="k">{{ item }}</li>
                    </ul>
                </template>
                <CarruselImagenes
                    v-if="imagenesDetalle.length"
                    class="mt-3"
                    :imagenes="imagenesDetalle.map(urlImagenDirecta)"
                    :alt="proyectoSeleccionado.titulo"
                />
            </section>

            <template #pie>
                <a v-if="proyectoSeleccionado.url_github" :href="proyectoSeleccionado.url_github" target="_blank" rel="noopener" class="btn btn-dark px-4">
                    <i class="bi bi-github me-1"></i> Ver repositorio
                </a>
            </template>
        </ModalDetalle>

        <!-- DETALLE DE CERTIFICACIÓN -->
        <ModalDetalle
            v-if="certSeleccionada"
            :titulo="certSeleccionada.nombre"
            :meta="[certSeleccionada.emisor, formatearFechaLarga(certSeleccionada.fecha_emision)].filter(Boolean).join(' · ')"
            :chips="certSeleccionada.etiqueta ? [certSeleccionada.etiqueta] : []"
            @cerrar="certSeleccionada = null"
        >
            <section v-if="certSeleccionada.resumen" class="detalle-seccion">
                <h3 class="detalle-seccion-titulo">Descripción</h3>
                <p class="detalle-texto">{{ certSeleccionada.resumen }}</p>
            </section>

            <section v-if="datosCertificacion.length" class="detalle-seccion">
                <h3 class="detalle-seccion-titulo">Datos de la credencial</h3>
                <dl class="detalle-datos">
                    <div v-for="dato in datosCertificacion" :key="dato.nombre">
                        <dt>{{ dato.nombre }}</dt>
                        <dd>{{ dato.valor }}</dd>
                    </div>
                </dl>
            </section>

            <section v-if="certSeleccionada.url_miniatura" class="detalle-seccion">
                <h3 class="detalle-seccion-titulo">Vista previa</h3>
                <img :src="urlImagenDirecta(certSeleccionada.url_miniatura)" :alt="certSeleccionada.nombre" class="detalle-vista-previa">
            </section>

            <template #pie>
                <a :href="certSeleccionada.url" target="_blank" rel="noopener" class="btn btn-dark px-4">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Ver documento original
                </a>
            </template>
        </ModalDetalle>

    </div>
</template>

<script>
import axios from 'axios';
import EstadoCarga from './EstadoCarga.vue';
import TarjetaPortafolio from './TarjetaPortafolio.vue';
import ModalDetalle from './ModalDetalle.vue';
import ContenidoSecciones from './ContenidoSecciones.vue';
import CarruselImagenes from './CarruselImagenes.vue';
import { parsearSecciones, primerParrafo, bloquesDeTexto } from '../utils/secciones.js';

// Si el backend tarda más de esto, se muestra el aviso de "despertando el servidor"
const MS_AVISO_LENTO = 4000;
// Tiempo máximo de espera por petición antes de mostrar el error con "Reintentar"
const MS_TIMEOUT = 45000;

export default {
    name: 'AppPortafolio',
    components: { EstadoCarga, TarjetaPortafolio, ModalDetalle, ContenidoSecciones, CarruselImagenes },
    data() {
        return {
            listaProyectos: [],
            //basePath: 'http://localhost:9000/',
            basePath: window.location.hostname === 'localhost' 
                ? 'http://localhost:9000/' 
                : 'https://portafolio-digital-production.up.railway.app/',
            urlCV: '',
            cargandoCV: true,
            // Estado de cada sección: 'cargando' | 'listo' | 'vacio' | 'error'
            estado: {
                proyectos: 'cargando',
                experiencia: 'cargando',
                certificaciones: 'cargando'
            },
            servidorLento: false,
            temporizadorLento: null,
            nombreCompleto: 'Cargando...',
            listaExperiencia: [],
            listaCertificaciones: [], // Nueva lista para el catálogo
            listaCasos: [],           // Casos técnicos (franja opcional)
            proyectoSeleccionado: null, // Proyecto abierto en el detalle
            certSeleccionada: null,     // Certificación abierta en el detalle
            urlFotoPerfil: 'https://ui-avatars.com/api/?name=Roberto+Mejia&size=400&background=0d6efd&color=fff&rounded=true' // Respaldo si no hay foto en la BD
        }
    },
    computed: {
        imagenesDetalle() {
            return this.proyectoSeleccionado ? this.imagenesProyecto(this.proyectoSeleccionado) : [];
        },
        // Secciones de la descripción, sin "Galería y referencias" (esa se pinta junto al carrusel)
        seccionesProyecto() {
            return parsearSecciones(this.proyectoSeleccionado?.descripcion).filter(s => s.clave !== 'referencias');
        },
        referenciasProyecto() {
            const seccion = parsearSecciones(this.proyectoSeleccionado?.descripcion).find(s => s.clave === 'referencias');
            return seccion ? seccion.bloques : [];
        },
        tieneGaleria() {
            return this.imagenesDetalle.length > 0 || this.referenciasProyecto.length > 0;
        },
        // Solo se muestran los datos que tienen valor
        datosCertificacion() {
            const c = this.certSeleccionada;
            if (!c) return [];
            return [
                { nombre: 'Institución', valor: c.emisor },
                { nombre: 'Fecha de emisión', valor: this.formatearFechaLarga(c.fecha_emision) },
                { nombre: 'Duración', valor: c.duracion },
                { nombre: 'Evaluación', valor: c.evaluacion },
                { nombre: 'Nivel', valor: c.nivel }
            ].filter(d => d.valor);
        }
    },
    mounted() {
        this.temporizadorLento = setTimeout(() => { this.servidorLento = true; }, MS_AVISO_LENTO);
        this.cargarProyectos();
        this.cargarCV();
        this.cargarExperiencia();
        this.cargarCertificaciones(); // Nueva llamada
        this.cargarCasos();
        this.cargarFotoPerfil();
    },
    beforeUnmount() {
        clearTimeout(this.temporizadorLento);
    },
    methods: {
        // Carga una sección y actualiza su estado (cargando → listo / vacio / error)
        async cargarSeccion(seccion, url, destino) {
            if (!this[destino].length) this.estado[seccion] = 'cargando';
            try {
                const response = await axios.get(this.basePath + url, { timeout: MS_TIMEOUT });
                if (response.data.success) {
                    this[destino] = response.data.data || [];
                    this.estado[seccion] = this[destino].length ? 'listo' : 'vacio';
                } else {
                    this.estado[seccion] = 'error';
                }
            } catch (error) {
                console.error(`Error al cargar ${seccion}:`, error);
                this.estado[seccion] = 'error';
            }
        },

        cargarProyectos() {
            return this.cargarSeccion('proyectos', 'proyectos.php', 'listaProyectos');
        },

        async cargarCV() {
            this.cargandoCV = true;
            try {
                const response = await axios.get(this.basePath + 'files.php?categoria=cv&single=true', { timeout: MS_TIMEOUT });
                if (response.data.success && response.data.data) {
                    this.urlCV = response.data.data.url;
                }
            } catch (error) {
                console.error('Error al cargar el CV:', error);
            } finally {
                this.cargandoCV = false; // si no hay CV, el botón simplemente no se muestra
            }
        },

        cargarExperiencia() {
            return this.cargarSeccion('experiencia', 'experiencia.php', 'listaExperiencia');
        },

        cargarCertificaciones() {
            // Solo los archivos de categoría 'certificacion'
            return this.cargarSeccion('certificaciones', 'files.php?categoria=certificacion', 'listaCertificaciones');
        },

        // Franja opcional: si no hay casos o falla la carga, simplemente no se muestra
        async cargarCasos() {
            try {
                const response = await axios.get(this.basePath + 'casos.php', { timeout: MS_TIMEOUT });
                if (response.data.success) {
                    this.listaCasos = response.data.data || [];
                }
            } catch (error) {
                console.error('Error al cargar los casos técnicos:', error);
            }
        },

        bloquesDeTexto,

        async cargarFotoPerfil() {
            try {
                const response = await axios.get(this.basePath + 'files.php?categoria=foto_perfil&single=true');
                if (response.data.success && response.data.data) {
                    this.urlFotoPerfil = this.urlImagenDirecta(response.data.data.url);
                }
            } catch (error) {
                console.error('Error al cargar la foto de perfil:', error);
            }
        },

        // Convierte un link de Google Drive (".../file/d/ID/view") en un link que sí se puede usar en <img>
        urlImagenDirecta(url) {
            const match = url && url.match(/drive\.google\.com\/file\/d\/([^/]+)/);
            return match ? `https://drive.google.com/thumbnail?id=${match[1]}&sz=w800` : url;
        },

        tecnologiasLista(texto) {
            return (texto || '').split(',').map(t => t.trim().replace(/\.$/, '')).filter(Boolean);
        },

        // Portada + galería, sin repetidas ni vacías
        imagenesProyecto(proyecto) {
            const todas = [proyecto.url_imagen, ...(proyecto.imagenes || [])].filter(Boolean);
            return [...new Set(todas)];
        },

        // Texto breve de la tarjeta: el resumen, o el inicio de la descripción si aún no tiene
        resumenProyecto(proyecto) {
            return proyecto.resumen || primerParrafo(proyecto.descripcion);
        },

        // "2022-06-15" → "Junio 2022"
        formatearFechaLarga(fechaSql) {
            if (!fechaSql) return '';
            const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            const partes = fechaSql.split('-');
            return `${meses[parseInt(partes[1]) - 1]} ${partes[0]}`;
        },

        formatearFecha(fechaSql) {
            if (!fechaSql) return '';
            const meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
            const partes = fechaSql.split('-'); 
            const mesIndex = parseInt(partes[1]) - 1;
            return `${meses[mesIndex]} ${partes[0]}`;
        }
    }
}
</script>

<style scoped>
  /* Estilos originales de la línea del tiempo */
  .timeline {
      position: relative;
      padding-left: 30px;
  }
  .timeline::before {
      content: '';
      position: absolute;
      top: 0;
      left: 15px;
      height: 100%;
      width: 2px;
      background-color: #dee2e6;
  }
  .timeline-item {
      position: relative;
      margin-bottom: 2.5rem;
  }
  .timeline-icon {
      position: absolute;
      left: -40px;
      top: 0;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 0 0 4px #f8f9fa;
      z-index: 1;
  }
  .timeline-content {
      background: white;
      border-radius: 8px;
      padding: 1.5rem;
      border: 1px solid #f1f3f5;
      transition: transform 0.2s ease;
  }
  .timeline-content:hover {
      transform: translateX(5px);
  }

  /* Foto de perfil: siempre circular y del mismo tamaño, sin importar la imagen */
  .foto-perfil {
      width: 100%;
      max-width: 350px;
      aspect-ratio: 1 / 1;
      object-fit: cover;
      border: 5px solid white;
  }

  /* Casos técnicos: tarjeta ancha de texto, sin imagen */
  .caso {
      display: flex;
      gap: 1rem;
      background: #fff;
      border: 1px solid #e9ecef;
      border-left: 4px solid #0d6efd;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.05);
  }
  .caso-icono {
      flex-shrink: 0;
      width: 44px;
      height: 44px;
      border-radius: 10px;
      background: #e7f1ff;
      color: #0a58ca;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
  }
  .caso-titulo {
      font-size: 1.1rem;
      font-weight: 700;
      color: #212529;
      margin-bottom: 0.5rem;
  }
  .caso-etiqueta {
      display: inline-block;
      font-size: 0.78rem;
      font-weight: 600;
      padding: 2px 10px;
      border-radius: 6px;
      background: #e7f1ff;
      color: #0a58ca;
  }
  .caso-meta {
      font-size: 0.82rem;
      color: #6c757d;
      margin-bottom: 0.5rem;
  }
  .caso-texto {
      color: #343a40;
      white-space: pre-line;
      margin-bottom: 0.5rem;
  }
  .caso-texto:last-child { margin-bottom: 0; }
  .caso-lista {
      white-space: normal;
      padding-left: 1.25rem;
  }
  @media (max-width: 576px) {
      .caso { flex-direction: column; padding: 1.25rem; }
  }

  /* Datos de una certificación dentro del detalle */
  .detalle-datos {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 12px;
      margin-bottom: 0;
  }
  .detalle-datos > div {
      background: #f8f9fa;
      border-radius: 8px;
      padding: 10px 14px;
  }
  .detalle-datos dt {
      font-size: 0.75rem;
      font-weight: 600;
      color: #6c757d;
      text-transform: uppercase;
      letter-spacing: 0.02em;
  }
  .detalle-datos dd {
      margin: 0;
      font-weight: 600;
      color: #212529;
  }
  .detalle-vista-previa {
      width: 100%;
      max-height: 420px;
      object-fit: contain;
      border-radius: 10px;
      border: 1px solid #e9ecef;
      background: #f8f9fa;
  }
</style>