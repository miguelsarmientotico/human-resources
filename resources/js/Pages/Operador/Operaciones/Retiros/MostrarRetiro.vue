<template>
  <admin-layout>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item ml-auto">
          <inertia-link :href="route('dashboard')">Inicio</inertia-link>
        </li>
        <li class="breadcrumb-item">
          <inertia-link :href="route('operador.descuentos.show')">
            Busqueda
          </inertia-link>
        </li>
        <li class="breadcrumb-item">
            Retiros
        </li>
      </ol>
    </nav>
    <div>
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
      <b-container>
        <b-card>
          <h3>Informacion del postulante</h3>
          <p><strong>Nombre: </strong>{{ this.nombre }}</p>
          <p><strong>Nro. Doc: </strong>{{ this.ndoc }}</p>
          <p><strong>Modalidad: </strong>{{ this.modalidad }}</p>
          <hr />
          <h3>Retiro del Proceso y Modalidad</h3>
          <form ref="form" @submit.stop.prevent="handleSubmit">
            <b-form-group label="Nro. de Resolucion de Retiro" label-for="resolucion">
              <b-form-input
                v-show="!inscripcion_resolucion"
                id="resolucion"
                v-model="form.nro_resolucion"
                required
                :state="nroResolucionState"
                aria-describedby="input-live-feedback"
              ></b-form-input>
              <b-form-input
                v-show="inscripcion_resolucion"
                id="resolucion"
                v-model="inscripcion_resolucion"
                required
                disabled
              ></b-form-input>
              <b-form-invalid-feedback id="input-live-feedback">
                El formato del nro de resolucion es xxxx-202x-OFICINA
              </b-form-invalid-feedback>
            </b-form-group>
          </form>
          <b-button v-show="!inscripcion_resolucion" @click="retiro()"> Efectuar Retiro del Proceso </b-button>
        </b-card>
      </b-container>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "operador.reportes.reintegro",
  props: [
    "nombre",
    "ndoc",
    "modalidad",
    "inscripcion_id",
    "inscripcion_estado",
    "inscripcion_resolucion"
  ],
  components: {
    AdminLayout,
  },
  data() {
    return {
      form: {
        id: null,
        nro_resolucion: null,
      },
    };
  },
  created() {
  },
  computed: {
    nroResolucionState() {
      if (!this.form.nro_resolucion) return null;
      let parts = this.form.nro_resolucion.split("-");
      if (parts.length != 3) return false;
      return parts[1].length == 4 && parts[2].length > 0;
    },
  },
  methods: {
    retiro() {
      this.form.inscripcion_id = this.inscripcion_id;
      this.$inertia.post(
        route("operador.descuentos.aplicar_retiro"),
        this.form
      );
    },
  },
};
</script>

<style>
input[type="number"]::-webkit-inner-spin-button,
input[type="number"]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

input[type="number"] {
  -moz-appearance: textfield;
}
.b-table-sticky-header > .table,
.table-responsive > .table,
[class*="table-responsive-"] > .table {
  margin-bottom: 0;
}

.table .table-row-disabled {
  background-color: greenyellow;
  cursor: not-allowed !important;
  pointer-events: none !important;
}
</style>
