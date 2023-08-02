<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.biometricos.manual')" v-if="$permissions.can([{ name: 'Listar Registro_Biométricos' }])">Lista de marcaciones de biometricos</inertia-link>
          </li>
          <li class="breadcrumb-item active">
            {{ accion }} marcacion
          </li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-row>
            <b-col>
              <b-form-group id="input-group-2" label="Número documento:" label-for="input-2">
                <b-form-input
                  id="input-2"
                  v-model="form.numero_documento"
                  :min="8" :max="9"
                  placeholder="Número de Documento"
                  autocomplete="off"
                  :readonly="accion == 'Mostrar'"
                ></b-form-input>
                <div v-if="$page.props.errors.numero_documento" class="text-danger">
                  {{ $page.props.errors.numero_documento }}
                </div>                               
              </b-form-group>
            </b-col>
            <b-col>
              <b-form-group id="input-group-2" label="Nombres:" label-for="input-2">
                <b-form-input
                  id="input-9" 
                  v-model="apellidos_nombres"
                  :disabled="true"
                >
                </b-form-input>
                <div v-if="$page.props.errors.apellidos_nombres" class="text-danger">
                  {{ $page.props.errors.apellidos_nombres }}
                </div>
              </b-form-group>
            </b-col>
          </b-row>
          <b-row>
            <b-col>
              <b-form-group id="input-group-1" label="Fecha de Registro:" label-for="input-1" label-align="left" style="margin: 0 auto; margin-bottom:1rem; text-align:left">
                <b-input-group class="mb-3">
                  <b-form-input
                    id="example-input"
                    v-model="form.fecha"
                    type="text"
                    :disabled="accion == 'Mostrar'"
                    placeholder="YYYY-MM-DD"
                    autocomplete="off"
                  ></b-form-input>
                  <b-input-group-append>
                    <b-form-datepicker
                      v-model="form.fecha"
                      button-only
                      right
                      :disabled="accion == 'Mostrar'"
                      locale="en-US"
                      aria-controls="example-input"
                      @context="onContext"
                    ></b-form-datepicker>
                  </b-input-group-append>
                </b-input-group>
                <div v-if="$page.props.errors.fecha" class="text-danger">
                  {{ $page.props.errors.fecha }}
                </div>
              </b-form-group>
            </b-col>
            <b-col>
              <b-form-group id="input-group-1" label="Hora:" label-for="example-input" label-align="left" style="text-align:left">
                <b-input-group class="mb-3">
                  <b-form-input
                    id="hora-input"
                    v-model="form.hora"
                    type="text"
                    placeholder="HH:mm:ss"
                    :disabled="accion == 'Mostrar'"
                  ></b-form-input>
                  <b-input-group-append>
                  <b-form-timepicker
                    v-model="form.hora"
                    button-only
                    right
                    show-seconds
                    locale="en"
                    :disabled="accion == 'Mostrar'"
                    aria-controls="hora-input"
                    ></b-form-timepicker>
                  </b-input-group-append>
                </b-input-group>
                <div v-if="$page.props.errors.hora" class="text-danger">
                  {{ $page.props.errors.hora }}
                </div>
              </b-form-group>
            </b-col>
          </b-row>
          <b-row>
            <b-col>
              <b-form-group label="Seleccione tipo de biometrico:" label-for="input-1">
                <b-form-select
                  v-model="form.tipo_trabajador_id"
                  :options="tipos_trabajador"
                  required
                ></b-form-select>
              </b-form-group>
            </b-col>
            
            <b-col>
              <b-form-group id="input-group-2" label="Nombre de biometrico:" label-for="input-2">
                <b-form-input
                  id="input-2"
                  v-model="form.nombre_biometrico"
                  :min="8" :max="9"
                  placeholder="Nombre de biometrico"
                  autocomplete="off"
                  :readonly="accion == 'Mostrar'"
                ></b-form-input>
                <div v-if="$page.props.errors.nombre_biometrico" class="text-danger">
                  {{ $page.props.errors.nombre_biometrico }}
                </div>                               
              </b-form-group>
            </b-col>
          </b-row>
          <b-row>
            <b-col>
              <b-form-group id="input-group-2" label="Motivo:" label-for="input-2">
                <b-form-input
                  id="input-2"
                  v-model="form.motivo_cambio"
                  :min="8" :max="9"
                  placeholder="Describa el motivo"
                  autocomplete="off"
                  :readonly="accion == 'Mostrar'"
                ></b-form-input>
                <div v-if="$page.props.errors.motivo_cambio" class="text-danger">
                  {{ $page.props.errors.motivo_cambio }}
                </div>                               
              </b-form-group>
            </b-col>
          </b-row>

          <b-button
            v-if="accion == 'Crear' && $permissions.can([{ name: 'Crear Registro_Biométricos' }])"
            @click="registrar"
            variant="success"
          >
            Registrar
          </b-button>
          <b-button
            v-else-if="accion == 'Mostrar' && $permissions.can([{ name: 'Editar Registro_Biométricos' }])"
            @click="accion = 'Editar'"
            variant="warning"
          >Editar</b-button
        >
          <b-button
            v-else-if="accion == 'Editar' && $permissions.can([{ name: 'Editar Registro_Biométricos' }])"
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
  name: "biometricos.mostrar",
  props: ["biometrico"],
  components: {
    AdminLayout
  },
  data() {
    return {
      accion: "",
      form: {
        tipo: null,
      },
      tipos: 
        [
          { value: null, text: '-- Seleccione --', disabled: true },
          { value: 1, text: 'Biometrico' },
          { value: 2, text: 'Facial' },
          { value: 3, text: 'Tarjeta' },
        ],
      tipos_trabajador: [
          { value: null, text: '-- Seleccione --', disabled: true },
          { value: 1, text: 'ADMINISTRATIVO' },
          { value: 2, text: 'DOCENTE' },
        ],
      apellidos_nombres:null
    };
  },
  created() {
    if (!this.biometrico || !this.biometrico.id) {
      this.form={
        numero_documento:null
      }
      this.accion = "Crear";
    } else {
      this.form = {
        id: this.biometrico.id,
        numero_documento: this.biometrico.numero_documento,
        fecha: this.biometrico.fecha_hora.substring(0,10),
        hora: this.biometrico.fecha_hora.substring(11,19),
        tipo: this.biometrico.tipo,
        user_id: this.biometrico.user_id,
        motivo_cambio: this.biometrico.motivo_cambio,
        tipo_trabajador_id: this.biometrico.tipo_trabajador_id,
        nombre_biometrico: this.biometrico.biometrico.nombre,
      };
      this.accion = "Mostrar";
    }
  },
  watch: {
    form: function(value) {
      console.log(value)
      if(value.numero_documento!=null && value.form.numero_documento.length >8){
        axios.get(`/control/peronsa/${value.form.numero_documento}`)
          .then((response) => {
            console.log(response.data)
            if(response.data !=''){
              this.apellidos_nombres=response.data.apellido_paterno+' '+response.data.apellido_materno+
              ', '+response.data.nombres;
            }
            
        });
      }
    },
  },
  methods: {
    registrar() {
      this.$inertia.post(route("control.biometricos.store"), this.form);
    },
    actualizar() {
      this.$inertia.put(route("control.biometricos.update", [this.biometrico.id]), this.form);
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
