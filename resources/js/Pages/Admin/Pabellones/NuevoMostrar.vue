<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.pabellones.index')"
              >Lista de Pabellones</inertia-link
            >
          </li>
          <li class="breadcrumb-item active">{{ accion }} pabellon</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-3" label="Sedes:" label-for="input-3">
            <b-form-select
              v-model="pabellonForm.sede_id"
              :options="sedes"
              size="sm"
              :disabled="accion == 'Mostrar'"
            >
              <template #first>
                <b-form-select-option :value="null" disabled
                  >-- Por favor seleccione una opción --</b-form-select-option
                >
              </template>
            </b-form-select>
            <div v-if="$page.props.errors.sede_id" class="text-danger">
              {{ $page.props.errors.sede_id }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-5" label="Descripción:" label-for="input-5">
            <b-form-input
              id="input-5"
              v-model="pabellonForm.descripcion"
              placeholder="Descripción"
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

export default {
  name: "admin.pabellones.show",
  props: ["pabellon", "sedes"],
  components: {
    AdminLayout,
  },
  data() {
    return {
      accion: "",
      pabellonForm: {},
      estado_options:[
          { value: true, text: 'Activo' },
          { value: false, text: 'Inactivo' },],
    };
  },
  created() {
    if (!this.pabellon || !this.pabellon.id) {
      this.accion = "Crear";
      this.pabellonForm = {
        sede_id: null,
      };
    } else {
      this.pabellonForm = {
        id: this.pabellon.id,
        sede_id: this.pabellon.sede_id,
        descripcion: this.pabellon.descripcion,
        estado: this.pabellon.estado,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("admin.pabellones.store"), this.pabellonForm);
    },
    actualizar() {
      this.$inertia.put(
        route("admin.pabellones.update", [this.pabellon.id]),
        this.pabellonForm
      );
    },
  },
};
</script>
