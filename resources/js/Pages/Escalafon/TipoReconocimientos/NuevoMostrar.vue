<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.tipo_reconocimientos.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.tipo_reconocimientos.index')">Lista de Tipos de Reconocimiento</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Tipo de Reconocimiento</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Descripción:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="institucionForm.descripcion"
              placeholder="Descripción"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-3" label="Fecha:" label-for="input-3">
            <b-form-datepicker 
              id="example-datepicker" 
              v-model="institucionForm.fecha" 
              class="mb-2"
            >
            </b-form-datepicker>
            <div v-if="$page.props.errors.fecha" class="text-danger">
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
  name: "escalafon.tipo_reconocimientos.show",
  props: ["tipo_reconocimiento"],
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
      institucionForm: {
      },

      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ]
      // datapicker'
    };
  },
  created() {
    if (!this.tipo_reconocimiento || !this.tipo_reconocimiento.id) {
      this.accion = "Crear";
    } else {
      this.institucionForm = {
        descripcion: this.tipo_reconocimiento.descripcion,
        fecha: this.tipo_reconocimiento.fecha,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      console.log("page",this.$page.props.errors);
      this.$inertia.post(route("escalafon.tipo_reconocimientos.store"), this.institucionForm);
    },
    actualizar() {
      // debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      this.$inertia.put(route("escalafon.tipo_reconocimientos.update", [this.tipo_reconocimiento.id]), this.institucionForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.tipo_reconocimientos.index"));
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
