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
            <template v-else>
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
                  >
                    {{ subtab.name | capitalize }}
                  </inertia-link>
                </li>
              </ul>
            </template>
          </li>

          <!--<li :class="{ 'mm-active': path == 'dashboard' }">
            <inertia-link
              :class="{ active: path == 'dashboard' }"
              :href="route('admin.dashboard')"
            >
              <i class="uil-home-alt" style="color:white;"></i>
              <span style="color:white;">Dashboard</span>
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
export default {
  data() {
    return {
      app_url: this.$root.app_url,
      show_menus: [false, false, false, false, false],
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
          name: "administracion",
          children: [
            {
              name: "Usuarios ",
              path: route("admin.usuarios"),
            },
            {
              name: "Roles",
              path: route("admin.roles.index"),
            },
            {
              name: "Permisos",
              path: route("admin.permisos.index"),
            },
            {
              name: "UsuariosRoles",
              path: route("admin.usuariosroles.index"),
            },
          ],
          icon: "uil-home-alt",
        },
        {
          name: "escalafon",
          children: [
            {
              name: "Legajos",
              path: route("escalafon.legajos.index"),
            },
            {
              name: "Cargo Laboral",
              path: route("escalafon.cargolaborales.index"),
            },
            {
              name: "Estudio Realizado",
              path: route("escalafon.estudiorealizados.index"),
            },
            {
              name: "Tiempo Servicio",
              path: route("escalafon.tiemposervicios.index"),
            },
            {
              name: "Archivos",
              path: route("escalafon.archivos.index"),
            },
            {
              name: "Informes",
              path: "#",
            },
            {
              name: "Constancias",
              path: "#",
            },
            {
              name: "Oficios",
              path: "#",
            },
            {
              name: "Reportes",
              path: "#",
            },
            {
              name: "Personal",
              path: "#",
            },
            {
              name: "Dependencias",
              path: route("general.dependencias.index"),
            },
            {
              name: "Grados",
              path: route("general.grados.index"),
            },
            {
              name: "Mimes",
              path: route("general.mimes.index"),
            },
            {
              name: "Rol",
              path: route("general.roles.index"),
            },
            {
              name: "Tipo Documento Archivo",
              path: route("general.tipodocumentoarchivos.index"),
            },
            {
              name: "Tipo Documento Legajo",
              path: route("general.tipodocumentolegajos.index"),
            },
            {
              name: "Tipo Institucion",
              path: route("general.tipoinstituciones.index"),
            },
            {
              name: "Tipo Periodo",
              path: route("general.tipoperiodos.index"),
            },
            {
              name: "Ubigeo",
              path: route("general.ubigeos.index"),
            },
          ],
          icon: "uil-home-alt",
        },
        {
          name: "Pensiones",
          icon: "uil-home-alt",
          children: null,
          path: "#", // Si no tiene children debe tener rutas
        },
        {
          name: "Planillas",
          icon: "uil-home-alt",
          children: null,
          path: "#", // Si no tiene children debe tener rutas
        },
        {
          name: "Conserjeria",
          icon: "uil-home-alt",
          children: null,
          path: "#", // Si no tiene children debe tener rutas
        },
        {
          name: "PAD",
          icon: "uil-home-alt",
          children: null,
          path: "#", // Si no tiene children debe tener rutas
        },
        {
          name: "Capacitaciones",
          icon: "uil-home-alt",
          children: null,
          path: "#", // Si no tiene children debe tener rutas
        },
        {
          name: "Control",
          icon: "uil-home-alt",
          children: null,
          path: "#", // Si no tiene children debe tener rutas
        },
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
