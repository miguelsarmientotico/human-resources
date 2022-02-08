<template>
  <admin-layout>
    <div class="card">
      <div class="card-body">
        <div>
          <b-card no-body>
          </b-card>
        </div>
        <b-container fluid>
          <b-row>
            <b-col cols="5">
            </b-col>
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
            <b-col>
            </b-col>
          </b-row>
        </b-container>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "general.dependencias.show",
  props: ["dependencia"],
  components: {
    AdminLayout,
    TableCargoLaboral,
    FormCargoLaboral
  },
  data() {
    return {
      accion: "",
      dependenciaForm: {},

      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ]
      // datapicker'
    };
  },
  created() {
    
    console.log("existe dependencias", !this.dependencias);
    console.log("existe dependencias", !this.dependencias.id);
    //if (!this.dependencias || !this.dependencias.id) {
    if (!this.dependencias) {
      this.accion = "Crear";
      console.log("crear");
    } else {
      console.log("mostrar");
      this.dependenciaForm = {
        nombre: this.dependencias.nombre,
        dependencia_parent_id: this.dependencias.dependencia_parent_id,
      };
      console.log(this.dependenciaForm);
      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("general.dependencias.store"), this.dependenciaForm);
    },
    actualizar() {
      // debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      this.$inertia.put(route("general.dependencias.update", [this.dependencias.id]), this.dependenciaForm);
    },
    cancelar() {
      this.$inertia.get(route("general.dependencias.index"));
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
