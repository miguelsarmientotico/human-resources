<template>
  <header id="page-topbar">
    <div class="navbar-header">
      <div class="d-flex">
        <div class="navbar-brand-box" style="background-color:white;">
          <a href="#" class="mt-3 d-block auth-logo">
            <img
              src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/recursoshumanos/recursoshumanos_guinda_negro_recortada.png"
              alt=""
              height="40"
              class="logo logo-dark"
            />
            <!-- <img
              src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/recursoshumanos/recursoshumanos_dorado_negro_recorte"
              alt=""
              height="40"
              class="logo logo-light"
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
        <form class="app-search d-none d-lg-block">
          <div class="position-relative">
            <input type="text" class="form-control" placeholder="Buscar..." />
            <span class="uil-search"></span>
          </div>
        </form>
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
              src="https://i.pinimg.com/564x/c0/fc/f1/c0fcf164efd9a75a5f7d8065d4365451.jpg"
              :alt="$page.props.user.firstname"
            />
            <span class="d-none d-xl-inline-block ml-1 font-weight-medium font-size-15">{{
              $page.props.user.full_name
            }}</span>
            <i class="uil-angle-down d-none d-xl-inline-block font-size-15"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-right show" v-if="menuUsuario">
            <!-- item-->
            <a class="dropdown-item" href="#"
              ><i
                class="uil uil-user-circle font-size-18 align-middle text-muted mr-1"
              ></i>
              <span class="align-middle">Ver perfil</span></a
            >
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

        <div class="dropdown d-inline-block">
          <button
            type="button"
            class="btn header-item noti-icon right-bar-toggle waves-effect"
          >
            <i class="uil-cog"></i>
          </button>
        </div>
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
  methods: {
    mostrarMenuUsuario() {
      this.menuUsuario = !this.menuUsuario;
    },
    logout() {
      //console.log("click");
      this.$inertia.post(route("logout"));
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
