<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.tipos_papeleta.index')" v-if="$permissions.can([{ name: 'Listar Tipos_Papeleta' }])">Lista de papeletas</inertia-link>
          </li>
          <li class="breadcrumb-item active">
            {{ accion }} tipo de papeleta
          </li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-row>
            <b-col>
              <b-form-group id="input-group-2" label="Tipo de papeleta:" label-for="input-2">
                <b-form-input
                  id="input-2"
                  v-model="form.nombre"
                  :min="8" :max="16"
                  placeholder="Describa el nombre"
                  autocomplete="off"
                  :readonly="accion == 'Mostrar'"
                ></b-form-input>
                <div v-if="$page.props.errors.nombre" class="text-danger">
                  {{ $page.props.errors.nombre }}
                </div>                               
              </b-form-group>
            </b-col>
            <!-- <b-col>
              <b-form-group id="input-group-2" label="Observaciones:" label-for="input-2">
                <b-form-input
                  id="input-2"
                  v-model="form.observaciones"
                  :min="8" :max="9"
                  placeholder="Describa observaciones"
                  autocomplete="off"
                  :readonly="accion == 'Mostrar'"
                ></b-form-input>
                <div v-if="$page.props.errors.observaciones" class="text-danger">
                  {{ $page.props.errors.observaciones }}
                </div>                               
              </b-form-group>
            </b-col> -->
          </b-row>
          
          <b-button
            v-if="accion == 'Crear' && $permissions.can([{ name: 'Crear Tipos_Papeleta' }])"
            @click="registrar"
            variant="success"
          >
            Registrar
          </b-button>
          <b-button
            v-else-if="accion == 'Mostrar' && $permissions.can([{ name: 'Editar Tipos_Papeleta' }])"
            @click="accion = 'Editar'"
            variant="warning"
          >Editar</b-button
        >
          <b-button
            v-else-if="accion == 'Editar'  && $permissions.can([{ name: 'Editar Tipos_Papeleta' }])"
            @click="actualizar"
            variant="success"
          >
            Actualizar
          </b-button>
        </b-form>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import moment from 'moment';
export default {
  name: "tipos_papeleta.mostrar",
  props: ["tipo_papeleta"],
  components: {
    AdminLayout,
  },
  data() {
    return {
      accion: "",
      form: {},
    };
  },
  created() {
    if (!this.tipo_papeleta || !this.tipo_papeleta.id) {
      this.accion = "Crear";
    } else {
      this.form = {
        id: this.tipo_papeleta.id,
        nombre: this.tipo_papeleta.nombre,
      };
      this.accion = "Mostrar";
    }
  },
  watch: {
  },
  methods: {
    registrar() {
      this.$inertia.post(route("control.tipos_papeleta.store"), this.form);
    },
    actualizar() {
      this.$inertia.put(route("control.tipos_papeleta.update", [this.tipo_papeleta.id]), this.form);
    },
    onContext(ctx) {
      // The date formatted in the locale, or the `label-no-date-selected` string
      this.formatted = ctx.selectedFormatted
      // The following will be an empty string until a valid date is entered
      this.selected = ctx.selectedYMD
    },
  }
};
</script>
<style>
video{
  width:100%;
}
</style>
