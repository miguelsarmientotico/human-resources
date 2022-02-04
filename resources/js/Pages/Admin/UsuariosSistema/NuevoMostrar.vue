<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.usuarios')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.usuarios')">Lista de Usuarios</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} usuario</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="username:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="usuariosForm.username"
              placeholder="Username"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-3" label="email:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="usuariosForm.email"
              placeholder="Email"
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

export default {
  name: "admin.usuarios.show",
  props: ["usuarios"],
  components: {
    AdminLayout,
  },
  data() {
    return {
      accion: "",
      usuariosForm: {},
      estado_options:[
                { value: true, text: 'Activo' },
                { value: false, text: 'Inactivo' },],
    };
  },
  created() {
    if (!this.usuarios || !this.usuarios.id) {
      this.accion = "Crear";
    } else {
      this.usuariosForm = {
        id: this.usuarios.id,
        username: this.usuarios.username,
        email: this.usuarios.email,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("admin.usuarios.store"), this.usuariosForm);
    },
    actualizar() {
      this.$inertia.put(route("admin.usuarios.update", [this.usuarios.id]), this.usuariosForm);
    },
  },
};
</script>
