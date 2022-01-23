<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.areas.index')">Lista de Areas</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} area</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Descripción:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="areaForm.descripcion"
              placeholder="Descripción"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-3" label="Sigla:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="areaForm.sigla"
              placeholder="Sigla"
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
  name: "admin.areas.show",
  props: ["area"],
  components: {
    AdminLayout,
  },
  data() {
    return {
      accion: "",
      areaForm: {},
      estado_options:[
                { value: true, text: 'Activo' },
                { value: false, text: 'Inactivo' },],
    };
  },
  created() {
    if (!this.area || !this.area.id) {
      this.accion = "Crear";
    } else {
      this.areaForm = {
        id: this.area.id,
        descripcion: this.area.descripcion,
        sigla: this.area.sigla,
        estado: this.area.estado,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("admin.areas.store"), this.areaForm);
    },
    actualizar() {
      this.$inertia.put(route("admin.areas.update", [this.area.id]), this.areaForm);
    },
  },
};
</script>
