<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.asistencias.index')">Lista de asistencias</inertia-link>
          </li>
          <li class="breadcrumb-item active">
            {{ accion }} asistencia
          </li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-row>
            <b-col>
              <b-form-group id="input-group-1" label="Hora de Inicio:" label-for="example-input" label-align="left" style="text-align:left">
                <b-input-group class="mb-3">
                  <b-form-input
                    id="example-input"
                    v-model="form.hora_inicio"
                    type="text"
                    placeholder="HH:mm:ss"
                    :disabled="accion == 'Mostrar'"
                  ></b-form-input>
                  <b-input-group-append>
                  <b-form-timepicker
                    v-model="form.hora_inicio"
                    button-only
                    right
                    show-seconds
                    locale="en"
                    :disabled="accion == 'Mostrar'"
                    aria-controls="example-input"
                    ></b-form-timepicker>
                  </b-input-group-append>
                </b-input-group>
                <div v-if="$page.props.errors.hora_inicio" class="text-danger">
                  {{ $page.props.errors.hora_inicio }}
                </div>
              </b-form-group>
            </b-col>
            <b-col>
              <b-form-group id="input-group-2" label="Hora Fin:" label-for="example-input" style="text-align:left">
                <b-input-group class="mb-3">
                  <b-form-input
                    id="example-input"
                    v-model="form.hora_fin"
                    type="text"
                    placeholder="hh:mm:ss"
                    :disabled="accion == 'Mostrar'"
                  ></b-form-input>
                  <b-input-group-append>
                  <b-form-timepicker
                    v-model="form.hora_fin"
                    button-only
                    right
                    show-seconds
                    locale="en"
                    :disabled="accion == 'Mostrar'"
                    aria-controls="example-input"
                    ></b-form-timepicker>
                  </b-input-group-append>
                </b-input-group>
                <div v-if="$page.props.errors.hora_fin" class="text-danger">
                  {{ $page.props.errors.hora_fin }}
                </div>
              </b-form-group>
            </b-col>
            <b-col>
              <b-form-group id="input-group-1" label="Fecha de Registro:" label-for="input-1" label-align="left" style="margin: 0 auto; margin-bottom:1rem; text-align:left">
                <b-form-datepicker
                    id="imput-1"
                    v-model="form.fecha"
                    placeholder="Fecha de Asistencia"
                    :disabled="accion == 'Mostrar'"
                    required
                ></b-form-datepicker>
                <div v-if="$page.props.errors.fecha" class="text-danger">
                  {{ $page.props.errors.fecha }}
                </div>
              </b-form-group>
            </b-col>
          </b-row>
          <b-row>
            
            <b-col>
              <b-form-group id="input-group-2" label="Estado:" label-for="input-2">
                <b-form-select 
                  id="input-9" 
                  v-model="form.estado"
                  :options="estados"
                  :disabled="accion == 'Mostrar'"
                >
                </b-form-select>
                <div v-if="$page.props.errors.estado" class="text-danger">
                  {{ $page.props.errors.estado }}
                </div>
              </b-form-group>
            </b-col>
            <!-- <b-col>
              <b-form-group id="input-group-2" label="Tipo:" label-for="input-2">
                <b-form-select 
                  id="input-9" 
                  v-model="form.tipo"
                  :options="tipos"
                  :disabled="accion == 'Mostrar'"
                >
                </b-form-select>
                <div v-if="$page.props.errors.tipo" class="text-danger">
                  {{ $page.props.errors.tipo }}
                </div>
              </b-form-group>
            </b-col> -->
            <b-col>
              <b-form-group id="input-group-2" label="DNI:" label-for="input-2">
                <b-form-input
                  id="input-2"
                  v-model="dni"
                  placeholder="Número de DNI"
                  autocomplete="off"
                  :readonly="accion == 'Mostrar'"
                ></b-form-input>
                <div v-if="$page.props.errors.dni" class="text-danger">
                  {{ $page.props.errors.dni }}
                </div>                               
              </b-form-group>
            </b-col>
          </b-row>
          <b-form-group id="input-group-2" label="Informacion Rol:" label-for="input-2">
            <b-form-select 
              id="input-9" 
              v-model="form.informacion_rol_id"
              :options="informacion_roles"
              :disabled="accion == 'Mostrar'"
            >
            </b-form-select>
            <div v-if="$page.props.errors.informacion_rol_id" class="text-danger">
              {{ $page.props.errors.informacion_rol_id }}
            </div>
          </b-form-group>
          <b-button
            v-if="accion == 'Crear'"
            @click="registrar"
            variant="success"
          >
            Registrar
          </b-button>
          <b-button
            v-else-if="accion == 'Mostrar'"
            @click="accion = 'Editar'"
            variant="warning"
          >Editar</b-button
        >
          <b-button
            v-else-if="accion == 'Editar'"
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

export default {
  name: "asistencias.mostrar",
  props: ["asistencia", "numero_documento", "info_rol"],
  components: {
    AdminLayout
  },
  data() {
    return {
      accion: "",
      form: {
        informacion_rol_id: null,
      },
      dni: null,
      informacion_roles: [],
      estados:
        [
          { value: null, text: '-- Seleccione --', disabled: true },
          { value: 'Tardanza', text: 'Tardanza'},
          { value: 'Completa', text: 'Completa'},
          { value: 'Incompleta', text: 'Incompleta'},
          { value: 'Completa-Tardanza', text: 'Completa-Tardanza'},
          { value: 'Incompleta-Tardanza', text: 'Incompleta-Tardanza'},
        ],
      /* tipos: 
        [
          { value: null, text: '-- Seleccione --', disabled: true },
          { value: 'Biometrico', text: 'Biometrico' },
          { value: 'Firma', text: 'Firma' },
        ], */
    };
  },
  created() {
    if (!this.asistencia || !this.asistencia.id) {
      this.accion = "Crear";
    } else {
      this.dni = this.numero_documento;
      this.informacion_roles = this.info_rol;
      this.form = {
        id: this.asistencia.id,
        hora_inicio: this.asistencia.hora_inicio,
        hora_fin: this.asistencia.hora_fin,
        fecha: this.asistencia.fecha,
        estado: this.asistencia.estado,
        //tipo: this.asistencia.tipo,
        user_id: this.asistencia.user_id,
        informacion_rol_id: this.asistencia.informacion_rol_id,
      };
      this.accion = "Mostrar";
    }
  },
  watch: {
    dni: function(value) {
      if(value.toString().length > 7){
        axios.get(`/control/informacion_roles/${this.dni}`)
          .then((response) => {
            this.informacion_roles = response.data;
        });
      }
    },
  },
  methods: {
    registrar() {
      this.$inertia.post(route("control.asistencias.store"), this.form);
    },
    actualizar() {
      this.$inertia.put(route("control.asistencias.update", [this.asistencia.id]), this.form);
    }
  }
};
</script>
