<template>
  <admin-layout>
    <b-card no-body>
      <b-tabs
        pills
        card
        active-nav-item-class="font-weight-bold text-uppercase"
        nav-wrapper-class="w-20"
        lazy
        v-model="tabIndex"
      >
        <b-alert show dismissible variant="success" v-if="$page.props.successMessage">{{
          $page.props.successMessage
        }}</b-alert>
        <b-alert show dismissible variant="danger" v-if="$page.props.errorMessage">{{
          $page.props.errorMessage
        }}</b-alert>

        <b-tab title="Datos Personales" active>
          <datos-personales
            @child-tabIndex="changeTabIndex"
            :key="renderKey"
            :info="this.info"
          ></datos-personales>
        </b-tab>
      </b-tabs>
    </b-card>
  </admin-layout>
</template>

<script>
import DatosPersonales from "./DatosPersonales.vue";
import AdminLayout from "@/Layouts/AdminLayout";
import Breadcum from "@/Components/Breadcum";

export default {
  name: "operador.modificar",
  props: ["user", "postulante", "inscripcion"],
  components: {
    DatosPersonales,
    AdminLayout,
    Breadcum,
  },
  created() {
    //console.log(this.postulante);
  },
  data() {
    return {
      tabIndex: 0,
      renderKey: 1,
      modalidad: null,
      info: {
        user: this.user,
        postulante: this.postulante,
      },
      tabs: [
        {
          name: "Inicio",
          path: route("admin.dashboard"),
        },
        {
          name: "Busqueda",
          path: "#",
          active: true,
        },
      ],
    };
  },
  methods: {
    changeTabIndex: function (value) {
      this.tabIndex = value;
    },
    udpateList() {
      this.renderKey++;
    },
    updateBandejas() {
      /*var url = new URL(location.href)
      url.searchParams.set('option', '3')

      var modifiedUrl = url.toString();
      window.location.replace(modifiedUrl);
      console.log(modifiedUrl)*/
      this.renderKey++;
    },
  },
};
</script>
