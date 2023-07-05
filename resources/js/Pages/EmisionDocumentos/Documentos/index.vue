<template>
  <documentos-layout :info_validaciones="info_validaciones">
    <div class="card">
      <div class="card-header">
      </div>
    </div>
    <b-card bg-variant="default" header="Observaciones" class="text-center">
    </b-card>
    <div class="card">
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
  </documentos-layout>
</template>

<script>
import DocumentosLayout from "@/Layouts/DocumentosLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.dependencias.show",
  props: ["validacion", "info_validacion","info_validaciones","temp_persona","temp_info_numeros"],
  components: {
    DocumentosLayout,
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
      this.tempObservacion.id=this.info_validacion.id;
      axios.post(route("escalafon.cambiar_observacion"), this.tempObservacion);
      this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 2);
      //this.$inertia.put(route("escalafon.observaciones.cambiar_observacion", [this.info_validacion.id]), this.tempObservacion);
      //this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 2);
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
