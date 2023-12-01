<template>
  <validacion-layout :info_validaciones="info_validaciones">
    <b-card
      style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
      border-variant="dark"
      header-border-variant="dark"
      header= "Datos Personales del Trabajador"
      header-text-variant="white"
      header-tag="header"
      header-bg-variant="darkred"
      body-bg-variant="white"
      body-border-variant="dark"
      footer=" "
      footer-tag="footer"
      footer-bg-variant="darkred"
      footer-border-variant="dark"
      align="center"
    >
      <b-card-text>
        <!-- Header and footers variants. -->
        <b-row>
          <b-col class="text-right">
            <b-badge variant="darkred" align="right">Nombres:</b-badge>
          </b-col>
          <b-col class="text-left">
            <span>
              <b> {{this.persona.nombres}} </b>
            </span>
          </b-col>
        </b-row>
        <b-row>
          <b-col class="text-right">
            <b-badge variant="darkred" align="right">Apellido Paterno:</b-badge>
          </b-col>
          <b-col class="text-left">
            <span>
              <b> {{this.persona.apellido_paterno}} </b>
            </span>
          </b-col>
        </b-row>
        <b-row>
          <b-col class="text-right">
            <b-badge variant="darkred" align="right">Apellido Materno:</b-badge>
          </b-col>
          <b-col class="text-left">
            <span>
              <b> {{this.persona.apellido_materno}} </b>
            </span>
          </b-col>
        </b-row>
      </b-card-text>
    </b-card>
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
            <b-modal id="modal-observacion" size="xl" centered title="Observaciones" @ok="cambiar_observacion">
              <p class="my-4">
                <b-form-textarea id="textarea" v-model="tempObservacion.observacion" placeholder="Descripcion de la Obsernacion..." rows="3" max-rows="6">
                </b-form-textarea>
              </p>
            </b-modal>
          </b-col>
          <b-col cols="auto" class="p-3">
            <inertia-link :href="route('escalafon.validaciones.specific',1)">
              <b-button variant="success">Salir</b-button>
            </inertia-link>
          </b-col>
        </b-row>
      </div>
    </div>
    <b-card bg-variant="default" header="Observaciones" class="text-center">
      <b-card-text>{{tempObservacion.observacion}}</b-card-text>
    </b-card>
    <div class="card">
      <b-row>
        <b-col>
          <b-row class="text-center">
            <b-col>
              <span class="p-2 text-white d-block bg-primary">Datos Personales del Trabajador</span>
            </b-col>
          </b-row>
          <div class="card-header">
            <b-row>
              <b-col>
                <b-form-group id="input-group-1" label="Nombres:" label-for="input-2">
                  <b-form-input id="input-1" v-model="tempPersonaForm.nombres" placeholder="Descripcion"
                    autocomplete="off" :readonly="accionTempPersona == 'Mostrar'">
                  </b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-1" label="Apellido Paterno:" label-for="input-2">
                  <b-form-input id="input-1" v-model="tempPersonaForm.apellido_paterno" placeholder="Descripcion"
                    autocomplete="off" :readonly="accionTempPersona == 'Mostrar'">
                  </b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-1" label="Apellido Materno:" label-for="input-2">
                  <b-form-input id="input-1" v-model="tempPersonaForm.apellido_materno" placeholder="Descripcion"
                    autocomplete="off" :readonly="accionTempPersona == 'Mostrar'">
                  </b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-1" label="Nacionalidad:" label-for="input-2">
                  <b-form-input id="input-1" v-model="tempPersonaForm.nacionalidad" placeholder="Descripcion"
                    autocomplete="off" :readonly="accionTempPersona == 'Mostrar'">
                  </b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <div>
                  <b-form-group label="Sexo:">
                    <b-form-select v-model.trim="tempPersonaForm.sexo" class="mt-0 input"
                      :disabled="accionTempPersona == 'Mostrar'" :options="optionSexo" trim>
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione estado del número</option>
                      </template>
                    </b-form-select>
                  </b-form-group>
                </div>
              </b-col>
              <b-col>
                <b-form-group id="input-group-1" label="Fecha nacimiento:" label-for="input-2">
                  <b-form-input id="input-1" type="date" v-model="tempPersonaForm.fecha_nacimiento" placeholder="Descripcion"
                    autocomplete="off" :readonly="accionTempPersona == 'Mostrar'">
                  </b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-1" label="Estado Civil:" label-for="input-2">

                  <b-form-select v-model.trim="tempPersonaForm.estado_civil" class="mt-0 input"
                    :disabled="accionTempPersona == 'Mostrar'" :options="optionEstadoCivil" trim>
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione estado del número</option>
                    </template>
                  </b-form-select>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-1" label="Grupo Sanguineo:" label-for="input-2">
                  <b-form-select v-model.trim="tempPersonaForm.grupo_sanguineo" class="mt-0 input"
                    :disabled="accionTempPersona == 'Mostrar'" :options="optionGrupoSanguineo" trim>
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione estado del número</option>
                    </template>
                  </b-form-select>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-1" label="Correo Institucional:" label-for="input-2">
                  <b-form-input id="input-1" v-model="tempPersonaForm.correo_institucional" placeholder="Descripcion"
                    autocomplete="off" :readonly="accionTempPersona == 'Mostrar'">
                  </b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-1" label="Correo Personal:" label-for="input-2">
                  <b-form-input id="input-1" v-model="tempPersonaForm.correo_principal" placeholder="Descripcion"
                    autocomplete="off" :readonly="accionTempPersona == 'Mostrar'">
                  </b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row class="justify-content-center">
              <b-button v-if="accionTempPersona == 'Editar'" @click="actualizarTempPersona" variant="success">
                Actualizar
              </b-button>
              <b-button v-else-if="accionTempPersona == 'Mostrar'" @click="accionTempPersona = 'Editar'" variant="warning">
                Editar Datos
              </b-button>
            </b-row>
          </div>

          <b-row class="text-center">
            <b-col>
              <span class="p-2 text-white d-block bg-primary">Numeros de Telefono</span>
            </b-col>
          </b-row>

          <div v-for="(input, index) in tempInfoNumeros" ref="temp_InfoNumeros" :key="index" class="p-4">
            <hr>
            <b-row>
              <b-col class="text-left">
                <label for="duration"
                  style="font-size: 13px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
                  variant="secondary"><b>Número de celular y/o teléfono de contacto #{{index+1}}</b></label>
              </b-col>
              <b-col class="text-right" v-if="temp_info_numeros != undefined">
                <b-button v-if="index >= temp_info_numeros.length" style="background-color:white; border-color:white"
                  @click="remove(index)" size="sm">
                  <b-icon icon="x-circle" size="lg" variant="danger"></b-icon>
                </b-button>
              </b-col>
            </b-row>
            <b-row>
              <b-col cols="3">
                <b-form-group label="Número:" class="label"
                  invalid-feedback="Debe ingresar un número de teléfono válido">
                  <b-form-input v-model="input.numero" class="input" placeholder="Ingrese numero teléfono y/o celular"
                    :readonly="accionTempPersona['index'] == 'Mostrar'" :formatter="formatterNumber" type="text" required
                    trim></b-form-input>
                </b-form-group>
              </b-col>
              <b-col cols="6">
                <b-form-group label="Descripción:" class="label"
                  invalid-feedback="Debe ingresar descripcion del telefono">
                  <b-form-input v-model="input.descripcion" :formatter="formatter"
                    :readonly="accionTempPersona['index'] == 'Mostrar'" class="input"
                    placeholder="Ingrese descripción del telefóno y/o celular" autocomplete="off" trim>
                  </b-form-input>
                </b-form-group>
              </b-col>
              <b-col cols="3">
                <b-form-group label="Estado:" class="label" invalid-feedback="Debe seleccionar un estado">
                  <b-form-select v-model.trim="input.estado_numero" class="mt-0 input"
                    :disabled="accionTempPersona['index'] == 'Mostrar'" :options="optionEstadoTelefono" trim>
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione estado del número</option>
                    </template>
                  </b-form-select>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row class="justify-content-center">
              <b-button v-if="accionTempNumeros[index]=='Mostrar'" v-on:click="cambiarEstado(index,'Editar')"
                variant="warning">
                Editar Numeros
              </b-button>
              <b-button v-if="accionTempNumeros[index]=='Editar'" variant="success" @click="actualizarTempNumero(index)">
                Actualizar
              </b-button>
            </b-row>
          </div>

        </b-col>
        <b-col>
          <b-row class="text-center">
            <b-col>
              <span class="p-2 text-white d-block bg-primary">Visor de Informacion</span>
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
          </div>
        </b-col>
      </b-row>

      <div class="card">
        <b-row>
          <b-col>
            <div class="card-header">
              <b-row class="text-center">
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
  props: ["validacion", "info_validacion","info_validaciones","temp_persona","temp_info_numeros", "persona"],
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
        observacion: "",
        id:"",
      },
      tempPersonaForm: {
      },
      tempInfoNumeros: [],
      // ejemplo para los selects
      selected: null,
      optionSexo: [
          { value: 'Masculino', text: 'Masculino' },
          { value: 'Femenino', text: 'Femenino' },
      ],
      optionGrupoSanguineo: [
          { value: 'O+', text: 'O+' },
          { value: 'O-', text: 'O-' },
          { value: 'A+', text: 'A+' },
          { value: 'A-', text: 'A-' },
          { value: 'B+', text: 'B+' },
          { value: 'B-', text: 'B-' },
          { value: 'AB+', text: 'AB+' },
          { value: 'AB-', text: 'AB-' },
          { value: 'ND', text: 'ND' },
      ],
      optionEstadoCivil: [
          { value: 'Soltero', text: 'Soltero' },
          { value: 'Casado', text: 'Casado' },
          { value: 'Divorciado', text: 'Divorciado' },
          { value: 'Conviviente', text: 'Conviviente' },
          { value: 'Viudo', text: 'Viudo' },
      ],
      optionEstadoTelefono: [
          { value: null, text: 'Seleccione el Estado del Numero' },
          { value: true, text: 'Activo' },
          { value: false, text: 'Inactivo' },
      ],
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ],
      accionTempPersona: '',
      accionTempNumeros: [],
      // datapicker'
    };
  },
  created() {
    console.log("info validaciones", this.info_validaciones);
    console.log("persona", this.temp_persona);
    console.log("numeros", this.temp_info_numeros);
    console.log("temp numeros", this.accionTempNumeros);
    this.tempObservacion.observacion = this.info_validacion.observacion;
    if (!this.temp_persona || !this.temp_persona.id) {
      this.accion = "Crear";
    } else {
      this.tempPersonaForm = this.temp_persona;
      this.tempObservacion.observacion = this.info_validacion.observacion;
      this.tempInfoNumeros = this.temp_info_numeros;
      console.log("personas", this.tempPersonaForm);
      this.accionTempPersona = "Mostrar";
      this.temp_info_numeros.map(()=>{
        this.accionTempNumeros.push("Mostrar");
      });
    }
    console.log("temp info numeors", this.accionTempNumeros);
  },
  computed: {

    TempAccionNumeros (){
      let numeros = [];
      this.temp_info_numeros.map(()=>{
        numeros.push("");
      });
    },
    AccionNumeros: {
      get(){
        return this.accionTempNumeros;
      },
      set(value){
        this.accionTempNumeros = value;
      }
    },
    getAccionTempNumero(){
      return (index, value) => {
        try{
          this.accionTempNumeros[index] = value;
          console.log(this.accionTempNumeros);
          this.AccionNumeros = this.accionTempNumeros;
        }
        catch(e){
          console.log("error",e);
        }
      }
      //this.$refs.temp_info_numeros[index].querySelector('input').focus()
    },
  },
  methods: {
    refreshTable() {
      this.$refs.temp_InfoNumeros.refresh();
    },
    getAccionTempNumeroBoolean(index, value){
      return this.AccionNumeros[index] === value;
    },
    formatterNumber (value) {
      if(!parseInt(value)){
        return "";
      }
      return value.substring(0,15);
    },
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    cambiarEstado(index,value){
      // debugger;
      this.accionTempNumeros[index] = value;
      this.tempInfoNumeros = this.temp_info_numeros;
      this.$forceUpdate();
      // this.refreshTable();
    },
    registrar() {
      this.$inertia.post(route("escalafon.dependencias.store"), this.tempPersonaForm);
    },
    actualizarTempPersona() {
      //debugger;
      this.$inertia.put(route("escalafon.temp_personas.update", [this.temp_persona.id]), this.tempPersonaForm);
      this.accionTempPersona = 'Mostrar';
      //this.$inertia.put(route("escalafon.tab_datos_personales.update", [this.info_validacion.id]), this.tempPersonaForm);
    },
    actualizarTempNumero(index) {
      //debugger;
      console.log("this.legajoForm:", this.tempPersonaForm);
      this.$inertia.put(route("escalafon.temp_info_numeros.update", [this.temp_info_numeros[index].id]), this.tempInfoNumeros[index]);
      this.accionTempNumeros[index] = 'Mostrar';
      //this.$inertia.put(route("escalafon.tab_datos_personales.update", [this.info_validacion.id]), this.tempPersonaForm);
    },
    cambiar_observacion() {
      console.log("observacionessss");
      //this.$inertia.post(route("escalafon.cambiar_observacion", {info_validacion: this.info_validacion.id}), this.tempObservacion);
      this.tempObservacion.id=this.info_validacion.id;

      axios.post(route("escalafon.cambiar_observacion"), this.tempObservacion);
      this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 2);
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
