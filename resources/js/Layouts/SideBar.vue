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
              :class="{ 'mm-active': path == tab.name }"
              v-if="!tab.children"
            >
              <i :class="tab.icon" style="color:white;"></i>
              <span style="color:white;">{{ tab.name | capitalize }}</span>
            </inertia-link>
            <!-- <template v-else> -->
            <template v-else-if="tab.show">
              <a
                href="javascript: void(0);"
                class="has-arrow waves-effect"
                style="color:white;"
                @click="mostrarMenu(index)"
                :class="{ 'mm-active': false }"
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
                  :class="{ 'mm-active': path == subtab.name }"
                >
                  <inertia-link
                    :href="subtab.path"
                    style="color:white;"
                    :class="{ active: path == subtab.name }"
                    v-if="subtab.show === undefined || subtab.show"
                  >
                    {{ subtab.name | capitalize }}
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
const variablestatica ="hola";
export default {
  data() {
    return {
      app_url: this.$root.app_url,
      show_menus: [false, false, false, false, false],
      show_sidebar: true,
      variablestatica:variablestatica,
      contratoActual: '',
    };
  },
  computed: {
    
    path() {
      // console.log("Anterior" ,this.variablestatica);
      return window.location.pathname.split("/")[4];
    },
    menu() {
      let menu = [
        {
          name: "inicio",
          icon: "uil-home-alt",
          children: null,
          path: route("admin.dashboard"), // Si no tiene children debe tener rutas
          show: this.$permissions.can([{ name: 'Listar Inicio' }]),
        },
        {
          name: "administracion",
          show: this.$permissions.can([{ name: 'Listar Administracion' }]),
          children: [
            {
              name: "Permisos",
              path: route("escalafon.permissions.index"),
            },
            {
              name: "Usuarios ",
              path: route("escalafon.usuarios.index"), 
              
            },
            {
              name: "Roles",
              path: route("escalafon.roles.index"),
            },
          ],
          icon: "uil-user-square",
        },
        {
          name: "escalafon",
          show: this.$permissions.can([{ name: 'Listar Escalafon' }]),
          children: [
            {
              name: "Legajos",
              path: route("escalafon.personales.index"),
            },
            {
              name: "Busqueda de Personas",
              path: route("escalafon.busqueda.index"),
            },
          ],
          icon: "uil-books",
        },
        {
          name: "validaciones",
          show: this.$permissions.can([{ name: 'Listar Administracion' }]),
          children: [
            {
              name: "Por Atender",
              path: route("escalafon.validaciones.specific", 1),
            },
            {
              name: "Observados",
              path: route("escalafon.validaciones.specific", 3),
            },
            {
              name: "Atendidos",
              path: route("escalafon.validaciones.specific", 2),
            },
          ],
          icon: "uil-user-square",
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
              path: route("escalafon.grados.index"),
            },
            {
              name: "Tipo de Idiomas",
              path: route("escalafon.idiomas.index"),
            },
            {
              name: "Tipo de Discapacidades",
              path: route("escalafon.tipo_discapacidades.index"),
            },
            {
              name: "Tipo Documento Legajos",
              path: route("escalafon.tipo_documento_legajos.index"),
            },
            {
              name: "Tipo de Documentos Identidad",
              path: route("escalafon.tipo_documentos.index"),
            },
            {
              name: "Tipo de Familiares",
              path: route("escalafon.tipo_familias.index"),
            },
            {
              name: "Tipo de Reconocimientos",
              path: route("escalafon.tipo_reconocimientos.index"),
            },
            {
              name: "Tipo de Eventos Laborales",
              path: route("escalafon.tipo_periodos.index"),
            },
            {
              name: "Tipo de Categorias",
              path: route("escalafon.tipo_categorias.index"),
            },
            {
              name: "Tipos de Trabajador",
              path: route("escalafon.tipo_trabajadores.index"),
            },
            {
              name: "Condiciones de Trabajador",
              path: route("escalafon.condicion_trabajadores.index"),
            },
            {
              name: "Categorias de Trabajador",
              path: route("escalafon.categoria_trabajadores.index"),
            },
            {
              name: "Leyes de Ingreso",
              path: route("escalafon.ley_ingresos.index"),
            },
            {
              name: "Tipos de Ingreso",
              path: route("escalafon.tipo_ingresos.index"),
            },
            {
              name: "Dependencias",
              path: route("escalafon.dependencias.index"),
            },
            {
              name: "Ubicaciones",
              path: route("escalafon.ubicaciones.index"),
            },
            {
              name: "Ubigeos",
              path: route("escalafon.ubigeos.index"),
            },
            {
              name: "Tipo de Instituciones",
              path: route("escalafon.tipo_instituciones.index"),
            },
            {
              name: "Instituciones",
              path: route("escalafon.instituciones.index"),
            },
            {
              name: "Tipo de Validacion",
              path: route("escalafon.tipo_validaciones.index"),
            },
          ],
          icon: "uil-cog",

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
              path: route("escalafon.reportes"),
            },
          ],
          icon: "uil-file-check-alt",
        },
        {
          name: "Trabajador",
          show: this.$permissions.can([{ name: 'Listar Trabajador' }]),
          children: [
            {
              name: "Datos Personales",
              path: route("trabajador.datos-personales.index"),
            },
          ],
          icon: "uil-user",
        },
        {
          name: "Control",
          show: this.$permissions.can([
                  {name: 'Listar Control'},
                  {name: 'Programar Vacaciones'},
                  {name: 'Revisar Vacaciones'},
                  // {name: 'Registro PapeletasSalida'}
                ]),
                  
          children: [
            {
              name: "Configuración",
              // show: this.$permissions.can([{ name: 'Asistencia Vacaciones' }]),
              path: route("control.configuracion_control.show"),
            },
            {
              name: "Tipos de Papeleta",
              path: route("control.tipos_papeleta.index"),
            },
            {
              name: "Cargar Biometricos",
              path: route("control.biometricos.index"),
            },
            {
              name: "Registro Manual Biometricos",
              path: route("control.biometricos.manual"),
            },
            {
              name: "Asistencias",
              show: this.$permissions.can([{ name: 'Asistencia Vacaciones' }]),
              path: route("control.asistencias.index"),
            },
            {
              name: "Programar Vacaciones",
              show: this.contratoActual !== '' && this.$permissions.can([{ name: 'Programar Vacaciones' }]),
              path: route("control.vacaciones.iniciar"),
            },
            // {
            //   name: "Registro Vacaciones",
            //   path: route("control.registro_previas.iniciar"),
            // },
            {
              name: "Verificaciones",
              path: route("control.verificaciones.index"),
            },
            {
              name: "Revisar Vacaciones",
              show: this.$permissions.can([{ name: 'Revisar Vacaciones' }]),
              path: route("control.aceptar_previas.iniciar"),
            },
            {
               name: "Registro Papeletas de Salida",
              //  show: this.$permissions.can([{ name: 'Registro PapeletasSalida' }]),
               path: route("control.papeletas.index"),
            },
            {
              name: "Revisar Papeletas",
              path: route("control.aceptar_papeletas.iniciar"),
            },
            {
              name: "Papeletas de Retorno",
              path: route("control.papeletas_retorno.iniciar"),
            },
            {
              name: "Papeletas de Llegada",
              path: route("control.papeletas_llegada.iniciar"),
            },
          ],
          icon: "uil-user",
        },
        {
          name: "Emision De Documentos",
          show: this.$permissions.can([{ name: 'Listar Administracion' }]),
          children: [
            {
              name: "Asignacion de Permisos de Emision",
              path: route("escalafon.user_emisores.index"),
            },
            {
              name: "Emision ",
              path: route("escalafon.emisores.index"), 
              
            },
            {
              name: "Documentos Emisor ",
              path: route("escalafon.documento_emisores.index"), 
              
            },
            {
              name: "Tipo Documentos Emisor ",
              path: route("escalafon.tipo_documento_emisores.index"), 
              
            },
          ],
          icon: "uil-user-square",
        }, 
        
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
    this.show_menus[2] = mantenimiento_tabs.includes(this.path);
    this.obtenerContrato();
  },
  methods: {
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
    mostrarMenu(orden) {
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
  background-color:#64001D;
}
.vertical-collpsed .vertical-menu {
  overflow-y: unset !important;
  background-color:#64001D;
}
.navbar-brand-box{
  background-color:#64001D;
}

</style>
