<template>
  <div>
  <b-container >
      <div v-if="this.is_loading == false" class="text-center d-flex justify-content-center">
        <b-spinner
          variant="danger"
          size="lg"
        ></b-spinner>
      </div>
      <b-card v-if="this.is_loading == true"
        style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
        border-variant="secondary"
        header="Datos de Discapacidad"
        header-bg-variant="secondary"
        header-text-variant="white"
      >
        <!-- <h5 style="color: #64001D;">Datos para crear una discapacidad.</h5> -->
          <b-row>
            <b-col>
              <b-form-group id="input-group-23" label="Discapacidad:" label-for="input-23"
              :state="validar_discapacidadT"
              class="label"
              invalid-feedback="Debe seleccionar el tipo de discapacidad"
              >
              <b-form-select 
                  v-model="discapacidadForm.tipo_discapacidad_id" 
                  :options="tipo_discapacidades"
                  :disabled="accion == 'Mostrar'"
                  class="mt-0 input"
                  aria-describedby="input-live-feedback"
                  trim
                  >
                  <template v-slot:first>
                    <option :value="null" disabled>Seleccione discapacidad</option>
                  </template>
              </b-form-select>
            </b-form-group>
            </b-col>
          </b-row>
          <b-row v-if="accion == 'Crear' || accion == 'Editar' || has_file">
            <b-card-body class="text-center tw-justify-items-center">
              <div
                  class="border border-secondary rounded text-secondary m-3 p-3"
                  style="border-width: 3px !important"
                >
                <div v-if="has_file" 
                 class="m-0 text-light rounded container" style="text-align: center !important;"
                 >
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
                  <!-- <div style="margin-top:0.15rem;">
                     <span v-if="tamaño_maximo_archivo">
                        <b style="color: red;">Este archivo supero el limite permitido</b>
                     </span>
                  </div> -->
                </div>
                <div v-if="this.es_pdf == false">
                  <b-alert show variant="danger">(*) El archivo debe estar en formato PDF</b-alert>
                </div>              
                <div v-if="this.tamaño_maximo_archivo == false">
                  <b-alert show variant="danger">(*) El archivo no debe superar los 2 MB.</b-alert>
                </div>
                <div v-if="this.has_file == false">
                  <b-alert show variant="primary">Se debe subir un documento en formato PDF y no debe superar los 10 MB.</b-alert>
                </div>
                <!-- <div v-if="accion != 'Mostrar'">
                <b-form-group
                    :state="validar_declaracion_jurada"
                    invalid-feedback="Debe Aceptar los Términos y Condiciones"               
                >
                  <b-alert show variant="primary" class="text-left border rounded y m-3 p-3" size="sm">
                    <b-form-checkbox  v-model="discapacidadForm.desclaracion_jurada" size="sm" style="font-size: 14px; font-family: 'Poppins',
                    'Arial', 'Helvetica Neue', sans-serif; display: -webkit-box; -webkit-line-clamp: 2 !important;-webkit-box-orient: horizontal;
                    "><b>Importante: </b>Todos los datos consignados en este formulario, serán considerados con carácter de Declaración Jurada. Los datos que no registren, serán obviados de su legajo personal.</b-form-checkbox>
                  </b-alert>
                </b-form-group>
                </div> -->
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
  name: "tabs-discapacidades",
  props: {
     persona_id: Number,
     info_discapacidad: Object,
     rol: Number,
  },
  data() {
    return {
      discapacidad_id: null,
      accion: "",
      tipo_discapacidades: [],
      es_pdf:null,
      tamaño_maximo_archivo:null,
      flag_update_label_discapacidad:false,
      discapacidadForm:{
        tipo_discapacidad_id: null,
        tipo_documento_legajo_id: 3,
        persona_id: this.persona_id,
        desclaracion_jurada:null,
        documento_legajo_id:null,
        actualizar_archivo:false
      },
      files: {
        status_doc: null,
        file_doc: null,
      },
      state_registro:false,
      has_file: false,
      is_loading: false,
      flag_is_escalafon: false,
      state_check: null,
    };
  },
  beforeUpdate(){    
    if(this.discapacidadForm.desclaracion_jurada == undefined || this.discapacidadForm.desclaracion_jurada == false)
      this.state_check = false;
    if(this.discapacidadForm.desclaracion_jurada == true)
      this.state_check = true;    
    // console.log("this.legajoForm.desclaracion_jurada", this.state_check);
  },
  created() {
    
    if(!this.info_discapacidad || !this.info_discapacidad.id){
      this.accion = "Crear";
    }
    else{
      
      this.discapacidadForm = {
        tipo_discapacidad_id: this.info_discapacidad.tipo_discapacidad_id,
        tipo_documento_legajo_id: 3,
        documento_legajo_id:this.info_discapacidad.documento_legajo_id,
        persona_id: this.persona_id,
        actualizar_archivo:false
      };
      console.log("la discapacidad es "+ this.discapacidadForm.tipo_discapacidad_id);
      this.accion = "Mostrar";
      this.has_file = this.info_discapacidad.documento_legajo_id ? true : false;
    }
    this.buscarTipoDiscapacidad();
    this.is_loading = true;
  },
  computed: {
    validar_discapacidadT() {
      return (this.state_registro && this.discapacidadForm.tipo_discapacidad_id == null) ?  false : true;
    },
    validar_declaracion_jurada(){  
      return (this.state_check == false) ?  false : true;
    },
  },
  methods: {
    validar(){
      this.state_registro = true;   
      if(this.validar_discapacidadT == false)
        return;

      // if(this.validar_declaracion_jurada == false || this.validar_declaracion_jurada == null)
      //   return;
      // this.discapacidadForm.desclaracion_jurada == null;

      if(this.accion == "Crear" ){
        this.registrar();
      }
      else console.log("Debe subir archivo");      
      if(this.accion == "Editar"){
        this.actualizar();
      }
      else console.log("Debe subir archivo");
    },
    verNombreArchivo(event) {
      this.es_pdf = (event.target.files[0].type == "application/pdf") ? true : false
      this.tamaño_maximo_archivo = (event.target.files[0].size < 2000000) ? true : false; 
      if(this.es_pdf && this.tamaño_maximo_archivo){
        this.$forceUpdate();
        this.discapacidadForm.actualizar_archivo = true;
        this.files.file_doc = event.target.files[0];
        this.files.status_doc =  true;
        this.has_file = true;
      }
    },
    registrar(){
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      let formData = new FormData();
      formData.append("documento", this.files.file_doc);
      const json = JSON.stringify(this.discapacidadForm);
      formData.append("discapacidadForm", json);

      if(this.rol != 5){
        axios
        .post("escalafon/registrar-discapacidad", formData, config)
        .then((response) => {
          if(response.data.status){
            this.discapacidad_id = response.data.discapacidad_id;
            if(this.files.file_doc != null) this.has_file = true;
            this.flag_is_escalafon = true;
            this.$emit('flag_is_escalafon', this.flag_is_escalafon)
            this.accion = "Mostrar";
            this.show_mensaje(response.data.mensaje, response.data.status);
          }
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
      }else{
      axios
        .post("trabajador/registrar-discapacidad", formData, config)
        .then((response) => {
          if(response.data.status){
            this.discapacidad_id = response.data.discapacidad_id;
            if(this.files.file_doc != null) this.has_file = true;
            this.flag_update_label_discapacidad = true;
            this.$emit('flag_update_label_discapacidad', this.flag_update_label_discapacidad)
            this.accion = "Mostrar";
            this.show_mensaje(response.data.mensaje, response.data.status);
          }
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
      }
    },
    actualizar() {
      let id_discapacidad =  this.discapacidad_id == null ? this.info_discapacidad.id : this.discapacidad_id;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      let formData = new FormData();
      formData.append("documento", this.files.file_doc);
      const json = JSON.stringify(this.discapacidadForm);
      formData.append("discapacidadForm", json);

      if(this.rol != 5){
        axios
        .post(route("escalafon.actualizar_discapacidad", id_discapacidad), formData, config)
        .then((response) => {
          if(this.files.file_doc != null) this.has_file = true;
          this.accion = "Mostrar";
          this.flag_is_escalafon = true;
          this.$emit('flag_is_escalafon', this.flag_is_escalafon)
          this.show_mensaje(response.data.mensaje, response.data.status);
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
      }else{
        axios
        .post(route("trabajador.actualizar_discapacidad", id_discapacidad), formData, config)
        .then((response) => {
          if(this.files.file_doc != null) this.has_file = true;
          this.accion = "Mostrar";
          this.flag_update_label_discapacidad = true;
          this.$emit('flag_update_label_discapacidad', this.flag_update_label_discapacidad)
          this.show_mensaje(response.data.mensaje, response.data.status);
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
      }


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
    limpiar() {
      this.discapacidadForm.tipo_discapacidad_id = null;
      this.files.status_doc = null;
      this.files.file_doc = null;
    },
    async buscarTipoDiscapacidad() {
      let me = this;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      let formData = new FormData();
      const json = JSON.stringify(this.discapacidadForm);
      console.log(json);
      formData.append("discapacidadForm", json);
        // console.log("discapcidad seleccionada",);
      if(this.rol != 5){
        await axios
          .post(`api/disc_tipos/tipo-discapacidades`,formData,config)
          .then(function (response) {
            me.tipo_discapacidades = response.data;
          })
          .catch(function (error) {
            console.log(error);
          });
      }else{
        await axios
          .post(`api/disc_tipos/temp_tipo-discapacidades`,formData,config)
          .then(function (response) {
            me.tipo_discapacidades = response.data;
          })
          .catch(function (error) {
            console.log(error);
          });
      }
    },
    showDocument() {
      let id_discapacidad =  this.discapacidad_id == null ? this.info_discapacidad.id : this.discapacidad_id;
      if(this.rol!=5){
        window.open(process.env.MIX_APP_URL + `api/discapacidades/show/${id_discapacidad}`,
          "_blanck"
      );
      }else{
        window.open(process.env.MIX_APP_URL + `api/discapacidades_trabajador/show/${id_discapacidad}`,
          "_blanck"
      );
      }
      
    },
  },
};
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