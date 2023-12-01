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
              <li class="breadcrumb-item active">{{ accion }} Estudios Realizados</li>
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
      <b-col>
        <div class="card-header" role="tablist">
          <b-card no-body class="mb-1" v-for="(temp_estudio, index) in tempInfoEstudios" :key="index">
            <b-card-header header-tag="header" class="p-1" role="tab">
              <b-button block v-b-toggle="'accordion-' + index" variant="info">{{temp_estudio.grado.descripcion}}
              </b-button>
            </b-card-header>
            <b-collapse :id="'accordion-' + index" visible accordion="my-accordion" role="tabpanel">
              <b-card-body>
                <b-row>
                  <b-col>
                    <div class="card-header">
                      <b-row>
                        <h3 class="mx-auto mt-4">Informacion Anterior</h3>
                      </b-row>
                      <div v-if="estudios.find((element)=>element.grado_id===temp_estudio.grado_id)">
                        <b-row>
                          <b-form-group id="input-group-1" label="Grado Academico:" label-for="input-2">
                            {{estudios.find((element)=>element.grado_id===temp_estudio.grado_id).escuela_grado}}
                          </b-form-group>
                        </b-row>
                        <b-row>
                          <b-form-group id="input-group-1" label="Descripcion Grado:" label-for="input-2">
                            {{estudios.find((element)=>element.grado_id===temp_estudio.grado_id).grado.descripcion}}
                          </b-form-group>
                        </b-row>
                        <b-row>
                          <b-form-group id="input-group-1" label="Fecha de Obtencion:" label-for="input-2">
                            {{estudios.find((element)=>element.grado_id===temp_estudio.grado_id).fecha_obtencion}}
                          </b-form-group>
                        </b-row>
                        <b-row>
                          <b-form-group id="input-group-1" label="Institucion:" label-for="input-2">
                            {{estudios.find((element)=>element.grado_id===temp_estudio.grado_id).institucion.descripcion}}
                          </b-form-group>
                        </b-row>
                        <b-row>
                          <b-form-group label="Validado por Sunedu" v-slot="{ ariaDescribedby }">
                            <b-form-radio :v-model="estudio.validado_sunedu" :aria-describedby="ariaDescribedby"
                              name="some-radios" value=true>Si</b-form-radio>
                            <b-form-radio :v-model="estudio.validado_sunedu" :aria-describedby="ariaDescribedby"
                              name="some-radios" value=false>No</b-form-radio>
                          </b-form-group>
                        </b-row>
                      </div>
                      <b-row class="border-top border-dark">
                        <h3 class="mx-auto mt-4">Informacion Nueva</h3>
                      </b-row>
                      <b-row>
                        <b-form-group id="input-group-1" label="Grado Academico:" label-for="input-2">
                          <b-form-input id="input-1" type="Grado Academico" placeholder="Grado Academico"
                            :value="temp_estudio.escuela_grado" required
                            :readonly="accionTempEstudios[index]=='Mostrar'">
                          </b-form-input>
                        </b-form-group>
                      </b-row>
                      <b-row>
                        <b-form-group id="input-group-1" label="Descripcion Grado:" label-for="input-2">
                          <b-form-select v-model="temp_estudio.grado_id"
                            :disabled="accionTempEstudios[index]=='Mostrar'" class="mt-0 input" trim>
                            <option v-for="grado in grados" :key="grado.id" :value="grado.id">
                              {{ grado.descripcion }}
                            </option>
                          </b-form-select>
                        </b-form-group>
                      </b-row>
                      <b-row>
                        <b-form-group id="input-group-1" label="Fecha de Obtencion:" label-for="input-2">
                          <b-form-input id="input-1" type="date" placeholder="Fecha de Obtencion"
                            :value="temp_estudio.fecha_obtencion" required
                            :readonly="accionTempEstudios[index]=='Mostrar'">
                          </b-form-input>
                        </b-form-group>
                      </b-row>
                      <b-row>
                        <b-form-group id="input-group-1" label="Institucion:" label-for="input-2">
                          <b-form-select v-model="temp_estudio.institucion_id"
                            :disabled="accionTempEstudios[index]=='Mostrar'" class="mt-0 input" trim>
                            <option v-for="institucion in instituciones" :key="institucion.id" :value="institucion.id">
                              {{ institucion.descripcion }}
                            </option>
                          </b-form-select>
                        </b-form-group>
                      </b-row>
                      <b-row>
                        <b-form-group label="Validado por Sunedu" v-slot="{ ariaDescribedby }">
                          <b-form-radio :v-model="estudio.validado_sunedu" :aria-describedby="ariaDescribedby"
                            name="some-radios" value=true>Si</b-form-radio>
                          <b-form-radio :v-model="estudio.validado_sunedu" :aria-describedby="ariaDescribedby"
                            name="some-radios" value=false>No</b-form-radio>
                        </b-form-group>
                      </b-row>
                      <b-row class="justify-content-center">
                        <b-button v-if="accionTempEstudios[index]=='Mostrar'" v-on:click="cambiarEstado(index,'Editar')"
                          variant="warning">
                          Editar
                        </b-button>
                        <b-button v-if="accionTempEstudios[index]=='Editar'" variant="success"
                          @click="actualizarDatosEstudios(index)">
                          Actualizar
                        </b-button>
                      </b-row>
                    </div>
                  </b-col>
                  <b-col>

                    <b-card-text>

                      <iframe v-bind:src="showDocumentEspecific(temp_estudio.documento_legajo)" width="100%"
                        height="800px" title="website" style="border: 10px solid black;">
                      </iframe>
                      <!-- <b-row class="text-center"> <b-col>
                            <span class="p-2 text-white d-block bg-dark">Datos del Documento de Identidad</span>
                          </b-col>
                        </b-row> -->

                    </b-card-text>
                  </b-col>
                </b-row>
              </b-card-body>
            </b-collapse>
          </b-card>
        </div>
      </b-col>
      <b-col>
      </b-col>
    </div>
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
      </b-row>
    </div>
  </validacion-layout>
</template>

<script>
import ValidacionLayout from "@/Layouts/ValidacionLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.dependencias.show",
  props: ["validacion","info_validaciones","info_validacion","temp_estudios", "grados", "instituciones", "estudios", "persona"],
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
      stateDoc:false,
      urlDoc:"",
      accion: "",
      tempObservacion: {
        observacion: ""
      },
      institucionForm: {
        parent_id: null,
      },
      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ],
      accionTempEstudios: [],
      tempInfoEstudios: []
      // datapicker'
    };
  },
  created() {
    //this.showDocument();
    console.log("temp estudios",this.temp_estudios);
    if (!this.temp_estudios) {
      this.accion = "Crear";
    } else {
      this.tempObservacion.observacion = this.info_validacion.observacion;
      this.tempInfoEstudios = [...this.temp_estudios];
      this.temp_estudios.map(()=>{
        this.accionTempEstudios.push("Mostrar");
      });
    }
  },
  methods: {
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    cambiarEstado(index,value){
      // debugger;
      this.accionTempEstudios[index] = value;
      this.$forceUpdate();
      // this.refreshTable();
    },
    registrar() {
      this.$inertia.post(route("escalafon.dependencias.store"), this.institucionForm);
    },
    actualizar() {
      // debugger;
      console.log("this.legajoForm:", this.institucionForm);
      this.$inertia.put(route("escalafon.dependencias.update", [this.dependencia.id]), this.institucionForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.dependencias.index"));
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

    showDocumentEspecific(documento_legajo) {
      // console.log();
      if(documento_legajo===null){
        return process.env.MIX_APP_URL + `api/documentos_general/show/${null}`;
      }
      return process.env.MIX_APP_URL + `api/documentos_general/show/${documento_legajo.archivo.id}`;
    },
    showDocument() {
      // console.log();
      let id_documento =  this.temp_estudios[0].id;
      console.log("id documento",id_documento);
      if(id_documento!=null || id_documento!=''){
        this.stateDoc=true;
        this.urlDoc= process.env.MIX_APP_URL + `api/documentos_trabajador/show/147`;
      }else{
        this.stateDoc=false;
      }
      
    
      // window.open(process.env.MIX_APP_URL + `api/documentos_trabajador/show/${id_documento}`,
      //     "_blanck");
    },
    actualizarDatosEstudios(index) {
      //debugger;
      this.$inertia.put(route("escalafon.temp_info_estudios.update", [this.temp_estudios[index].id]), this.tempInfoEstudios[index]);
      this.accionTempEstudios[index] = 'Mostrar';
      //this.$inertia.put(route("escalafon.tab_datos_personales.update", [this.info_validacion.id]), this.tempPersonaForm);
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
