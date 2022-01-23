<template>
  <header id="page-topbar-postulante">
    <div class="navbar-header">
      <div class="d-flex">
        <img
          src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/sisadmision_dorado_transparente.png"
          alt=""
          height="70"
        />
      </div>
      
      <div class="d-flex">
        <div class="dropdown d-inline-block">
          <button
            type="button"
            @click="cambio"
            class="btn btn-outline-warning"
            id="page-header-user-dropdown"
            data-toggle="dropdown"
            aria-haspopup="true"
            aria-expanded="false"
          >Nueva Solicitud de modificación
          </button>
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
            <span
              class="d-none text-white d-xl-inline-block ml-1 font-weight-medium font-size-15"
              >{{ $page.props.user.full_name }}</span
            >
            <i
              class="uil-angle-down text-white d-none d-xl-inline-block font-size-15"
            ></i>
          </button>
          <div class="dropdown-menu dropdown-menu-right show" v-if="menuUsuario">
            <form method="POST" @submit.prevent="logout">
              <button type="submit" class="dropdown-item">
                <i class="fas fa-sign-out-alt font-size-18 align-middle mr-1 text-muted"></i>
                <span class="align-middle">Cerrar sesión</span>
              </button>
            </form>
          </div>
        </div>
      </div>
      <b-modal ref="my-modal" hide-footer title="Aviso:">
        <div class="d-block text-center">
          <h4>Usted ya registra una solicitud presentada, este pendiente a su correo 
            electrónico para ver el resultado de su solicitud.</h4>
        </div>
        <b-button class="mt-3" variant="outline-info" block @click="hideModal">Aceptar</b-button>
      </b-modal>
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
    cambio() {
      axios.get(route("postulantes.consultar"))
      .then((response) => {
        if(response.data.solicitud){
          this.$refs['my-modal'].show();
        } else {
          this.$inertia.get(route("postulantes.solicitud"));
        }
      });
    },
    hideModal() {
      this.$refs['my-modal'].hide()
    },
    logout() {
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

<style scoped>
#page-topbar-postulante {
  position: fixed;
  top: 0;
  right: 0;
  left: 0;
  z-index: 1002;
  background-color: #64001d;
  box-shadow: 0 2px 4px rgba(15, 34, 58, 0.12);
}
</style>
