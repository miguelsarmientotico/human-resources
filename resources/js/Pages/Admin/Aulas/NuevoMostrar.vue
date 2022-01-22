<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.aulas.index')">Lista de Aulas</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} aulas</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-3" label="Sede:" label-for="input-3">
            <b-form-select
              v-model="aulaForm.sede_id"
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
          <b-form-group id="input-group-5" label="Pabellón:" label-for="input-5">
            <b-form-select
              v-model="aulaForm.pabellon_id"
              :options="pabellones"
              size="sm"
              :disabled="accion == 'Mostrar'"
            ><template #first>
                <b-form-select-option :value="null" disabled
                  >-- Por favor seleccione una opción --</b-form-select-option
                >
              </template>
              </b-form-select>
            <div v-if="$page.props.errors.pabellon_id" class="text-danger">
              {{ $page.props.errors.pabellon_id }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-6" label="Nombre:" label-for="input-6">
            <b-form-input
              id="input-6"
              v-model="aulaForm.nombre"
              placeholder="Nombre"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.nombre" class="text-danger">
              {{ $page.props.errors.nombre }}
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
  name: "admin.aulas.mostrar",
  props: ["aula", "sedes", "pabellones"],
  components: {
    AdminLayout,
  },
  data() {
    return {
      accion: "",
      aulaForm: {},
    };
  },
  created() {
    if (!this.aula || !this.aula.id) {
      this.accion = "Crear";
      this.aulaForm = {
        sede_id: null,
        pabellon_id: null,
      };
    } else {
      this.aulaForm = {
        id: this.aula.id,
        sede_id: this.aula.sede_id,
        pabellon_id: this.aula.pabellon_id,
        nombre: this.aula.nombre,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("admin.aulas.store"), this.aulaForm);
    },
    actualizar() {
      this.$inertia.put(route("admin.aulas.update", [this.aula.id]), this.aulaForm);
    },
  },
};
</script>
