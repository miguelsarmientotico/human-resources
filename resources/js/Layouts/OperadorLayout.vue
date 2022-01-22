<template>
  <div class="flex flex-row min-h-screen bg-gray-100 text-gray-800">
    <link
      rel="stylesheet"
      href="https://use.fontawesome.com/releases/v5.3.1/css/all.css"
      integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU"
      crossorigin="anonymous"
    />

    <aside
      id="sidebar"
      class="h-screen w-16 menu bg-white text-white px-4 nunito static fixed shadow"
    >
      <div class="sidebar-header flex items-center justify-center py-4">
        <div class="inline-flex">
          <a href="#" class="inline-flex flex-row items-center">
            <img
              class="object-contain h-20 w-full md:object-scale-down"
              src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/sisadmision_morado_transparente.png"
              alt="sisadmision"
            />
          </a>
        </div>
      </div>
      <div class="sidebar-content items-center flex">
        <ul class="flex flex-col w-full text-gray-900">
          <li class="my-2 md:my-0">
            <a
              href="#"
              class="block py-1 md:py-3 pl-1 align-middle text-gray-600 no-underline hover:text-red-400"
            >
              <i class="fas fa-clipboard-check fa-fw mr-3 text-red-400"></i
              ><span class="w-full inline-block pb-1 md:pb-0 text-sm">Validaciones</span>
            </a>
          </li>
          <li class="my-2 md:my-0">
            <a
              href="#"
              class="block py-1 md:py-3 pl-1 align-middle text-gray-600 no-underline hover:text-red-400"
            >
              <i class="fas fa-user-friends fa-fw mr-3"></i
              ><span class="w-full inline-block pb-1 md:pb-0 text-sm">Postulantes</span>
            </a>
          </li>
          <li class="my-2 md:my-0">
            <a
              href="#"
              class="block py-1 md:py-3 pl-1 align-middle text-gray-600 no-underline hover:text-red-400"
            >
              <i class="fa fa-user-cog fa-fw mr-3"></i
              ><span class="w-full inline-block pb-1 md:pb-0 text-sm">Modificar</span>
            </a>
          </li>
          <li class="my-2 md:my-0">
            <a
              href="#"
              class="block py-1 md:py-3 pl-1 align-middle text-gray-600 no-underline hover:text-red-400"
            >
              <i class="fas fa-thumbs-up fa-fw mr-3"></i
              ><span class="w-full inline-block pb-1 md:pb-0 text-sm">Habilitar</span>
            </a>
          </li>
          <li class="my-2 md:my-0">
            <a
              href="#"
              class="block py-1 md:py-3 pl-1 align-middle text-gray-600 no-underline hover:text-red-400"
            >
              <i class="fa fa-file-alt fa-fw mr-3"></i
              ><span class="w-full inline-block pb-1 md:pb-0 text-sm">Reportes</span>
            </a>
          </li>
        </ul>
      </div>
    </aside>
    <main
      class="main flex flex-col flex-grow -ml-64 md:ml-0 transition-all duration-150 ease-in pl-16"
    >
      <header class="header bg-white shadow py-4 px-4">
        <div class="header-content flex items-center flex-row">
          <form action="#">
            <div class="hidden md:flex relative">
              <div
                class="inline-flex items-center justify-center absolute left-0 top-0 h-full w-10"
              >
                <svg
                  class="h-6 w-6"
                  fill="none"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </div>

              <input
                id="search"
                type="text"
                name="search"
                class="text-sm sm:text-base placeholder-gray-500 pl-10 pr-4 rounded-lg border border-gray-300 w-full h-10 focus:outline-none focus:border-indigo-400"
                placeholder="Search..."
              />
            </div>
            <div class="flex md:hidden">
              <a
                href="#"
                class="flex items-center justify-center h-10 w-10 border-transparent"
              >
                <svg
                  class="h-6 w-6 text-gray-500"
                  fill="none"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </a>
            </div>
          </form>
          <div class="flex ml-auto">
            <a href class="flex flex-row items-center">
              <img
                src="https://pbs.twimg.com/profile_images/378800000298815220/b567757616f720812125bfbac395ff54_normal.png"
                alt
                class="h-10 w-10 bg-gray-200 border rounded-full"
              />
              <span class="flex flex-col ml-2">
                <span class="truncate w-20 font-semibold tracking-wide leading-none"
                  >John Doe</span
                >
                <span class="truncate w-20 text-gray-500 text-xs leading-none mt-1"
                  >Manager</span
                >
              </span>
            </a>
          </div>
        </div>
      </header>
      <div class="main-content flex flex-col flex-grow p-4">
        <slot></slot>
      </div>
      <footer class="footer px-4 py-6">
        <div class="footer-content">
          <p class="text-sm text-gray-600 text-center">
            © Brandname 2020. All rights reserved.
            <a href="https://twitter.com/iaminos">by iAmine</a>
          </p>
        </div>
      </footer>
    </main>
  </div>
</template>
<script>
import JetAuthenticationCardLogo from "@/Jetstream/AuthenticationCardLogo";

export default {
  components: {
    JetAuthenticationCardLogo,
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
      this.$inertia.post(route("logout"));
    },
  },
};
</script>

<style lang="css" scoped>
.nunito {
  font-family: "nunito", font-sans;
}

.border-b-1 {
  border-bottom-width: 1px;
}

.border-l-1 {
  border-left-width: 1px;
}

hover\:border-none:hover {
  border-style: none;
}

#sidebar {
  transition: ease-in-out all 0.3s;
  z-index: 9999;
}

#sidebar span {
  opacity: 0;
  position: absolute;
  transition: ease-in-out all 0.1s;
}

#sidebar:hover {
  width: 10rem;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  /*shadow-2xl*/
}

#sidebar:hover span {
  opacity: 1;
}
</style>
