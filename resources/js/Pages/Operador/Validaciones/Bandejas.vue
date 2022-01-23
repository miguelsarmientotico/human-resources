<template>
<admin-layout>
    <b-card no-body>
      <div class="card-header">
        <breadcum :tabs="tabs"></breadcum>
        <select v-model="modalidad" @change="updateBandejas" class="float-right mr-2 mt-2 p-2">
            <option v-for="p in modalidades_activas" :key="p.id" :value="p.id">{{ p.nombre }}</option>
        </select>
      </div>

      <b-tabs
        pills
        card
        active-nav-item-class="font-weight-bold text-uppercase"
        nav-wrapper-class="w-20"
        lazy
        v-model="tabIndex"
        v-if="this.modalidad"
      >
        <b-alert
          show
          dismissible
          variant="success"
          v-if="$page.props.successMessage"
          >{{ $page.props.successMessage }}</b-alert
        >
        <b-alert
          show
          dismissible
          variant="danger"
          v-if="$page.props.errorMessage"
          >{{ $page.props.errorMessage }}</b-alert
        >
        <b-tab title="Cola Asignaciones" active @click="udpateList">
          <cola-asignaciones @child-tabIndex="changeTabIndex" :key="renderKey" :proceso_fase_id="this.modalidad"></cola-asignaciones>
        </b-tab>
        <b-tab title="Expedientes Observados" @click="udpateList">
          <inscripciones-observadas :key="renderKey" :proceso_fase_id="this.modalidad"></inscripciones-observadas>
        </b-tab>
      </b-tabs>
      <template v-else>NO HAY PROCESOS ACTIVOS EN ESTE MOMENTO</template>
    </b-card>
</admin-layout>
</template>

<script>
import ColaAsignaciones from "./ColaAsignaciones.vue";
import InscripcionesObservadas from "./InscripcionesObservadas.vue";
import AdminLayout from "@/Layouts/AdminLayout";
import Breadcum from "@/Components/Breadcum";

export default {
  name: "operador.validaciones.bandejas",
  props: ["modalidades_activas"],
  components: {
    ColaAsignaciones,
    InscripcionesObservadas,
    AdminLayout,
    Breadcum
  },
  data() {
    return {
      tabIndex: 0,
      renderKey: 1,
      modalidad: null,
      tabs: [
        {
            name: 'Inicio',
            path: route('admin.dashboard')
        },
        {
            name: 'Bandejas',
            path: "#",
            active: true
        }
      ],
    };
  },
  created () {
    this.modalidad = this.modalidades_activas.length > 0 ? this.modalidades_activas[0].id : null;
  },
  methods: {
    changeTabIndex: function (value) {
      this.tabIndex = value;
    },
    udpateList() {
      this.renderKey++;
    },
    updateBandejas(){
      /*var url = new URL(location.href)
      url.searchParams.set('option', '3')

      var modifiedUrl = url.toString();
      window.location.replace(modifiedUrl);
      console.log(modifiedUrl)*/
      this.renderKey++;
    }
  },
};
</script>