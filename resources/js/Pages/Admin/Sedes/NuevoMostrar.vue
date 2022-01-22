<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.sedes.index')">Lista de Sedes</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} sede</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Descripción:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="sedeForm.descripcion"
              placeholder="Descripción"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <!-- <b-form-group v-if="accion != 'Crear'"
          id="input-group-3" label="Estado:" label-for="input-3">
            
            <b-form-select 
                v-model="sedeForm.estado" 
                :options="estado_options"
                :disabled="accion == 'Mostrar'"
                >
                <template #first>
                    <b-form-select-option disabled>-- Selecciones una opción --</b-form-select-option>
                </template>
            </b-form-select>
            <div v-if="$page.props.errors.estado" class="text-danger">
              {{ $page.props.errors.estado }}
            </div>
          </b-form-group> -->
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
  name: "admin.sedes.show",
  props: ["sede"],
  components: {
    AdminLayout,
  },
  data() {
    return {
      accion: "",
      sedeForm: {},
      estado_options:[
                { value: true, text: 'Activo' },
                { value: false, text: 'Inactivo' },],
    };
  },
  created() {
    if (!this.sede || !this.sede.id) {
      this.accion = "Crear";
    } else {
      this.sedeForm = {
        id: this.sede.id,
        descripcion: this.sede.descripcion,
        estado: this.sede.estado,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("admin.sedes.store"), this.sedeForm);
    },
    actualizar() {
      this.$inertia.put(route("admin.sedes.update", [this.sede.id]), this.sedeForm);
    },
  },
};
</script>
