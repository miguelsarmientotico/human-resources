<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.permissions.index')">Lista de Permisos</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Permisos</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Nombre del permiso:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="permissionForm.name"
              placeholder="Nombre del permiso"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.name" class="text-danger">
              {{ $page.props.errors.name }}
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
  name: "escalafon.permissions.show",
  props: ["permission"],
  components: {
    AdminLayout,
  },
  data() {
    return {
      accion: "",
      permissionForm: {},
      estado_options:[
                { value: true, text: 'Activo' },
                { value: false, text: 'Inactivo' },],
    };
  },
  created() {
    if (!this.permission || !this.permission.id) {
      this.accion = "Crear";
    } else {
      this.permissionForm = {
        id: this.permission.id,
        name: this.permission.name,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("escalafon.permissions.store"), this.permissionForm);
    },
    actualizar() {
      this.$inertia.put(route("escalafon.permissions.update", [this.permission.id]), this.permissionForm);
    },
  },
};
</script>
