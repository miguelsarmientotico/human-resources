<template>
        <div>
            <div>
                <b-navbar toggleable="lg" type="dark" variant="white">
                    <b-navbar-brand href="#">
                        <img
                            src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/sisadmision_morado.png"
                            alt=""
                            height="30"
                            class="logo logo-dark"
                        />
                        <img
                            src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/sisadmision_morado.png"
                            alt=""
                            height="30"
                            class="logo logo-light"
                        />
                    </b-navbar-brand>

                    <b-navbar-toggle target="nav-collapse"></b-navbar-toggle>

                    <b-collapse id="nav-collapse" is-nav>

                    <!-- Right aligned nav items -->
                    <b-navbar-nav class="ml-auto">
                        <b-nav-item-dropdown right>
                        <!-- Using 'button-content' slot -->
                        <template #button-content>
                            <em class="text-secondary">{{ $page.props.user.name }}
                        {{ $page.props.user.fathername }}</em>
                        </template>
                        <b-dropdown-item href="#">Profile</b-dropdown-item>
                        <b-dropdown-item href="#" >
                          <inertia-link
										:href="route('logout')"
										method="post"
										
										class="text-center text-dark"
										>Cerrar Sesión</inertia-link>
                        </b-dropdown-item>
                        </b-nav-item-dropdown>
                    </b-navbar-nav>
                    </b-collapse>
                </b-navbar>
                </div>
        </div>
</template>


<script>

export default {
  components: {
  },

  data() {
    return {
      showingNavigationDropdown: false,
    };
  },

  methods: {
    switchToTeam(team) {
      this.$inertia.put(
        route("current-team.update"),
        {
          team_id: team.id,
        },
        {
          preserveState: false,
        }
      );
    },

    logout() {
      //localStorage.removeItem('modalOpened');
      localStorage.setItem('modalOpened', 'true');
      this.$inertia.post(route("logout"));
    },
  },
};
</script>