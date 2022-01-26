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
          <li :class="{ 'mm-active': path == 'dashboard' }">
            <inertia-link
              :class="{ active: path == 'dashboard' }"
              :href="route('admin.dashboard')"
            >
              <i class="uil-home-alt" style="color:white;"></i>
              <span style="color:white;">Dashboard</span>
            </inertia-link>
          </li>
          <li :class="{ 'mm-active': path == 'legajos' }">
            <inertia-link
              :class="{ active: path == 'legajos' }"
              :href="route('escalafon.legajos')"
            >
              <i class="uil-home-alt" style="color:white;"></i>
              <span style="color:white;">Escalafón</span>
            </inertia-link>
          </li>
          <!-- <li :class="{ 'mm-active': path == 'pensiones' }">
            <inertia-link
              :class="{ active: path == 'pensiones' }"
              :href="route('escalafon.pensiones')"
            >
              <i class="uil-home-alt" style="color:white;"></i>
              <span style="color:white;">Pensiones</span>
            </inertia-link>
          </li> -->
          <!-- <ul class="sub-menu" aria-expanded="false" v-show="show_menus[0]">
            <li :class="{ 'mm-active': path == 'legajos' }">
              <inertia-link
                  :href="route('escalafon.legajos')"
                  :class="{ active: path == 'legajos' }"
                >
                Escalafón
              </inertia-link>
            </li>
          </ul> -->
          <!-- <li :class="{ 'mm-active': path == 'planillas' }">
            <inertia-link
              :class="{ active: path == 'planillas' }"
              :href="route('escalafon.planillas')"
            >
              <i class="uil-home-alt" style="color:white;"></i>
              <span style="color:white;">Planillas</span>
            </inertia-link>
          </li>
          <li :class="{ 'mm-active': path == 'conserjeria' }">
            <inertia-link
              :class="{ active: path == 'conserjeria' }"
              :href="route('escalafon.conserjeria')"
            >
              <i class="uil-home-alt" style="color:white;"></i>
              <span style="color:white;">Conserjeria</span>
            </inertia-link>
          </li>
          <li :class="{ 'mm-active': path == 'pad' }">
            <inertia-link
              :class="{ active: path == 'pad' }"
              :href="route('escalafon.pad')"
            >
              <i class="uil-home-alt" style="color:white;"></i>
              <span style="color:white;">PAD</span>
            </inertia-link>
          </li>
          <li :class="{ 'mm-active': path == 'capacitaciones' }">
            <inertia-link
              :class="{ active: path == 'capacitaciones' }"
              :href="route('escalafon.capacitaciones')"
            >
              <i class="uil-home-alt" style="color:white;"></i>
              <span style="color:white;">Capacitaciones</span>
            </inertia-link>
          </li>
          <li :class="{ 'mm-active': path == 'control' }">
            <inertia-link
              :class="{ active: path == 'control' }"
              :href="route('escalafon.control')"
            >
              <i class="uil-home-alt" style="color:white;"></i>
              <span style="color:white;">Control</span>
            </inertia-link>
          </li> -->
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
          name: "legajos",
          icon: "uil-home-alt",
          children: null,
          path: route("escalafon.legajos"), // Si no tiene children debe tener rutas
        },
        {
          name: "pensiones",
          icon: "uil-home-alt",
          children: null,
          path: route("escalafon.pensiones"), // Si no tiene children debe tener rutas
        },
        {
          name: "planillas",
          icon: "uil-home-alt",
          children: null,
          path: route("escalafon.planillas"), // Si no tiene children debe tener rutas
        },
        {
          name: "conserjeria",
          icon: "uil-home-alt",
          children: null,
          path: route("escalafon.conserjeria"), // Si no tiene children debe tener rutas
        },
        {
          name: "pad",
          icon: "uil-home-alt",
          children: null,
          path: route("escalafon.pad"), // Si no tiene children debe tener rutas
        },
        {
          name: "capacitaciones",
          icon: "uil-home-alt",
          children: null,
          path: route("escalafon.capacitaciones"), // Si no tiene children debe tener rutas
        },
        {
          name: "control",
          icon: "uil-home-alt",
          children: null,
          path: route("escalafon.control"), // Si no tiene children debe tener rutas
        },
        // {
        //   name: "escalafon",
        //   children: [
        //     {
        //       name: "legajos",
        //       path: route("escalafon.legajos"),
        //     }
        //   ],
        //   icon: "fas fa-cubes"
        // },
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
