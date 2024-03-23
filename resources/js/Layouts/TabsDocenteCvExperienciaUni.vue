<template>
  <div>
      <div v-if="this.is_loading == false" class="text-center d-flex justify-content-center">
        <b-spinner
          variant="danger"
          size="lg"
        ></b-spinner>
      </div>
      <b-card no-body>
        <b-alert show> Experiencia como docente en instituciones de educación
          básica regular, en institutos o superior.</b-alert>
        <b-tabs v-model="currentTab" content-class="mt-3"  pills card @input="onTabChange"> 
          <div v-for="(input, i) in expDocenciaForm" :key="i">
            <b-tab :title="`Experiencias #${i+1}`" active>
              <b-card-text>
            <b-col>
                <b-row>
                      <b-col
                        class="text-right">
                        <b-button v-if="input.remove" variant="danger"  @click="remove(i)">Cerrar</b-button>
                      </b-col>
                      <b-button v-if="input.id" variant="danger" size="sm" title="Eliminar"
                        @click="eliminar(input.id, i)">
                        <b-icon icon="trash"></b-icon>
                      </b-button>
                    
                </b-row>
                <b-row>
                  <!--INICIO-->

                  <!--institucion-->
                  <b-col cols="6">
               
                    <b-form-group label-size="sm" id="input-group-21" label="Institucion:" label-for="input-2"
                      class="label"
                      :invalid-feedback="input.institucion ? null : 'Campo institución obligatorio'"
                    :state="(!input.institucion && save) ? false : true"
                    >
                    <v-select
                        size="sm"
                        v-model="input.institucion"
                        :options="optionsInstitucion"
                        class="input"
                        style="border-radius:8px;"
                        label="text"
                        value="text"
                        :reduce="(institucion) => institucion.text"
                        placeholder="Búsqueda por nombre de la institución"
                        :disabled="accion == 'Mostrar'"
                        trim
                    />
                </b-form-group>
                  </b-col>
                     <!--institucion-->
                  <b-col cols="6">
                    <b-form-group label="Regimen de dedicación" 
                    :class="{ 'required': !input.regimen_dedicacion}"
                    :invalid-feedback="input.regimen_dedicacion ? null : 'Campo Regimen dedición obligatorio'"
                    :state="(!input.regimen_dedicacion && save) ? false : true"
                    >

                    <v-select
                        size="sm"
                        v-model="input.regimen_dedicacion"
                        :options="listaRegimenDedicacion"
                        class="input"
                        style="border-radius:8px;"
                        label="text"
                        value="text"
                        :reduce="(regimen_dedicacion) => regimen_dedicacion.text"
                        placeholder="Seleccione dedicación"
                        :disabled="accion == 'Mostrar'"
                        trim
                    />
              
                    <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                    </b-form-group>
                  </b-col>

                    <!--categoria Docente-->
                  <b-col cols="6">
                    <b-form-group label="Categoria Docente" 
                    :class="{ 'required': !input.categoria_docente}"
                    :invalid-feedback="input.categoria_docente ? null : 'Campo Categoria Docente obligatorio'"
                    :state="(!input.categoria_docente && save) ? false : true"
                    >
                      <b-form-select
                      v-model="input.categoria_docente"
                      size="sm"
                      :disabled="accion == 'Mostrar'"
                      :options="listaCategoriaDocente"
                      class="mt-0 input"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione categoria</option>
                      </template>
                    </b-form-select>
                    <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                    </b-form-group>
                  </b-col>
                  <!--Fecha Desde-->
                  <b-col cols="6">
                    <b-form-group id="input-group-21" label="Fecha desde:" label-for="input-2"
                      
                      :class="{ 'required': !input.fecha_inicio }"
                      :invalid-feedback="input.fecha_inicio ? null : 'Campo Fecha Inicio obligatorio'"
                      :state="(!input.fecha_inicio && save) ? false : true"
                      >
                        <!-- <b-form-datepicker
                          v-model="input.fecha_inicio"
                          :disabled="accion == 'Mostrar'"
                          placeholder="Fijar fecha"
                          :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                          class="input"
                          id="datepicker-dateformat2"
                          locale="es-ES"
                          trim
                          >
                        </b-form-datepicker> -->
                        <b-form-input
                          :id="`type-${type}`"
                          type="date"
                          v-model="input.fecha_inicio"
                          :disabled="accion == 'Mostrar'"
                          placeholder="Fijar fecha"
                          locale="es-ES"
                        ></b-form-input>
                        <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                    </b-form-group>
                  </b-col>
                <!--Fecha Hasta-->
                  <b-col cols="6">
                    <b-form-group id="input-group-21" label="Fecha hasta:" label-for="input-2"
                      
                      :class="{ 'required': !input.fecha_fin }"
                      :invalid-feedback="input.fecha_fin ? null : 'Campo Fecha Fin obligatorio'"
                      :state="(!input.fecha_fin && save) ? false : true"
                      >
                        <b-form-input
                          :id="`type-${type}`"
                          type="date"
                          v-model="input.fecha_fin"
                          :disabled="accion == 'Mostrar'"
                          placeholder="Fijar fecha"
                          locale="es-ES"
                        ></b-form-input>
                        <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                    </b-form-group>
                  </b-col>
                </b-row>
                  <!--FIN -->
                <b-row>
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
                            <div v-if="save && !input.validation_file" style="display: flex; justify-content: center; align-items: center;">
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
            <!-- :disabled="accion == 'Mostrar'"  -->
            <template v-slot:tabs-end>
                <b-nav-item role="presentation"  
                @click="add" 
                href="#"
                >
                  Nueva Experiencia <b-icon icon="plus-square"></b-icon>
                </b-nav-item>
            </template>
          </b-tabs>
              <div v-if="this.es_pdf == false">
                <b-alert show variant="danger">(*) El archivo debe estar en formato PDF</b-alert>
              </div>              
              <div v-if="this.tamaño_maximo_archivo == false">
                <b-alert show variant="danger">(*) El archivo no debe superar los 10 MB.</b-alert>
              </div>
              <!-- <div v-if="accion != 'Mostrar'">          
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
              </div> -->
            
          <!-- </b-row> -->
        <b-row>
          <b-col class="text-center mb-3">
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
              <b-button squared 
                :disabled="estado_input"
              v-if="accion == 'Editar'" @click="validar()" variant="success">
              Actualizar / Registrar
            </b-button>
            <br>
          </b-col>
        </b-row>
      </b-card>
    
  </div>
</template>
<script>
export default {
  name: "tabs-docente-cv-experiencia-uni",
  props: {
    info_exp_docencia: {
    type: Array,
    required: true
    }
  },
  data() {
    return {
      estado_input: false,
      type: 'date',
      optionsInstitucion: [],
      currentTab: 0,
      tamaño_maximo_archivo:null,
      es_pdf:null,
      id_archivo: null,
      accion: "",
      accionLista:[],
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
      listaRegimenDedicacion:[
        {
          text:"Dedicacion a tiempo completo",
          value:"Dedicacion a tiempo completo",
        },
        {
          text:"Tiempo Parcial",
          value:"Tiempo Parcial",
        },
        {
          text:"Dedicación exclusiva",
          value:"Dedicación exclusiva",
        }
      ],
      listaCategoriaDocente:[
        {
          text:"Ordinario Principal",
          value:"Ordinario Principal",
        },
        {
          text:"Ordinario Asociado",
          value:"Ordinario Asociado",
        },
        {
          text:"Ordinario Auxiliar",
          value:"Ordinario Auxiliar",
        },
        {
          text:"Extraodinario",
          value:"Extraodinario",
        },
        {
          text:"Contratado",
          value:"Contratado",
        }
      ],
      listaDisciplina:[
        {
          text:"Titulo Profesional",
          value:"Titulo Profesional"
        },
        {
          text:"Segunda especialidad",
          value:"Segunda especialidad"
        }],
      expDocenciaForm: [
      {
        id: null,
        institucion: null,
        regimen_dedicacion: null,
        categoria_docente: null,
        fecha_inicio: null,
        fecha_fin:null,
        archivo_id:null,
        status_doc:null,
        file_doc:null,
        has_file:false,
        update_file:false,
        validation_file:false,
        remove :false,
      }],
      save:false,
      length_info_numero:0,
      grados:[],
      errors: {},
    }
  }, 
  created(){
    if(this.info_exp_docencia.length == 0){
      this.accion="Crear";
    } 
    else {
    this.accion = "Mostrar";
    this.addActualizar();
    }
    this.buscarInstTipo();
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
  remove(index){
    this.idx--;
    this.expDocenciaForm.splice(index, 1);
    this.$forceUpdate();
  },
  eliminar(item, index) {
            this.$bvModal
                .msgBoxConfirm("¿Estás seguro de querer eliminar el Registro?", {
                    title: "Eliminar Experiencia",
                    okVariant: "danger",
                    okTitle: "SI",
                    cancelTitle: "NO",
                    centered: true,
                })
                .then((value) => {
                    if (value) {
                        // Realizar la solicitud DELETE con Axios
                        console.log("Ingrese");
                        axios
                            .post(route("trabajador.eliminar-experiencia-docente", item))
                            .then((response) => {
                                // this.accion = "Mostrar";
                                var j = 0;
                                response.data.listaExperiencia.forEach(element => {
                                    this.expDocenciaForm[j].id = element.id;
                                    this.expDocenciaForm[j].remove = false;
                                    j++;
                                });
                                this.idx--;
                                this.expDocenciaForm.splice(index, 1);
                                this.show_mensaje(response.data.mensaje, response.data.status);
                                this.$emit('registro-completado',{numero:0,arreglo:this.expDocenciaForm});
                                this.$forceUpdate();

                            })
                            .catch((error) => {
                                this.$forceUpdate();
                                console.log("Error: " + error);
                            });
                    }
                });
        },
  onTabChange(newTab) {
      this.currentTab = newTab; // Actualizar el índice de la pestaña activa.
      if(this.expDocenciaForm[this.currentTab].id != null){
        this.accion = "Mostrar";
      }else{
        this.accion = "Editar";
      }
      console.log('Se cambió a la pestaña:', this.currentTab);
      // Realiza acciones adicionales según el índice de la pestaña activa (this.currentTab).
    },
  addActualizar(){
    this.expDocenciaForm.splice(0, 1);
    this.info_exp_docencia.forEach(element => {
      this.expDocenciaForm.push(
        {
        id: element.id,
        institucion: element.institucion,
        regimen_dedicacion: element.regimen_dedicacion,
        categoria_docente: element.categoria_docente,
        fecha_inicio: element.fecha_inicio,
        fecha_fin: element.fecha_fin,
        archivo_id:element.archivo_id,
        has_file:true,
        update_file:false,
        validation_file:true,
        remove:false,
        }
      );
      this.files.push(
        {
          file_doc :''
        }
      );
      this.accionLista.push(
        {
          accion :"Mostrar"
        }
      );
      this.idx++;
    });
  },
  add() {
    this.idx++;
    this.expDocenciaForm.push({
        id: null,
        institucion: null,
        regimen_dedicacion: null,
        categoria_docente: null,
        fecha_inicio: null,
        fecha_fin:null,
        archivo_id:null,
        update_file:false,
        has_file:false,
        validation_file:false,
        remove:true,
    });
    this.files.push({
        file_doc: null,
      }
    ),
    this.accionLista.push(
        {
          accion :"Editar"
        }
    );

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
    this.estado_input = true;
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
      else{
        this.estado_input = false;
      }
    } 
    else{
      this.estado_input = false;
    }
  },
  // institucion: null,
  //       regimen_dedicacion: null,
  //       categoria_docente: null,
  //       fecha_inicio: null,
  //       fecha_fin:null,
  validarCampos(){
    var j = 0;
    var state = false;
    console.log("Listo",this.expDocenciaForm);
    this.expDocenciaForm.forEach(element => {
      if(   !element.institucion  || element.institucion ==''
         || !element.regimen_dedicacion || element.regimen_dedicacion =='' 
         || !element.categoria_docente || element.categoria_docente == '' 
         || !element.fecha_inicio || element.fecha_inicio == ''
         || !element.fecha_fin || element.fecha_fin == ''||
         !this.expDocenciaForm[j].validation_file
         ){
          console.log("Falta validar");
          this.show_mensaje("Corregir en Experiencia "+(j+1),false)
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
    // console.log(this.expDocenciaForm);
    const json1 = JSON.stringify(this.expDocenciaForm);
    formData.append("experiencia", json1);
    axios
      .post(route("trabajador.cvexpdocentes.store"), formData)
      .then(response => {
        if(response.data.status){
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
          // console.log("Mi lista de estudios",response.data.listaEstudios);
          var j=0;
          console.log("Emitiii");
          this.$emit('registro-completado',{numero:0,arreglo:response.data.listaExperiencia});
          response.data.listaExperiencia.forEach(element => {
            this.expDocenciaForm[j].id =element.id;
            this.expDocenciaForm[j].archivo_id = element.archivo_id;
            this.expDocenciaForm[j].update_file = false;
            this.expDocenciaForm[j].remove = false;
            j++;
          });
          this.$forceUpdate();
          this.estado_input = false;
        }
      })
      .catch((error) => {
        this.$forceUpdate();
        this.estado_input = false;
        console.log("Error: " + error);
      });
  },
  async buscarInstTipo() {
      let me = this;
      me.optionsInstitucion = [];
      await axios
        .get(`api/inst_tipos/tipo-instituciones`)
        .then(function (response) {
          me.optionsInstitucion = response.data;
          me.is_loading = true;
        })
        .catch(function (error) {
          console.log(error);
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
    this.expDocenciaForm.forEach(element => {
      if(element.update_file){
        formData.append(`documentos[${i}]`, element.file_doc);
        i++;
      }
    });
    console.log(this.expDocenciaForm);
    const json1 = JSON.stringify(this.expDocenciaForm);
    formData.append("experiencia", json1);

    axios
      .post(route("trabajador.actualizar-exp-docente",18), formData)
      .then((response) => {
        this.accion = "Mostrar";
        console.log("Ingrese");
        var j = 0;
        this.$emit('registro-completado',{numero:0,arreglo:this.expDocenciaForm});
        response.data.listaExperiencia.forEach(element => {
            this.expDocenciaForm[j].id =element.id;
            this.expDocenciaForm[j].archivo_id = element.archivo_id;
            this.expDocenciaForm[j].update_file = false;
            this.expDocenciaForm[j].remove = false;
            j++;
        });
        this.show_mensaje(response.data.mensaje, response.data.status);
        
        this.$forceUpdate();
        this.estado_input = false;
        
      })
      .catch((error) => {
        this.$forceUpdate();
        this.estado_input = false;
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
    this.expDocenciaForm[i].status_doc = true;
    this.expDocenciaForm[i].file_doc = event.target.files[0];
    this.expDocenciaForm[i].has_file = true;
    this.expDocenciaForm[i].update_file = true;
    this.expDocenciaForm[i].validation_file = true;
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
</style>
