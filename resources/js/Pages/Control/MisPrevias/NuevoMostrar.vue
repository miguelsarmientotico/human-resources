<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.previa_vacaciones.iniciar')">Programar Vacaciones</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Vacación</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-1" label="Fecha Inicio:" label-for="input-1">
            <b-form-input
              id="input-1"
              v-model="formData.fecha_inicio"
              placeholder="Fecha Inicio"
              autocomplete="off"
              type="date"
              :min="min_fecha_inicio"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.fecha_inicio" class="text-danger">
              {{ $page.props.errors.fecha_inicio }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Fecha Fin:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="formData.fecha_fin"
              placeholder="Fecha Fin"
              autocomplete="off"
              type="date"
              :min="min_fecha_fin"
              :readonly="accion == 'Mostrar' || !formData.fecha_inicio"
            ></b-form-input>
            <div v-if="$page.props.errors.fecha_inicio" class="text-danger">
              {{ $page.props.errors.fecha_inicio }}
            </div>
          </b-form-group>
          <b-button v-if="accion == 'Crear'" @click="registrar" variant="success">
            Registrar
          </b-button>
          <b-button
            v-else-if="accion == 'Mostrar' && formData.estado === 'Observado'"
            @click="accion = 'Editar'"
            variant="warning"
          >Editar</b-button
        >
          <b-button v-else-if="accion == 'Editar'" @click="actualizar" variant="success">
            Actualizar
          </b-button>
        </b-form>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import moment from 'moment';

export default {
  name: "control.misPrevias.show",
  props: ["previa_vacacione"],
  components: {
    AdminLayout,
  },
  remember: 'formData',
  data() {
    return {
      accion: "",
      formData:this.previa_vacacione,
      // minDate: moment(this.previa_vacacione.fecha_inicio).add(7, 'days').format("YYYY-MM-DD"),
      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ],
      // datapicker'
    };
  },
  computed: {
    min_fecha_inicio () {
      return moment().add(1, 'days').format('YYYY-MM-DD');
    },
    min_fecha_fin () {
      return moment(this.formData.fecha_inicio).add(6, 'days').format("YYYY-MM-DD");
    },
  }, 
  created() {
    if (!this.formData.id) {
      this.accion = "Crear";
    } else {
      this.accion = "Mostrar";
    }
  },
  watch: {
    'formData.fecha_inicio': function() {
        this.formData.fecha_fin = null;
    },
  },
  methods: {
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    registrar() {
      this.$inertia.post(route("control.previa_vacaciones.store"), this.formData);
    },
    actualizar() {
      // debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      this.$inertia.put(route("control.previa_vacaciones.update", [this.formData.id]), this.formData);
    },
  },
};
</script>
<style scoped>

  ::v-deep .nav-pills .mytab .nav-link:not(.active) {
    background-color: #F6F6F6 !important;
  }

  ::v-deep .nav-pills .mytab .nav-link {
    background-color: #64001D !important;
  }

  .tab-content > .tab-pane {
    border: 1px solid;
    border-left: 0px none;
    border-color: #F6F6F6;
  }
</style>
