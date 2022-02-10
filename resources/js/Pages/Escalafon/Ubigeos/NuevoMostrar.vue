<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.ubigeos.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.ubigeos.index')">Lista de Ubigeos</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} ubigeo</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="codigo_ubigeo:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="ubigeoForm.codigo"
              placeholder="Descripcion"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="pais:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="ubigeoForm.pais"
              placeholder="Pais"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="departamento:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="ubigeoForm.departamento"
              placeholder="Departamento"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="provincia:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="ubigeoForm.provincia"
              placeholder="Provincia"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="distrito:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="ubigeoForm.distrito"
              placeholder="Distrito"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="distrito:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="ubigeoForm.descripcion"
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
  name: "escalafon.ubigeos.show",
  props: ["ubigeo"],
  components: {
    AdminLayout,
    TableCargoLaboral,
    FormCargoLaboral
  },
  data() {
    return {
      accion: "",
      ubigeoForm: {
      },

      // ejemplo para los selects
      // datapicker'
    };
  },
  created() {
    
    if (!this.ubigeo || !this.ubigeo.id) {
      this.accion = "Crear";
    } else {
      this.ubigeoForm = {
        codigo: this.ubigeo.codigo,
        pais: this.ubigeo.pais,
        departamento: this.ubigeo.departamento,
        provincia: this.ubigeo.provincia,
        distrito: this.ubigeo.distrito,
        descripcion: this.ubigeo.descripcion,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      console.log("se inicio el registro")
      this.$inertia.post(route("escalafon.ubigeos.store"), this.ubigeoForm);
    },
    actualizar() {
      // debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      this.$inertia.put(route("escalafon.ubigeos.update", [this.ubigeo.id]), this.ubigeoForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.ubigeos.index"));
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
