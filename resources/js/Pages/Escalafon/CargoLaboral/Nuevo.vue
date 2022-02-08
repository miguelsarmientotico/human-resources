<template>
  <admin-layout>
    <div class="card">
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Nombre del Cargo:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="cargoLaboralForm.nombre"
              placeholder="Cargo Laboral"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            >
            </b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-3" label="Dependencia:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="cargoLaboralForm.dependencia"
              placeholder="Dependencia"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.sigla" class="text-danger">
              {{ $page.props.errors.sigla }}
            </div>
          </b-form-group>
          <b-col>
            <b-button variant="danger"  @click="cancelar">Cancelar</b-button>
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
          </b-col>
        </b-form>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";

export default {
  name: "escalafon.cargoLaborales.show",
  props: ["cargo"],
  components: {
    AdminLayout,
    TableCargoLaboral,
  },
  data() {
    return {
      accion: "",
      cargoLaboralForm: {},
      estado_options:[
        { value: true, text: 'Activo' },
        { value: false, text: 'Inactivo' },],
    };
  },
  created() {
    if (!this.cargo || !this.cargo.id) {
      this.accion = "Crear";
    } else {
      this.cargoLaboralForm = {
        id: this.cargo.id,
        nombre: this.cargo.nombre,
        dependencia: this.cargo.dependencia,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      console.log(this.cargoLaboralForm);
      this.$inertia.post(route("escalafon.cargolaborales.store"), this.cargoLaboralForm);
    },
    actualizar() {
      this.$inertia.put(route("escalafon.cargolaborales.update", [this.cargoLaboralForm.id]), this.cargoLaboralForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.cargolaborales.index"));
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
