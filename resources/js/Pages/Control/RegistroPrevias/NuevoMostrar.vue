<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.registro_previas.iniciar')">Registro Vacaciones</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Vacación</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-3" label="DNI:" label-for="input-3">
            <b-form-input
              id="input-3"
              v-model="formData.dni"
              placeholder="DNI"
              autocomplete="off"
              type="number"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.dni" class="text-danger">
              {{ $page.props.errors.dni }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-1" label="Fecha Inicio:" label-for="input-1">
            <b-form-input
              id="input-1"
              v-model="formData.fecha_inicio"
              placeholder="Fecha Inicio"
              autocomplete="off"
              type="date"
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
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.fecha_inicio" class="text-danger">
              {{ $page.props.errors.fecha_inicio }}
            </div>
          </b-form-group>
          <b-button v-if="accion == 'Crear'" @click="registrar" variant="success">
            Registrar
          </b-button>
          <b-button
            v-else-if="accion == 'Mostrar'"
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

export default {
  name: "control.registroPrevias.show",
  props: ["previa"],
  components: {
    AdminLayout,
  },
  remember: 'formData',
  data() {
    return {
      accion: "",
      formData: this.previa,

      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ]
      // datapicker'
    };
  },
  created() {
    if (!this.formData.id) {
      this.accion = "Crear";
    } else {
      this.accion = "Mostrar";
      this.formData.dni = this.previa.contrato.persona.documento_identidades[0].numero_documento;
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("control.registro_previas.guardar"), this.formData);
    },
    actualizar() {
      this.$inertia.put(route("control.registro_previas.actualizar", [this.formData.id]), this.formData);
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
