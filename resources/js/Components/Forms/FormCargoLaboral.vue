<template>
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
      <b-button v-if="accion == 'Crear'" @click="registrar" variant="success">
        Registrar
      </b-button>
    </b-form>
  </div>
</template>

<script>

export default {
  name: "admin.usuarios.show",
  props: ["cargo"],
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
        nombre: this.cargo.username,
        dependencia: this.cargo.email,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      console.log(this.cargoLaboralForm);
      this.$inertia.post(route("cargolaborales.store"), this.cargoLaboralForm);
    },
    ////actualizar() {
    //this.$inertia.put(route("cargolaborales.update", [this.cargo.id]), this.cargoLaboralForm);
    //},
  },
};
</script>
