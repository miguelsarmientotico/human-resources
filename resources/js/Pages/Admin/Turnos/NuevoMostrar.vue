<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.turnos.index')"
              >Lista de Turnos</inertia-link
            >
          </li>
          <li class="breadcrumb-item active">{{ accion }} turno</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Descripción:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="turnoForm.descripcion"
              placeholder="Descripción"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-3" label="Hora de Inicio:" label-for="input-3">
            <b-form-input
              id="input-2"
              v-model="turnoForm.hora_inicio"
              placeholder="Estado"
              autocomplete="off"
              type="time"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.hora_inicio" class="text-danger">
              {{ $page.props.errors.hora_inicio }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-4" label="Hora de Fin:" label-for="input-4">
            <b-form-input
              id="input-2"
              v-model="turnoForm.hora_fin"
              placeholder="Estado"
              autocomplete="off"
              type="time"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.hora_fin" class="text-danger">
              {{ $page.props.errors.hora_fin }}
            </div>
          </b-form-group>
          <!-- <b-form-group id="input-group-5" label="Estado:" label-for="input-5">
            <b-form-input
              id="input-2"
              v-model="turnoForm.estado"
              placeholder="Estado"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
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
  name: "admin.turnos.show",
  props: ["turno"],
  components: {
    AdminLayout,
  },
  data() {
    return {
      accion: "",
      turnoForm: {},
    };
  },
  created() {
    if (!this.turno || !this.turno.id) {
      this.accion = "Crear";
    } else {
      this.turnoForm = {
        id: this.turno.id,
        descripcion: this.turno.descripcion,
        hora_inicio: this.turno.hora_inicio,
        hora_fin: this.turno.hora_fin,
        estado: this.turno.estado,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("admin.turnos.store"), this.turnoForm);
    },
    actualizar() {
      this.$inertia.put(route("admin.turnos.update", [this.turno.id]), this.turnoForm);
    },
  },
};
</script>
