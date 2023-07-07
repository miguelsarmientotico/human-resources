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
    <template v-if="temp_info_cvs">
      <div class="card">
        <b-card no-body>
          <b-tabs pills card vertical>
            <b-tab title="Experiencia Docencia" active>
              <b-card>
                <template v-for="exp_docencia in temp_info_cvs.temp_cv_exp_docencias">
                  {{exp_docencia}}
                </template>
              </b-card>
            </b-tab>
            <b-tab title="Experiencia Cargos">
              <b-card>
                <template v-for="exp_cargo in temp_info_cvs.temp_cv_exp_cargos">
                  {{exp_cargo}}
                </template>
              </b-card>
            </b-tab>
            <b-tab title="Experiencia Externa">
              <b-card>
                <template v-for="exp_externa in temp_info_cvs.temp_cv_exp_externas">
                  {{exp_externa}}
                </template>
              </b-card>
            </b-tab>
            <b-tab title="Experiencia Reconocimientos">
              <b-card>
                <template v-for="exp_reconocimiento in temp_info_cvs.temp_cv_exp_reconocimientos">
                  {{exp_reconocimiento}}
                </template>
              </b-card>
            </b-tab>
            <b-tab title="Experiencia Publicaciones">
              <b-card>
                <template v-for="exp_publicacion in temp_info_cvs.temp_cv_exp_publicaciones">
                  {{exp_publicacion}}
                </template>
              </b-card>
            </b-tab>
            <b-tab title="Experiencia Eventos Profesionales">
              <b-card>
                <template v-for="exp_evento_profesional in temp_info_cvs.temp_cv_exp_evento_profesionales">
                  {{exp_evento_profesional}}
                </template>
              </b-card>
            </b-tab>
            <b-tab title="Experiencia Eventos Sociales">
              <b-card>
                <template v-for="exp_evento_social in temp_info_cvs.temp_cv_exp_evento_sociales">
                  {{exp_evento_social}}
                </template>
              </b-card>
            </b-tab>
            <b-tab title="Experiencia Actividad Servicios">
              <b-card>
                <template v-for="exp_actividad_servicio in temp_info_cvs.temp_cv_exp_actividad_servicios">
                  {{exp_actividad_servicio}}
                </template>
              </b-card>
            </b-tab>
            <b-tab title="Experiencia Reg Profesionales">
              <b-card>
                <template v-for="exp_reg_profesional in temp_info_cvs.temp_cv_exp_reg_profesionales">
                  {{exp_reg_profesional}}
                </template>
              </b-card>
            </b-tab>
            <b-tab title="Experiencia Membresias">
              <b-card>
                <template v-for="exp_membresia in temp_info_cvs.temp_cv_exp_membresias">
                  {{exp_membresia}}
                </template>
              </b-card>
            </b-tab>
          </b-tabs>
        </b-card>
        <b-row>
          <b-col>
            <b-row class="text-center">
              <b-col>
                <span class="p-2 text-white d-block bg-primary">Datos Personales del Trabajador</span>
              </b-col>
            </b-row>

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
    </template>
    <template v-else>
      No existe ningun dato
    </template>
  </validacion-layout>
</template>

<script>
import ValidacionLayout from "@/Layouts/ValidacionLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.dependencias.show",
  props: ["validacion", "info_validacion","info_validaciones", "temp_info_cvs", "temp_persona","temp_info_numeros"],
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
    console.log("info cvs", this.temp_info_cvs);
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
