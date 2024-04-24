<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.papeletas.index')" v-if="$permissions.can([{ name: 'Listar Papeleta' }])">Lista de papeletas</inertia-link>
          </li>
          <li class="breadcrumb-item active">
            {{ accion }} papeleta
          </li>
        </ol>
      </div>
      <div v-if="spinner" class="overlay">
        <div class="spinner"></div>
      </div>
      <div class="card-body">
        <b-form>
          <b-row>
            <b-col>
              <b-form-group id="input-group-2" label="Tipo de Papeleta:" label-for="input-2">
                <b-form-select 
                  id="input-9" 
                  v-model="form.tipo_papeleta_id"
                  :options="tipos_papeleta"
                  :disabled="accion == 'Mostrar'"
                >
                </b-form-select>
                <div v-if="$page.props.errors.tipo_papeleta_id" class="text-danger">
                  {{ $page.props.errors.tipo_papeleta_id }}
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
                  readonly
                ></b-form-input>
                <div v-if="$page.props.errors.dni" class="text-danger">
                  {{ $page.props.errors.dni }}
                </div>                               
              </b-form-group>
            </b-col>
          </b-row>
          <b-row>
            <b-col>
              <b-form-group id="input-group-2" label="Contrato actual:" label-for="input-2">
                <b-form-select 
                  id="input-9" 
                  v-model="form.rol_informacion_documento_legajo_id"
                  :options="rol_informacion_documento_legajos"
                  :disabled="accion == 'Mostrar'"
                >
                </b-form-select>
                <div v-if="$page.props.errors.rol_informacion_documento_legajo_id" class="text-danger">
                  {{ $page.props.errors.rol_informacion_documento_legajo_id }}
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
                    :disabled="true"
                    placeholder="YYYY-MM-DD"
                    autocomplete="off"
                  ></b-form-input>
                  <b-input-group-append>
                    <b-form-datepicker
                      v-model="form.fecha"
                      button-only
                      right
                      :disabled="true"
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
              <b-form-group id="input-group-1" label="Hora de Salida:" label-for="example-input" label-align="left" style="text-align:left">
                <b-input-group class="mb-3">
                  <b-form-input
                    id="hora_salida-input"
                    v-model="form.hora_salida"
                    type="text"
                    placeholder="HH:mm"
                    :formatter="formatter"
                    :disabled="accion == 'Mostrar'"
                  ></b-form-input>
                  <b-input-group-append>
                  <b-form-timepicker
                    v-model="form.hora_salida"
                    button-only
                    right
                    locale="en"
                    :disabled="accion == 'Mostrar'"
                    aria-controls="hora_salida-input"
                    ></b-form-timepicker>
                  </b-input-group-append>
                </b-input-group>
                <div v-if="$page.props.errors.hora_salida" class="text-danger">
                  {{ $page.props.errors.hora_salida }}
                </div>
              </b-form-group>
            </b-col>
            <b-col>
              <b-form-group id="input-group-1" label="Hora de Retorno Propuesto:" label-for="example-input" label-align="left" style="text-align:left">
                <b-input-group class="mb-3">
                  <b-form-input
                    id="hora_retorno_propuesto-input"
                    v-model="form.hora_retorno_propuesto"
                    type="text"
                    placeholder="HH:mm"
                    :formatter="formatter"
                    :disabled="accion == 'Mostrar'"
                  ></b-form-input>
                  <b-input-group-append>
                  <b-form-timepicker
                    v-model="form.hora_retorno_propuesto"
                    button-only
                    right
                    locale="en"
                    :disabled="accion == 'Mostrar'"
                    aria-controls="hora_retorno_propuesto-input"
                    ></b-form-timepicker>
                  </b-input-group-append>
                </b-input-group>
                <div v-if="$page.props.errors.hora_retorno_propuesto" class="text-danger">
                  {{ $page.props.errors.hora_retorno_propuesto }}
                </div>
              </b-form-group>
            </b-col>
          </b-row>
          <b-row>
           <!--  <b-col>
              <b-form-group id="input-group-2" label="Dependencia Origen:" label-for="input-6">
                <b-form-select 
                  id="input-6"
                  v-model="form.dependencia_origen_id"
                  :options="dependencias"
                  :disabled="accion == 'Mostrar'"
                  required
                >
                </b-form-select>
                <div v-if="$page.props.errors.dependencia_origen_id" class="text-danger">
                  {{ $page.props.errors.dependencia_origen_id }}
                </div>
              </b-form-group>
            </b-col> -->
            <b-col v-if="form.tipo_papeleta_id == 3 ">
              <b-form-group id="input-group-2" label="Lugar de Destino:" label-for="input-2">
                <b-form-input
                  id="input-2"
                  v-model="form.destino"
                  :min="5" :max="64"
                  placeholder="Describa lugar de destino"
                  autocomplete="off"
                  :readonly="accion == 'Mostrar'"
                ></b-form-input>
                <div v-if="$page.props.errors.destino" class="text-danger">
                  {{ $page.props.errors.destino }}
                </div>                               
              </b-form-group>
            </b-col>
            <b-col v-else-if="form.tipo_papeleta_id != 2">
              <b-form-group id="input-group-2" label="Dependencia de Destino:" label-for="input-6">
                <v-select 
                  id="input-6"
                  v-model="form.dependencia_destino_id"
                  :options="dependencias"
                  :disabled="accion == 'Mostrar'"
                  class="style-chooser"
                  :reduce="dependencia => dependencia.value"  
                  :get-option-label= "dependencia => dependencia.text" 
                  placeholder="-- Seleccionar dependencia de destino --"
                  required
                >
                  <template #search="{attributes, events}">
                      <input
                          class="vs__search"
                          :required="!form.dependencia_destino_id"
                          v-bind="attributes"
                          v-on="events"
                      />
                  </template>
                  <template slot="no-options">
                      Opción no encontrada...
                  </template>
                </v-select>
                <div v-if="$page.props.errors.dependencia_destino_id" class="text-danger">
                  {{ $page.props.errors.dependencia_destino_id }}
                </div>
              </b-form-group>
            </b-col>
          </b-row>
          <b-row>
            <b-col>
              <b-form-group id="input-group-2" label="Asunto:" label-for="input-2">
                <b-form-input
                  id="input-2"
                  v-model="form.asunto"
                  :min="8" :max="9"
                  placeholder="Describa el asunto"
                  autocomplete="off"
                  :readonly="accion == 'Mostrar'"
                ></b-form-input>
                <div v-if="$page.props.errors.asunto" class="text-danger">
                  {{ $page.props.errors.asunto }}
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
            v-if="accion == 'Crear' && $permissions.can([{ name: 'Crear Papeleta' }])"
            @click="registrar"
            variant="success"
          >
            Registrar
          </b-button>
          <b-button
            v-else-if="accion == 'Mostrar' && $permissions.can([{ name: 'Editar Papeleta' }])"
            @click="accion = 'Editar'"
            variant="warning"
            :disabled="papeleta.estado == 'Aceptado'"
          >Editar</b-button
        >
          <b-button
            v-else-if="accion == 'Editar' && $permissions.can([{ name: 'Editar Papeleta' }])"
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
  name: "papeletas.mostrar",
  props: ["papeleta", "numero_documento", "rol_info_doc_legajos"],
  components: {
    AdminLayout,
  },
  data() {
    return {
      spinner:false,
      accion: "",
      form: {
        rol_informacion_documento_legajo_id: null,
      },
      dni: null,
      rol_informacion_documento_legajos: [],
      dependencias: [],
      estados:  
        [
          { value: null, text: '-- Seleccione --', disabled: true },
          { value: 'Presente', text: 'Presente' },
          { value: 'Ausente', text: 'Ausente' },
        ],
        tipos_papeleta:  
        [],
      scan: false,
    };
  },
  created() {
    this.getTiposPapeleta();
    this.getNumeroDocumento();
    this.getDependencias();
    if (!this.papeleta || !this.papeleta.id) {
      var date = new Date().toLocaleString("en-US", {timeZone: "America/Lima"});
      this.form.fecha = moment(date).format("YYYY-MM-DD");
      //this.form.hora_salida = this.form.hora_salida.substring(1, 5);
      //this.form.hora_retorno_propuesto = this.form.hora_retorno_propuesto.substring(1, 5);
      this.accion = "Crear";
    } else {
      this.dni = this.numero_documento;
      this.rol_informacion_documento_legajos = this.rol_info_doc_legajos;
      this.form = {
        id: this.papeleta.id,
        tipo_papeleta_id: this.papeleta.tipo_papeleta_id,
        rol_informacion_documento_legajo_id: this.papeleta.rol_informacion_documento_legajo_id,
        fecha: this.papeleta.fecha,
        hora_salida: this.papeleta.hora_salida,
        hora_retorno_propuesto: this.papeleta.hora_retorno_propuesto,
        //dependencia_origen_id: this.papeleta.dependencia_origen_id,
        dependencia_destino_id: this.papeleta.dependencia_destino_id,
        destino: this.papeleta.destino,
        asunto: this.papeleta.asunto,
        observaciones: this.papeleta.observaciones
      };
      this.accion = "Mostrar";
    }
  },
  watch: {
    dni: function(value) {
      if(value.toString().length > 7){
        axios.get(`/control/rol_informacion_documento_legajos/${this.dni}`)
          .then((response) => {
            if(response.data !=''){
              this.rol_informacion_documento_legajos = response.data;
            }
            if(response.data.length == 1) {
              this.form.rol_informacion_documento_legajo_id = response.data[0].value;
            }
        });
      }
    },
  },
  methods: {
    registrar() {
      this.spinner = true;
      this.$inertia.post(route("control.papeletas.store"), this.form)
      .then(() => {
        this.spinner = false;
      // Ocultar el spinner cuando la solicitud se complete con éxito
      })
      .catch(error => {
        // Manejar errores si la solicitud falla
        this.spinner = false;
        console.error('Error al registrar:', error);
      });
    },
    actualizar() {
      this.$inertia.put(route("control.papeletas.update", [this.papeleta.id]), this.form);
    },
    onContext(ctx) {
      // The date formatted in the locale, or the `label-no-date-selected` string
      this.formatted = ctx.selectedFormatted
      // The following will be an empty string until a valid date is entered
      this.selected = ctx.selectedYMD
    },
    getTiposPapeleta(){
      axios.get(`/control/get_tipos_papeleta`)
        .then((response) => {
          if(response.data !=''){
            this.tipos_papeleta = response.data;
          }
        });
    },
    getDependencias(){
      axios.get(`/control/get_dependencias`)
        .then((response) => {
          if(response.data !=''){
            this.dependencias = response.data;
          }
          /* if(this.rol_informacion_documento_legajos.length == 1) {
            this.form.rol_informacion_documento_legajo_id = response.data[0].value;
          } */
        });
    },
    getNumeroDocumento(){
      axios.get(`/control/get_numero_documento`)
        .then((response) => {
          if(response.data !=''){
            this.dni = response.data;
          }
          /* if(this.rol_informacion_documento_legajos.length == 1) {
            this.form.rol_informacion_documento_legajo_id = response.data[0].value;
          } */
        });
    },
    formatter(value) {
      return value.substring(0, 5);
    }
  }
};
</script>
<style>
video{
  width:100%;
}
.overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(68, 66, 66, 0.5); /* Fondo semitransparente */
  z-index: 9999; /* Z-index alto para que esté sobre todos los demás elementos */
  display: flex;
  justify-content: center;
  align-items: center;
}

.spinner {
  border: 6px solid rgba(0, 0, 0, 0.3); /* Color del borde del spinner */
  border-top: 6px solid #333; /* Color del borde superior del spinner */
  border-radius: 50%;
  width: 50px;
  height: 50px;
  animation: spin 1s linear infinite; /* Animación de rotación */
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

</style>
