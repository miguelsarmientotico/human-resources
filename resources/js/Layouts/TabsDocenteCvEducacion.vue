<template>


    <div>
     
        <div v-if="this.is_loading == false" class="text-center d-flex justify-content-center">
          <b-spinner
            variant="danger"
            size="lg"
          ></b-spinner>
        </div>
        <b-card no-body>

          <b-alert show>Educación</b-alert>
          <b-tabs content-class="mt-3"  pills card> 
            <div v-for="(input, i) in educacionForm" :key="i">
              <b-tab :title="`Educación #${i+1}`" active>
                <b-card-text>
              <b-col>
                  <b-row>
                        <b-col
                        class="text-right">
                          <b-button v-b-modal.modal-center
                          style="background-color:white; border-color:white"  size="sm">
                            <b-icon icon="x-circle" size="lg" variant="danger"></b-icon>
                          </b-button>
                        </b-col>
                      
                  </b-row>
                  <b-row>
                    <b-col cols="6">
                      <b-form-group id="input-group-21" label="Fecha de Vencimiento:" label-for="input-2"
                        
                        :class="{ 'required': !input.fecha_obtencion }"
                        :invalid-feedback="input.fecha_obtencion ? null : 'Campo Fecha Obtención obligatorio'"
                        :state="(!input.fecha_obtencion && save) ? false : true"
                        >
                          <b-form-datepicker
                            v-model="input.fecha_obtencion"
                            :disabled="accion == 'Mostrar'"
                            placeholder="Fijar fecha"
                            :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                            class="input"
                            id="datepicker-dateformat2"
                            locale="es-ES"
                            trim
                            >
                          </b-form-datepicker>
                          <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                    </b-form-group>
                    </b-col>
                    <b-col cols="6">
                      <b-form-group label="Grado Academico" 
                      :class="{ 'required': !input.grado_academico }"
                      :invalid-feedback="input.grado_academico ? null : 'Campo Grado Academico obligatorio'"
                      :state="(!input.grado_academico && save) ? false : true"
                      >
                        <b-form-select
                        v-model="input.grado_academico"
                        size="sm"
                        :disabled="accion == 'Mostrar'"
                        :options="grados"
                        class="mt-0 input"
                        trim
                        >
                        <template v-slot:first>
                          <option :value="null" disabled>Seleccione grado</option>
                        </template>
                      </b-form-select>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                      </b-form-group>
                    </b-col>
                  </b-row>
                  <b-row>
                    <b-col cols="6">
                      <b-form-group label="Disciplina" 
                      :class="{ 'required': !input.disciplina }"
                      :invalid-feedback="input.disciplina ? null : 'Campo disciplina obligatorio'"
                      :state="(!input.disciplina && save) ? false : true"
                      >
                        <b-form-select
                        v-model="input.disciplina"
                        size="sm"
                        :disabled="accion == 'Mostrar'"
                        :options="listaDisciplina"
                        class="mt-0 input"
                        trim
                        >
                        <template v-slot:first>
                          <option :value="null" disabled>Seleccione disciplina</option>
                        </template>
                      </b-form-select>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                      </b-form-group>
                    </b-col>
                    <b-col cols="6">
                      <b-form-group 
                      label="Institución"
                      :class="{ 'required': !input.institucion }"
                      :invalid-feedback="input.institucion ? null : 'Campo Institución obligatorio'"
                      :state="(!input.institucion && save) ? false : true"
                      >                     
                        <b-form-input
                        v-model="input.institucion"
                        :readonly="accion == 'Mostrar'"
                        class="input"
                        placeholder="Institución"
                        autocomplete="off"
                        trim
                        ></b-form-input>
                        <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                          
                      </b-form-group>
                      
                    </b-col>
                    <b-col>
                        <div
                        class="border border-secondary rounded text-secondary m-3 p-3"
                        style="border-width: 3px !important"
                      >
                  
                        <div class="w-8 border-r px-1">
                          <div class="container">
                            <div v-if="input.has_file"
                              class="text-center text-light rounded container" style="'background-color: #c4c0c1; width: 100%'">
                              <b-button
                                style="background-color:#311b92; width: 50%;"
                                size="sm"
                                @click="showDocument(input.archivo_id)"
                                title="Ver documento"
                              >
                                <span  class="truncate-text" style="font-size:14px;">Ver Documento</span>
                                <i class="fa fa-eye" style="color:white !important;"></i>
                              </b-button>
                            </div>
                            <div  class="m-2 text-center" v-if="input.status_doc == null || input.status_doc == false">
                              <span class="required" style="top: 0; left: 0; color: red;">*</span>
                              Ningún archivo seleccionado
                            </div>
                            
                            <div  v-else class="m-2 text-center" >
                              <b>Archivo cargado:</b> {{ input.file_doc.name }}
                            </div>
                            <div
                                class="text-center text-light rounded container"
                                :style="accion == 'Crear' || accion == 'Editar' ? 
                                'background-color: #113b66;width: 50%' : 'background-color: #c4c0c1; width: 50%'"
                              >
                                <label>
                                  <span
                                    v-if="input.status_doc == null || input.status_doc == false"
                                    >Click para subir archivo
                                  </span>
                                  <span v-else>Click para cambiar archivo</span>
                                  <input
                                    @change="verNombreArchivo($event,i)"
                                    type="file"
                                    class="sr-only"
                                    :disabled="accion == 'Mostrar'"
                                  />
                                  
                                </label>
                              </div>
                              <div v-if="save && !input.status_doc" style="display: flex; justify-content: center; align-items: center;">
                                <p style="font-style: italic; color: red;">seleccione archivo</p>
                              </div>
                          </div>
                        </div>
                      </div>  
                     </b-col>
                    </b-row>
                    
                  <!-- </b-card-group> -->
                  </b-col>
                </b-card-text>
                </b-tab>
              </div> 
              <template v-slot:tabs-end>
                  <b-nav-item role="presentation"  
                  @click="add" 
                  href="#"
                  :disabled="accion == 'Mostrar'"
                   title="Popover Title" 
                  >
                  Nueva Educación
                  <b-badge variant="primary">new</b-badge>
                     <b-icon icon="plus-square"></b-icon>
                  </b-nav-item>
              </template>
            </b-tabs>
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
                    class="text-center"               
                >
                    <b-alert show variant="primary" class="text-left border rounded y m-3 p-3" size="sm">
                      <b-form-checkbox  v-model="infoDocAneCV.desclaracion_jurada" size="sm" style="font-size: 14px; font-family: 'Poppins',
                      'Arial', 'Helvetica Neue', sans-serif; display: -webkit-box; -webkit-line-clamp: 2 !important;-webkit-box-orient: horizontal;
                      "><b>Importante: </b>Todos los datos consignados en este formulario, serán considerados con carácter de Declaración Jurada. Los datos que no registren, serán obviados de su legajo personal.</b-form-checkbox>
                    </b-alert>
                  </b-form-group>
                </div>
              
            <!-- </b-row> -->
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
                style="width:120px ;"
                >Editar</b-button
              >
                <b-button squared v-if="accion == 'Editar'" @click="validar()" variant="success">
                Actualizar
              </b-button>
            </b-col>
          </b-row>
        </b-card>

        <div>
     

        <b-modal id="modal-center" centered title="BootstrapVue">
          <p class="my-4">Vertically centered modal!</p>
        </b-modal>
      </div>
      
    </div>
  </template>
  <script>
  export default {
    name: "tabs-docente-cv-educacion",
    props: {
      info_educacion: {
      type: Array,
      required: true
      }
    },
    data() {
      return {
        tamaño_maximo_archivo:null,
        es_pdf:null,
        id_archivo: null,
        accion: "",
        has_file: false,
        files: [
        {
          file_doc: null,
        }
        ],
        infoDocAneCV:{
          persona_id: this.persona_id,
          desclaracion_jurada:null,
        },
        is_loading: false,
        state_registro:false,
        state_check: null,
        idx: 0,
        state_registro: false,
        archivos:null,
        listaDisciplina:[
          {
            text:"Titulo Profesional",
            value:"Titulo Profesional"
          },
          {
            text:"Segunda especialidad",
            value:"Segunda especialidad"
          }],
        educacionForm: [
        {
          id: null,
          fecha_obtencion: null,
          grado_academico: null,
          disciplina: null,
          institucion: null,
          archivo_id:null,
          status_doc:null,
          file_doc:null,
          has_file:false,
          update_file:false,
        }],
        save:false,
        length_info_numero:0,
        grados:[],
        errors: {},
        showCurtain: false
      }
    }, 
    mounted() {
    // Simulación de carga de datos
    this.showCurtain = true;
    },

    created(){
      if(this.info_educacion.length == 0){
        this.accion="Crear";
      } 
      else {
      this.accion = "Mostrar";
      this.addActualizar();
      }
      this.buscarGradosAcademicos();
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
      handleAnimationComplete() {
      // Acciones adicionales después de que la animación de la cortina se complete
      // Puedes realizar aquí cualquier acción que desees después de que la animación termine
    },
    remove(index){
      this.idx--;
      this.educacionForm.splice(index, 1);
      this.$forceUpdate();
    },
    addActualizar(){
      this.educacionForm.splice(0, 1);
      this.info_educacion.forEach(element => {
        this.educacionForm.push(
          {
          id: element.id,
          fecha_obtencion: element.fecha_obtencion,
          grado_academico: element.grado_academico,
          disciplina: element.disciplina,
          institucion: element.institucion,
          archivo_id:element.archivo_id,
          has_file:true,
          update_file:false,
          }
        );
        this.files.push(
          {
            file_doc :''
          }
        );
        this.idx++;
      });
    },
    add() {
      this.idx++;
      this.educacionForm.push({
          id: null,
          fecha_obtencion: null,
          grado_academico: null,
          disciplina: null,
          institucion: null,
          archivo_id:null,
          update_file:false,
          has_file:false,
      });
      this.files.push({
          file_doc: null,
        }
      )
    },
    async buscarGradosAcademicos(){
      await axios
        .post(`api/grad_tipos_academicos/tipo-grados`)
        .then(response => {
          console.log("LA DATA ES",response.data);
          // debugger;
          this.grados = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
    validar(){
      this.state_registro = true;   
      this.save = true;
      if(this.validar_declaracion_jurada == false || this.validar_declaracion_jurada == null)
        return;
      this.infoDocAneCV.desclaracion_jurada == null;
     
      if(!this.validarCampos()){
        if(this.accion == "Crear")
           this.registrar();
         else if(this.accion == "Editar")
          this.actualizar();
      } 
      
    },

    validarCampos(){
      var j = 0;
      var state = false;
      this.educacionForm.forEach(element => {
        if(!element.fecha_obtencion 
           || !element.grado_academico || element.grado_academico =='' 
           || !element.disciplina || element.disciplina == '' 
           || !element.institucion || element.institucion == ''
           ){
            console.log("Falta validar");
            this.show_mensaje("Corregir en Educación "+(j+1),false)
            state =true;  
        }
        j++;
      });
      if(state) 
        return true; 
      else 
        return false;

    },
    registrar(){
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      let formData = new FormData();
      var i = 0;
      this.files.forEach(element => {
        formData.append(`documentos[${i}]`, element.file_doc);
        i++;
      });
      const json1 = JSON.stringify(this.educacionForm);
      formData.append("educacion", json1);
      axios
        .post(route("trabajador.cveducaciones.store"), formData)
        .then(response => {
          if(response.data.status){
            this.accion = "Mostrar";
            this.show_mensaje(response.data.mensaje, response.data.status);
            // console.log("Mi lista de estudios",response.data.listaEstudios);
            var j=0;
            response.data.listaEstudios.forEach(element => {
              this.educacionForm[j].id =element.id;
              this.educacionForm[j].archivo_id = element.archivo_id;
              this.educacionForm[j].update_file = false;
              j++;
            });
            this.$forceUpdate();
            console.log("Lista es ",this.educacionForm);
          }
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
    },
    actualizar(){
      console.log("Voy aditar");      
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      
      let formData = new FormData();
      var i = 0;
      this.educacionForm.forEach(element => {
        if(element.update_file){
          formData.append(`documentos[${i}]`, element.file_doc);
          i++;
        }
      });
      const json1 = JSON.stringify(this.educacionForm);
      formData.append("educacion", json1);
  
      axios
        .post(route("trabajador.actualizar-docente-estudio",18), formData)
        .then((response) => {
          this.accion = "Mostrar";
          console.log("Ingrese");
          var j = 0;
          response.data.listaEstudios.forEach(element => {
              this.educacionForm[j].id =element.id;
              this.educacionForm[j].archivo_id = element.archivo_id;
              this.educacionForm[j].update_file = false;
              j++;
          });
          this.show_mensaje(response.data.mensaje, response.data.status);
          
          this.$forceUpdate();
          
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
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
   
    showDocument(valor) {
      // let id_archivo = this.id_archivo == null ? this.info_cv.id : this.id_archivo;
      window.open(process.env.MIX_APP_URL + `api/cv_docente/show/${valor}`,
          "_blanck");
    },
    verNombreArchivo(event,i) {
      // console.log("Nombre Archivo :",event);
      // console.log("valor es ",i);
      this.educacionForm[i].status_doc = true;
      this.educacionForm[i].file_doc = event.target.files[0];
      this.educacionForm[i].has_file = true;
      this.educacionForm[i].update_file = true;
      this.files[i].file_doc =  event.target.files[0];
      this.$forceUpdate();
      //this.es_pdf = (event.target.files[0].type == "application/pdf") ? true : false
      // this.tamaño_maximo_archivo = (event.target.files[0].size < 2000000) ? true : false; 
      // if(this.es_pdf && this.tamaño_maximo_archivo){
      //   this.$forceUpdate();
      //   this.files.file_doc = event.target.files[0];
      //   this.files.status_doc =  true;
      // }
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
  .truncate-text {
  overflow: hidden;
  white-space: nowrap;
  text-overflow: ellipsis;
  }
  .custom-tabs {
    background-color: #f1f1f1; /* Replace with your desired color */
  }
  .required label::after {
  content: '*';
  color: red;
}
.required-label {
  display: inline-block;
  margin-right: 5px;
}

.required-indicator {
  position: absolute;
  top: 0;
  left: 100%;
  margin-left: 5px;
  color: red;
}
.curtain {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: black;
  z-index: 999;
  transition: opacity 0.5s ease-in-out;
  opacity: 0;
}

.curtain-enter-active,
.curtain-leave-active {
  opacity: 1;
}


  </style>
  