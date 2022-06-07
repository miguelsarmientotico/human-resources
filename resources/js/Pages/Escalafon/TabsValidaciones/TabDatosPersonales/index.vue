<template>
  <validacion-layout :info_validaciones="info_validaciones">
    <div class="card">
      <div class="card-header">
        <b-row>
          <b-col>
            <ol class="breadcrumb">
              <li class="breadcrumb-item active">{{ accion }} Datos Personales</li>
            </ol>
          </b-col>
        </b-row>
        <b-row>
          <b-col cols="auto" class="p-3 mr-auto">
            <b-button variant="warning" v-b-modal.modal-observacion>
              Observacion <b-icon icon="plus-circle"></b-icon>
              </b-button>
              <b-modal 
                id="modal-observacion" 
                size="xl" 
                centered 
                title="Observaciones"
                @ok="cambiar_observacion"
              >
              <p class="my-4">
                <b-form-textarea
                  id="textarea"
                  v-model="tempObservacion.observacion"
                  placeholder="Descripcion de la Obsernacion..."
                  rows="3"
                  max-rows="6"
                ></b-form-textarea>
              </p>
            </b-modal>
          </b-col>
          <b-col cols="auto" class="p-3">

            <inertia-link :href="route('escalafon.validaciones.index')">
              <b-button variant="success">Salir</b-button>
            </inertia-link>
          </b-col>
        </b-row>
      </div>    
    </div>
    <div class="card">    
        <b-row>
          <b-col>
            <b-row class="text-center">
              <b-col>
                <span class="p-2 text-white d-block bg-dark">Datos Personales del Trabajador</span>
              </b-col>
            </b-row>
            <div class="card-header">
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Nombres:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    v-model="tempPersonaForm.nombres"
                    placeholder="Descripcion"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    >
                    </b-form-input>
                  </b-form-group>                 
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Apellido Paterno:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    v-model="tempPersonaForm.apellido_paterno"
                    placeholder="Descripcion"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                             
              </b-row>
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Apellido Materno:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    v-model="tempPersonaForm.apellido_materno"
                    placeholder="Descripcion"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Nacionalidad:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    v-model="tempPersonaForm.nacionalidad"
                    placeholder="Descripcion"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                             
              </b-row>
              <b-row>
                <b-col>
                  <div>
                    <b-form-group label="Sexo:">
                      <b-form-radio name="some-radios" value="M">Masculino</b-form-radio>
                      <b-form-radio name="some-radios" value="F">Femenino</b-form-radio>
                    </b-form-group>
                  </div>
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Fecha nacimiento:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    v-model="tempPersonaForm.fecha_nacimiento"
                    placeholder="Descripcion"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                             
              </b-row>
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Estado Civil:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    v-model="tempPersonaForm.estado_civil"
                    placeholder="Descripcion"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Grupo Sanguineo:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    v-model="tempPersonaForm.grupo_sanguineo"
                    placeholder="Descripcion"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                             
              </b-row>
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Correo Institucional:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    v-model="tempPersonaForm.correo_institucional"
                    placeholder="Descripcion"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Correo Personal:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    v-model="tempPersonaForm.correo_principal"
                    placeholder="Descripcion"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                             
              </b-row>
            </div>
            <div v-for="(input, i) in tempInfoNumeros" :key="i">
              <hr>
              <b-row>
                  <b-col class="text-left">
                    <label for="duration" style="font-size: 13px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
                    variant="secondary"><b>Número de celular y/o teléfono de contacto #{{i+1}}</b></label>
                  </b-col>
                  <b-col class="text-right" v-if="temp_info_numeros != undefined">
                    <b-button v-if="i >= temp_info_numeros.length" style="background-color:white; border-color:white" @click="remove(i)" size="sm">
                      <b-icon icon="x-circle" size="lg" variant="danger"></b-icon>
                    </b-button>
                </b-col>
              </b-row>
              <b-row>
                <b-col cols="3">
                  <b-form-group label="Número:"
                  class="label"
                  invalid-feedback="Debe ingresar un número de teléfono válido"
                  >
                      <b-form-input
                      v-model="input.numero"
                      class="input"
                      placeholder="Ingrese numero teléfono y/o celular"
                      :readonly="accion == 'Mostrar'"
                      :formatter="formatter"
                      type="text"
                      required
                      trim
                      ></b-form-input>
                  </b-form-group>
                </b-col>
                <b-col cols="6">
                  <b-form-group label="Descripción:" 
                  class="label"
                  invalid-feedback="Debe ingresar descripcion del telefono"
                  >
                    <b-form-input
                    v-model="input.descripcion"
                    :formatter="formatter"
                    :readonly="accion == 'Mostrar'"
                    class="input"
                    placeholder="Ingrese descripción del telefóno y/o celular"
                    autocomplete="off"
                    trim
                    ></b-form-input>
                  </b-form-group>
                </b-col>
                <b-col cols="3">
                    <b-form-group label="Estado:" class="label"
                    invalid-feedback="Debe seleccionar un estado"
                    >
                      <b-form-select
                      v-model.trim="input.estado"
                      class="mt-0 input"
                      :disabled="accion == 'Mostrar'"
                      :options="optionEstadoTelefono"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione estado del número</option>
                      </template>
                      </b-form-select>
                    </b-form-group>
                </b-col>
              </b-row>
            </div> 

          </b-col>
          <b-col>
            <b-row class="text-center">
              <b-col>
                <span class="p-2 text-white d-block bg-dark">Visor de Informacion</span>
              </b-col>
            </b-row>
            <div class="card-header" role="tablist">
             <b-card no-body class="mb-1">
               <b-card-header header-tag="header" class="p-1" role="tab">
                 <b-button block v-b-toggle.accordion-1 variant="info">Informacion Almacenada del Trabajador</b-button>
               </b-card-header>
              <b-collapse id="accordion-1" visible accordion="my-accordion" role="tabpanel">
                <b-card-body>
                  <b-card-text>
                    Nombres:
                    &emsp;
                    {{validacion.persona.nombres}}
                    <br>
                    Apellido Paterno:
                    &emsp;
                    {{validacion.persona.apellido_paterno}}
                    <br>
                    Apellido Materno:
                    &emsp;
                    {{validacion.persona.apellido_materno}}
                    <br>
                    Nacionalidad:
                    &emsp;
                    {{validacion.persona.nacionalidad}}
                    <br>
                    Sexo:
                    &emsp;
                    {{validacion.persona.sexo}}
                    <br>
                    Fecha de Nacimiento:
                    &emsp;
                    {{validacion.persona.fecha_nacimiento}}
                    <br>
                    Correo Institucional:
                    &emsp;
                    {{validacion.persona.correo_institucional}}
                    <br>
                    Correo Principal:
                    &emsp;
                    {{validacion.persona.correo_principal}}
                    <br>
                    Estado Civil:
                    &emsp;
                    {{validacion.persona.estado_civil}}
                    <br>
                    Grupo Sanguineo:
                    &emsp;
                    {{validacion.persona.grupo_sanguineo}}
                    <br>
                  </b-card-text>
                </b-card-body>
              </b-collapse>
             </b-card>

             <b-card no-body class="mb-1">
               <b-card-header header-tag="header" class="p-1" role="tab">
                 <b-button block v-b-toggle.accordion-2 variant="info">Documento 1</b-button>
               </b-card-header>
              <b-collapse id="accordion-2" visible accordion="my-accordion" role="tabpanel">
                <b-card-body>
                  <b-card-text>Informacion de PDF</b-card-text>
                </b-card-body>
              </b-collapse>
             </b-card>
            </div>
          </b-col>
        </b-row>                    

    <div class="card">
      <b-row>
        <b-col>
          <div class="card-header">
            <b-row class="text-center">

              <b-button v-if="accion == 'Crear'" @click="registrar" variant="success">
                Registrar
              </b-button>
              <b-button
                v-else-if="accion == 'Mostrar'"
                @click="accion = 'Editar'"
                variant="warning"
              >Editar Datos</b-button
            >
              <b-button v-else-if="accion == 'Editar'" @click="actualizar" variant="success">
                Actualizar
              </b-button>
              <b-col>
                <b-button variant="success" @click="completo">Completo</b-button>
              </b-col>
              <b-col>
                <b-button variant="danger" @click="incompleto">Incompleto</b-button>
              </b-col>
            </b-row>
          </div>
        </b-col>
        <b-col>       
        </b-col>
      </b-row>
    </div>
    </div>
  </validacion-layout>
</template>

<script>
import ValidacionLayout from "@/Layouts/ValidacionLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.dependencias.show",
  props: ["validacion", "info_validacion","info_validaciones","temp_persona","temp_info_numeros"],
  components: {
    ValidacionLayout,
    TableCargoLaboral,
    FormCargoLaboral,
  },
  data() {
    //const responseTipoInstituciones = await axios.get(`escalafon/tipo_instituciones`);
    //const responseUbigeos = await axios.get(`escalafon/ubigeos`);
    //console.log(responseTipoInstituciones);
    //console.log(responseUbigeos);
    return {
      accion: "",
      tempObservacion: {
        observacion: ""
      },
      tempPersonaForm: {
      },
      tempInfoNumeros: [],
      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ]
      // datapicker'
    };
  },
  created() {
    console.log("info validaciones", this.info_validaciones);
    console.log("persona", this.temp_persona);
    console.log("numeros", this.temp_info_numeros);
    if (!this.temp_persona || !this.temp_persona.id) {
      this.accion = "Crear";
    } else {
      this.tempPersonaForm = {
        info_validacion_id: this.temp_persona.info_validacion_id,
        nombres: this.temp_persona.nombres,
        apellido_paterno: this.temp_persona.apellido_paterno,
        apellido_materno: this.temp_persona.apellido_materno,
        nacionalidad: this.temp_persona.nacionalidad,
        fecha_nacimiento: this.temp_persona.fecha_nacimiento,
        correo_institucional: this.temp_persona.correo_institucional,
        correo_principal: this.temp_persona.correo_principal,
        grupo_sanguineo: this.temp_persona.grupo_sanguineo,
        path: this.temp_persona.path,
        sexo: this.temp_persona.sexo,
        estado_civil: this.temp_persona.estado_civil
      };
      this.tempObservacion.observacion = this.info_validacion.observacion;
      this.tempInfoNumeros = this.temp_info_numeros;
      console.log("personas", this.tempPersonaForm);
      this.accion = "Mostrar";
    }
  },
  methods: {
    formatter (value) {f
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    registrar() {
      this.$inertia.post(route("escalafon.dependencias.store"), this.tempPersonaForm);
    },
    actualizar() {
      // debugger;
      console.log("this.legajoForm:", this.tempPersonaForm);
      this.$inertia.put(route("escalafon.tab_datos_personales.update", [this.info_validacion.id]), this.tempPersonaForm);
      this.accion = 'Mostrar';
      //this.$inertia.put(route("escalafon.tab_datos_personales.update", [this.info_validacion.id]), this.tempPersonaForm);
    },
    cambiar_observacion() {
      console.log("observacionessss");
      this.$inertia.put(route("escalafon.observaciones.cambiar_observacion", [this.info_validacion.id]), this.tempObservacion);
    },
    completo() {
      this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 1);
    },
    incompleto() {
      this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 2);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.dependencias.index"));
    },   
  },
};
</script>
<style scoped>

  ::v-deep .nav-pills .mytab .nav-link:not(.active) {
    background-color: #F6F6F6 !important;
  }

  ::v-deep .nav-pills .mytab .nav-link {
    background-color: #64001D !important;
  }

  .tab-content > .tab-pane {
    border: 1px solid;
    border-left: 0px none;
    border-color: #F6F6F6;
  }
</style>
