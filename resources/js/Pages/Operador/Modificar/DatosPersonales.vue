<template>
  <div class="card">
    <div class="card-body">
      <b-form>
        <b-form-group
          id="input-group-2"
          label="Documento de Identidad:"
          label-for="input-2"
        >
          <b-form-input
            id="input-2"
            v-model="form_user.ndoc"
            placeholder="Documento de Identidad"
            autocomplete="off"
            :readonly="accion == 'Mostrar'"
          ></b-form-input>
          <div v-if="$page.props.errors.ndoc" class="text-danger">
            {{ $page.props.errors.ndoc }}
          </div>
        </b-form-group>
        <b-form-group id="input-group-2" label="Apellido Paterno:" label-for="input-2">
          <b-form-input
            id="input-2"
            v-model="form_user.fathername"
            placeholder="Apellido paterno"
            autocomplete="off"
            :readonly="accion == 'Mostrar'"
          ></b-form-input>
          <div v-if="$page.props.errors.fathername" class="text-danger">
            {{ $page.props.errors.fathername }}
          </div>
        </b-form-group>
        <b-form-group id="input-group-2" label="Apellido Materno:" label-for="input-2">
          <b-form-input
            id="input-2"
            v-model="form_user.mothername"
            placeholder="Apellido Materno"
            autocomplete="off"
            :readonly="accion == 'Mostrar'"
          ></b-form-input>
          <div v-if="$page.props.errors.mothername" class="text-danger">
            {{ $page.props.errors.mothername }}
          </div>
        </b-form-group>
        <b-form-group id="input-group-2" label="Nombres:" label-for="input-2">
          <b-form-input
            id="input-2"
            v-model="form_user.firstname"
            placeholder="Nombres"
            autocomplete="off"
            :readonly="accion == 'Mostrar'"
          ></b-form-input>
          <div v-if="$page.props.errors.firstname" class="text-danger">
            {{ $page.props.errors.firstname }}
          </div>
        </b-form-group>
        <div v-if="is_postulante">
          <b-form-group id="input-group-2" label="ID:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="form_postulante.id"
              placeholder="ID"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.ndoc" class="text-danger">
              {{ $page.props.errors.ndoc }}
            </div>
          </b-form-group>
        </div>
        <b-button v-if="accion == 'Mostrar'" @click="accion = 'Editar'" variant="warning"
          >Editar</b-button
        >
        <b-button v-else-if="accion == 'Editar'" @click="actualizar" variant="success">
          Actualizar
        </b-button>
      </b-form>
    </div>
  </div>
</template>

<script>
export default {
  name: "datos-personales",
  props: ["info"],
  data() {
    return {
      items: [],
      fields: [],
      accion: "Mostrar",
      form_user: {
        id: this.info.user.id,
        firstname: this.info.user.firstname,
        fathername: this.info.user.fathername,
        mothername: this.info.user.mothername,
        ndoc: this.info.user.ndoc,
      },
      is_postulante: true,
      form_postulante: {},
    };
  },
  created() {
    //console.log(this.info.postulante);
    if (this.info.postulante == null) this.is_postulante = false;
    if (this.is_postulante) {
      this.form_postulante = {
        id: this.info.postulante.id,
      };
    }
  },
  methods: {
    actualizar() {
      this.$inertia.put(
        route("admin.proceso_fases.update", [this.info.user.id]),
        this.form_user
      );
      this.$inertia.put(
        route("admin.proceso_fases.update", [this.info.postulante.id]),
        this.form_postulante
      );
    },
  },
};
</script>
