<template>
    <div>
      <!-- 123 -->
      <b-container>
        <b-card
          style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
          border-variant="secondary"
          :header="`Curriculum Vitae del Trabajador`"
          header-bg-variant="secondary"
          header-text-variant="white"
        >
         <b-row>
            <b-card-body class="text-center mr-3 ml-0 pt-0 pb-0">
              <div
                  class="border border-secondary rounded text-secondary m-3 p-3"
                  style="border-width: 3px !important"
                >
                <div  
                 class="m-0 text-light rounded container" style="text-align: center !important;"
                 >
                  <b-button
                    style="background-color:#311b92; width: 300px;"
                    size="sm"
                    @click="showDocumentCV()"
                    title="Ver documento"
                  >
                    <span style="font-size:14px;">Ver Documento</span>
                    <i class="fa fa-eye" style="color:white !important;"></i>
                  </b-button>
                </div>
                  <div class="w-8 border-r px-1">
                    <div class="container">
                      <div class="m-2" v-if="filesCV.status_doc == null || filesCV.status_doc == false">
                        Ningún archivo seleccionado
                      </div>
                      <div v-else class="m-2">
                        <b>Archivo cargado:</b> {{ filesCV.file_doc.name }}
                      </div>
                      <div
                          class="text-center text-light rounded container"
                          style="background-color: #113b66; width: 300px"
                        >
                          <label>
                            <!-- 'background-color: #113b66; width: 300px' :  -->
                            <span
                              v-if="filesCV.status_doc == null || filesCV.status_doc == false"
                              >Click para subir archivo
                            </span>
                            <span v-else>Click para cambiar archivo</span>
                            <input
                              @change="verNombreArchivoCV($event)"
                              type="file"
                              class="sr-only"
                            />
                          </label>
                        </div>
                    </div>
                  </div>
                </div>
                <b-alert show variant="danger" class="text-left border rounded y m-3 p-3" style="font-size: 14px; font-family: 'Poppins',
                   'Arial', 'Helvetica Neue', sans-serif;">*Mensaje para confirmar validacion del documento</b-alert>
            </b-card-body>
          </b-row>
          <b-row>
            <b-col class="text-center">
              <b-button squared variant="danger" @click="limpiar">Limpiar</b-button>
              <b-button squared @click="validarCV()" variant="success"
              >
                Registrar
              </b-button>
              <b-button squared
                
                
                variant="warning"
                >Editar</b-button
              >
              <b-button squared @click="validarCV()" variant="success">
                Actualizar
              </b-button>
            </b-col>
          </b-row>
        </b-card>

        <!-- FOTO DEL TRABAJADOR -->
        <b-card
          style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
          border-variant="secondary"
          :header="`Foto del Trabajador`"
          header-bg-variant="secondary"
          header-text-variant="white"
        >
         <b-row>
            <b-card-body class="text-center mr-3 ml-0 pt-0 pb-0">
              <div
                  class="border border-secondary rounded text-secondary m-3 p-3"
                  style="border-width: 3px !important"
                >
                <div  
                 class="m-0 text-light rounded container" style="text-align: center !important;"
                 >
                  <b-button
                    style="background-color:#311b92; width: 300px;"
                    size="sm"
                    @click="showDocumentFoto()"
                    title="Ver documento"
                  >
                    <span style="font-size:14px;">Ver Documento</span>
                    <i class="fa fa-eye" style="color:white !important;"></i>
                  </b-button>
                </div>
                  <div class="w-8 border-r px-1">
                    <div class="container">
                      <div class="m-2" v-if="filesFoto.status_doc == null || filesFoto.status_doc == false">
                        Ningún archivo seleccionado
                      </div>
                      <div v-else class="m-2">
                        <b>Archivo cargado:</b> {{ filesFoto.file_doc.name }}
                      </div>
                      <div
                          class="text-center text-light rounded container"
                          style="background-color: #113b66; width: 300px"
                        >
                          <label>
                            <!-- 'background-color: #113b66; width: 300px' :  -->
                            <span
                              v-if="filesFoto.status_doc == null || filesFoto.status_doc == false"
                              >Click para subir archivo
                            </span>
                            <span v-else>Click para cambiar archivo</span>
                            <input
                              @change="verNombreArchivoFoto($event)"
                              type="file"
                              class="sr-only"
                            />
                          </label>
                        </div>
                    </div>
                  </div>
                </div>
                <b-alert show variant="danger" class="text-left border rounded y m-3 p-3" style="font-size: 14px; font-family: 'Poppins',
                   'Arial', 'Helvetica Neue', sans-serif;">*Mensaje para confirmar validacion del documento</b-alert>
            </b-card-body>
          </b-row>
          <b-row>
            <b-col class="text-center">
              <b-button squared variant="danger" @click="limpiar">Limpiar</b-button>
              <b-button squared @click="validarFoto()" variant="success"
              >
                Registrar
              </b-button>
              <b-button squared
                
                
                variant="warning"
                >Editar</b-button
              >
              <b-button squared @click="validarFoto()" variant="success">
                Actualizar
              </b-button>
            </b-col>
          </b-row>
        </b-card>

        <!-- PARTIDA NACIMIENTO DEL TRABAJADOR -->
         <b-card
          style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
          border-variant="secondary"
          :header="`Partida de Nacimiento del Trabajador`"
          header-bg-variant="secondary"
          header-text-variant="white"
        >
         <b-row>
            <b-card-body class="text-center mr-3 ml-0 pt-0 pb-0">
              <div
                  class="border border-secondary rounded text-secondary m-3 p-3"
                  style="border-width: 3px !important"
                >
                <div  
                 class="m-0 text-light rounded container" style="text-align: center !important;"
                 >
                  <b-button
                    style="background-color:#311b92; width: 300px;"
                    size="sm"
                    @click="showDocumentPN()"
                    title="Ver documento"
                  >
                    <span style="font-size:14px;">Ver Documento</span>
                    <i class="fa fa-eye" style="color:white !important;"></i>
                  </b-button>
                </div>
                  <div class="w-8 border-r px-1">
                    <div class="container">
                      <div class="m-2" v-if="filesPN.status_doc == null || filesPN.status_doc == false">
                        Ningún archivo seleccionado
                      </div>
                      <div v-else class="m-2">
                        <b>Archivo cargado:</b> {{ filesPN.file_doc.name }}
                      </div>
                      <div
                          class="text-center text-light rounded container"
                          style="background-color: #113b66; width: 300px"
                        >
                          <label>
                            <!-- 'background-color: #113b66; width: 300px' :  -->
                            <span
                              v-if="filesPN.status_doc == null || filesPN.status_doc == false"
                              >Click para subir archivo
                            </span>
                            <span v-else>Click para cambiar archivo</span>
                            <input
                              @change="verNombreArchivoPN($event)"
                              type="file"
                              class="sr-only"
                            />
                          </label>
                        </div>
                    </div>
                  </div>
                </div>
                <b-alert show variant="danger" class="text-left border rounded y m-3 p-3" style="font-size: 14px; font-family: 'Poppins',
                   'Arial', 'Helvetica Neue', sans-serif;">*Mensaje para confirmar validacion del documento</b-alert>
            </b-card-body>
          </b-row>
          <b-row>
            <b-col class="text-center">
              <b-button squared variant="danger" @click="limpiar">Limpiar</b-button>
              <b-button squared @click="validarPN()" variant="success"
              >
                Registrar
              </b-button>
              <b-button squared
                
                
                variant="warning"
                >Editar</b-button
              >
              <b-button squared @click="validarPN()" variant="success">
                Actualizar
              </b-button>
            </b-col>
          </b-row>
        </b-card>
      </b-container>
    </div>
</template>
<script>
export default {
    name: "tabs-documentacion-anexo",
    props: {
    },
    data() {
      return {
        filesCV: {
          status_doc: null,
          file_doc: null,
        },
        filesFoto: {
          status_doc: null,
          file_doc: null,
        },
        filesPN: {
          status_doc: null,
          file_doc: null,
        },
      }
    },
    created(){
    },
    computed: {
    },
    watch: {
    },
    methods:{
    validarCV(){
    },
    showDocumentCV() {
    },
    verNombreArchivoCV(event) {
    },

    validarFoto(){
    },
    showDocumentFoto() {
    },
    verNombreArchivoFoto(event) {
    },

    validarPN(){
    },
    showDocumentPN() {
    },
    verNombreArchivoPN(event) {
    },
    limpiar(){}
    }
}
</script>
<style scoped>
/* estilo label */
  .label {
    color: #74788D;
    font-size: 14px;
    font-family: "Poppins", "Arial", "Helvetica Neue", sans-serif;
  }
  .input{
    border: #74788D solid 1px;
  }
</style>
