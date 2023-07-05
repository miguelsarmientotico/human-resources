<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.dependencias.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.dependencias.index')">Lista de Dependencias</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Dependencia</li>
        </ol>
      </div>
      <div class="card-body">
        <div>
          {{validacion.persona}}
          {{ selected_tipo_validaciones }}
        </div>
        <b-form>
          <b-form-group id="input-group-2" label="Tipo Validaciones:" label-for="input-2">
            <b-form-select v-model="inputForm.selected_tipo_validaciones"  multiple >
              <template v-for="tipo_validacion in tipo_validaciones">
                <b-form-select-option :value="tipo_validacion.id">{{tipo_validacion.nombre}}</b-form-select-option>
              </template>
            </b-form-select>
          </b-form-group>
          <b-button @click="actualizar" variant="success">
            Actualizar
          </b-button>
        </b-form>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.dependencias.show",
  props: ["validacion", "tipo_validaciones","dependencia","dependencias"],
  components: {
    AdminLayout,
    TableCargoLaboral,
    FormCargoLaboral
  },
  data() {
    //const responseTipoInstituciones = await axios.get(`escalafon/tipo_instituciones`);
    //const responseUbigeos = await axios.get(`escalafon/ubigeos`);
    //console.log(responseTipoInstituciones);
    //console.log(responseUbigeos);
    return {
      accion: "",
      inputForm: {
        selected_tipo_validaciones: null,
      },

      // ejemplo para los selects
      selected: null,
      selected_tipo_validaciones: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ]
      // datapicker'
    };
  },
  created() {
    this.inputForm.selected_tipo_validaciones = this.validacion.info_validaciones.map(value => value.tipo_validacion_id);
  },
  methods: {
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    actualizar() {
      this.$inertia.post(route("escalafon.automatizacion_validaciones.update", [this.validacion.id]), this.inputForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.automatizacion_validaciones"));
    }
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
