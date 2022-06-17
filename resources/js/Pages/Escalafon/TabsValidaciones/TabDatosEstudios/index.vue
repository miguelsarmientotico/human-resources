<template>
  <validacion-layout :info_validaciones="info_validaciones">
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
            <div class="card-header" role="tablist">
             <b-card no-body class="mb-1" v-for="(temp_estudio, index) in temp_estudios" :key="index">
               <b-card-header header-tag="header" class="p-1" role="tab">
                 <b-button block v-b-toggle="'accordion-' + index" variant="info">Informacion Almacenada del Trabajador</b-button>
               </b-card-header>
              <b-collapse :id="'accordion-' + index" visible accordion="my-accordion" role="tabpanel">
                <b-card-body>
                  <b-col>

            <div class="card-header">
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Grado Academico:" label-for="input-2">
                    <b-form-input
                      id="input-1"
                      type="Grado Academico"
                      placeholder="Grado Academico"
                      :value="temp_estudio.escuela_grado"
                      required                    
                    >
                    </b-form-input>
                  </b-form-group>                 
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Descripcion Grado:" label-for="input-2">
                    <b-form-input
                      id="input-1"
                      type="Descripcion Grado"
                      placeholder="Descripcion Grado"
                      :value="temp_estudio.grado.descripcion"
                      required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                                             
              </b-row>
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Fecha de Obtencion:" label-for="input-2">
                    <b-form-input
                      id="input-1"
                      type="Fecha de Obtencion"
                      placeholder="Fecha de Obtencion"
                      :value="temp_estudio.fecha_obtencion"
                      required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Institucion:" label-for="input-2">
                    <b-form-input
                      id="input-1"
                      type="Institucion"
                      placeholder="Institucion"
                      :value="temp_estudio.institucion.descripcion"
                      required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>
              </b-row> 
              <b-row>
                <b-col>
                  <b-form-group label="Validado por Sunedu" v-slot="{ ariaDescribedby }">
                    <b-form-radio :v-model="estudio.validado_sunedu" :aria-describedby="ariaDescribedby" name="some-radios" value=true>Si</b-form-radio>
                    <b-form-radio :v-model="estudio.validado_sunedu" :aria-describedby="ariaDescribedby" name="some-radios" value=false>No</b-form-radio>
                  </b-form-group>
                </b-col>
                <b-col>                
                </b-col>
              </b-row>                                                                                                          
            </div>
                  </b-col>
                  <b-col>

                  <b-card-text>
                  
                        <iframe v-bind:src="showDocumentEspecific(temp_documento_identidad.documento_legajo)" width="100%" height="800px"
                        title="website" style="border: 10px solid black;">
                        </iframe>
                        <!-- <b-row class="text-center"> <b-col>
                            <span class="p-2 text-white d-block bg-dark">Datos del Documento de Identidad</span>
                          </b-col>
                        </b-row> -->
                     
                  </b-card-text>
                  </b-col>
                </b-card-body>
              </b-collapse>
             </b-card>
            </div>
          <b-col>
            <b-row class="text-center">
              <b-col>
                <span class="p-2 text-white d-block bg-dark">Datos del Estudio</span>
              </b-col>
            </b-row>
            <div class="card-header" v-for="(estudio, index) in temp_estudios" :key="index">
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Grado Academico:" label-for="input-2">
                    <b-form-input
                      id="input-1"
                      type="Grado Academico"
                      placeholder="Grado Academico"
                      :value="estudio.escuela_grado"
                      required                    
                    >
                    </b-form-input>
                  </b-form-group>                 
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Descripcion Grado:" label-for="input-2">
                    <b-form-input
                      id="input-1"
                      type="Descripcion Grado"
                      placeholder="Descripcion Grado"
                      :value="estudio.grado.descripcion"
                      required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                                             
              </b-row>
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Fecha de Obtencion:" label-for="input-2">
                    <b-form-input
                      id="input-1"
                      type="Fecha de Obtencion"
                      placeholder="Fecha de Obtencion"
                      :value="estudio.fecha_obtencion"
                      required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Institucion:" label-for="input-2">
                    <b-form-input
                      id="input-1"
                      type="Institucion"
                      placeholder="Institucion"
                      :value="estudio.institucion.descripcion"
                      required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>
              </b-row> 
              <b-row>
                <b-col>
                  <b-form-group label="Validado por Sunedu" v-slot="{ ariaDescribedby }">
                    <b-form-radio :v-model="estudio.validado_sunedu" :aria-describedby="ariaDescribedby" name="some-radios" value=true>Si</b-form-radio>
                    <b-form-radio :v-model="estudio.validado_sunedu" :aria-describedby="ariaDescribedby" name="some-radios" value=false>No</b-form-radio>
                  </b-form-group>
                </b-col>
                <b-col>                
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
             <b-card no-body class="mb-1" v-for="(estudio,index) in temp_estudios" :key="index">
              <b-card-header header-tag="header" class="p-1" role="tab">
                 <b-button block v-b-toggle.accordion-2 variant="info">Documento 1</b-button>
               </b-card-header>
              <b-collapse id="accordion-2" visible accordion="my-accordion" role="tabpanel">
                <b-card-body>
                  <b-card-text>
                    <div  v-if="stateDoc === true">
                        <iframe v-bind:src="urlDoc" width="100%" height="800px"
                        title="website" style="border: 10px solid black;">
                        </iframe>
                    </div>
                    <div v-else>
                        No existe Documento
                    </div>
                 
                  </b-card-text>
                </b-card-body>
              </b-collapse>
             </b-card>
            </div>
          </b-col>
        </b-row>                                       
    </div>
    <div class="card">
      <b-row>
        <b-col>
          <div class="card-header">
            <b-row class="text-center">
              <b-col>
                <b-button variant="warning">Editar</b-button>
              </b-col>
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
  </validacion-layout>
</template>

<script>
import ValidacionLayout from "@/Layouts/ValidacionLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.dependencias.show",
  props: ["validacion","info_validaciones","info_validacion","temp_estudios"],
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
      ]
      // datapicker'
    };
  },
  created() {
    this.showDocument();
    console.log("temp estudios",this.temp_estudios);
    if (!this.dependencia || !this.dependencia.id) {
      this.accion = "Crear";
    } else {
      this.institucionForm = {
        nombre: this.dependencia.nombre,
        parent_id: this.dependencia.parent_id,
        acronimo: this.dependencia.acronimo,
        short: this.dependencia.short,
      };
      this.tempObservacion.observacion = this.info_validacion.observacion;

      this.accion = "Mostrar";
    }
  },
  methods: {
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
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

    showDocumentEspecific(documento_legajo) {
      // console.log();
      if(documento_legajo===null){
        return process.env.MIX_APP_URL + `api/documentos_general/show/${null}`;
      }
      return process.env.MIX_APP_URL + `api/documentos_general/show/${documento_legajo.archivo.path}`;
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
