<template>
    <div class="container mt-5 pt-2 seguimiento">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="h3 fw-bold text-dark mb-1">Seguimiento laboral</h2>
                <p class="text-muted small mb-0">
                    <i class="bi bi-lock-fill me-1"></i>Módulo privado: empresas objetivo, oportunidades y bitácora de contactos. No aparece en el portafolio público.
                </p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-light border fw-medium px-3" @click="abrirEmpresa()">
                    <i class="bi bi-building-add me-2"></i>Nueva empresa
                </button>
                <button class="btn btn-add-project shadow-sm fw-medium px-4" @click="abrirOportunidad()" :disabled="!empresas.length" :title="empresas.length ? '' : 'Primero registra una empresa'">
                    <i class="bi bi-plus-lg me-2"></i>Nueva oportunidad
                </button>
            </div>
        </div>

        <EstadoCarga v-if="estado === 'error'" estado="error" que="el seguimiento laboral" @reintentar="cargarTodo" />

        <template v-else>
            <!-- Indicadores -->
            <div class="row g-3 mb-4">
                <div v-for="ind in indicadores" :key="ind.titulo" class="col-6 col-lg-3">
                    <div class="indicador shadow-sm">
                        <div class="indicador-valor" :class="{ 'placeholder-glow': estado === 'cargando' }">
                            <span v-if="estado === 'cargando'" class="placeholder col-4 rounded"></span>
                            <template v-else>{{ ind.valor }}</template>
                        </div>
                        <div class="indicador-titulo"><i class="bi me-1" :class="ind.icono"></i>{{ ind.titulo }}</div>
                    </div>
                </div>
            </div>

            <!-- Próximos seguimientos -->
            <div class="custom-table-container shadow-sm border-0 mb-4">
                <div class="panel-titulo">
                    <span><i class="bi bi-bell-fill me-2 text-warning"></i>Próximos seguimientos</span>
                    <span v-if="seguimientosVencidos" class="badge text-bg-danger">{{ seguimientosVencidos }} vencido{{ seguimientosVencidos === 1 ? '' : 's' }}</span>
                </div>
                <div v-if="!proximosSeguimientos.length" class="text-muted small px-4 py-3">
                    No hay seguimientos programados. Al registrar una actividad puedes fijar la fecha del siguiente contacto.
                </div>
                <div v-for="op in proximosSeguimientos" :key="'seg-' + op.id_oportunidad" class="seguimiento-fila">
                    <span class="badge seguimiento-cuando" :class="claseUrgencia(op.proximo_seguimiento)">{{ textoUrgencia(op.proximo_seguimiento) }}</span>
                    <div class="flex-grow-1">
                        <div class="fw-bold text-dark">{{ op.empresa }} <span class="fw-normal text-muted">· {{ op.puesto }}</span></div>
                        <div class="small text-muted">
                            {{ fechaCorta(op.proximo_seguimiento) }}
                            <template v-if="op.siguiente_accion"> · {{ op.siguiente_accion }}</template>
                        </div>
                    </div>
                    <span class="badge estado-badge d-none d-md-inline" :class="claseEstado(op.estado)">{{ op.estado }}</span>
                    <button class="btn btn-action-edit btn-sm fw-medium" @click="abrirBitacora(op)">
                        <i class="bi bi-journal-plus me-1"></i>Registrar
                    </button>
                </div>
            </div>

            <!-- Subpestañas -->
            <ul class="nav nav-pills subpestanas mb-3">
                <li class="nav-item">
                    <button class="nav-link" :class="{ active: vista === 'oportunidades' }" @click="vista = 'oportunidades'">
                        Oportunidades <span class="badge rounded-pill ms-1">{{ oportunidades.length }}</span>
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" :class="{ active: vista === 'empresas' }" @click="vista = 'empresas'">
                        Empresas <span class="badge rounded-pill ms-1">{{ empresas.length }}</span>
                    </button>
                </li>
            </ul>

            <!-- Filtros -->
            <div class="filtros shadow-sm mb-3">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-lg-3">
                        <label class="form-label small fw-bold text-secondary mb-1">Buscar</label>
                        <input v-model.trim="filtros.texto" type="search" class="form-control form-control-sm" :placeholder="vista === 'empresas' ? 'Empresa, sector o ubicación' : 'Empresa, puesto o ubicación'">
                    </div>
                    <div class="col-6 col-lg">
                        <label class="form-label small fw-bold text-secondary mb-1">Prioridad</label>
                        <select v-model="filtros.clasificacion" class="form-select form-select-sm">
                            <option value="">Todas</option>
                            <option v-for="c in clasificaciones" :key="c" :value="c">{{ c }}</option>
                        </select>
                    </div>
                    <div class="col-6 col-lg">
                        <label class="form-label small fw-bold text-secondary mb-1">Estado</label>
                        <select v-model="filtros.estado" class="form-select form-select-sm">
                            <option value="">Todos</option>
                            <option value="__activas">Solo activas</option>
                            <option v-for="e in estados" :key="e" :value="e">{{ e }}</option>
                        </select>
                    </div>
                    <template v-if="vista === 'oportunidades'">
                        <div class="col-6 col-lg">
                            <label class="form-label small fw-bold text-secondary mb-1">Modalidad</label>
                            <select v-model="filtros.modalidad" class="form-select form-select-sm">
                                <option value="">Todas</option>
                                <option v-for="m in modalidades" :key="m" :value="m">{{ m }}</option>
                            </select>
                        </div>
                        <div class="col-6 col-lg">
                            <label class="form-label small fw-bold text-secondary mb-1">Fuente</label>
                            <select v-model="filtros.fuente" class="form-select form-select-sm">
                                <option value="">Todas</option>
                                <option v-for="f in fuentesUsadas" :key="f" :value="f">{{ f }}</option>
                            </select>
                        </div>
                        <div class="col-6 col-lg">
                            <label class="form-label small fw-bold text-secondary mb-1">Salario desde</label>
                            <input v-model.number="filtros.salario" type="number" min="0" step="1000" class="form-control form-control-sm" placeholder="MXN al mes">
                        </div>
                    </template>
                    <div class="col-auto">
                        <button class="btn btn-sm btn-light border" @click="limpiarFiltros" :disabled="!hayFiltros" title="Quitar filtros">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Tabla de oportunidades -->
            <div v-if="vista === 'oportunidades'" class="custom-table-container shadow-sm border-0 mb-5">
                <div class="table-responsive">
                    <table class="table custom-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col" style="min-width: 260px;">Empresa y puesto</th>
                                <th scope="col">Salario</th>
                                <th scope="col">Modalidad</th>
                                <th scope="col">Estado</th>
                                <th scope="col">Próximo seguimiento</th>
                                <th scope="col" class="text-end" style="width: 190px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="op in oportunidadesFiltradas" :key="op.id_oportunidad">
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge prioridad" :class="'prioridad-' + op.clasificacion" :title="'Prioridad ' + op.clasificacion">{{ op.clasificacion }}</span>
                                        <div>
                                            <div class="fw-bold text-dark">{{ op.puesto }}</div>
                                            <div class="small text-muted">
                                                {{ op.empresa }}<template v-if="op.fuente"> · {{ op.fuente }}</template>
                                                <a v-if="op.url_vacante" :href="op.url_vacante" target="_blank" rel="noopener noreferrer" class="ms-1" title="Abrir la vacante"><i class="bi bi-box-arrow-up-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="small text-nowrap">{{ textoSalario(op) }}</td>
                                <td class="small">
                                    {{ op.modalidad || '—' }}
                                    <div v-if="op.ubicacion" class="text-muted">{{ op.ubicacion }}</div>
                                </td>
                                <td><span class="badge estado-badge" :class="claseEstado(op.estado)">{{ op.estado }}</span></td>
                                <td class="small">
                                    <template v-if="op.proximo_seguimiento && !estaCerrada(op)">
                                        <span class="badge" :class="claseUrgencia(op.proximo_seguimiento)">{{ textoUrgencia(op.proximo_seguimiento) }}</span>
                                        <div class="text-muted mt-1">{{ fechaCorta(op.proximo_seguimiento) }}</div>
                                    </template>
                                    <span v-else class="text-muted">—</span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button class="btn btn-action-view btn-sm me-2 fw-medium" @click="abrirBitacora(op)" title="Bitácora y registrar actividad">
                                        <i class="bi bi-journal-text"></i><span v-if="Number(op.total_eventos)" class="ms-1">{{ op.total_eventos }}</span>
                                    </button>
                                    <button class="btn btn-action-edit btn-sm me-2 fw-medium" @click="abrirOportunidad(op)" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-action-delete btn-sm fw-medium" @click="eliminarOportunidad(op)" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <template v-if="estado === 'cargando'">
                                <tr v-for="n in 3" :key="'sk-op-' + n" class="placeholder-glow">
                                    <td v-for="c in 6" :key="c" class="py-3"><span class="placeholder col-8 rounded"></span></td>
                                </tr>
                            </template>
                            <tr v-else-if="!oportunidadesFiltradas.length">
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-briefcase display-6 d-block mb-2 text-secondary opacity-50"></i>
                                    <template v-if="oportunidades.length">Ninguna oportunidad coincide con los filtros.</template>
                                    <template v-else-if="empresas.length">Aún no hay oportunidades. Crea una desde "Nueva oportunidad" o desde la empresa.</template>
                                    <template v-else>Empieza registrando tus empresas objetivo; después agrega las oportunidades de cada una.</template>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tabla de empresas -->
            <div v-else class="custom-table-container shadow-sm border-0 mb-5">
                <div class="table-responsive">
                    <table class="table custom-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col" style="min-width: 260px;">Empresa</th>
                                <th scope="col">Sector y ubicación</th>
                                <th scope="col">Contacto</th>
                                <th scope="col">Estado</th>
                                <th scope="col" class="text-end" style="width: 190px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="em in empresasFiltradas" :key="em.id_empresa">
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge prioridad" :class="'prioridad-' + em.clasificacion" :title="'Prioridad ' + em.clasificacion">{{ em.clasificacion }}</span>
                                        <div>
                                            <div class="fw-bold text-dark">
                                                {{ em.nombre }}
                                                <a v-if="em.sitio_web" :href="enlaceWeb(em.sitio_web)" target="_blank" rel="noopener noreferrer" class="ms-1 small" title="Abrir el sitio web"><i class="bi bi-box-arrow-up-right"></i></a>
                                            </div>
                                            <div v-if="em.notas" class="small text-muted nota-corta">{{ em.notas }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="small">
                                    {{ em.sector || '—' }}
                                    <div v-if="em.ubicacion" class="text-muted">{{ em.ubicacion }}</div>
                                </td>
                                <td class="small">
                                    <template v-if="em.contacto_nombre || em.contacto_email || em.contacto_telefono">
                                        <div>{{ em.contacto_nombre }}<span v-if="em.contacto_puesto" class="text-muted"> · {{ em.contacto_puesto }}</span></div>
                                        <div class="text-muted">
                                            <a v-if="em.contacto_email" :href="'mailto:' + em.contacto_email">{{ em.contacto_email }}</a>
                                            <template v-if="em.contacto_email && em.contacto_telefono"> · </template>{{ em.contacto_telefono }}
                                        </div>
                                    </template>
                                    <span v-else class="text-muted">{{ em.canal_contacto || '—' }}</span>
                                </td>
                                <td>
                                    <span class="badge estado-badge" :class="claseEstado(estadoEmpresa(em))">{{ estadoEmpresa(em) }}</span>
                                    <div class="small text-muted mt-1 text-nowrap">{{ textoOportunidades(em.total_oportunidades) }}</div>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button class="btn btn-action-view btn-sm me-2 fw-medium" @click="abrirOportunidad(null, em.id_empresa)" title="Nueva oportunidad en esta empresa">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                    <button class="btn btn-action-edit btn-sm me-2 fw-medium" @click="abrirEmpresa(em)" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-action-delete btn-sm fw-medium" @click="eliminarEmpresa(em)" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <template v-if="estado === 'cargando'">
                                <tr v-for="n in 3" :key="'sk-em-' + n" class="placeholder-glow">
                                    <td v-for="c in 5" :key="c" class="py-3"><span class="placeholder col-8 rounded"></span></td>
                                </tr>
                            </template>
                            <tr v-else-if="!empresasFiltradas.length">
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-building display-6 d-block mb-2 text-secondary opacity-50"></i>
                                    {{ empresas.length ? 'Ninguna empresa coincide con los filtros.' : 'No hay empresas registradas.' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        <!-- MODAL EMPRESA -->
        <div v-if="modal === 'empresa'" class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-dark text-white border-0 py-3">
                        <h5 class="modal-title fw-bold">{{ formEmpresa.id_empresa ? 'Editar empresa' : 'Nueva empresa' }}</h5>
                        <button type="button" class="btn-close btn-close-white" @click="modal = null"></button>
                    </div>
                    <div class="modal-body p-4">
                        <form @submit.prevent="guardarEmpresa">
                            <div class="row">
                                <div class="col-md-9 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Nombre</label>
                                    <input v-model="formEmpresa.nombre" type="text" class="form-control form-control-custom" required maxlength="150">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Prioridad</label>
                                    <select v-model="formEmpresa.clasificacion" class="form-select form-control-custom">
                                        <option value="A">A · Alta</option>
                                        <option value="B">B · Media</option>
                                        <option value="C">C · Baja</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Sector o giro</label>
                                    <input v-model="formEmpresa.sector" type="text" class="form-control form-control-custom" maxlength="100" placeholder="Ej: Logística, Fintech, Manufactura">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Ubicación</label>
                                    <input v-model="formEmpresa.ubicacion" type="text" class="form-control form-control-custom" maxlength="120" placeholder="Ej: Pachuca, Hgo.">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Sitio web</label>
                                    <input v-model="formEmpresa.sitio_web" type="text" class="form-control form-control-custom" maxlength="255" placeholder="https://">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Canal de contacto</label>
                                    <input v-model="formEmpresa.canal_contacto" type="text" class="form-control form-control-custom" maxlength="80" placeholder="Ej: LinkedIn, correo de RH, portal de empleo">
                                </div>
                            </div>
                            <hr class="my-3">
                            <h6 class="fw-bold mb-3">Contacto (opcional)</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Nombre</label>
                                    <input v-model="formEmpresa.contacto_nombre" type="text" class="form-control form-control-custom" maxlength="120">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Puesto</label>
                                    <input v-model="formEmpresa.contacto_puesto" type="text" class="form-control form-control-custom" maxlength="120" placeholder="Ej: Reclutadora TI">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Correo</label>
                                    <input v-model="formEmpresa.contacto_email" type="email" class="form-control form-control-custom" maxlength="150">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Teléfono</label>
                                    <input v-model="formEmpresa.contacto_telefono" type="text" class="form-control form-control-custom" maxlength="40">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Notas</label>
                                <textarea v-model="formEmpresa.notas" class="form-control form-control-custom" rows="3" placeholder="Tecnologías que usan, condiciones, por qué te interesa…"></textarea>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-light px-4 border" @click="modal = null">Cancelar</button>
                                <button type="submit" class="btn btn-dark px-4" :disabled="guardando">Guardar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL OPORTUNIDAD -->
        <div v-if="modal === 'oportunidad'" class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-dark text-white border-0 py-3">
                        <h5 class="modal-title fw-bold">{{ formOportunidad.id_oportunidad ? 'Editar oportunidad' : 'Nueva oportunidad' }}</h5>
                        <button type="button" class="btn-close btn-close-white" @click="modal = null"></button>
                    </div>
                    <div class="modal-body p-4">
                        <form @submit.prevent="guardarOportunidad">
                            <div class="row">
                                <div class="col-md-5 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Empresa</label>
                                    <select v-model="formOportunidad.id_empresa" class="form-select form-control-custom" required>
                                        <option :value="null" disabled>Selecciona…</option>
                                        <option v-for="em in empresasPorNombre" :key="em.id_empresa" :value="em.id_empresa">{{ em.nombre }}</option>
                                    </select>
                                </div>
                                <div class="col-md-7 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Puesto</label>
                                    <input v-model="formOportunidad.puesto" type="text" class="form-control form-control-custom" required maxlength="150" placeholder="Ej: Desarrollador Full-Stack Sr">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Estado</label>
                                    <select v-model="formOportunidad.estado" class="form-select form-control-custom">
                                        <option v-for="e in estados" :key="e" :value="e">{{ e }}</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Modalidad</label>
                                    <select v-model="formOportunidad.modalidad" class="form-select form-control-custom">
                                        <option value="">Sin definir</option>
                                        <option v-for="m in modalidades" :key="m" :value="m">{{ m }}</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Ubicación</label>
                                    <input v-model="formOportunidad.ubicacion" type="text" class="form-control form-control-custom" maxlength="120">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Salario mínimo (MXN al mes)</label>
                                    <input v-model="formOportunidad.salario_min" type="number" min="0" step="any" class="form-control form-control-custom">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Salario máximo</label>
                                    <input v-model="formOportunidad.salario_max" type="number" min="0" step="any" class="form-control form-control-custom">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Tipo de salario</label>
                                    <select v-model="formOportunidad.salario_tipo" class="form-select form-control-custom">
                                        <option value="">No se sabe</option>
                                        <option value="bruto">Bruto</option>
                                        <option value="neto">Neto</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Fuente</label>
                                    <input v-model="formOportunidad.fuente" type="text" class="form-control form-control-custom" maxlength="80" list="fuentes-sugeridas" placeholder="Ej: LinkedIn">
                                    <datalist id="fuentes-sugeridas">
                                        <option v-for="f in fuentesSugeridas" :key="f" :value="f"></option>
                                    </datalist>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Fecha de postulación</label>
                                    <input v-model="formOportunidad.fecha_postulacion" type="date" class="form-control form-control-custom">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Próximo seguimiento</label>
                                    <input v-model="formOportunidad.proximo_seguimiento" type="date" class="form-control form-control-custom">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Enlace de la vacante</label>
                                <input v-model="formOportunidad.url_vacante" type="url" class="form-control form-control-custom" placeholder="https://">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Descripción</label>
                                <textarea v-model="formOportunidad.descripcion" class="form-control form-control-custom" rows="4" placeholder="Requisitos, tecnologías, prestaciones, lo que te dijeron del puesto…"></textarea>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-light px-4 border" @click="modal = null">Cancelar</button>
                                <button type="submit" class="btn btn-dark px-4" :disabled="guardando">Guardar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL BITÁCORA -->
        <div v-if="modal === 'bitacora' && oportunidadActiva" class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-dark text-white border-0 py-3">
                        <div>
                            <h5 class="modal-title fw-bold mb-0">{{ oportunidadActiva.puesto }}</h5>
                            <div class="small opacity-75">{{ oportunidadActiva.empresa }} · {{ oportunidadActiva.estado }}</div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" @click="modal = null"></button>
                    </div>
                    <div class="modal-body p-4">
                        <h6 class="fw-bold mb-3">Registrar actividad</h6>
                        <form @submit.prevent="guardarEvento" class="registro-actividad mb-4">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Tipo</label>
                                    <select v-model="formEvento.tipo" class="form-select form-control-custom" required>
                                        <option v-for="t in tiposEvento" :key="t" :value="t">{{ t }}</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Fecha</label>
                                    <input v-model="formEvento.fecha" type="date" class="form-control form-control-custom" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Estado de la oportunidad</label>
                                    <select v-model="formEvento.estado" class="form-select form-control-custom">
                                        <option v-for="e in estados" :key="e" :value="e">{{ e }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">Qué pasó</label>
                                <textarea v-model="formEvento.descripcion" class="form-control form-control-custom" rows="2" placeholder="Resultado de la llamada, lo que respondieron, cómo te fue en la entrevista…"></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Siguiente acción</label>
                                    <input v-model="formEvento.siguiente_accion" type="text" class="form-control form-control-custom" placeholder="Ej: Escribir a RH si no responden">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-secondary">Próximo seguimiento</label>
                                    <input v-model="formEvento.proximo_seguimiento" type="date" class="form-control form-control-custom">
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-dark px-4" :disabled="guardando">
                                    <i class="bi bi-journal-plus me-2"></i>Registrar
                                </button>
                            </div>
                        </form>

                        <h6 class="fw-bold mb-3">Bitácora</h6>
                        <EstadoCarga v-if="estadoEventos === 'error'" estado="error" que="la bitácora" @reintentar="cargarEventos" />
                        <div v-else-if="estadoEventos === 'cargando'" class="placeholder-glow">
                            <span class="placeholder col-12 rounded mb-2" style="height: 48px;"></span>
                            <span class="placeholder col-12 rounded" style="height: 48px;"></span>
                        </div>
                        <p v-else-if="!eventos.length" class="text-muted small mb-0">Todavía no hay actividades registradas en esta oportunidad.</p>
                        <ul v-else class="list-unstyled bitacora mb-0">
                            <li v-for="ev in eventos" :key="ev.id_evento" class="bitacora-item">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <span class="badge custom-badge me-2">{{ ev.tipo }}</span>
                                        <span class="small text-muted">{{ fechaCorta(ev.fecha) }}</span>
                                    </div>
                                    <button class="btn btn-sm btn-link text-danger p-0" @click="eliminarEvento(ev)" title="Eliminar actividad"><i class="bi bi-trash"></i></button>
                                </div>
                                <p v-if="ev.descripcion" class="mb-1 mt-2 texto-bitacora">{{ ev.descripcion }}</p>
                                <p v-if="ev.siguiente_accion" class="small text-muted mb-0 mt-1"><i class="bi bi-arrow-right-circle me-1"></i>{{ ev.siguiente_accion }}</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import axios from 'axios';
    import Swal from 'sweetalert2';
    import EstadoCarga from './EstadoCarga.vue';

    // Mismas listas que valida el backend (models/Oportunidad.php y models/Evento.php)
    const ESTADOS = ['Identificada', 'Investigando', 'Contactada', 'Postulada', 'Entrevista',
                     'Evaluación técnica', 'Oferta', 'Rechazada', 'Descartada', 'Sin respuesta'];
    const ESTADOS_CERRADOS = ['Rechazada', 'Descartada', 'Sin respuesta'];
    const ESTADOS_POSTULADA = ['Postulada', 'Entrevista', 'Evaluación técnica', 'Oferta'];
    const MODALIDADES = ['Presencial', 'Híbrido', 'Remoto'];
    const TIPOS_EVENTO = ['Correo', 'Llamada', 'Mensaje', 'Entrevista', 'Prueba técnica', 'Respuesta', 'Nota'];
    const FUENTES_SUGERIDAS = ['LinkedIn', 'OCC', 'Indeed', 'Computrabajo', 'Sitio de la empresa', 'Referido', 'Reclutador'];

    const formEmpresaVacio = () => ({
        id_empresa: null, nombre: '', sitio_web: '', sector: '', ubicacion: '', clasificacion: 'B',
        canal_contacto: '', contacto_nombre: '', contacto_puesto: '', contacto_email: '', contacto_telefono: '', notas: ''
    });

    const formOportunidadVacio = () => ({
        id_oportunidad: null, id_empresa: null, puesto: '', descripcion: '', url_vacante: '',
        salario_min: '', salario_max: '', salario_tipo: '', modalidad: '', ubicacion: '', fuente: '',
        estado: 'Identificada', fecha_postulacion: '', proximo_seguimiento: ''
    });

    const filtrosVacios = () => ({ texto: '', clasificacion: '', estado: '', modalidad: '', fuente: '', salario: '' });

    // Fecha local de hoy como "AAAA-MM-DD" (toISOString usaría UTC y de noche daría el día siguiente)
    const hoyLocal = () => {
        const d = new Date();
        return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    };
    const aFecha = (texto) => {
        const [a, m, d] = String(texto).slice(0, 10).split('-').map(Number);
        return new Date(a, m - 1, d);
    };
    // Días de hoy a la fecha: negativo = ya pasó
    const diasHasta = (texto) => Math.round((aFecha(texto) - aFecha(hoyLocal())) / 86400000);
    // null y undefined llegan del backend en los campos vacíos; los formularios trabajan con ''
    const sinNulos = (obj) => Object.fromEntries(Object.entries(obj).map(([k, v]) => [k, v ?? '']));
    const normalizar = (texto) => String(texto ?? '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

    export default {
        name: 'SeguimientoLaboral',
        components: { EstadoCarga },
        props: {
            basePath: { type: String, required: true }
        },
        data() {
            return {
                estado: 'cargando',           // 'cargando' | 'listo' | 'error'
                vista: 'oportunidades',       // 'oportunidades' | 'empresas'
                empresas: [],
                oportunidades: [],
                filtros: filtrosVacios(),
                modal: null,                  // null | 'empresa' | 'oportunidad' | 'bitacora'
                guardando: false,
                formEmpresa: formEmpresaVacio(),
                formOportunidad: formOportunidadVacio(),
                // Bitácora
                idOportunidadActiva: null,
                eventos: [],
                estadoEventos: 'cargando',
                formEvento: {},
                // Listas fijas
                estados: ESTADOS,
                modalidades: MODALIDADES,
                tiposEvento: TIPOS_EVENTO,
                clasificaciones: ['A', 'B', 'C']
            };
        },
        computed: {
            indicadores() {
                const activas = this.oportunidades.filter(o => !this.estaCerrada(o));
                const postulaciones = this.oportunidades.filter(o => o.fecha_postulacion || ESTADOS_POSTULADA.includes(o.estado));
                const entrevistas = this.oportunidades.reduce((suma, o) => suma + (Number(o.total_entrevistas) || 0), 0);
                return [
                    { titulo: 'Empresas', valor: this.empresas.length, icono: 'bi-building' },
                    { titulo: 'Oportunidades activas', valor: activas.length, icono: 'bi-briefcase' },
                    { titulo: 'Postulaciones', valor: postulaciones.length, icono: 'bi-send' },
                    { titulo: 'Entrevistas', valor: entrevistas, icono: 'bi-people' }
                ];
            },
            // Oportunidades activas con fecha de seguimiento, de la más urgente a la más lejana
            proximosSeguimientos() {
                return this.oportunidades
                    .filter(o => o.proximo_seguimiento && !this.estaCerrada(o))
                    .sort((a, b) => a.proximo_seguimiento.localeCompare(b.proximo_seguimiento));
            },
            seguimientosVencidos() {
                return this.proximosSeguimientos.filter(o => diasHasta(o.proximo_seguimiento) < 0).length;
            },
            oportunidadActiva() {
                return this.oportunidades.find(o => o.id_oportunidad === this.idOportunidadActiva) || null;
            },
            empresasPorNombre() {
                return [...this.empresas].sort((a, b) => a.nombre.localeCompare(b.nombre, 'es'));
            },
            fuentesUsadas() {
                return [...new Set(this.oportunidades.map(o => o.fuente).filter(Boolean))].sort((a, b) => a.localeCompare(b, 'es'));
            },
            fuentesSugeridas() {
                return [...new Set([...this.fuentesUsadas, ...FUENTES_SUGERIDAS])];
            },
            hayFiltros() {
                return Object.values(this.filtros).some(v => v !== '' && v !== null);
            },
            oportunidadesFiltradas() {
                const f = this.filtros;
                const texto = normalizar(f.texto);
                const salario = Number(f.salario) || 0;
                return this.oportunidades.filter(o => {
                    if (texto && !normalizar(`${o.empresa} ${o.puesto} ${o.ubicacion}`).includes(texto)) return false;
                    if (f.clasificacion && o.clasificacion !== f.clasificacion) return false;
                    if (!this.coincideEstado(o.estado)) return false;
                    if (f.modalidad && o.modalidad !== f.modalidad) return false;
                    if (f.fuente && o.fuente !== f.fuente) return false;
                    // Con filtro de salario se ocultan las que no lo tienen: se compara contra el tope del rango
                    if (salario && !(Number(o.salario_max ?? o.salario_min) >= salario)) return false;
                    return true;
                });
            },
            empresasFiltradas() {
                const f = this.filtros;
                const texto = normalizar(f.texto);
                return this.empresas.filter(e => {
                    if (texto && !normalizar(`${e.nombre} ${e.sector} ${e.ubicacion}`).includes(texto)) return false;
                    if (f.clasificacion && e.clasificacion !== f.clasificacion) return false;
                    return this.coincideEstado(this.estadoEmpresa(e));
                });
            }
        },
        mounted() {
            this.cargarTodo();
        },
        methods: {
            // CARGA
            async cargarTodo() {
                if (!this.empresas.length && !this.oportunidades.length) this.estado = 'cargando';
                try {
                    const [resEmpresas, resOportunidades] = await Promise.all([
                        axios.get(this.basePath + 'empresas.php', { timeout: 45000 }),
                        axios.get(this.basePath + 'oportunidades.php', { timeout: 45000 })
                    ]);
                    if (!resEmpresas.data.success || !resOportunidades.data.success) throw new Error('Respuesta sin éxito');
                    this.empresas = resEmpresas.data.data || [];
                    this.oportunidades = resOportunidades.data.data || [];
                    this.estado = 'listo';
                } catch (error) {
                    console.error('Error al cargar el seguimiento laboral:', error);
                    this.estado = 'error';
                }
            },

            // Guarda (POST o PUT) y avisa; devuelve true si el backend confirmó
            async enviar(metodo, url, datos, mensajeError) {
                this.guardando = true;
                try {
                    const response = await axios({ method: metodo, url: this.basePath + url, data: datos });
                    if (response.data.success) {
                        Swal.fire({ icon: 'success', title: '¡Operación Exitosa!', text: response.data.message, timer: 1800, showConfirmButton: false });
                        return true;
                    }
                    Swal.fire('Atención', response.data.message, 'warning');
                } catch (error) {
                    console.error(mensajeError, error);
                    Swal.fire('Error', 'Surgió un inconveniente al procesar la solicitud.', 'error');
                } finally {
                    this.guardando = false;
                }
                return false;
            },
            async confirmarYEliminar(titulo, texto, url) {
                const confirmacion = await Swal.fire({
                    title: titulo,
                    text: texto,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                });
                if (!confirmacion.isConfirmed) return false;

                try {
                    const response = await axios.delete(this.basePath + url);
                    if (response.data.success) return true;
                    Swal.fire('Error', response.data.message, 'error');
                } catch (error) {
                    console.error('Error al eliminar:', error);
                    Swal.fire('Error', 'No se pudo eliminar el registro.', 'error');
                }
                return false;
            },

            // EMPRESAS
            abrirEmpresa(empresa = null) {
                this.formEmpresa = empresa ? { ...formEmpresaVacio(), ...sinNulos(empresa) } : formEmpresaVacio();
                this.modal = 'empresa';
            },
            async guardarEmpresa() {
                const metodo = this.formEmpresa.id_empresa ? 'put' : 'post';
                if (await this.enviar(metodo, 'empresas.php', this.formEmpresa, 'Error al guardar la empresa:')) {
                    this.modal = null;
                    this.cargarTodo();
                }
            },
            async eliminarEmpresa(empresa) {
                const n = Number(empresa.total_oportunidades) || 0;
                const texto = n
                    ? `También se eliminarán ${n === 1 ? 'su oportunidad' : 'sus ' + n + ' oportunidades'} y la bitácora de cada una.`
                    : 'Se eliminará el registro de la base de datos.';
                if (await this.confirmarYEliminar(`¿Eliminar ${empresa.nombre}?`, texto, `empresas.php?id=${empresa.id_empresa}`)) {
                    this.cargarTodo();
                }
            },
            // Una empresa sin oportunidades está apenas "Identificada"; si tiene, manda la más reciente
            estadoEmpresa(empresa) {
                return empresa.estado_reciente || 'Identificada';
            },
            textoOportunidades(total) {
                const n = Number(total) || 0;
                return n === 0 ? 'Sin oportunidades' : n === 1 ? '1 oportunidad' : `${n} oportunidades`;
            },
            enlaceWeb(url) {
                return /^https?:\/\//i.test(url) ? url : 'https://' + url;
            },

            // OPORTUNIDADES
            abrirOportunidad(oportunidad = null, idEmpresa = null) {
                if (oportunidad) {
                    this.formOportunidad = { ...formOportunidadVacio(), ...sinNulos(oportunidad) };
                    // El backend manda los salarios como "40000.00"
                    ['salario_min', 'salario_max'].forEach(c => {
                        if (this.formOportunidad[c] !== '') this.formOportunidad[c] = Number(this.formOportunidad[c]);
                    });
                } else {
                    this.formOportunidad = { ...formOportunidadVacio(), id_empresa: idEmpresa };
                }
                this.modal = 'oportunidad';
            },
            async guardarOportunidad() {
                const metodo = this.formOportunidad.id_oportunidad ? 'put' : 'post';
                if (await this.enviar(metodo, 'oportunidades.php', this.formOportunidad, 'Error al guardar la oportunidad:')) {
                    this.modal = null;
                    this.vista = 'oportunidades';
                    this.cargarTodo();
                }
            },
            async eliminarOportunidad(oportunidad) {
                const eliminado = await this.confirmarYEliminar(
                    '¿Eliminar oportunidad?',
                    `${oportunidad.puesto} en ${oportunidad.empresa}. También se eliminará su bitácora.`,
                    `oportunidades.php?id=${oportunidad.id_oportunidad}`
                );
                if (eliminado) this.cargarTodo();
            },
            estaCerrada(oportunidad) {
                return ESTADOS_CERRADOS.includes(oportunidad.estado);
            },
            coincideEstado(estado) {
                const filtro = this.filtros.estado;
                if (!filtro) return true;
                if (filtro === '__activas') return !ESTADOS_CERRADOS.includes(estado);
                return estado === filtro;
            },
            limpiarFiltros() {
                this.filtros = filtrosVacios();
            },

            // BITÁCORA
            abrirBitacora(oportunidad) {
                this.idOportunidadActiva = oportunidad.id_oportunidad;
                this.eventos = [];
                this.reiniciarFormEvento();
                this.modal = 'bitacora';
                this.cargarEventos();
            },
            // El formulario propone el estado y el seguimiento actuales: si no se tocan, no cambian
            reiniciarFormEvento() {
                const op = this.oportunidadActiva;
                this.formEvento = {
                    tipo: 'Correo',
                    fecha: hoyLocal(),
                    descripcion: '',
                    siguiente_accion: '',
                    estado: op ? op.estado : 'Identificada',
                    proximo_seguimiento: op && op.proximo_seguimiento ? op.proximo_seguimiento : ''
                };
            },
            async cargarEventos() {
                this.estadoEventos = this.eventos.length ? 'listo' : 'cargando';
                try {
                    const response = await axios.get(`${this.basePath}eventos.php?id_oportunidad=${this.idOportunidadActiva}`, { timeout: 45000 });
                    if (!response.data.success) throw new Error(response.data.message);
                    this.eventos = response.data.data || [];
                    this.estadoEventos = 'listo';
                } catch (error) {
                    console.error('Error al cargar la bitácora:', error);
                    this.estadoEventos = 'error';
                }
            },
            async guardarEvento() {
                const datos = { ...this.formEvento, id_oportunidad: this.idOportunidadActiva };
                if (await this.enviar('post', 'eventos.php', datos, 'Error al registrar la actividad:')) {
                    await this.cargarTodo();
                    this.reiniciarFormEvento();
                    this.cargarEventos();
                }
            },
            async eliminarEvento(evento) {
                const eliminado = await this.confirmarYEliminar(
                    '¿Eliminar actividad?',
                    'Se quita de la bitácora; el estado de la oportunidad no cambia.',
                    `eventos.php?id=${evento.id_evento}`
                );
                if (eliminado) {
                    this.cargarEventos();
                    this.cargarTodo();
                }
            },

            // TEXTO Y ESTILO
            textoSalario(op) {
                const dinero = (valor) => Number(valor).toLocaleString('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 });
                const min = op.salario_min, max = op.salario_max;
                if (min == null && max == null) return '—';
                let texto;
                if (min != null && max != null) texto = Number(min) === Number(max) ? dinero(min) : `${dinero(min)} – ${dinero(max)}`;
                else texto = min != null ? `Desde ${dinero(min)}` : `Hasta ${dinero(max)}`;
                return op.salario_tipo ? `${texto} ${op.salario_tipo}` : texto;
            },
            fechaCorta(texto) {
                if (!texto) return '';
                return aFecha(texto).toLocaleDateString('es-MX', { day: 'numeric', month: 'short', year: 'numeric' });
            },
            textoUrgencia(fecha) {
                const dias = diasHasta(fecha);
                if (dias < -1) return `Vencido hace ${-dias} días`;
                if (dias === -1) return 'Vencido ayer';
                if (dias === 0) return 'Hoy';
                if (dias === 1) return 'Mañana';
                return `En ${dias} días`;
            },
            claseUrgencia(fecha) {
                const dias = diasHasta(fecha);
                if (dias < 0) return 'text-bg-danger';
                if (dias <= 2) return 'text-bg-warning';
                return 'urgencia-normal';
            },
            claseEstado(estado) {
                if (['Identificada', 'Investigando'].includes(estado)) return 'estado-inicial';
                if (['Contactada', 'Postulada'].includes(estado)) return 'estado-contacto';
                if (['Entrevista', 'Evaluación técnica'].includes(estado)) return 'estado-proceso';
                if (estado === 'Oferta') return 'estado-oferta';
                if (estado === 'Rechazada') return 'estado-rechazada';
                return 'estado-cerrada';   // Descartada, Sin respuesta
            }
        }
    };
</script>

<style scoped>
    /* Estilos del admin (Home.vue los tiene con "scoped", por eso se repiten aquí) */
    .btn-add-project {
        background-color: #212529;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        transition: all 0.2s ease;
    }
    .btn-add-project:hover:not(:disabled) {
        background-color: #343a40;
        transform: translateY(-1px);
    }
    .btn-add-project:disabled {
        background-color: #6c757d;
        color: #fff;
    }
    .custom-table-container {
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e9ecef;
    }
    .custom-table {
        width: 100%;
        border-collapse: separate;
    }
    .custom-table thead th {
        background-color: #f8f9fa;
        color: #495057;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        padding: 16px 18px;
        border-bottom: 2px solid #edeff1;
        white-space: nowrap;
    }
    .custom-table tbody tr:hover {
        background-color: #fdfdfd;
    }
    .custom-table tbody td {
        padding: 16px 18px;
        border-bottom: 1px solid #f1f3f5;
        color: #333c48;
    }
    .custom-badge {
        background-color: #eef2f6 !important;
        color: #495057 !important;
        font-weight: 500;
        font-size: 0.75rem;
        padding: 6px 10px;
        border-radius: 6px;
        border: 1px solid #dfe4ec;
    }
    .btn-action-edit,
    .btn-action-delete,
    .btn-action-view {
        border-radius: 6px;
        padding: 5px 14px;
        transition: all 0.2s ease;
    }
    .btn-action-edit {
        color: #0d6efd;
        background-color: rgba(13, 110, 253, 0.05);
        border: 1px solid rgba(13, 110, 253, 0.1);
    }
    .btn-action-edit:hover {
        background-color: #0d6efd;
        color: #fff;
    }
    .btn-action-delete {
        color: #dc3545;
        background-color: rgba(220, 53, 69, 0.05);
        border: 1px solid rgba(220, 53, 69, 0.1);
    }
    .btn-action-delete:hover {
        background-color: #dc3545;
        color: #fff;
    }
    .btn-action-view {
        color: #6c757d;
        background-color: rgba(108, 117, 125, 0.05);
        border: 1px solid rgba(108, 117, 125, 0.2);
    }
    .btn-action-view:hover {
        background-color: #6c757d;
        color: #fff;
    }
    .form-control-custom {
        border-radius: 8px;
        border: 1px solid #ced4da;
        padding: 10px 14px;
    }
    .form-control-custom:focus {
        border-color: #212529;
        box-shadow: 0 0 0 0.25rem rgba(33, 37, 41, 0.1);
    }

    /* Propios del seguimiento laboral */
    .indicador {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 18px 20px;
        height: 100%;
    }
    .indicador-valor {
        font-size: 1.9rem;
        font-weight: 700;
        line-height: 1.1;
        color: #212529;
    }
    .indicador-titulo {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 6px;
    }
    .panel-titulo {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 24px;
        font-weight: 700;
        color: #212529;
        background-color: #f8f9fa;
        border-bottom: 2px solid #edeff1;
    }
    .seguimiento-fila {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 14px 24px;
        border-bottom: 1px solid #f1f3f5;
    }
    .seguimiento-fila:last-child {
        border-bottom: none;
    }
    .seguimiento-cuando {
        min-width: 130px;
        padding: 7px 10px;
    }
    /* En pantallas angostas la fecha va arriba y el botón abajo, a todo el ancho */
    @media (max-width: 575.98px) {
        .seguimiento-fila {
            flex-wrap: wrap;
            gap: 8px 12px;
            padding: 14px 16px;
        }
        .seguimiento-fila > .flex-grow-1 {
            flex-basis: 100%;
            order: 2;
        }
        .seguimiento-fila > .btn {
            order: 3;
        }
    }
    .urgencia-normal {
        background-color: #eef2f6;
        color: #495057;
    }
    .subpestanas .nav-link {
        color: #495057;
        font-weight: 600;
        border-radius: 8px;
    }
    .subpestanas .nav-link .badge {
        background-color: #e9ecef;
        color: #495057;
    }
    .subpestanas .nav-link.active {
        background-color: #212529;
        color: #fff;
    }
    .subpestanas .nav-link.active .badge {
        background-color: rgba(255, 255, 255, 0.2);
        color: #fff;
    }
    .filtros {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 14px 18px;
    }
    .prioridad {
        width: 28px;
        height: 28px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 0.8rem;
        flex-shrink: 0;
    }
    .prioridad-A { background-color: #212529; color: #fff; }
    .prioridad-B { background-color: #adb5bd; color: #212529; }
    .prioridad-C { background-color: #e9ecef; color: #495057; }
    .estado-badge {
        font-weight: 600;
        padding: 6px 10px;
        border-radius: 6px;
    }
    .estado-inicial   { background-color: #eef2f6; color: #495057; }
    .estado-contacto  { background-color: #e7f1ff; color: #0a58ca; }
    .estado-proceso   { background-color: #fff3cd; color: #7a5a00; }
    .estado-oferta    { background-color: #d1e7dd; color: #0f5132; }
    .estado-rechazada { background-color: #f8d7da; color: #842029; }
    .estado-cerrada   { background-color: #e9ecef; color: #6c757d; }
    .nota-corta {
        max-width: 340px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .registro-actividad {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 18px 18px 14px;
    }
    .bitacora-item {
        border-left: 3px solid #dee2e6;
        padding: 4px 0 14px 16px;
    }
    .bitacora-item:last-child {
        padding-bottom: 0;
    }
    .texto-bitacora {
        white-space: pre-line;
    }
</style>
