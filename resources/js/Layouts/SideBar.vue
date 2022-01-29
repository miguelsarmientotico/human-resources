              <!-- :href="route('admin.dashboard')" -->
              <!-- v-if="$permissions.can([{ name: 'Listar Dashboard' }])"-->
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
            >
              <i class="uil-home-alt"></i>
              <span>Dashboard</span>
            </inertia-link>
          </li>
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
