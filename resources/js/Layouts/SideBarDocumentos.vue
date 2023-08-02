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
        </ul>
      </div>
    </div>
  </div>
</template>
<script>
const variablestatica = "hola";
export default {
  props: ["user_emisores"],
  data() {
    return {
      app_url: this.$root.app_url,
      show_menus: [false, false, false, false, false],
      show_sidebar: true,
      variablestatica: variablestatica,
    };
  },
  computed: {
    path() {
      // console.log("Anterior" ,this.variablestatica);
      return window.location.pathname.split("/")[4];
    },
    menu() {
      //let menu = [];
      let menu = [
        {
          name: "AFP",
          icon: "uil-user-square",
          variant: "success",
          children: null,
          path: route("emision_documentos.documentos.documento_demo.index"), 
          show: this.$permissions.can([{ name: "Listar Configuracion" }]),
        },
        {
          name: "Configuracion",
          show: this.$permissions.can([{ name: "Listar Configuracion" }]),
          icon: "uil-user-square",
          children: [
            {
              name: "Usuarios",
              show: this.$permissions.can([{ name: "Listar Configuracion" }]),
              path: route("emision_documentos.configuracion.emisor_users.index"), 
            },
            {
              name: "Rol del Remitente",
              show: this.$permissions.can([{ name: "Listar Configuracion" }]),
              path: route("emision_documentos.configuracion.emisor_tipos.index"), 
            },
            {
              name: "Tipos de Documentos",
              show: this.$permissions.can([{ name: "Listar Configuracion" }]),
              path: route("emision_documentos.configuracion.tipo_documento_emitidos.index"), 
            },
          ],
        },
      ];
      //console.log("info validaciones", this.info_validaciones);
      //this.info_validaciones.map((element) => {
        //menu.push({
          //name: element.tipo_validacion.nombre,
          //icon: element.estado_id === 1 ? "check-circle-fill" : "exclamation-circle-fill",
          //variant: element.estado_id === 1 ? "success" : "danger",
          //children: null,
          //path: route(element.tipo_validacion.url, element.id),
          //show: this.$permissions.can([{ name: "Listar Configuracion" }]),
        //});
      //});
      console.log("menu", menu);
      return menu;
    },
  },
  created() {
    console.log("sidebarValidacion", this.info_validaciones);
    //this.info_validaciones.map((element)=>{
    //this.menu.push({
    //name: element.nombre,
    //icon: "exclamation-circle-fill",
    //variant: "danger",
    //children: null,
    //path: route(element.url,2),
    //show: this.$permissions.can([{ name: 'Listar Configuracion' }]),
    //});
    //});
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
    estadoFinalizar() {
      return this.info_validaciones.reduce((a, b) => {
        //debugger;
        return a && b.estado_id === 1;
      }, true);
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
  },
};
</script>

<style>
.vertical-menu {
  overflow-y: auto;
  background-color: #001253;
}
.vertical-collpsed .vertical-menu {
  overflow-y: unset !important;
  background-color: #001253;
}
.navbar-brand-box {
  background-color: #001253;
}
</style>
