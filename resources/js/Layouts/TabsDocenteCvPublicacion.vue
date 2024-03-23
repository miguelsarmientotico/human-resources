<template>
  <div>
      <div v-if="this.is_loading == false" class="text-center d-flex justify-content-center">
        <b-spinner
          variant="danger"
          size="lg"
        ></b-spinner>
      </div>
      <b-card no-body>

        <b-alert show>Publicaciones y presentaciones más importante en los últimos 5 años – título, co-autores si lo hubiera donde fueron publicados y/o presentados, fecha de la publicación o presentación:</b-alert>
        <b-tabs v-model="currentTab" content-class="mt-3" @input="onTabChange"  pills card> 
          <div v-for="(input, i) in publicacionForm" :key="i">
            <b-tab :title="`Publicación #${i+1}`" active>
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
                  <!--INICIOOOOOOOO-->
                  <b-col cols="6">
                    <b-form-group 
                    label="Título"
                    :class="{ 'required': !input.titulo }"
                    :invalid-feedback="input.titulo ? null : 'Campo Título obligatorio'"
                    :state="(!input.titulo && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.titulo"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Titulo"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                    
                  </b-col>

                  <b-col cols="6">
                    <b-form-group 
                    label="co-autores"
                    :class="{ 'required': !input.co_autores }"
                    :invalid-feedback="input.co_autores ? null : 'Campo co-autores obligatorio'"
                    :state="(!input.co_autores && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.co_autores"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Co-Autores"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                    
                  </b-col>

                  <b-col cols="6">
                    <b-form-group 
                    label="DOI_URL"
                    :class="{ 'required': !input.DOI_URL }"
                    :invalid-feedback="input.DOI_URL ? null : 'Campo DOI_URL obligatorio'"
                    :state="(!input.DOI_URL && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.DOI_URL"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="DOI_URL"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>

                  <b-col cols="6">
                    <b-form-group label="Tipo Publicación" 
                    :class="{ 'required': !input.tipo_publicacion }"
                    :invalid-feedback="input.tipo_publicacion ? null : 'Campo Publicación obligatorio'"
                    :state="(!input.tipo_publicacion && save) ? false : true"
                    >
                      <b-form-select
                      v-model="input.tipo_publicacion"
                      size="sm"
                      :disabled="accion == 'Mostrar'"
                      :options="listTipoPublicacion"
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


                  <b-col cols="6">
                    <b-form-group id="input-group-21" label="Fecha de la Publicación" label-for="input-2"
                      
                      :class="{ 'required': !input.fecha }"
                      :invalid-feedback="input.fecha ? null : 'Campo Fecha obligatorio'"
                      :state="(!input.fecha && save) ? false : true"
                      >
                        <b-form-input
                          :id="`type-${type}`"
                          type="date"
                          v-model="input.fecha"
                          :disabled="accion == 'Mostrar'"
                          placeholder="Fijar fecha"
                          locale="es-ES"
                        ></b-form-input>
                        <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                  </b-form-group>
                  </b-col>

                   <b-col cols="6">
                    <b-form-group 
                    label="Editorial"
                    :class="{ 'required': !input.editorial }"
                    :invalid-feedback="input.editorial ? null : 'Editorial'"
                    :state="(!input.editorial && save) ? false : true"
                    >                     
                      <b-form-input
                      v-model="input.editorial"
                      :readonly="accion == 'Mostrar'"
                      class="input"
                      placeholder="Editorial"
                      autocomplete="off"
                      trim
                      ></b-form-input>
                      <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                                        
                    </b-form-group>
                  </b-col>
                </b-row>

                 

                <!--FINNN-->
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
            <template v-slot:tabs-end>
                <b-nav-item role="presentation"  
                @click="add" 
                href="#"
                >
                  Nueva Publicación <b-icon icon="plus-square"></b-icon>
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
              <b-button :disabled="estado_input" squared v-if="accion == 'Crear'" @click="validar()" variant="success"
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
              <b-button :disabled="estado_input" squared v-if="accion == 'Editar'" @click="validar()" variant="success">
              Actualizar / Registrar
            </b-button>
          </b-col>
        </b-row>
      </b-card>
    
  </div>
</template>
<script>
export default {
  name: "tabs-docente-cv-publicacion",
  props: {
    info_publicacion: {
    type: Array,
    required: true
    }
  },
  data() {
    return {
      estado_input: false,
      type: 'date',
      currentTab: 0,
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
      publicacionForm: [
      {
        id: null,
        titulo: null,
        co_autores: null,
        DOI_URL: null,
        tipo_publicacion: null,
        fecha: null,
        editorial:null,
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
      listTipoPublicacion:[
        {
          text:"Artículo",
          value:"articulo"
        },
        {
          text:"Libro",
          value:"libro"
        },
        {
          text:"Boletines",
          value:"boletines"
        },
        {
          text:"Póster",
          value:"poster"
        },
        {
          text:"Capitulo del libro",
          value:"Capitulo del libro"
        },
        {
          text:"Certificado de Congreso",
          value:"certificado de congreso"
        },
        {
          text:"Patente",
          value:"patente"
        },

      ],
      errors: {},
    }
  }, 
  created(){
    if(this.info_publicacion.length == 0){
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
  remove(index){
    this.idx--;
    this.publicacionForm.splice(index, 1);
    this.$forceUpdate();
  },
  eliminar(item, index) {
            this.$bvModal
                .msgBoxConfirm("¿Estás seguro de querer eliminar la publicación?", {
                    title: "Eliminar Publicación",
                    okVariant: "danger",
                    okTitle: "SI",
                    cancelTitle: "NO",
                    centered: true,
                })
                .then((value) => {
                    if (value) {
                        // Realizar la solicitud DELETE con Axios
                        axios
                            .post(route("trabajador.eliminar-publicacion-docente", item))
                            .then((response) => {
                                // this.accion = "Mostrar";
                                var j = 0;
                                response.data.listaPublicacion.forEach(element => {
                                    this.publicacionForm[j].id = element.id;
                                    this.publicacionForm[j].remove = false;
                                    j++;
                                });
                                this.idx--;
                                this.publicacionForm.splice(index, 1);
                                this.show_mensaje(response.data.mensaje, response.data.status);
                                this.$emit('registro-completado',{numero:5,arreglo:this.publicacionForm});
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
      if(this.publicacionForm[this.currentTab].id != null){
        this.accion = "Mostrar";
      }else{
        this.accion = "Editar";
      }
      console.log('Se cambió a la pestaña:', this.currentTab);
      // Realiza acciones adicionales según el índice de la pestaña activa (this.currentTab).
    },
  addActualizar(){
    this.publicacionForm.splice(0, 1);
    this.info_publicacion.forEach(element => {
      this.publicacionForm.push(
        {
        id: element.id,
        titulo: element.titulo,
        co_autores: element.co_autores,
        DOI_URL: element.DOI_URL,
        tipo_publicacion: element.tipo_publicacion,
        fecha: element.fecha,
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
      this.idx++;
    });
  },
  add() {
    this.idx++;
    this.publicacionForm.push({
        id: null,
        titulo: null,
        co_autores: null,
        DOI_URL: null,
        tipo_publicacion: null,
        fecha: null,
        archivo_id:null,
        update_file:false,
        has_file:false,
        validation_file:false,
        remove:true,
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
    this.estado_input=true;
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
        this.estado_input=false;
      }
    } 
    else{
      this.estado_input=false;
    }
    
  },

  validarCampos(){
    var j = 0;
    var state = false;
    this.publicacionForm.forEach(element => {
      if(!element.titulo || element.titulo ==''
         || !element.co_autores || element.co_autores =='' 
         || !element.DOI_URL || element.DOI_URL == '' 
         || !element.tipo_publicacion || element.tipo_publicacion == ''
         || !element.fecha || element.fecha == ''||
         !this.publicacionForm[j].validation_file
         ){
          this.show_mensaje("Corregir Publicación "+(j+1),false)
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
    const json1 = JSON.stringify(this.publicacionForm);
    formData.append("publicacion", json1);
    axios
      .post(route("trabajador.cvpublicacionesdocentes.store"), formData)
      .then(response => {
        if(response.data.status){
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
          // console.log("Mi lista de estudios",response.data.listaEstudios);
          var j=0;
          this.$emit('registro-completado',{arreglo:response.data.listaPublicacion,numero:5})
          response.data.listaPublicacion.forEach(element => {
            this.publicacionForm[j].id =element.id;
            this.publicacionForm[j].archivo_id = element.archivo_id;
            this.publicacionForm[j].update_file = false;
            this.publicacionForm[j].remove = false;
            j++;
          });
          this.$forceUpdate();
          this.estado_input=false;
          // console.log("Lista es ",this.publicacionForm);
        }
      })
      .catch((error) => {
        this.$forceUpdate();
        this.estado_input=false;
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
    this.publicacionForm.forEach(element => {
      if(element.update_file){
        formData.append(`documentos[${i}]`, element.file_doc);
        i++;
      }
    });
    const json1 = JSON.stringify(this.publicacionForm);
    formData.append("publicacion", json1);

    axios
      .post(route("trabajador.actualizar-publicacion-docente",18), formData)
      .then((response) => {
        this.accion = "Mostrar";
        console.log("Ingrese");
        var j = 0;
        this.$emit('registro-completado',{arreglo:response.data.listaPublicacion,numero:5})
        response.data.listaPublicacion.forEach(element => {
            this.publicacionForm[j].id =element.id;
            this.publicacionForm[j].archivo_id = element.archivo_id;
            this.publicacionForm[j].update_file = false;
            this.publicacionForm[j].remove = false;
            j++;
        });
        this.show_mensaje(response.data.mensaje, response.data.status);
        
        this.$forceUpdate();
        this.estado_input=false;
        
      })
      .catch((error) => {
        this.$forceUpdate();
        this.estado_input=false;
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
    this.publicacionForm[i].status_doc = true;
    this.publicacionForm[i].file_doc = event.target.files[0];
    this.publicacionForm[i].has_file = true;
    this.publicacionForm[i].update_file = true;
    this.publicacionForm[i].validation_file = true;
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
