<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.tipo_documento_legajos.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.tipo_documento_legajos.index')">Lista de Tipo Documento Legajos</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} tipo documento legajo</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="nombre:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="tipodlForm.nombre"
              placeholder="Nombre"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.nombre" class="text-danger">
              {{ $page.props.errors.nombre }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="descripcion:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="tipodlForm.descripcion"
              placeholder="Descripcion"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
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
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.tipo_documento_legajos.show",
  props: ["tipo_documento_legajo"],
  components: {
    AdminLayout,
    TableCargoLaboral,
    FormCargoLaboral
  },
  data() {
    return {
      accion: "",
      tipodlForm: {},

      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ]
      // datapicker'
    };
  },
  created() {
    
    if (!this.tipo_documento_legajo || !this.tipo_documento_legajo.id) {
      this.accion = "Crear";
    } else {
      this.tipodlForm = {
        nombre: this.tipo_documento_legajo.nombre,
        descripcion: this.tipo_documento_legajo.descripcion,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("escalafon.tipo_documento_legajos.store"), this.tipodlForm);
    },
    actualizar() {
      // debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      this.$inertia.put(route("escalafon.tipo_documento_legajos.update", [this.tipo_documento_legajo.id]), this.tipodlForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.tipo_documento_legajos.index"));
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
