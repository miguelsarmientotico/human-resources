<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.tipo_instituciones.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.tipo_instituciones.index')">Lista de Tipo de Instituciones</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Tipo de Institución</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Descripción:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="tInstForm.descripcion"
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
  name: "escalafon.tipo_instituciones.show",
  props: ["tipo_institucione"],
  components: {
    AdminLayout,
    TableCargoLaboral,
    FormCargoLaboral
  },
  data() {
    return {
      accion: "",
      tInstForm: {},

      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ]
      // datapicker'
    };
  },
  created() {
    
    if (!this.tipo_institucione || !this.tipo_institucione.id) {
      this.accion = "Crear";
    } else {
      this.tInstForm = {
        descripcion: this.tipo_institucione.descripcion,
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
      this.$inertia.post(route("escalafon.tipo_instituciones.store"), this.tInstForm);
    },
    actualizar() {
      // debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      this.$inertia.put(route("escalafon.tipo_instituciones.update", [this.tipo_institucione.id]), this.tInstForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.tipo_instituciones.index"));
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
