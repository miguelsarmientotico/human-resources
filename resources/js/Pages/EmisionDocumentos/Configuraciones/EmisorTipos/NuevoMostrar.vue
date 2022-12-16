<template>
  <documentos-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('emision_documentos.configuracion.emisor_tipos.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('emision_documentos.configuracion.emisor_tipos.index')">Lista de emisor_tipos</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} emisor_tipo</li>
        </ol>
      </div>

      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Nombre:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="institucionForm.nombre"
              placeholder="Nombre"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.nombre" class="text-danger">
              {{ $page.props.errors.nombre }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Descripcion:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="institucionForm.descripcion"
              placeholder="Descripcion"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group
              id="input-group-4"
              label="Tipos de Documentos:"
              label-for="checkboxes"
          >
              <b-col cols="6">
                  <b-form-select
                      id="input-4"
                      v-model="emisorTipoForm.tipo_documento_emitidos"
                      :options="tipo_documento_emitidos"
                      multiple
                      text-field="nombre"
                      value-field="id"
                      :select-size="4"
                      :disabled="accion == 'Mostrar'"
                  >
                  </b-form-select>
                  <div
                      v-if="$page.props.errors.tipo_documento_emitidos"
                      class="text-danger"
                  >
                      {{ $page.props.errors.tipo_documento_emitidos[0] }}
                  </div>
              </b-col>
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
  </documentos-layout>
</template>

<script>
import DocumentosLayout from "@/Layouts/DocumentosLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "emision_documentos.configuracion.emisor_tipos.show",
  props: ["emisor_tipo", "emisor_tipos", "tipo_documento_emitidos"],
  components: {
    DocumentosLayout,
    TableCargoLaboral,
    FormCargoLaboral
  },
  data() {
    //const responseTipoInstituciones = await axios.get(`emision_documentos.configuracion/tipo_instituciones`);
    //const responseUbigeos = await axios.get(`emision_documentos.configuracion/ubigeos`);
    //console.log(responseTipoInstituciones);
    //console.log(responseUbigeos);
    return {
      accion: "",
      emisorTipoForm: {
        tipo_documento_emitidos: [],
      },
      tipo_documentos: [],
      institucionForm: {},
      // ejemplo para los selects
      selected: null,
      options: [
        { 
          value: null, 
          text: 'Seleccione una opcion' 
        }
      ]
      // datapicker'
    };
  },
  created() {
    if (!this.emisor_tipo || !this.emisor_tipo.id) {
      this.accion = "Crear";
    } else {
      this.institucionForm = {
        nombre: this.emisor_tipo.nombre,
        parent_id: this.emisor_tipo.parent_id,
        acronimo: this.emisor_tipo.acronimo,
        short: this.emisor_tipo.short,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    registrar() {
      console.log(this.emisorTipoForm);
      this.$inertia.post(route("emision_documentos.configuracion.emisor_tipos.store"), {
        ...this.institucionForm,
        ...this.emisorTipoForm
      });
    },
    actualizar() {
      // debugger;
      console.log("this.legajoForm:", this.institucionForm);
      this.$inertia.put(route("emision_documentos.configuracion.emisor_tipos.update", [this.emisor_tipo.id]), this.institucionForm);
    },
    cancelar() {
      this.$inertia.get(route("emision_documentos.configuracion.emisor_tipos.index"));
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
