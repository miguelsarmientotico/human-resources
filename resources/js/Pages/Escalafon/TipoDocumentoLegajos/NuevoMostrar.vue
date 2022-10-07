<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.tipo_documento_legajos.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.tipo_documento_legajos.index')">Lista de Tipos  Documento Legajo</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Tipo Documento Legajo</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-1" label="Nombre:" label-for="input-2">
            <b-form-input
              id="input-1"
              v-model="tipodlForm.nombre"
              placeholder="Nombre"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.nombre" class="text-danger">
              {{ $page.props.errors.nombre }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Descripción:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="tipodlForm.descripcion"
              placeholder="Descripción"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatternotnumber"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-3" label="Extensión:" label-for="input-2">
            <b-form-input
              id="input-3"
              v-model="tipodlForm.extension"
              placeholder="Extensión"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatterLimit"
            ></b-form-input>
            <div v-if="$page.props.errors.extension" class="text-danger">
              {{ $page.props.errors.extension }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-4" label="MIME:" label-for="input-2">
            <b-form-input
              id="input-4"
              v-model="tipodlForm.mime"
              placeholder="Mime"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatterLowerCase"
            ></b-form-input>
            <div v-if="$page.props.errors.mime" class="text-danger">
              {{ $page.props.errors.mime }}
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
        extension: this.tipo_documento_legajo.extension,
        mime: this.tipo_documento_legajo.mime,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    formatternotnumber (value) {
      if(parseInt(value)){
        return "";
      }
      return value;
    },
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    formatter3 (value) {
      return this.formatter(value).substring(0,4);
    },
    formatterLimit (value) {
      if(parseInt(value)){
        return "";
      }
      return this.formatterLowerCase(value).substring(0,4);
    },
    formatterLowerCase (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toLowerCase();
    },
    registrar() {
      this.$inertia.post(route("escalafon.tipo_documento_legajos.store"), this.tipodlForm);
    },
    actualizar() {
      console.log(this.tipodlForm);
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
    background-color: #F6F6F6 !important; }

  ::v-deep .nav-pills .mytab .nav-link {
    background-color: #64001D !important;
  }

  .tab-content > .tab-pane {
    border: 1px solid;
    border-left: 0px none;
    border-color: #F6F6F6;
  }
</style>
