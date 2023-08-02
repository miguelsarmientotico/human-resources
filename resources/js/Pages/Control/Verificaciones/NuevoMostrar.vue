<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.verificaciones.index')" v-if="$permissions.can([{ name: 'Listar Verificaciones' }])">Lista de verificaciones</inertia-link>
          </li>
          <li class="breadcrumb-item active">
            {{ accion }} verificación
          </li>
        </ol>
      </div>
      <div class="pr-1 mt-3 mr-3">
        <b-button
          class="float-right btn btn-secondary"
          @click="habilitar_scan"
        >
          Scanear <b-icon icon="upc-scan" aria-hidden="true"></b-icon>
        </b-button>
      </div>
      <div class="card-body">
        <StreamBarcodeReader v-if="scan" @decode="onDecode"></StreamBarcodeReader>
        <b-form>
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
              <b-form-group id="input-group-2" label="Estado:" label-for="input-2">
                <b-form-select 
                  id="input-9" 
                  v-model="form.estado"
                  :options="estados"
                  :disabled="accion == 'Mostrar'"
                  required
                >
                </b-form-select>
                <div v-if="$page.props.errors.estado" class="text-danger">
                  {{ $page.props.errors.estado }}
                </div>
              </b-form-group>
            </b-col>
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
            v-if="accion == 'Crear' && $permissions.can([{ name: 'Crear Verificaciones' }])"
            @click="registrar"
            variant="success"
          >
            Registrar
          </b-button>
          <b-button
            v-else-if="accion == 'Mostrar' && $permissions.can([{ name: 'Editar Verificaciones' }])"
            @click="accion = 'Editar'"
            variant="warning"
          >Editar</b-button
        >
          <b-button
            v-else-if="accion == 'Editar' && $permissions.can([{ name: 'Editar Verificaciones' }])"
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
import { StreamBarcodeReader } from "vue-barcode-reader";
//const StreamBarcodeReader = require('vue-barcode-reader');
import moment from 'moment';
export default {
  name: "verificaciones.mostrar",
  props: ["verificacion", "numero_documento", "info_rol"],
  components: {
    AdminLayout,
    StreamBarcodeReader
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
          { value: 'Presente', text: 'Presente' },
          { value: 'Ausente', text: 'Ausente' },
        ],
      scan: false,
    };
  },
  created() {
    this.isMobile();
    if (!this.verificacion || !this.verificacion.id) {
      var date = new Date().toLocaleString("en-US", {timeZone: "America/Lima"});
      this.form.fecha = moment(date).format("YYYY-MM-DD");
      this.form.hora = moment(date).format("HH:mm:ss");
      this.accion = "Crear";
    } else {
      this.dni = this.numero_documento;
      this.informacion_roles = this.info_rol;
      this.form = {
        id: this.verificacion.id,
        fecha: this.verificacion.fecha_hora.substring(0,10),
        hora: this.verificacion.fecha_hora.substring(11,19),
        estado: this.verificacion.estado,
        //user_id: this.verificacion.user_id,
        informacion_rol_id: this.verificacion.informacion_rol_id,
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
            if(this.informacion_roles.length == 1) {
              this.form.informacion_rol_id = response.data[0].value;
            }
        });
      }
    },
  },
  methods: {
    registrar() {
      this.$inertia.post(route("control.verificaciones.store"), this.form);
    },
    actualizar() {
      this.$inertia.put(route("control.verificaciones.update", [this.verificacion.id]), this.form);
    },
    onContext(ctx) {
      // The date formatted in the locale, or the `label-no-date-selected` string
      this.formatted = ctx.selectedFormatted
      // The following will be an empty string until a valid date is entered
      this.selected = ctx.selectedYMD
    },
    onDecode (result) {
      this.dni = result;
      this.form.estado = 'Presente';
      this.scan = false;
    },
    habilitar_scan(){
      if(this.scan == true){
        this.scan = false;
      } else {
        this.scan = true;
      }
    },
    isMobile(){
      let details = navigator.userAgent;
  
        /* Creating a regular expression 
        containing some mobile devices keywords 
        to search it in details string*/
        let regexp = /android|iphone|kindle|ipad/i;
  
        /* Using test() method to search regexp in details
        it returns boolean value*/
        let isMobileDevice = regexp.test(details);
  
        if (isMobileDevice) {
            this.scan = true;//document.write("You are using a Mobile Device");
        } else {
            this.scan = false;//document.write("You are using Desktop");
        }
    }
  }
};
</script>
<style>
video{
  width:100%;
}
</style>
