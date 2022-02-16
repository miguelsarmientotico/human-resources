<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.info_idiomas.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.info_idiomas.index')">Lista de Tipo de Famliares</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Tipo de Familiar</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Idioma:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="infoIdiomaForm.idioma_id"
              placeholder="Idioma"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Es Principal:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="infoIdiomaForm.es_principal"
              placeholder="Es Pricipal"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Nivel Conversacion:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="infoIdiomaForm.nivel_conversacion"
              placeholder="Descripción"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Nivel Escritura:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="infoIdiomaForm.nivel_escritura"
              placeholder="Descripción"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Documento Legajo:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="infoIdiomaForm.documento_legajo_id"
              placeholder="Descripción"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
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
  name: "escalafon.info_idiomas.show",
  props: ["info_idioma"],
  components: {
    AdminLayout,
    TableCargoLaboral,
    FormCargoLaboral
  },
  data() {
    return {
      accion: "",
      infoIdiomaForm: {},

      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ]
      // datapicker'
    };
  },
  created() {
    
    if (!this.info_idioma || !this.info_idioma.id) {
      this.accion = "Crear";
    } else {
      this.infoIdiomaForm = {
        idioma_id: this.info_idioma.idioma_id,
        es_principal: this.info_idioma.es_principal,
        nivel_conversacion: this.info_idioma.nivel_conversacion,
        nivel_escritura: this.info_idioma.nivel_escritura,
        documento_legajo_id: this.info_idioma.documento_legajo_id,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    formatter (value) {
      return value.toUpperCase();
    },
    registrar() {
      console.log(this.infoIdiomaForm);
      this.$inertia.post(route("escalafon.info_idiomas.store"), this.infoIdiomaForm);
    },
    actualizar() {
      // debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      this.$inertia.put(route("escalafon.info_idiomas.update", [this.info_idioma.id]), this.infoIdiomaForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.info_idiomas.index"));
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
