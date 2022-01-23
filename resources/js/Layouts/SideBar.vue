<template>
  <div class="vertical-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
      <a href="#" class="mb-4 d-block auth-logo">
        <img
          class="tw-object-contain tw-h-20 tw-w-full md:tw-object-scale-down"
          src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/sisadmision_morado_transparente.png"
          alt="sisadmision"
          height="40"
        />
      </a>
    </div>

    <div data-simplebar class="sidebar-menu-scroll">
      <div id="sidebar-menu">
        <ul class="metismenu list-unstyled" id="side-menu">
          <li class="menu-title">Menu</li>
          <li :class="{ 'mm-active': path == 'dashboard' }">
            <inertia-link
              :class="{ active: path == 'dashboard' }"
              :href="route('admin.dashboard')"
              v-if="$permissions.can([{ name: 'Listar Dashboard' }])"
            >
              <i class="uil-home-alt"></i>
              <span>Dashboard</span>
            </inertia-link>
          </li>
          <li
            v-if="
              $permissions.can([
                { name: 'Listar Validaciones' },
                { name: 'Listar Busqueda' },
                { name: 'Listar Distribucion-Retenciones' },
              ])
            "
          >
            <a
              href="javascript: void(0);"
              class="has-arrow waves-effect"
              @click="mostrarMenu(0)"
              :class="{
                'mm-active':
                  path == 'validaciones' ||
                  path == 'busqueda' ||
                  path == 'distribucion-atenciones',
              }"
            >
              <i class="uil-window-section"></i>
              <span>Operaciones</span>
            </a>
            <ul class="sub-menu" aria-expanded="false" v-show="show_menus[0]">
              <li :class="{ 'mm-active': path == 'validaciones' }">
                <inertia-link
                  :href="route('operador.validaciones')"
                  :class="{ active: path == 'validaciones' }"
                  v-if="$permissions.can([{ name: 'Listar Validaciones' }])"
                >
                  Validaciones
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'descuentos' }">
                <inertia-link
                  :href="route('operador.descuentos.show')"
                  :class="{ active: path == 'descuentos' }"
                  v-if="$permissions.can([{ name: 'Mostrar Descuentos' }])"
                >
                  Descuentos
                </inertia-link>
              </li>
              <li
                :class="{
                  'mm-active': path == 'distribucion-atenciones',
                }"
              >
                <inertia-link
                  :href="route('operador.distribucion_atenciones')"
                  :class="{
                    active: path == 'distribucion-atenciones',
                  }"
                  v-if="
                    $permissions.can([
                      {
                        name: 'Listar Distribucion-Atenciones',
                      },
                    ])
                  "
                >
                  Distribucion de atenciones
                </inertia-link>
              </li>
            </ul>
          </li>
          <li
            v-if="
              $permissions.can([
                { name: 'Supervisar Postulantes' },
                { name: 'Supervisar Inscripciones' },
              ])
            "
          >
            <a
              href="javascript: void(0);"
              class="has-arrow waves-effect"
              @click="mostrarMenu(1)"
              :class="{
                'mm-active':
                  path == 'validaciones' ||
                  path == 'busqueda' ||
                  path == 'distribucion-retenciones',
              }"
            >
              <i class="uil-window-section"></i>
              <span>Supervisión</span>
            </a>
            <ul class="sub-menu" aria-expanded="false" v-show="show_menus[1]">
              <li :class="{ 'mm-active': path == 'viewbusqueda' }">
                <inertia-link
                  :href="route('supervision.busquedageneral')"
                  :class="{ active: path == 'viewbusqueda' }"
                  v-if="$permissions.can([{ name: 'Supervisar Postulantes' }])"
                >
                  Busqueda General
                </inertia-link>
              </li>
              <li
                :class="{ 'mm-active': path == 'solicitud-modificacion-datos' }"
              >
                <inertia-link
                  :href="route('operador.solicitudes')"
                  :class="{
                    active: path == 'solicitud-modificacion-datos',
                  }"
                  v-if="$permissions.can([{ name: 'Supervisar Postulantes' }])"
                >
                  Solicitudes de modificación de datos
                </inertia-link>
              </li>
            </ul>
          </li>
          <li
            v-if="
              $permissions.can([
                { name: 'Listar Atendidos' },
                { name: 'Listar Registrados' },
                { name: 'Listar Postulantes' },
                { name: 'Listar PreInscritos' },
                { name: 'Listar Inscritos' },
                { name: 'Listar Generales' },
              ])
            "
          >
            <a
              href="javascript: void(0);"
              class="has-arrow waves-effect"
              @click="mostrarMenu(2)"
              :class="{
                'mm-active':
                  path == 'viewbusqueda' ||
                  path == 'inscritos' ||
                  path == 'generales',
              }"
            >
              <i class="uil-window-section"></i>
              <span>Reportes</span>
            </a>
            <ul class="sub-menu" aria-expanded="false" v-show="show_menus[2]">
              <!-- <li :class="{ 'mm-active': path == 'viewbusqueda' }">
                <inertia-link
                  :href="route('operador.reportes.viewbusqueda')"
                  :class="{ active: path == 'viewbusqueda' }"
                  v-if="$permissions.can([{ name: 'Listar Atendidos' }])"
                >
                  Busqueda General
                </inertia-link>
              </li> -->
              <li :class="{ 'mm-active': path == 'viewatendidos' }">
                <inertia-link
                  :href="route('operador.reportes.viewatendidos')"
                  :class="{ active: path == 'viewatendidos' }"
                  v-if="$permissions.can([{ name: 'Listar Atendidos' }])"
                >
                  Atendidos
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'viewregistrados' }">
                <inertia-link
                  :href="route('operador.reportes.viewregistrados')"
                  :class="{ active: path == 'viewregistrados' }"
                  v-if="$permissions.can([{ name: 'Listar Colegios' }])"
                >
                  Usuarios
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'viewpostulantes' }">
                <inertia-link
                  :href="route('operador.reportes.viewpostulantes')"
                  :class="{ active: path == 'viewpostulantes' }"
                  v-if="$permissions.can([{ name: 'Supervisar Postulantes' }])"
                >
                  Registrados
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'viewpreinscritos' }">
                <inertia-link
                  :href="route('operador.reportes.viewpreinscritos')"
                  :class="{ active: path == 'viewpreinscritos' }"
                  v-if="$permissions.can([{ name: 'Supervisar Postulantes' }])"
                >
                  Pre - Inscritos
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'viewinscritos' }">
                <inertia-link
                  :href="route('operador.reportes.viewinscritos')"
                  :class="{ active: path == 'viewinscritos' }"
                  v-if="$permissions.can([{ name: 'Supervisar Postulantes' }])"
                >
                  Inscritos
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'viewingresantes' }">
                <inertia-link
                  :href="route('operador.reportes.viewingresantes')"
                  :class="{ active: path == 'viewingresantes' }"
                  v-if="$permissions.can([{ name: 'Listar Inscritos' }])"
                >
                  Ingresantes
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'viewgenerales' }">
                <inertia-link
                  :href="route('operador.reportes.viewgenerales')"
                  :class="{ active: path == 'viewgenerales' }"
                  v-if="$permissions.can([{ name: 'Listar Generales' }])"
                >
                  Generales
                </inertia-link>
              </li>
            </ul>
          </li>
          <li
            v-if="
              $permissions.can([
                //{ name: 'Listar Usuarios' },
                { name: 'Listar Roles' },
                { name: 'Listar Operadores' },
                { name: 'Listar Colegios' },
                { name: 'Listar Ubigeos' },
                { name: 'Listar Modalidades' },
                { name: 'Listar Fases' },
                { name: 'Listar Procesos' },
                { name: 'Listar Escuelas' },
                { name: 'Listar Especialidades' },
                { name: 'Listar Instrumentos' },
                { name: 'Listar Documentacion-Proceso' },
                { name: 'Listar Tipo-Documento' },
                { name: 'Listar Tipo-Extraordinario' },
                { name: 'Listar Tipo-Solicitud' },
                { name: 'Listar Conceptos' },
                { name: 'Listar Concepto-Montos' },

                { name: 'Listar Turnos' },
                { name: 'Listar Areas' },
                { name: 'Listar Pabellones' },
                { name: 'Listar Sedes' },
                { name: 'Listar Aulas' },
              ])
            "
          >
            <a
              href="javascript: void(0);"
              class="has-arrow waves-effect"
              @click="mostrarMenu([3])"
              :class="{
                'mm-active':
                  //path == 'usuarios' ||
                  path == 'roles' ||
                  path == 'operadores' ||
                  path == 'colegios' ||
                  path == 'ubigeos' ||
                  path == 'modalidades' ||
                  path == 'fases' ||
                  path == 'procesos' ||
                  path == 'escuelas' ||
                  path == 'especialidades' ||
                  path == 'instrumentos' ||
                  path == 'documentacion-proceso' ||
                  path == 'tipo-documento' ||
                  path == 'tipo-extraordinario' ||
                  path == 'tipo-solicitud' ||
                  path == 'conceptos' ||
                  path == 'concepto-montos' ||
                  path == 'turnos' ||
                  path == 'areas' ||
                  path == 'pabellones' ||
                  path == 'sedes' ||
                  path == 'aulas' ||
                  path == 'universidades',
              }"
            >
              <i class="uil-window-section"></i>
              <span>Mantenimiento</span>
            </a>
            <ul class="sub-menu" aria-expanded="false" v-show="show_menus[3]">
              <li :class="{ 'mm-active': path == 'roles' }">
                <inertia-link
                  :href="route('admin.roles.index')"
                  :class="{ active: path == 'roles' }"
                  v-if="$permissions.can([{ name: 'Listar Roles' }])"
                >
                  Roles
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'instrumentos' }">
                <inertia-link
                  :href="route('admin.instrumentos.index')"
                  :class="{ active: path == 'instrumentos' }"
                  v-if="$permissions.can([{ name: 'Listar Instrumentos' }])"
                >
                  Instrumentos
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'modalidades' }">
                <inertia-link
                  :href="route('admin.admision_escuelas.index')"
                  :class="{ active: path == 'modalidades' }"
                  v-if="$permissions.can([{ name: 'Listar Modalidades' }])"
                >
                  Admisión Escuelas
                </inertia-link>
              </li>
              <li
                :class="{
                  'mm-active': path == 'especialidades',
                }"
              >
                <inertia-link
                  :href="route('admin.especialidades.index')"
                  :class="{
                    active: path == 'especialidades',
                  }"
                  v-if="$permissions.can([{ name: 'Listar Especialidades' }])"
                >
                  Especialidades
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'escuelas' }">
                    <inertia-link
                      :href="route('admin.escuelas.index')"
                      :class="{ active: path == 'escuelas' }"
                      v-if="$permissions.can([{ name: 'Listar Escuelas' }])"
                    >
                      Escuelas
                    </inertia-link>
                  </li>
              <li 
                v-if="
                  $permissions.can([
                    { name: 'Listar Sedes' },
                    { name: 'Listar Areas' },
                    { name: 'Listar Pabellones' },
                    { name: 'Listar Aulas' },
                    { name: 'Listar Turnos' },
                  ])
                "
              >
                <a
                  href="javascript: void(0);"
                  class="has-arrow waves-effect"
                  @click="showMenuEspecific([3,4])"
                  :class="{
                    'mm-active':
                      path == 'sedes' ||
                      path == 'areas' ||
                      path == 'pabellones' ||
                      path == 'turnos' ||
                      path == 'aulas' ||
                      path == 'proceso_fase_aulas',
                  }"
                >
                  <span>Gestion de Aulas</span>
                </a>
                <ul class="sub-menu" aria-expanded="false" v-show="show_menus[4]">
                  <li :class="{ 'mm-active': path == 'sedes' }">
                    <inertia-link
                      :href="route('admin.sedes.index')"
                      :class="{ active: path == 'sedes' }"
                      v-if="$permissions.can([{ name: 'Listar Sedes' }])"
                    >
                      Sedes
                    </inertia-link>
                  </li>
                  <li :class="{ 'mm-active': path == 'areas' }">
                    <inertia-link
                      :href="route('admin.areas.index')"
                      :class="{ active: path == 'areas' }"
                      v-if="$permissions.can([{ name: 'Listar Areas' }])"
                    >
                      Areas
                    </inertia-link>
                  </li>
                  <li :class="{ 'mm-active': path == 'pabellones' }">
                    <inertia-link
                      :href="route('admin.pabellones.index')"
                      :class="{ active: path == 'pabellones' }"
                      v-if="$permissions.can([{ name: 'Listar Pabellones' }])"
                    >
                      Pabellones
                    </inertia-link>
                  </li>
                  <li :class="{ 'mm-active': path == 'turnos' }">
                    <inertia-link
                      :href="route('admin.turnos.index')"
                      :class="{ active: path == 'turnos' }"
                      v-if="$permissions.can([{ name: 'Listar Turnos' }])"
                    >
                      Turnos
                    </inertia-link>
                  </li>
                  <li :class="{ 'mm-active': path == 'aulas' }">
                    <inertia-link
                      :href="route('admin.aulas.index')"
                      :class="{ active: path == 'aulas' }"
                      v-if="$permissions.can([{ name: 'Listar Sedes' }])"
                    >
                      Aulas
                    </inertia-link>
                  </li>
                  <li :class="{ 'mm-active': path == 'modalidades' }">
                    <inertia-link
                      :href="route('admin.proceso_fase_aulas.index')"
                      :class="{ active: path == 'proceso_fase_aulas' }"
                      v-if="$permissions.can([{ name: 'Listar Modalidades' }])"
                    >
                      Proceso Fase Aulas
                    </inertia-link>
                  </li>
                </ul>
              </li>

              <li 
                v-if="
                  $permissions.can([
                    { name: 'Listar Operadores' }, 
                    { name: 'Listar Procesos' }, 
                    { name: 'Listar Fases' }, 
                    { name: 'Listar Modalidades' }, 
                    { name: 'Listar Escuelas' }
                  ])
                "
              >
                <a
                  href="javascript: void(0);"
                  class="has-arrow waves-effect"
                  @click="showMenuEspecific([3,5])"
                  :class="{
                    'mm-active':
                      path == 'operadores' ||
                      path == 'procesos' ||
                      path == 'fases' ||
                      path == 'modalidades' ||
                      path == 'escuelas' ||
                      path == 'tipo-extraordinario',
                  }"
                >
                  <span>Gestion de Procesos</span>
                </a>
                <ul class="sub-menu" aria-expanded="false" v-show="show_menus[5]">
                  <li :class="{ 'mm-active': path == 'operadores' }">
                    <inertia-link
                      :href="route('admin.operadores.index')"
                      :class="{ active: path == 'operadores' }"
                      v-if="$permissions.can([{ name: 'Listar Operadores' }])"
                    >
                      Operadores
                    </inertia-link>
                  </li>
                  <li :class="{ 'mm-active': path == 'procesos' }">
                    <inertia-link
                      :href="route('admin.procesos.index')"
                      :class="{ active: path == 'procesos' }"
                      v-if="$permissions.can([{ name: 'Listar Procesos' }])"
                    >
                      Procesos
                    </inertia-link>
                  </li>
                  <li :class="{ 'mm-active': path == 'fases' }">
                    <inertia-link
                      :href="route('admin.fases.index')"
                      :class="{ active: path == 'fases' }"
                      v-if="$permissions.can([{ name: 'Listar Fases' }])"
                    >
                      Fases
                    </inertia-link>
                  </li>
                  <li :class="{ 'mm-active': path == 'modalidades' }">
                    <inertia-link
                      :href="route('admin.proceso_fases.index')"
                      :class="{ active: path == 'modalidades' }"
                      v-if="$permissions.can([{ name: 'Listar Modalidades' }])"
                    >
                      Modalidades
                    </inertia-link>
                  </li>
                  <li
                    :class="{
                      'mm-active': path == 'tipo-extraordinario',
                    }"
                  >
                    <inertia-link
                      :href="route('admin.tipo_extraordinarios.index')"
                      :class="{
                        active: path == 'tipo-extraordinario',
                      }"
                      v-if="
                        $permissions.can([
                          {
                            name: 'Listar Tipo-Extraordinario',
                          },
                        ])
                      "
                    >
                      Tipos de Extraordinario
                    </inertia-link>
                  </li>
                  <li :class="{ 'mm-active': path == 'escuelas' }">
                    <inertia-link
                      :href="route('admin.escuelas.index')"
                      :class="{ active: path == 'escuelas' }"
                      v-if="$permissions.can([{ name: 'Listar Escuelas' }])"
                    >
                      Escuelas
                    </inertia-link>
                  </li>
                </ul>
              </li>

              <li 
                v-if="
                  $permissions.can([
                    { name: 'Listar Documentacion-Proceso'},
                    { name: 'Listar Tipo-Documento' },
                    { name: 'Listar Tipo-Extraordinario'},
                    { name: 'Listar Sedes'}
                  ])
                "
              >
                <a
                  href="javascript: void(0);"
                  class="has-arrow waves-effect"
                  @click="showMenuEspecific([3,6])"
                  :class="{
                    'mm-active':
                      path == 'documentacion-proceso' ||
                      path == 'tipo-documento' ||
                      path == 'tipo-extraordinario' ||
                      path == 'tipo-solicitud'
                  }"
                >
                  <span>Documentos</span>
                </a>
                <ul class="sub-menu" aria-expanded="false" v-show="show_menus[6]">
                  <li
                    :class="{
                      'mm-active': path == 'documentacion-proceso',
                    }"
                  >
                    <inertia-link
                      :href="route('admin.documentacion_procesos.index')"
                      :class="{
                        active: path == 'documentacion-proceso',
                      }"
                      v-if="
                        $permissions.can([
                          {
                            name: 'Listar Documentacion-Proceso',
                          },
                        ])
                      "
                    >
                      Documentacion por Proceso
                    </inertia-link>
                  </li>
                  <li
                    :class="{
                      'mm-active': path == 'tipo-documento',
                    }"
                  >
                    <inertia-link
                      :href="route('admin.tipo_docs.index')"
                      :class="{
                        active: path == 'tipo-documento',
                      }"
                      v-if="$permissions.can([{ name: 'Listar Tipo-Documento' }])"
                    >
                      Tipos de Documento
                    </inertia-link>
                  </li>
                  
                  <li
                    :class="{
                      'mm-active': path == 'tipo-solicitud',
                    }"
                  >
                    <inertia-link
                      :href="route('admin.tipo_solicitudes.index')"
                      :class="{
                        active: path == 'tipo-solicitud',
                      }"
                      v-if="
                        $permissions.can([
                          {
                            name: 'Listar Sedes',
                          },
                        ])
                      "
                    >
                      Tipos de Solicitud
                    </inertia-link>
                  </li>
                </ul>
              </li>

              <li 
                v-if="
                  $permissions.can([
                    { name: 'Listar Conceptos' },
                    { name: 'Listar Concepto-Montos' }
                  ])
                "
              >
                <a
                  href="javascript: void(0);"
                  class="has-arrow waves-effect"
                  @click="showMenuEspecific([3,7])"
                  :class="{
                    'mm-active':
                      path == 'conceptos' ||
                      path == 'conceptos-montos'
                  }"
                >
                  <span>Gestion de Conceptos</span>
                </a>
                <ul class="sub-menu" aria-expanded="false" v-show="show_menus[7]">
                  <li :class="{ 'mm-active': path == 'conceptos' }">
                    <inertia-link
                      :href="route('admin.conceptos.index')"
                      :class="{ active: path == 'conceptos' }"
                      v-if="$permissions.can([{ name: 'Listar Conceptos' }])"
                    >
                      Conceptos
                    </inertia-link>
                  </li>
                  <!---->
                  <li
                    :class="{
                      'mm-active': path == 'conceptos-montos',
                    }"
                  >
                    <inertia-link
                      :href="route('admin.concepto_montos.index')"
                      :class="{
                        active: path == 'conceptos-montos',
                      }"
                      v-if="$permissions.can([{ name: 'Listar Concepto-Montos' }])"
                    >
                      Concepto de Montos
                    </inertia-link>
                  </li>
                </ul>
              </li>
              <li 
                v-if="
                  $permissions.can([
                    { name: 'Listar Sedes' },
                    { name: 'Listar Colegios' },
                    { name: 'Listar Ubigeos' }
                  ])
                "
              >
                <a
                  href="javascript: void(0);"
                  class="has-arrow waves-effect"
                  @click="showMenuEspecific([3,8])"
                  :class="{
                    'mm-active':
                      path == 'universidades' ||
                      path == 'colegios' ||
                      path == 'ubigeos'
                  }"
                >
                  <span>Gestion de Instituciones</span>
                </a>
                <ul class="sub-menu" aria-expanded="false" v-show="show_menus[8]">
                  <li :class="{ 'mm-active': path == 'universidades' }">
                    <inertia-link
                      :href="route('admin.universidades.index')"
                      :class="{ active: path == 'universidades' }"
                      v-if="$permissions.can([{ name: 'Listar Sedes' }])"
                    >
                      Universidades
                    </inertia-link>
                  </li>
                  <li :class="{ 'mm-active': path == 'colegios' }">
                    <inertia-link
                      :href="route('admin.colegios.index')"
                      :class="{ active: path == 'colegios' }"
                      v-if="$permissions.can([{ name: 'Listar Colegios' }])"
                    >
                      Colegios
                    </inertia-link>
                  </li>
                  <li :class="{ 'mm-active': path == 'ubigeos' }">
                    <inertia-link
                      :href="route('admin.ubigeos.index')"
                      :class="{ active: path == 'ubigeos' }"
                      v-if="$permissions.can([{ name: 'Listar Ubigeos' }])"
                    >
                      Ubigeos
                    </inertia-link>
                  </li>
                </ul>
              </li>
              <!--Postulantes-->
              <!--
              <li :class="{ 'mm-active': path == 'turnos' }">
                <inertia-link
                  :href="route('admin.turnos.index')"
                  :class="{ active: path == 'turnos' }"
                  v-if="$permissions.can([{ name: 'Listar Turnos' }])"
                >
                  Turnos
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'areas' }">
                <inertia-link
                  :href="route('admin.areas.index')"
                  :class="{ active: path == 'areas' }"
                  v-if="$permissions.can([{ name: 'Listar Areas' }])"
                >
                  Areas
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'pabellones' }">
                <inertia-link
                  :href="route('admin.pabellones.index')"
                  :class="{ active: path == 'pabellones' }"
                  v-if="$permissions.can([{ name: 'Listar Pabellones' }])"
                >
                  Pabellones
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'sedes' }">
                <inertia-link
                  :href="route('admin.sedes.index')"
                  :class="{ active: path == 'sedes' }"
                  v-if="$permissions.can([{ name: 'Listar Sedes' }])"
                >
                  Sedes
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'aulas' }">
                <inertia-link
                  :href="route('admin.aulas.index')"
                  :class="{ active: path == 'aulas' }"
                  v-if="$permissions.can([{ name: 'Listar Sedes' }])"
                >
                  Aulas
                </inertia-link>
              </li>
              -->
            </ul>
          </li>
          <li v-if="false">
            <a
              href="javascript: void(0);"
              class="has-arrow waves-effect"
              @click="mostrarMenu(2)"
              :class="{
                'mm-active':
                  path == 'viewbusqueda' ||
                  path == 'inscritos' ||
                  path == 'generales',
              }"
            >
              <i class="uil-window-section"></i>
              <span>Aulas</span>
            </a>
            <ul class="sub-menu" aria-expanded="false" v-show="show_menus[2]">
              <!-- <li :class="{ 'mm-active': path == 'viewbusqueda' }">
                <inertia-link
                  :href="route('operador.reportes.viewbusqueda')"
                  :class="{ active: path == 'viewbusqueda' }"
                  v-if="$permissions.can([{ name: 'Listar Atendidos' }])"
                >
                  Busqueda General
                </inertia-link>
              </li> -->
              <li :class="{ 'mm-active': path == 'viewatendidos' }">
                <inertia-link
                  :href="route('operador.reportes.viewatendidos')"
                  :class="{ active: path == 'viewatendidos' }"
                  v-if="$permissions.can([{ name: 'Listar Atendidos' }])"
                >
                  Atendidos
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'viewregistrados' }">
                <inertia-link
                  :href="route('operador.reportes.viewregistrados')"
                  :class="{ active: path == 'viewregistrados' }"
                  v-if="$permissions.can([{ name: 'Listar Colegios' }])"
                >
                  Registrados
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'viewpostulantes' }">
                <inertia-link
                  :href="route('operador.reportes.viewpostulantes')"
                  :class="{ active: path == 'viewpostulantes' }"
                  v-if="$permissions.can([{ name: 'Listar Colegios' }])"
                >
                  Postulantes
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'viewpreinscritos' }">
                <inertia-link
                  :href="route('operador.reportes.viewpreinscritos')"
                  :class="{ active: path == 'viewpreinscritos' }"
                  v-if="$permissions.can([{ name: 'Listar Inscritos' }])"
                >
                  Pre - Inscritos
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'viewinscritos' }">
                <inertia-link
                  :href="route('operador.reportes.viewinscritos')"
                  :class="{ active: path == 'viewinscritos' }"
                  v-if="$permissions.can([{ name: 'Listar Inscritos' }])"
                >
                  Inscritos
                </inertia-link>
              </li>
              <li :class="{ 'mm-active': path == 'viewgenerales' }">
                <inertia-link
                  :href="route('operador.reportes.viewgenerales')"
                  :class="{ active: path == 'viewgenerales' }"
                  v-if="$permissions.can([{ name: 'Listar Generales' }])"
                >
                  Generales
                </inertia-link>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </div>
</template>
<script>
export default {
  data() {
    return {
      app_url: this.$root.app_url,
      show_menus: [false, false, false, false, false, false, false, false, false, false, false, false, false],
      show_sidebar: true,
    };
  },
  computed: {
    path() {
      return window.location.pathname.split("/")[4];
    },
    menu() {
      let menu = [
        {
          name: "inicio",
          icon: "uil-home-alt",
          children: null,
          path: route("admin.dashboard"), // Si no tiene children debe tener rutas
        },
        {
          name: "operaciones",
          children: [
            {
              name: "validaciones",
              path: route("operador.validaciones"),
            },
            {
              name: "busqueda",
              path: route("operador.busqueda"),
            },
            {
              name: "distribucion de atenciones",
              path: route("operador.distribucion_atenciones"),
            },
            {
              name: "descuentos",
              path: "#",
            },
          ],
          icon: "fas fa-cubes",
        },
        {
          name: "reportes",
          children: [
            {
              name: "Atendidos",
              path: route("operador.reportes.viewatendidos"),
            },
            {
              name: "Pre-Inscritos",
              path: route("operador.reportes.viewpreinscritos"),
            },
            {
              name: "Inscritos",
              path: route("operador.reportes.viewinscritos"),
            },
            {
              name: "Generales",
              path: route("operador.reportes.viewgenerales"),
            },
          ],
          icon: "fas fa-paste",
        },
      ];

      if (this.$page.props.user.is_admin) {
        menu.push({
          name: "mantenimiento",
          children: [
            {
              name: "usuarios",
              path: route("admin.usuarios.index"),
            },
            {
              name: "roles",
              path: route("admin.roles.index"),
            },
            {
              name: "operadores",
              path: route("admin.operadores.index"),
            },
            {
              name: "colegios",
              path: route("admin.colegios.index"),
            },
            {
              name: "ubigeos",
              path: route("admin.ubigeos.index"),
            },
            {
              name: "modalidades",
              path: route("admin.proceso_fases.index"),
            },
            {
              name: "fases",
              path: route("admin.fases.index"),
            },
            {
              name: "procesos",
              path: route("admin.procesos.index"),
            },
            {
              name: "escuelas",
              path: route("admin.escuelas.index"),
            },
            {
              name: "especialidades",
              path: route("admin.especialidades.index"),
            },
            {
              name: "instrumentos",
              path: route("admin.instrumentos.index"),
            },
            {
              name: "documentacion por proceso",
              path: route("admin.documentacion_procesos.index"),
            },
            /*{
              name: 'documentos de identidad',
              path: route('admin.docu_tipos.index')
            },*/
            {
              name: "Tipos de documentos",
              path: route("admin.tipo_docs.index"),
            },
            {
              name: "Tipo de extraordinario",
              path: route("admin.tipo_extraordinarios.index"),
            },
            {
              name: "Tipo de solicitud",
              path: route("admin.tipo_solicitudes.index"),
            },
            {
              name: "Conceptos",
              path: route("admin.conceptos.index"),
            },
            {
              name: "Concepto montos",
              path: route("admin.concepto_montos.index"),
            },
            {
              name: "Turnos",
              path: route("admin.turnos.index"),
            },
            {
              name: "Areas",
              path: route("admin.areas.index"),
            },
            {
              name: "Pabellones",
              path: route("admin.pabellones.index"),
            },
            {
              name: "Sedes",
              path: route("admin.sedes.index"),
            },
            {
              name: "Aulas",
              path: route("admin.aulas.index"),
            },
          ],
          icon: "fas fa-tools",
        });
      }

      return menu;
    },
  },
  created() {
    let mantenimiento_tabs = [
      "usuarios",
      "roles",
      "operadores",
      "colegios",
      "modalidades",
      "fases",
      "procesos",
      "escuelas",
      "especialidades",
      "instrumentos",
      "documentacion",
      "docutipos",
      "tipo_docs",
      "ubigeos",
      "aulas",
    ];
    this.show_menus[3] = mantenimiento_tabs.includes(this.path);
  },
  methods: {
    showMenuEspecific(elements){
      elements.map((valor)=>{
        if(valor===elements[elements.length-1]){
          this.$set(this.show_menus, valor, !this.show_menus[valor]);
        }
        //this.show_menus[valor]=true;
        //this.$set(this.show_menus, valor, !this.show_menus[valor]);
        //this.$set(this.show_menus, valor, true);
        //this.$set(this.show_menus, valor, true);
      });
      //this.sh
    },
    mostrarMenu(orden) {
      this.$set(this.show_menus, orden, !this.show_menus[orden]);

      for (let index = 0; index < this.show_menus.length; index++) {
        if (index == orden) {
          continue;
        }
        this.$set(this.show_menus, index, false);
      }
    },
    mostrarOcultarBarraLateral() {
      let sitebody = document.body;
      this.show_sidebar = !this.show_sidebar;

      if (this.show_sidebar) {
        sitebody.classList.remove("vertical-collpsed");
      } else {
        sitebody.classList.add("vertical-collpsed");
      }
    },
  },
};
</script>

<style>
.vertical-menu {
  overflow-y: auto;
}
.vertical-collpsed .vertical-menu {
  overflow-y: unset !important;
}
</style>
