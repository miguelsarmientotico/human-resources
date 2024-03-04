<template>
  <header id="page-topbar">
    <div class="navbar-header" style="background-color:#64001d;">
      <div class="d-flex">
        <div class="navbar-brand-box" style="background-color:white;">
          <a href="#" class="mt-3 d-block auth-logo">
            <img
              src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/recursoshumanos/recursoshumanos_guinda_negro_recortada.png"
              alt=""
              height="40"
              class="logo logo-dark"
              v-show="show_sidebar"
            />
            <!-- <img
              src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/recursoshumanos/recursoshumanos_dorado_negro_recorte"
              alt=""
              height="40"
              class="logo logo-light"
              v-show="!show_sidebar"
            /> -->
          </a>
        </div>
        <button
          type="button"
          class="btn btn-sm px-3 font-size-16 header-item waves-effect"
          @click="mostrarOcultarBarraLateral"
        >
          <i class="fa fa-fw fa-bars"></i>
        </button>

        <!-- App Search-->
        <!-- <form class="app-search d-none d-lg-block">
          <div class="position-relative">
            <input type="text" class="form-control" placeholder="Buscar..." />
            <span class="uil-search"></span>
          </div>
        </form> -->
      </div>
      <div class="d-flex">
        <div class="dropdown d-inline-block d-lg-none ml-2">
          <button
            type="button"
            class="btn header-item noti-icon waves-effect"
            id="page-header-search-dropdown"
            data-toggle="dropdown"
            aria-haspopup="true"
            aria-expanded="false"
          >
            <i class="uil-search"></i>
          </button>
          <div
            class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-0"
            aria-labelledby="page-header-search-dropdown"
          >
            <form class="p-3">
              <div class="form-group m-0">
                <div class="input-group">
                  <input
                    type="text"
                    class="form-control"
                    placeholder="Buscar..."
                    aria-label="Recipient's username"
                  />
                  <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">
                      <i class="mdi mdi-magnify"></i>
                    </button>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>

        <div class="dropdown d-inline-block">
          <button
            type="button"
            @click="mostrarMenuUsuario"
            class="btn header-item waves-effect"
            id="page-header-user-dropdown"
            data-toggle="dropdown"
            aria-haspopup="true"
            aria-expanded="false"
          >
            <img
              class="rounded-circle header-profile-user"
              src="data:image/png;base64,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"
              :alt="$page.props.user.name"
            />
            <span class="d-none d-xl-inline-block ml-1 font-weight-medium font-size-15">{{
              $page.props.user.name.toUpperCase()
            }}</span>
            <i class="uil-angle-down d-none d-xl-inline-block font-size-15"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-right show" v-if="menuUsuario">
            <!-- item-->
            <!-- <a class="dropdown-item" href="#"
              ><i
                class="uil uil-user-circle font-size-18 align-middle text-muted mr-1"
              ></i>
              <span class="align-middle">Ver perfil</span></a
            > -->
            <form method="POST" @submit.prevent="logout">
              <button type="submit" class="dropdown-item">
                <i
                  class="uil uil-sign-out-alt font-size-18 align-middle mr-1 text-muted"
                ></i>
                <span class="align-middle">Cerrar sesión</span>
              </button>
            </form>
          </div>
        </div>

        <!-- <div class="dropdown d-inline-block">
          <button
            type="button"
            class="btn header-item noti-icon right-bar-toggle waves-effect"
          >
            <i class="uil-cog"></i>
          </button>
        </div> -->
      </div>
    </div>
  </header>
</template>
<script>
export default {
  data() {
    return {
      app_url: this.$root.app_url,
      menuUsuario: false,
      show_sidebar: true,
    };
  },
  created(){
    let sitebody = document.body;
    if (sitebody.clientWidth < 992) {
        this.show_sidebar = false;
    }
  },
  methods: {
    mostrarMenuUsuario() {
      this.menuUsuario = !this.menuUsuario;
    },
    logout() {
      console.log("click");
      localStorage.removeItem('modalOpened');
      this.$inertia.post(route("logout"));
    },
    mostrarOcultarBarraLateral() {
      let sitebody = document.body;
      this.show_sidebar = !this.show_sidebar;

      if (this.show_sidebar) {
        sitebody.classList.remove("vertical-collpsed");
        sitebody.classList.add("sidebar-enable");
      } else {
        sitebody.classList.add("vertical-collpsed");
        sitebody.classList.remove("sidebar-enable");
      }
    },
  },
};
</script>
