<!-- :href="route('admin.dashboard')" -->
<!-- v-if="$permissions.can([{ name: 'Listar Dashboard' }])"-->
<template>
  
  <div class="vertical-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
      <a href="#" class="mt-3 d-block auth-logo">
        <img
          class="tw-object-contain tw-h-20 tw-w-full md:tw-object-scale-down"
          src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/recursoshumanos/recursoshumanos_dorado_negro_recorte"
          alt="sisadmision"
          height="40"
        />
      </a>
    </div>

    <div data-simplebar class="sidebar-menu-scroll">
      <div id="sidebar-menu">
        <ul class="metismenu list-unstyled" id="side-menu">
          <li class="menu-title">Menu</li>

          <li v-for="(tab, index) in menu" :key="tab.name">
            <inertia-link
              :href="tab.path"
              class="button-menu"
              :class="{ 'button-active': tab.state }"
              @click="seleccionarBar(tab)"
              v-if="!tab.children"
            >
              <i :class="tab.icon" style="color:white;"></i>
              <span style="color:white;">{{ tab.name | capitalize }}</span>
            </inertia-link>
            <!-- <template v-else> -->
            <template v-else-if="tab.show">
              <a
                href="javascript: void(0);"
                class="has-arrow waves-effect button-menu"
                style="color:white;"
                @click="seleccionarMostrar(tab, index)"
                :class="{ 'button-active': tab.state }"
              >
                <i :class="tab.icon" style="color:white;"></i>
                <span style="color:white;">{{ tab.name | capitalize }}</span>

              </a>
              <ul
                class="sub-menu"
                aria-expanded="false"
                v-show="show_menus[index]"
              >
                <li
                  v-for="subtab in tab.children"
                  :key="subtab.name"
                  class="button-menu"
                  :class="{ 'button-active': subtab.state }"
                >
                  <inertia-link
                    :href="subtab.path"
                    style="color:white;"
                    :class="{ active: path == subtab.name }"
                    v-if="subtab.show === undefined || subtab.show"
                    @click="seleccionarSubBar(subtab)"
                  >
                  <div style="display: inline-flex;margin-right: 3px;">
                    {{ subtab.name | capitalize }}
                    <span>&nbsp;</span>
                    <div v-if="subtab.name === 'CV' ">
                      <b-badge pill variant="info"> Nuevo</b-badge>
                    </div>
                    <div v-if="subtab.name === 'Reporte 2' ">
                      <b-badge pill variant="info"> Nuevo</b-badge>
                    </div>
                   
                  </div>
                  </inertia-link>
                </li>
              </ul>
            </template>
          </li>

          <!-- <li :class="{ 'mm-active': path == 'dashboard' }">
            <inertia-link
              :class="{ active: path == 'dashboard' }"
              :href="route('admin.dashboard')"
              v-if="$permissions.can([{ name: 'Listar Dashboard' }])"
            >
              <i class="uil-home-alt" style="color:white;"></i>
              <span style="color:white;">Dashboard</span>
            </inertia-link>
          </li> -->
          <!--
          <li
          >
            <a
              href="javascript: void(0);"
              class="has-arrow waves-effect"
              @click="mostrarMenu(0)"
              :class="{
                'mm-active':
                path == 'usuarios'
              }"
            >
              <i class="uil-window-section"></i>
              <span>Administracion</span>
            </a>
            <ul class="sub-menu" aria-expanded="false" v-show="show_menus[0]">
              <li :class="{ 'mm-active': path == 'usuarios' }">
                <inertia-link
                  :href="route('admin.usuarios')"
                  :class="{ active: path == 'usuarios' }"
                >
                  Usuarios
                </inertia-link>
              </li>
            </ul>
          </li>
          <li :class="{ 'mm-active': path == 'legajos' }">
            <inertia-link
              :class="{ active: path == 'legajos' }"
              :href="route('escalafon.legajos')"
            >
              <i class="uil-home-alt" style="color:white;"></i>
              <span style="color:white;">Escalafón</span>
            </inertia-link>
          </li>-->
        </ul>
      </div>
    </div>
  </div>
</template>
<script>
import { useAdminNavStore } from '@/Store/admin-nav';
const store = useAdminNavStore();
const variablestatica ="hola";
export default {
  data() {
    return {
      app_url: this.$root.app_url,
      show_menus: [false, false, false, false, false],
      show_sidebar: true,
      variablestatica:variablestatica,
      contratoActual: '',
      menu: []
    };
  },
  mounted() {
    this.menu = this.getMenu();
    const store = useAdminNavStore();
    const tab = store.getTab;
    const subtab = store.getSubtab;
    const index = store.getIndex;
    if (tab) {
        this.menu.find(element => element.name === tab).state = true;
    }
    if (subtab) {
        this.menu.find(element => element.name === tab).children.find(element => element.name === subtab).state = true;
        this.mostrarMenu(index);
    }
  },
  computed: {

    path() {
      // console.log("Anterior" ,this.variablestatica);
      return window.location.pathname.split("/")[4];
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
    this.show_menus[2] = mantenimiento_tabs.includes(this.path);

    let sitebody = document.body;
    if (sitebody.clientWidth >= 992) {
        sitebody.classList.add("sidebar-enable");
    }else{
        sitebody.classList.add("vertical-collpsed")
        // this.$store.dispatch("setShowSideBar", false);
    }

    this.obtenerContrato();
  },
  methods: {
    getMenu() {
      let menu = [
        {
          name: "inicio",
          icon: "uil-home-alt",
          children: null,
          path: route("admin.dashboard"), // Si no tiene children debe tener rutas
          show: this.$permissions.can([{ name: 'Listar Inicio' }]),
          state: false
        },
        {
          name: "administracion",
          show: this.$permissions.can([{ name: 'Listar Administracion' }]),
          children: [
            {
              name: "Permisos",
              path: route("escalafon.permissions.index"),
              state: false
            },
            {
              name: "Usuarios ",
              path: route("escalafon.usuarios.index"),
              state: false

            },
            {
              name: "Roles",
              path: route("escalafon.roles.index"),
              state: false
            },
          ],
          icon: "uil-user-square",
          state: false
        },
        {
          name: "escalafon",
          show: this.$permissions.can([{ name: 'Listar Escalafon' }]),
          children: [
            {
              name: "Legajos",
              show: this.$permissions.can([{ name: 'Legajos Escalafon' }]),
              path: route("escalafon.personales.index"),
              state: false
            },
            {
              name: "Busqueda de Personas",
              show: this.$permissions.can([{ name: 'Busqueda_Personas Escalafon' }]),
              path: route("escalafon.busqueda.index"),
              state: false
            },
          ],
          icon: "uil-books",
          state: false
        },
        {
          name: "validaciones",
          show: this.$permissions.can([{ name: 'Por_Atender Validaciones' }]),
          children: [
            {
              name: "Nuevos",
              show: this.$permissions.can([{ name: 'Por_Atender Validaciones' }]),
              path: route("escalafon.validaciones.specific", 'NUEVO'),
              state: false
            },
            {
              name: "Primera Atencion",
              show: this.$permissions.can([{ name: 'Observados Validaciones' }]),
              path: route("escalafon.validaciones.specific", 'PRIMERA ATENCION'),
              state: false
            },
            {
              name: "Corregidos",
              show: this.$permissions.can([{ name: 'Observados Validaciones' }]),
              path: route("escalafon.validaciones.specific", 'CORREGIDO'),
              state: false
            },
            {
              name: "Modificados",
              show: this.$permissions.can([{ name: 'Observados Validaciones' }]),
              path: route("escalafon.validaciones.specific", 'MODIFICADO'),
              state: false
            },
            {
              name: "Observados",
              show: this.$permissions.can([{ name: 'Observados Validaciones' }]),
              path: route("escalafon.validaciones.specific", 'OBSERVADO'),
              state: false
            },
            {
              name: "Finalizados",
              show: this.$permissions.can([{ name: 'Observados Validaciones' }]),
              path: route("escalafon.validaciones.specific", 'FINALIZADO'),
              state: false
            },
            {
              name: "Automatizaciones",
              show: this.$permissions.can([{ name: 'Listar Administracion' }]),
              path: route("escalafon.automatizacion_validaciones"),
              state: false
            },
            {
              name: "Automatizaciones General",
              show: this.$permissions.can([{ name: 'Listar Administracion' }]),
              path: route("escalafon.automatizacion_validacion_global"),
              state: false
            },
            {
              name: "Historial Validaciones",
              show: this.$permissions.can([{ name: 'Por_Atender Validaciones' }]),
              path: route("escalafon.historial_validaciones"),
              state: false
            },
          ],
          icon: "uil-user-square",
          state: false
        },
        {
          name: "configuración",
          show: this.$permissions.can([{ name: 'Listar Configuracion' }]),
          children: [
            //{
            //name: "Roles de Usuario",
            //path: route("escalafon.rol_usuarios.index"),
            //},
            {
              name: "Tipo de Grados",
              show: this.$permissions.can([{ name: 'Tipo_Grados Configuracion' }]),
              path: route("escalafon.grados.index"),
              state: false
            },
            {
              name: "Tipo de Grados Academicos",
              // show: this.$permissions.can([{ name: 'Tipo_Grados Configuracion' }]),
              path: route("escalafon.grados_academicos.index"),
              state: false
            },
            {
              name: "Tipo de Idiomas",
              show: this.$permissions.can([{ name: 'Tipo_Idiomas Configuracion' }]),
              path: route("escalafon.idiomas.index"),
              state: false
            },
            {
              name: "Tipo de Discapacidades",
              show: this.$permissions.can([{ name: 'Tipo_Discapacidades Configuracion' }]),
              path: route("escalafon.tipo_discapacidades.index"),
              state: false
            },
            {
              name: "Tipo Documento Legajos",
              show: this.$permissions.can([{ name: 'Tipo_Documento_Legajos Configuracion' }]),
              path: route("escalafon.tipo_documento_legajos.index"),
              state: false
            },
            {
              name: "Tipo de Documentos Identidad",
              show: this.$permissions.can([{ name: 'Tipo_Documento_Identidades Configuracion' }]),
              path: route("escalafon.tipo_documentos.index"),
              state: false
            },
            {
              name: "Tipo de Familiares",
              show: this.$permissions.can([{ name: 'Tipo_Familiares Configuracion' }]),
              path: route("escalafon.tipo_familias.index"),
              state: false
            },
            //{
              //name: "Tipo de Reconocimientos",
              //show: this.$permissions.can([{ name: 'Tipo_Reconocimientos Configuracion' }]),
              //path: route("escalafon.tipo_reconocimientos.index"),
            //},
            {
              name: "Tipo de Eventos Laborales",
              show: this.$permissions.can([{ name: 'Tipo_Evento_Laborales Configuracion' }]),
              path: route("escalafon.tipo_periodos.index"),
              state: false
            },
            //{
              //name: "Tipo de Categorias",
              //show: this.$permissions.can([{ name: 'Tipo_Categorias Configuracion' }]),
              //path: route("escalafon.tipo_categorias.index"),
            //},
            {
              name: "Tipos de Trabajador",
              show: this.$permissions.can([{ name: 'Tipo_Trabajador Configuracion' }]),
              path: route("escalafon.tipo_trabajadores.index"),
              state: false
            },
            {
              name: "Condiciones de Trabajador",
              show: this.$permissions.can([{ name: 'Condicion_Trabajador Configuracion' }]),
              path: route("escalafon.condicion_trabajadores.index"),
              state: false
            },
            {
              name: "Categorias de Trabajador",
              show: this.$permissions.can([{ name: 'Categoria_Trabajador Configuracion' }]),
              path: route("escalafon.categoria_trabajadores.index"),
              state: false
            },
            {
              name: "Leyes de Ingreso",
              show: this.$permissions.can([{ name: 'Ley_Ingresos Configuracion' }]),
              path: route("escalafon.ley_ingresos.index"),
              state: false
            },
            //{
              //name: "Tipos de Ingreso",
              //show: this.$permissions.can([{ name: 'Tipo_Ingresos Configuracion' }]),
              //path: route("escalafon.tipo_ingresos.index"),
            //},
            {
              name: "Dependencias",
              show: this.$permissions.can([{ name: 'Dependencias Configuracion' }]),
              path: route("escalafon.dependencias.index"),
              state: false
            },
            {
              name: "Ubicaciones",
              show: this.$permissions.can([{ name: 'Ubicaciones Configuracion' }]),
              path: route("escalafon.ubicaciones.index"),
              state: false
            },
            {
              name: "Ubigeos",
              show: this.$permissions.can([{ name: 'Ubigeos Configuracion' }]),
              path: route("escalafon.ubigeos.index"),
              state: false
            },
            {
              name: "Tipo de Instituciones",
              show: this.$permissions.can([{ name: 'Tipo_Instituciones Configuracion' }]),
              path: route("escalafon.tipo_instituciones.index"),
              state: false
            },
            {
              name: "Instituciones",
              show: this.$permissions.can([{ name: 'Instituciones Configuracion' }]),
              path: route("escalafon.instituciones.index"),
              state: false
            },
            {
              name: "Tipo de Validacion",
              show: this.$permissions.can([{ name: 'Tipo_Validaciones Configuracion' }]),
              path: route("escalafon.tipo_validaciones.index"),
              state: false
            },
          ],
          icon: "uil-cog",
          state: false

        },
        /*{
          name: "infomacion complementaria",
          show: this.$permissions.can([{ name: 'Listar InformacionComplementaria' }]),
          children: [
            //{
            //name: "Documentos Legajos",
            //path: route("escalafon.documento_legajos.index"),
            //},
            //{
            //name: "Cargos Laborales",
            //path: route("escalafon.cargo_laborales.index"),
            //},
              //{
              //name: "Rol Informacion Documento Legajos",
              //path: route("escalafon.rol_informacion_documento_legajos.index"),
              //},
              //{
              //name: "Documentos de Identidad",
              //path: route("escalafon.documento_identidades.index"),
              //},
              //{
              //name: "Info de Idiomas",
              //path: route("escalafon.info_idiomas.index"),
              //},
              //{
              //name: "Estudios",
              //path: route("escalafon.estudios.index"),
              //},
            {
              name: "Instituciones",
              path: route("escalafon.instituciones.index"),
            },
          ],
          icon: "uil-home-alt",

        },*/
       /* {
          name: "operador",
          show: this.$permissions.can([{ name: 'Listar Reportes' }]),
          children: [
            {
              name: "Reporte",
               //path: route("escalafon.reportes"),
              path: "#",
            },
          ],
          icon: "uil-phone-alt",

        },*/
        {
          name: "Reportes",
          show: this.$permissions.can([{ name: 'Listar Reportes' }]),
          children: [
            {
              name: "Reporte",
              show: this.$permissions.can([{ name: 'Reporte Reporte' }]),
              path: route("escalafon.reportes"),
              state: false
            },
            //{
              //name: "Reporte 2",
              //show: this.$permissions.can([{ name: 'Reporte Reporte' }]),
              //path: route("escalafon.reportesv"),
            //},
          ],
          icon: "uil-file-check-alt",
          state: false
        },
        {
          name: "Trabajador",
          show: this.$permissions.can([{ name: 'Listar Trabajador' }]),
          children: [
            {
              name: "Datos Personales",
              show: this.$permissions.can([{ name: 'Datos_Personales Trabajador' }]),
              path: route("trabajador.datos-personales.index"),
              state: false
            },
           /* {
              name: 'CV',
              show: this.$permissions.can([{ name: 'Datos_Personales Trabajador' }]),
              path: route("trabajador.datos-personales-otros.index"),
            },*/
          ],
          icon: "uil-user",
          state: false
        },
        {
          name: "Control",
          show: this.$permissions.can([
                  {name: 'Mostrar Configuración_Control'},
                  {name: 'Listar Tipos_Papeleta'},
                  {name: 'Listar Cargar_Biométricos'},
                  {name: 'Listar Registro_Biométricos'},
                  {name: 'Listar Registro_Biométricos'},
                  {name: 'Listar Asistencias'},
                  {name: 'Programar Vacaciones'},
                  {name: 'Listar Verificaciones'},
                  {name: 'Revisar Vacaciones'},
                  {name: 'Listar Papeleta'},
                  {name: 'Autorizar Papeleta'},
                  {name: 'Registro Papeleta'},
                  {name: 'Retorno Papeleta'},
                  {name: 'Reporte  Papeleta'},
                  {name: 'Reporte_Directivos Papeleta'},
                ]),

          children: [
            {
              name: "Configuración",
              show: this.$permissions.can([{ name: 'Mostrar Configuración_Control' }]),
              path: route("control.configuracion_control.show"),
              state: false
            },
            {
              name: "Tipos de Papeleta",
              show: this.$permissions.can([{ name: 'Listar Tipos_Papeleta' }]),
              path: route("control.tipos_papeleta.index"),
              state: false
            },
            {
              name: "Cargar Biometricos",
              show: this.$permissions.can([{ name: 'Listar Cargar_Biométricos' }]),
              path: route("control.biometricos.index"),
              state: false
            },
            {
              name: "Registro Manual Marcaciones",
              show: this.$permissions.can([{ name: 'Listar Registro_Biométricos' }]),
              path: route("control.biometricos.manual"),
              state: false
            },
            {
              name: "Asistencias",
              show: this.$permissions.can([{ name: 'Listar Asistencias' }]),
              path: route("control.asistencias.index"),
              state: false
            },
            {
              name: "Justificaciones",
              show: this.$permissions.can([{ name: 'Listar Justificaciones' }]),
              path: route("control.justificaciones.index"),
              state: false
            },
            {
              name: "Programar Vacaciones",
              show: this.contratoActual !== '' && this.$permissions.can([{ name: 'Programar Vacaciones' }]),
              path: route("control.vacaciones.iniciar"),
              state: false
            },
            // {
            //   name: "Registro Vacaciones",
            //   path: route("control.registro_previas.iniciar"),
            // },
            {
              name: "Verificaciones",
              show: this.$permissions.can([{ name: 'Listar Verificaciones' }]),
              path: route("control.verificaciones.index"),
              state: false
            },
            {
              name: "Revisar Vacaciones",
              show: this.$permissions.can([{ name: 'Revisar Vacaciones' }]),
              path: route("control.aceptar_previas.iniciar"),
              state: false
            },
            {
               name: "Registro Papeletas de Salida",
              show: this.$permissions.can([{ name: 'Listar Papeleta' }]),
               path: route("control.papeletas.index"),
              state: false
            },
            {
              name: "Autorizar Salida",
              show: this.$permissions.can([{ name: 'Autorizar Papeleta' }]),
              path: route("control.aceptar_papeletas.iniciar"),
              state: false
            },
            {
              name: "Registro en Destino",
              show: this.$permissions.can([{ name: 'Registro Papeleta' }]),
              path: route("control.papeletas_retorno.iniciar"),
              state: false
            },
            {
              name: "Retorno a Oficina",
              show: this.$permissions.can([{ name: 'Retorno Papeleta' }]),
              path: route("control.papeletas_llegada.iniciar"),
              state: false
            },
            {
              name: "Reportes de Papeletas",
              show: this.$permissions.can([{ name: 'Reporte Papeleta' }]),
              path: route("control.reportes_papeletas.iniciar"),
              state: false
            },
            {
              name: "Reportes Directivos",
              show: this.$permissions.can([{ name: 'Reporte_Directivos Papeleta' }]),
              path: route("control.reporte_directivo.iniciar"),
              state: false
            }
          ],
          icon: "uil-user",
          state: false
        },
        // {
        //   name: "Emision Documentos",
        //   show: this.$permissions.can([{ name: 'Listar Administracion' }]),
        //   children: [
        //     {
        //       name: "Emision Documentos ",
        //       path: route("emision_documentos.configuracion.emisor_tipos.index"),
        //     },
        //   ],
        //   icon: "uil-user-square",
        // },
        // {
        //   name: "Solicitud Documentos",
        //   show: this.$permissions.can([{ name: 'Listar Administracion' }]),
        //   children: [
        //     {
        //       name: "Por Atender",
        //       path: route("emision_documentos.configuracion.emisor_tipos.index"),
        //     },
        //     {
        //       name: "Observados",
        //       show: this.$permissions.can([{ name: 'Listar Administracion' }]),
        //       path: route("emision_documentos.configuracion.emisor_tipos.index"),
        //     },
        //     {
        //       name: "Atendidos",
        //       path: route("emision_documentos.configuracion.emisor_tipos.index"),
        //     },
        //   ],
        //   icon: "uil-user-square",
        // },
        // {
        //   name: "Mis Solicitudes",
        //   show: this.$permissions.can([{ name: 'Listar Administracion' }]),
        //   children: [
        //     {
        //       name: "Mis Solicitudes",
        //       path: route("emision_documentos.configuracion.emisor_tipos.index"),
        //     },
        //   ],
        //   icon: "uil-user-square",
        // },
        // {
        //   name: "Pensiones",
        //   icon: "uil-home-alt",
        //   children: null,
        //   path: "#", // Si no tiene children debe tener rutas
        // },
        // {
        //   name: "Planillas",
        //   icon: "uil-home-alt",
        //   children: null,
        //   path: "#", // Si no tiene children debe tener rutas
        // },
        // {
        //   name: "Conserjeria",
        //   icon: "uil-home-alt",
        //   children: null,
        //   path: "#", // Si no tiene children debe tener rutas
        // },
        // {
        //   name: "PAD",
        //   icon: "uil-home-alt",
        //   children: null,
        //   path: "#", // Si no tiene children debe tener rutas
        // },
        // {
        //   name: "Capacitaciones",
        //   icon: "uil-home-alt",
        //   children: null,
        //   path: "#", // Si no tiene children debe tener rutas
        // },
        // {
        //   name: "Control",
        //   icon: "uil-home-alt",
        //   children: null,
        //   path: "#", // Si no tiene children debe tener rutas
        // },
      ];
      //const store = useAdminNavStore();
      //const path = store.getPath;
      //const path = ['administracion','Permisos'];
      //if (path.length >= 1) {
        //menu.find(element => element.name === path[0]).state = true;
      //}
      //if (path.length >= 2) {
        //let index = menu.findIndex(element => element.name === path[0]);
        //this.mostrarMenu(index);
        //subtabActual = menu.find(element => element.name === path[0]).children.find(element => element.name === path[1]).state = true;
      //}
      return menu;
    },
    seleccionarBar(tab) {
      const store = useAdminNavStore();
      store.updateTab(tab.name);
    },
    seleccionarSubBar(subtab){
      const store = useAdminNavStore();
      store.updateSubtab(subtab.name);
    },
    seleccionarMostrar(tab, index){
      this.seleccionarBar(tab);
      this.mostrarMenu(index);
    },
    /*showMenuEspecific(elements){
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
             },*/
    getRenderedName(item) {
      const div = document.createElement("div");
      div.innerHTML = item.name;
      return div.firstChild.outerHTML;
    },
    mostrarMenu(orden) {
      const store = useAdminNavStore();
      store.updateIndex(orden);
      this.$set(this.show_menus, orden, !this.show_menus[orden]);
      this.variablestatica = orden;
    },
    mostrarMenuInicial(orden) {
      const store = useAdminNavStore();
      store.updateIndex(orden);
      this.$set(this.show_menus, orden, !this.show_menus[orden]);
      this.variablestatica = orden;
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
    async obtenerContrato(){
      await axios.get(`control/contrato_actual`).then(response => {
        this.contratoActual = response.data;
      }).catch (function(error) {
          console.log(error);
      });
    }
  },
};
</script>

<style>
.vertical-menu {
  overflow-y: auto;
  background-color: #64001D;
}
.vertical-collpsed .vertical-menu {
  overflow-y: unset !important;
  background-color: #64001D;
}
.navbar-brand-box{
  background-color: #64001D;
}
.button-active {
  background-color: #823038;
}

.button-menu:hover {
  background-color: #823038;
}
/* Estilos para la barra de desplazamiento */
::-webkit-scrollbar {
  width: 12px; /* Ancho de la barra de desplazamiento */
}

/* Color del fondo de la barra de desplazamiento */
::-webkit-scrollbar-track {
  background-color: #f1f1f1;
}

/* Color del "pulgar" de la barra de desplazamiento */
::-webkit-scrollbar-thumb {
  background-color: #64001d; /* Cambia este color al que desees */
}
</style>
