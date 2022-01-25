<template>
  <div class="vertical-menu">
    <div class="navbar-brand-box"></div>

    <div data-simplebar class="h-100 d-flex">
      <div id="sidebar-menu" class="my-auto">
        <ul class="metismenu list-unstyled" id="side-menu">
          <li class="menu-title">Menu</li>
          <li v-for="(tab, index) in menu" :key="tab.name">
            <inertia-link
              :href="tab.path"
              :class="{ 'mm-active': path == tab.name }"
              v-if="!tab.children"
            >
              <i :class="tab.icon"></i>
              <span>{{ tab.name | capitalize }}</span>
            </inertia-link>
            <template v-else>
              <a
                href="javascript: void(0);"
                class="has-arrow waves-effect"
                @click="mostrarMenu(index)"
                :class="{ 'mm-active': false }"
              >
                <i :class="tab.icon"></i>
                <span>{{ tab.name | capitalize }}</span>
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
                    :class="{ active: path == subtab.name }"
                  >
                    {{ subtab.name | capitalize }}
                  </inertia-link>
                </li>
              </ul>
            </template>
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
          path: "#",
        },
        {
          name: "gestión",
          children: [
            {
              name: "Usuario",
              path: "#",
            },
            {
              name: "Facultad",
              path: "#",
            },
            {
              name: "Alumno",
              path: "#",
            },
            {
              name: "Instructor",
              path: "#",
            },
            {
              name: "Ambiente",
              path: "#",
            },
            {
              name: "Talleres",
              path: "#",
            },
            {
              name: "Grupos",
              path: "#",
            },
          ],
          icon: "fas fa-cogs",
        },
        {
          name: "Matriculas",
          children: [
            {
              name: "Pre-matriculados",
              path: "#",
            },
            {
              name: "Matriculados",
              path: "#",
            },
            {
              name: "Rectificaciones",
              path: "#",
            },
          ],
          icon: "fa fa-university",
        },
        {
          name: "Configuración",
          children: [
            {
              name: "Sedes",
              path: "#",
            },
            {
              name: "Periodos",
              path: "#",
            },
            {
              name: "Activar Matriculas",
              path: "#",
            },
          ],
          icon: "fa fa-wrench",
        },
        {
          name: "reportes",
          children: [
            {
              name: "Por periodo",
              path: "#",
            },
            {
              name: "Generales",
              path: "#",
            },
          ],
          icon: "fas fa-file-contract",
        },
      ];

      if (this.$page.props.user.is_admin) {
        menu.push({
          name: "configuracion",
          children: [
            {
              name: "operadores",
              path: "#",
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
      "Usuario",
      "Facultad",
      "Alumno",
      "Instructor",
      "Ambiente",
      "Talleres",
      "Grupos",
      "instrumentos",
      "documentacion",
      "docutipos",
      "tipo_docs",
      "ubigeos",
    ];
    this.show_menus[2] = mantenimiento_tabs.includes(this.path);
  },
  methods: {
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
  position: fixed !important;
}
</style>
