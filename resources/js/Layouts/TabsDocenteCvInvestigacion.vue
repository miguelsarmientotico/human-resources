<template>
    <div>
      <!-- 123 -->
      <b-container>
        <div v-if="this.is_loading == false" class="text-center d-flex justify-content-center">
          <b-spinner
            variant="danger"
            size="lg"
          ></b-spinner>
        </div>

        <b-card v-if="this.is_loading == true "
          style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
          border-variant="secondary"
          :header="`Experiencia en docencia Universitaria`"
          header-bg-variant="secondary"
          header-text-variant="white"
        >
         <b-row v-if="accion == 'Crear' || accion == 'Editar' || has_file">
            <b-card-body class="text-center tw-justify-items-center mt-0 mb-0 ml3 mr3 pt-0 pb-0 pl3 pr3">
            
         
          
        <div v-for="(input, i) in numeroForm" :key="i">
              <hr>
              <b-row>
                  <b-col class="text-left">
                    <label for="duration" style="font-size: 13px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
                    variant="secondary"><b>Educación #{{i+1}}</b></label>
                  </b-col>

                    <b-col
                     class="text-right">
                      <!-- <b-button 
                      v-if=" i < length_info_numero"
                      :disabled="accion == 'Mostrar'"
                      @click="remove_number(i)" style="background-color:white; border-color:white;" size="sm"> 
                      <b-icon icon="x-circle" size="lg" variant="danger"></b-icon>
                      </b-button> -->
                      <b-button 
                      style="background-color:white; border-color:white" @click="remove(i)" size="sm">
                        <b-icon icon="x-circle" size="lg" variant="danger"></b-icon>
                      </b-button>
                    </b-col>
                  
              </b-row>
              <b-row>
                <b-col cols="6">
                  <b-form-group label="Institución / Organización" 
                  class="label"
                  invalid-feedback="Institución"
                  >
                    <b-form-input
                    :readonly="accion == 'Mostrar'"
                    class="input"
                    placeholder="Institución"
                    autocomplete="off"
                    trim
                    ></b-form-input>
                  </b-form-group>
                </b-col>
                <b-col cols="3">
                  <b-form-group label="N° Registro" 
                  class="label"
                  invalid-feedback="grado academico"
                  >
                    <b-form-input
                    :readonly="accion == 'Mostrar'"
                    class="input"
                    placeholder="Régimen de dedicación"
                    autocomplete="off"
                    trim
                    ></b-form-input>
                  </b-form-group>
                </b-col>
                <b-col cols="3">
                  <b-form-group label="Estado (hábil / no hábil)" 
                  class="label"
                  invalid-feedback="Categoria Docente"
                  >
                    <b-form-input
                    :readonly="accion == 'Mostrar'"
                    class="input"
                    placeholder="Categoria Docente"
                    autocomplete="off"
                    trim
                    ></b-form-input>
                  </b-form-group>
                </b-col>
                <b-col>
                    <div
                    class="border border-secondary rounded text-secondary m-3 p-3"
                    style="border-width: 3px !important"
                  >
                  <div v-if="has_file"
                    class="m-0 text-light rounded container" style="text-align: center !important;">
                    <b-button
                      style="background-color:#311b92; width: 300px;"
                      size="sm"
                      @click="showDocument()"
                      title="Ver documento"
                    >
                      <span style="font-size:14px;">Ver Documento</span>
                      <i class="fa fa-eye" style="color:white !important;"></i>
                    </b-button>
                  </div>
                    <div class="w-8 border-r px-1">
                      <div class="container">
                        <div class="m-2" v-if="files.status_doc == null || files.status_doc == false">
                          Ningún archivo seleccionado
                        </div>
                        <div v-else class="m-2">
                          <b>Archivo cargado:</b> {{ files.file_doc.name }}
                        </div>
                        <div
                            class="text-center text-light rounded container"
                            :style="accion == 'Crear' || accion == 'Editar' ? 
                            'background-color: #113b66; width: 300px' : 'background-color: #c4c0c1; width: 300px'"
                          >
                            <label>
                              <span
                                v-if="files.status_doc == null || files.status_doc == false"
                                >Click para subir archivo
                              </span>
                              <span v-else>Click para cambiar archivo</span>
                              <input
                                @change="verNombreArchivo($event)"
                                type="file"
                                class="sr-only"
                                :disabled="accion == 'Mostrar'"
                              />
                            </label>
                          </div>
                      </div>
                    </div>
                  </div>  

                </b-col>
                <!-- <b-col cols="3">
                    <b-form-group label="Estado:" class="label"
                    >
                      <b-form-select
                      v-model.trim="input.estado"
                      class="input mt-0"
                      :disabled="flag_false == 'false'"
                      :options="optionEstadoTelefono"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione estado del número</option>
                      </template>
                      </b-form-select>
                    </b-form-group>
                </b-col> -->
              </b-row>
            </div> 
            <div class="pb-3">
                <b-button 
                  pill
                  :disabled="accion == 'Mostrar'" 
                  size="sm" 
                  variant="success" 
                  @click="add" 
                  class="text-center"
                  >
                  <b-icon icon="plus-circle-fill" size="sm" variant="light"></b-icon>
                   Añadir Experiencia Docente&nbsp;&nbsp;&nbsp;
                </b-button>
            </div>
                
                <div v-if="this.es_pdf == false">
                  <b-alert show variant="danger">(*) El archivo debe estar en formato PDF</b-alert>
                </div>              
                <div v-if="this.tamaño_maximo_archivo == false">
                  <b-alert show variant="danger">(*) El archivo no debe superar los 10 MB.</b-alert>
                </div>
                <div v-if="accion != 'Mostrar'">          
                  <b-form-group
                    :state="validar_declaracion_jurada"
                    invalid-feedback="Debe Aceptar los Términos y Condiciones"               
                >
                    <b-alert show variant="primary" class="text-left border rounded y m-3 p-3" size="sm">
                      <b-form-checkbox  v-model="infoDocAneCV.desclaracion_jurada" size="sm" style="font-size: 14px; font-family: 'Poppins',
                      'Arial', 'Helvetica Neue', sans-serif; display: -webkit-box; -webkit-line-clamp: 2 !important;-webkit-box-orient: horizontal;
                      "><b>Importante: </b>Todos los datos consignados en este formulario, serán considerados con carácter de Declaración Jurada. Los datos que no registren, serán obviados de su legajo personal.</b-form-checkbox>
                    </b-alert>
                  </b-form-group>
                </div>
              </b-card-body>
            </b-row>
          <b-row>
            <b-col class="text-center">
                <!-- <b-button squared v-if="accion == 'Crear' || accion == 'Editar'" variant="danger" @click="limpiar">Limpiar</b-button> -->
                <b-button squared v-if="accion == 'Crear'" @click="validar()" variant="success"
              >
                Registrar
              </b-button>
              <b-button squared
                v-if="accion == 'Mostrar'"
                @click="accion = 'Editar'"
                variant="warning"
                >Editar</b-button
              >
                <b-button squared v-if="accion == 'Editar'" @click="validar()" variant="success">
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
    name: "tabs-docente-cv-investigacion",
    props: {
      persona_id: Number,
      info_cv: Object,
    },
    data() {
      return {
        tamaño_maximo_archivo:null,
        es_pdf:null,
        id_archivo: null,
        accion: "",
        has_file: false,
        files: {
          status_doc: null,
          file_doc: null,
        },
        infoDocAneCV:{
          persona_id: this.persona_id,
          desclaracion_jurada:null,
        },
        is_loading: false,
        state_registro:false,
        state_check: null,
        idx: 0,
        state_registro: false,
        numeroForm: [
        {
          id: null,
          numero: null,
          descripcion: null,
          persona_id: null,
          estado: true,
        }],
        length_info_numero:0,
      }
    },
    beforeUpdate(){    
      if(this.infoDocAneCV.desclaracion_jurada == undefined || this.infoDocAneCV.desclaracion_jurada == false)
        this.state_check = false;
      if(this.infoDocAneCV.desclaracion_jurada == true)
        this.state_check = true;    
      // console.log("this.legajoForm.desclaracion_jurada", this.state_check);
    },
  
    created(){
      // console.log("cv", this.info_cv)
      if(!this.info_cv){
        this.accion="Crear";
      } 
      else {
      this.accion = "Mostrar";
      this.has_file = this.info_cv ? true : false;
      }
      setTimeout(() => this.is_loading = true, 750);
    },
    computed: {
      validar_declaracion_jurada(){  
        return (this.state_check == false) ?  false : true;
      },
    },
    watch: {
    },
    methods:{
    remove(index){
      this.idx--;
      this.numeroForm.splice(index, 1);
      this.$forceUpdate();
    },
    add() {
      this.idx++;
      this.numeroForm.push({
        id: null,
        numero: null,
        // persona_id: this.personal.id != null ? this.personal.id : null,
        persona_id: null,
        descripcion: null,
        estado: true,
      });
    },
    validar(){
      this.state_registro = true;   
      if(this.validar_declaracion_jurada == false || this.validar_declaracion_jurada == null)
        return;
      this.infoDocAneCV.desclaracion_jurada == null;
      
      if(this.accion == "Crear")
        this.registrar();
      else if(this.accion == "Editar")
        this.actualizar();
    },
    registrar(){
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      let formData = new FormData();
      formData.append("documento", this.files.file_doc);
      formData.append("infoDocAneCV", this.persona_id);
  
  
      axios
        .post("trabajador/registrar-cv", formData, config)
        .then(response => {
            if(response.data.status){
              // console.log("response.data", response.data);
              this.id_archivo = response.data.cv_id;
              if (this.files.file_doc != null) this.has_file = true;
              this.accion = "Mostrar";
              this.show_mensaje(response.data.mensaje, response.data.status);
              this.$forceUpdate();
            }
          }
        ).catch(
          (error) => {
            this.$forceUpdate();
            console.log("Error:" + error);
          }
        )
    },
    show_mensaje(mensaje, status) {
      const h = this.$createElement;
      const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [mensaje]);
      const vNodesTitle = h(
        "div",
        { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
        [h("strong", { class: "mr-2" }, "Mensaje:")]
      );
      this.$bvToast.toast([vNodesMsg], {
        title: [vNodesTitle],
        solid: true,
        variant: status ? "success" : "danger",
      });
    },
    actualizar(){
      let id_archivo = this.id_archivo == null ? this.info_cv.id : this.id_archivo;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      
      let formData = new FormData();
      formData.append("documento", this.files.file_doc);
      formData.append("infoDocAneCV", this.persona_id);
  
      axios
        .post(route("trabajador.actualizar_cv", id_archivo), formData, config)
        .then((response) => {
          if(this.files.file_doc != null) this.has_file = true;
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
          this.$forceUpdate();
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
    },
    showDocument() {
      // let id_archivo = this.id_archivo == null ? this.info_cv.id : this.id_archivo;
      window.open(process.env.MIX_APP_URL + `api/cv/show/${this.persona_id}`,
          "_blanck");
    },
    verNombreArchivo(event) {
      this.es_pdf = (event.target.files[0].type == "application/pdf") ? true : false
      this.tamaño_maximo_archivo = (event.target.files[0].size < 2000000) ? true : false; 
      if(this.es_pdf && this.tamaño_maximo_archivo){
        this.$forceUpdate();
        this.files.file_doc = event.target.files[0];
        this.files.status_doc =  true;
      }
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
  