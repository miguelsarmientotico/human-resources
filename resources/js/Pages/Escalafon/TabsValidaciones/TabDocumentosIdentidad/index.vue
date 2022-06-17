<template>
  <validacion-layout :info_validaciones="info_validaciones">
    <div class="card">
      <div class="card-header">
        <b-row>
          <b-col>
            <ol class="breadcrumb">
              <li class="breadcrumb-item active">{{ accion }} Documentos de Identidad</li>
            </ol>
          </b-col>
        </b-row>
        <b-row>
          <b-col cols="auto" class="p-3 mr-auto">
            <b-button variant="warning" v-b-modal.modal-observacion>
              Observacion <b-icon icon="plus-circle"></b-icon>
              </b-button>
            <b-modal id="modal-observacion" size="xl" centered title="Observaciones">
              <p class="my-4">
                <b-form-textarea
                  id="textarea"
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
                <span class="p-2 text-white d-block bg-dark">Datos del Documento de Identidad</span>
              </b-col>
            </b-row>
            <div class="card-header">
              <b-row  
                v-for="(input, i) in info_tempDocumentoIdentidad"
                :key="i">
                <b-col>
                <b-form-group id="input-group-1" label="Tipo de Documento:" label-for="input-2">
                  <b-form-select 
                    v-model="input.tipo_documento_id" 
                    :options="tipo_documentos"
                    :disabled="accion == 'Mostrar'"
                    class="mt-0 input"
                    trim
                    >
                  </b-form-select>              
                </b-form-group>
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Numero Documento:" label-for="input-2">
                    <b-form-input
                    v-model="input.numero_documento"
                    id="input-1"
                    type="Numero Documento"
                    placeholder="Numero Documento"
                    :readonly="accion == 'Mostrar'"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Fecha de Vencimiento:" label-for="input-2">
                    <b-form-input
                     v-model="input.fecha_vencimiento"
                    id="input-1"
                    type="Fecha de Vencimiento"
                    placeholder="Fecha de Vencimiento"
                    :readonly="accion == 'Mostrar'"
                    required                    
                    >
                    </b-form-input>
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
             <b-card no-body class="mb-1" v-for="(temp_documento_identidad, index) in info_tempDocumentoIdentidad" :key="index">
               <b-card-header header-tag="header" class="p-1" role="tab">
                 <b-button block v-b-toggle="'accordion-' + index" variant="info">Informacion Almacenada del Trabajador</b-button>
               </b-card-header>
              <b-collapse :id="'accordion-' + index" visible accordion="my-accordion" role="tabpanel">
                <b-card-body>
                  <b-card-text>
                  
                        <iframe v-bind:src="showDocumentEspecific(temp_documento_identidad.documento_legajo)" width="100%" height="800px"
                        title="website" style="border: 10px solid black;">
                        </iframe>
                        <!-- <b-row class="text-center">
                          <b-col>
                            <span class="p-2 text-white d-block bg-dark">Datos del Documento de Identidad</span>
                          </b-col>
                        </b-row> -->
                        <b-col>
                          <b-row  
                            v-for="(original, i) in documentoIdentidad"
                            :key="i">
                            <b-col>
                            <b-form-group id="input-group-1" label="Tipo de Documento:" label-for="input-2">
                              <b-form-select 
                                v-model="original.tipo_documento_id" 
                                :options="tipo_documentos"
                                :disabled="true"
                                class="mt-0 input"
                                trim
                                >
                              </b-form-select>              
                            </b-form-group>
                            </b-col>
                            <b-col>
                              <b-form-group id="input-group-1" label="Numero Documento:" label-for="input-2">
                                <b-form-input
                                v-model="original.numero_documento"
                                id="input-1"
                                type="Numero Documento"
                                placeholder="Numero Documento"
                                :readonly="true"
                                required                    
                                >
                                </b-form-input>
                              </b-form-group>
                            </b-col>
                            <b-col>
                              <b-form-group id="input-group-1" label="Fecha de Vencimiento:" label-for="input-2">
                                <b-form-input
                                v-model="original.fecha_vencimiento"
                                id="input-1"
                                type="Fecha de Vencimiento"
                                placeholder="Fecha de Vencimiento"
                                :readonly="true"
                                required                    
                                >
                                </b-form-input>
                              </b-form-group>
                            </b-col>                              
                          </b-row>                                                                     
                       </b-col>
                     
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
  </validacion-layout>
</template>

<script>
import ValidacionLayout from "@/Layouts/ValidacionLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.dependencias.show",
  props: ["info_validacion","info_validaciones","info_tempDocumentoIdentidad","documentoIdentidad"],
  components: {
    ValidacionLayout,
    TableCargoLaboral,
    FormCargoLaboral,
  },
  data() {
    return {
      stateDoc:false,
      urlDoc:"",
      accion: "",
      tipo_documentos: [],
      documentoForm:[],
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
    // this.documentoForm = this.info_tempDocumentoIdentidad;
    console.log("info validaciones", this.info_validaciones);
    //debugger;
    console.log("info Documento Identidad", this.info_tempDocumentoIdentidad);
    this.showDocument();
    

    // if (this.info_tempDocumentoIdentidad) {
    //   this.accion = "Crear";
    // } else {
    //   this.institucionForm = {
    //     nombre: this.dependencia.nombre,
    //     parent_id: this.dependencia.parent_id,
    //     acronimo: this.dependencia.acronimo,
    //     short: this.dependencia.short,
    //   };

    //   this.accion = "Mostrar";
    // }
    this.accion = "Mostrar";
    this.buscarDocuTipo();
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
      const config = {
        headers: {
          "content-type": "multipart/form-data"
        },
      };
      let formData = new FormData();
      const json = JSON.stringify(this.info_tempDocumentoIdentidad);
      formData.append("vacunaForm", json);
      console.log("info2",formData);
      //  console.log("data",formData);
      // console.log("actualizar",this.info_tempDocumentoIdentidad);
      
      // console.log("this.legajoForm:", this.institucionForm);
      this.$inertia.put(route("escalafon.tab_documentos_identidades.update", [this.info_validacion.id]), formData,config);
        // axios
        // .post(route("escalafon.actualizar_documento_validacion", this.info_validacion.id), formData, config)
        // .then((response) => {
        //   if(this.files.file_doc != null) this.has_file = true;
        //   this.accion = "Mostrar";
        //   this.show_mensaje(response.data.mensaje, response.data.status);
        // })
        // .catch((error) => {
        //   this.$forceUpdate();
        //   console.log("Error: " + error);
        // });
    },
    cancelar() {
      this.$inertia.get(route("escalafon.dependencias.index"));
    },  
    async buscarDocuTipo() {
      await axios
        .get(`api/docu_tipos/tipo-documentos`)
        .then(response => {
          this.tipo_documentos = response.data;
        })
        .catch(error => {
          console.log(error);
        });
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
    showDocumentEspecific(documento_legajo) {
      // console.log();
      if(documento_legajo===null){
        return process.env.MIX_APP_URL + `api/documentos_general/show/${null}`;
      }
      return process.env.MIX_APP_URL + `api/documentos_general/show/${documento_legajo.archivo.path}`;
    },
    showDocument() {
      // console.log();
      let id_documento =  this.info_tempDocumentoIdentidad[0].id;
      if(id_documento!=null || id_documento!=''){
        this.stateDoc=true;
        this.urlDoc= process.env.MIX_APP_URL + `api/documentos_trabajador/show/${id_documento}`;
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
