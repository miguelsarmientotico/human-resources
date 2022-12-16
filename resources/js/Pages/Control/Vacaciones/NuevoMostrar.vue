<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')" v-if="$permissions.can([{ name: 'Listar Inicio' }])">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.vacaciones.iniciar')" v-if="$permissions.can([{ name: 'Programar Vacaciones' }])">Programar Vacaciones</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.vacaciones.show', vacacion.id)" v-if="$permissions.can([{ name: 'Solicitudes Vacaciones' }])">Solicitudes</inertia-link>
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
              :min="formData.fecha_inicio"
              :max="max_fecha_fin"
              :readonly="accion == 'Mostrar' || !formData.fecha_inicio"
            ></b-form-input>
            <div v-if="$page.props.errors.fecha_inicio" class="text-danger">
              {{ $page.props.errors.fecha_inicio }}
            </div>
          </b-form-group>
          <b-button v-if="accion == 'Crear' && $permissions.can([{ name: 'Crear Vacaciones' }])" @click="registrar" variant="success">
            Registrar
          </b-button>
          <b-button
            v-else-if="accion == 'Mostrar' && vacacion.estado !== 'Aceptado' && $permissions.can([{ name: 'Editar Vacaciones' }])"
            @click="accion = 'Editar'"
            variant="warning"
          >Editar</b-button
        >
          <b-button v-else-if="accion == 'Editar' && $permissions.can([{ name: 'Editar Vacaciones' }])" @click="actualizar" variant="success">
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
  name: "control.solicitudes.show",
  props: ["solicitud", "vacacion"],
  components: {
    AdminLayout,
  },
  remember: 'formData',
  data() {
    return {
      accion: "",
      formData: this.solicitud,
      // minDate: moment(this.previa_vacacione.fecha_inicio).add(7, 'days').format("YYYY-MM-DD"),
      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ],
      cantidad_dias: 0,
      num_sabados: 0,
      num_domingos: 0,
      // datapicker'
    };
  },
  computed: {
    min_fecha_inicio () {
      //mayor entre fecha actual y fecha de incio de vacaciones
      return moment().add(1, 'days').format('YYYY-MM-DD');
    },
    // min_fecha_fin () {
    //   return moment(this.formData.fecha_inicio).add(this.vacacion.dias_acumulados - 1, 'days').format("YYYY-MM-DD");
    // },
    max_fecha_fin () {
      //menor entre calculo y fecha final de vacaciones
      return moment(this.formData.fecha_inicio).add(this.cantidad_dias + this.vacacion.dias_acumulados - 1, 'days').format("YYYY-MM-DD");
    },
  }, 
  created() {
    if (!this.formData.id) {
      this.accion = "Crear";
    } else {
      let from = moment(this.formData.fecha_inicio);
      let to = moment(this.formData.fecha_fin).add(1, 'days');
      this.cantidad_dias = parseInt(to.diff(from, 'days'));
      this.num_sabados = this.formData.num_sabados;
      this.num_domingos = this.formData.num_domingos;
      this.accion = "Mostrar";
    }
  },
  watch: {
    'formData.fecha_inicio': function() {
        this.formData.fecha_fin = null;
    },
  },
  methods: {
    formatter(value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    // workingDays(fecha_inicio, fecha_fin) {
    //   var from = moment(fecha_inicio, 'DD/MM/YYY');
    //   var to = moment(fecha_fin, 'DD/MM/YYY');
    //   var days = 0;
        
    //   while (!from.isAfter(to)) {
    //     // Si no es sabado ni domingo
    //     if (from.isoWeekday() !== 6 && from.isoWeekday() !== 7) {
    //       days++;
    //     }
    //     from.add(1, 'days');
    //   }
    //   return days;
    // },
    registrar() {
      let from = moment(this.formData.fecha_inicio);
      let to = moment(this.formData.fecha_fin).add(1, 'days');
      let sabados = 0;
      let domingos = 0;
      // console.log(from.format("YYYY-MM-DD"));
      // console.log(to.format("YYYY-MM-DD"));
      let cantidad_dias = parseInt(to.diff(from, 'days'));
        
      for (let index = 1; index <= cantidad_dias; index++) {
        // Si es sabado
        if (from.isoWeekday() === 6) {
          sabados++;
        }
        // Si es domingo
        else if (from.isoWeekday() === 7) {
          domingos++;
        }
        from = moment(from).add(1, 'days');
      }
      this.formData.sabados = sabados;
      this.formData.domingos = domingos;
      this.formData.cantidad_dias = cantidad_dias;
      this.$inertia.post(route("control.vacaciones.guardar_solicitud", this.vacacion.id), this.formData);
    },
    actualizar() {
      let from = moment(this.formData.fecha_inicio);
      let to = moment(this.formData.fecha_fin).add(1, 'days');
      let sabados = 0;
      let domingos = 0;
      let cantidad_dias = parseInt(to.diff(from, 'days'));
        
      for (let index = 1; index <= cantidad_dias; index++) {
        // Si es sabado
        if (from.isoWeekday() === 6) {
          sabados++;
        }
        // Si es domingo
        else if (from.isoWeekday() === 7) {
          domingos++;
        }
        from = moment(from).add(1, 'days');
      }
      this.formData.sabados = sabados;
      this.formData.domingos = domingos;
      this.formData.cantidad_dias = cantidad_dias - this.cantidad_dias;
      this.formData.diferencia_sabados = sabados - this.num_sabados;
      this.formData.diferencia_domingos = domingos - this.num_domingos;
      this.$inertia.put(route("control.vacaciones.actualizar_solicitud", [this.formData.id]), this.formData);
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
