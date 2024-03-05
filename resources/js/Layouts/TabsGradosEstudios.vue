<template>
  <div>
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
        header="Datos del Estudio"
        header-bg-variant="secondary"
        header-text-variant="white"
      >
        <!-- <h5 style="color: #64001D;">Datos del estudio</h5> -->
            <b-row>
              <b-col cols="4">
                <b-form-group label-size="sm" id="input-group-19" label="Grados Academicos:" label-for="input-2"
                :state="validar_grado"
                class="label"
                invalid-feedback="Debe seleccionar el grado académico"
                >
                  <b-form-select
                    v-model="estudioForm.grado_id"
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
                </b-form-group>
              </b-col>
              <b-col >
                <b-form-group label-size="sm" id="input-group-20" label="Descripcion del Estudio Realizado:" label-for="input-2"
                :state="validar_descripcionG"
                class="label"
                invalid-feedback="Debe ingresar la descripción"
                >
                  <b-form-input
                    id="input-2"
                    v-model="estudioForm.descripcion_grado"
                    size="sm"
                    class="input"
                    placeholder="Ingrese descripcion del grado"
                    :formatter="formatter"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    trim
                  ></b-form-input>
                </b-form-group>
              </b-col>
              
            </b-row>
            <b-row v-if=" this.estudioForm.grado_id <= 4  && this.estudioForm.grado_id != null ">
                <b-col>
                  <b-form-group label="Departamento:"
                    class="label">
                        <b-form-select 
                          v-model="form.departamentoN" 
                          :options="optionDepartamentoN"
                          class="input mt-0"
                          trim
                          >
                        </b-form-select>
                    </b-form-group>
                </b-col>
                <b-col>
                  <b-form-group label="Provincia:"
                      class="label">
                          <b-form-select 
                            v-model="form.provinciaN" 
                            :options="optionProvinciaN"
                            class="input mt-0"
                            trim
                            >
                          </b-form-select>
                      </b-form-group>
                </b-col>
                <b-col>
                  <b-form-group label="Distrito:"
                      class="label">
                          <b-form-select 
                            v-model="form_nacimiento.ubigeo_id" 
                            :options="optionDistritoN"
                            class="input mt-0"
                            trim
                            >
                          </b-form-select>
                      </b-form-group>                
                </b-col>                    
            </b-row>
            <b-row>
              <b-col cols="4">
                <b-form-group label-size="sm" id="input-group-21" label="Fecha de Obtención:" label-for="input-2"
                :state="validar_fechaO"
                class="label"
                invalid-feedback="Fije la fecha de obtencion"  
                >
                  <!-- <b-form-datepicker
                    v-model="estudioForm.fecha_obtencion"
                    class="mb-2 input"
                    :disabled="accion == 'Mostrar'"
                    placeholder="Fijar fecha"
                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                    trim
                    id="datepicker-dateformat2"
                    locale="es-ES"
                    >
                    </b-form-datepicker> -->
                    <div>
                      <b-form-input
                        :id="`type-${type}`"
                        type="date"
                        v-model="estudioForm.fecha_obtencion"
                        :disabled="accion == 'Mostrar'"
                        placeholder="Fijar fecha"
                        locale="es-ES"
                        trim
                      ></b-form-input>
                    </div>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group label-size="sm" id="input-group-21" label="Institucion:" label-for="input-2"
                :state="validar_institucion"
                class="label"
                invalid-feedback="Debe seleccionar la institucion"  
                >
                  <!-- <b-form-select
                    v-model="estudioForm.institucion_id"
                    size="sm"
                    class="mt-0 input"
                    :disabled="accion == 'Mostrar'"
                    :options="optionsInstitucion"
                    trim
                    >
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione institución</option>
                    </template>
                  </b-form-select> -->
                  <v-select
                      size="sm"
                      v-model="estudioForm.institucion_id"
                      :options="optionsInstitucion"
                      class="input"
                      style="border-radius:8px;"
                      label="text"
                      value="value"
                      :reduce="(institucion) => institucion.value"
                      placeholder="Búsqueda por nombre de la institución"
                      :disabled="accion == 'Mostrar'"
                      trim
                  />
                </b-form-group>
              </b-col>
            </b-row>
            <b-row v-if=" this.estudioForm.grado_id > 4 && this.estudioForm.grado_id != null ">
              <b-col>
              <b-form-group label-size="sm" id="input-group-19" label="Validado por Sunedu:" label-for="input-2"
              class="label"
              invalid-feedback="Debe seleccionar SI/NO"                
              >
                <b-form-radio
                  v-model="estudioForm.validado_sunedu"
                  :disabled="accion == 'Mostrar'"
                  :value="true"
                  trim
                  style="color: #3b3342;"
                  ><span style="font-weight: 100 !important;
                      font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                    ">Si</span>
                </b-form-radio>
                <b-form-radio
                  v-model="estudioForm.validado_sunedu"
                  :disabled="accion == 'Mostrar'"
                  :value="false"
                  trim
                  style="color: #3b3342;"
                  ><span style="font-weight: 100 !important;
                      font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                    ">No</span>
                </b-form-radio>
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
                  <b-alert show variant="danger">(*) El archivo no debe superar los 20 MB.</b-alert>
                </div>
                <div v-if="this.has_file == false">
                  <b-alert show variant="danger">(*) Se debe subir un documento en formato PDF y no debe superar los 10 MB.</b-alert>
                </div>
                <!-- <div v-if="accion != 'Mostrar'">
                <b-form-group
                    :state="validar_declaracion_jurada"
                    invalid-feedback="Debe Aceptar los Términos y Condiciones"               
                >
                  <b-alert show variant="primary" class="text-left border rounded y m-3 p-3" size="sm">
                    <b-form-checkbox  v-model="estudioForm.desclaracion_jurada" size="sm" style="font-size: 14px; font-family: 'Poppins',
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
  name: "tabs-grados-estudios",
  props: {
    persona_id: Number,
    info_estudio: Object,
    institucion_ubigeos: Object,
    rol: Number,
  },
  data() {
    return {
      type: 'date',
      estudio_id: null,
      accion: "",
      grados: [],
      tamaño_maximo_archivo:null,
      es_pdf:null,
      optionsInstitucion: [],
      flag_update_label_estudio:false,
      estudioForm:{
          grado_id: 1,
          descripcion_grado: null,
          institucion_id: null,
          fecha_obtencion: null,
          validado_sunedu: null,
          tipo_documento_legajo_id: 4,
          persona_id: this.persona_id,
          desclaracion_jurada:null,
          actualizar_archivo:false,
          documento_legajo_id:null,
      },
      files: {
        status_doc: null,
        file_doc: null,
      },
      optionsNivelIdioma:[
        { value: '1', text: 'BÁSICO' },
        { value: '2', text: 'INTERMEDIO' },
        { value: '3', text: 'AVANZADO' },
      ],
      optionPais:[
        { value: 'PERÚ', text: 'PERÚ' },
        { value: 'CHILE', text: 'CHILE' },
        { value: 'COLOMBIA', text: 'COLOMBIA' },
        { value: 'BRASIL', text: 'BRASIL' },
        { value: 'PARAGUAY', text: 'PARAGUAY' },
        { value: 'VENEZUELA', text: 'VENEZUELA' },
        { value: 'BOLIVIA', text: 'BOLIVIA' },
      ],
      optionsSINO:[
        { value: true, text: 'SI' },
        { value: false, text: 'NO' },
      ],
      state_registro: false,
      has_file: false,
      is_loading: false,
      flag_is_escalafon: false,
      flag_mostrar_sunedu: null,
      isRequisito:"",
      optionDepartamentoN:[],
      optionProvinciaN:[],
      optionDistritoN: [],
      form: {
        // paisN: "PERU",
        departamentoN: null,
        provinciaN: null,
      },
      form_nacimiento: {
        ubigeo_id: null,
      },
      state_check: null,
    };
  },
  beforeUpdate(){    
    if(this.estudioForm.desclaracion_jurada == undefined || this.estudioForm.desclaracion_jurada == false)
      this.state_check = false;
    if(this.estudioForm.desclaracion_jurada == true)
      this.state_check = true;    
    // console.log("this.legajoForm.desclaracion_jurada", this.state_check);
  },
  created() {    
    
    this.isRequisito = false;
    this.loadDepartamentos();
    // this.buscarTipoGrados();
    // this.buscarInstTipoId(this.estudioForm.grado_id)
    console.log("institucion_ubigeos", this.institucion_ubigeos);

    if(!this.info_estudio || !this.info_estudio.id){
      this.accion = "Crear";
    } else {
      // debugger;
      // this.buscarInstTipoId(this.info_estudio.grado_id)
      this.estudioForm = {
        grado_id: this.info_estudio.grado_id,
        descripcion_grado: this.info_estudio.escuela_grado,
        institucion_id: this.info_estudio.institucion_id,
        fecha_obtencion: this.info_estudio.fecha_obtencion,
        validado_sunedu: this.info_estudio.validado_sunedu,
        tipo_documento_legajo_id: 4,
        documento_legajo_id:this.info_estudio.documento_legajo_id,
        persona_id: this.persona_id,
        actualizar_archivo:false
      };
      this.form.departamentoN = this.institucion_ubigeos.departamento;
      this.form.provinciaN = this.institucion_ubigeos.provincia;
      this.form_nacimiento = {
        ubigeo_id: this.institucion_ubigeos.distrito,
      }
      
      console.log("institicion", this.info_estudio);
      this.has_file = this.info_estudio.documento_legajo_id ? true : false;
      this.accion = "Mostrar";
      // this.buscarInstTipoId(this.info_estudio.grado_id);
    }
    this.buscarTipoGrados();
    this.is_loading = true;
  },
  // watch: {
  //   "estudioForm.grado_id" (val){
  //     this.buscarInstTipoId(val);
  //     this.estudioForm.institucion_id = "";
  //     if(val == 1 || val == 2 ||val == 3 || val == 4)
  //       this.flag_mostrar_sunedu = false;
  //     else  
  //       this.flag_mostrar_sunedu = true;
  //     // this.optionsInstitucion = [];
  //   },
  //   // "estudioForm.grado_id" (val){
  //   // }
  // },
  watch: {
    
    "form.departamentoN" (val) {
      if (val != null) {
        console.log("val de departamento", val);
        this.loadProvinciasN(val);
        if(this.accion == 'Crear' || this.accion == 'Editar'){
          this.form.provinciaN = null;
          this.form_nacimiento.ubigeo_id = null;
        }
      }


    },
    "form.provinciaN" (val) {
      console.log("val de provinciaN", val);
      if (val != null) {
        this.loadDistritosN(val);
        if(this.accion == 'Crear' || this.accion == 'Editar'){
          this.form_nacimiento.ubigeo_id = null;
        }
      }
    },
    "form_nacimiento.ubigeo_id" (val) {
      console.log("val de distrito", val);
      if(val != null){
        this.buscarInstTipoId(val);
      }
    },
    "estudioForm.grado_id" (val){
      if(this.estudioForm.grado_id>3){
        this.buscarInstTipoId(val);
      }
    },
  },
  computed: {
    validar_grado() {
      console.log("this.estudioForm.grado_id", this.estudioForm.grado_id);
      return (this.state_registro && this.estudioForm.grado_id == null) ?  false : true;
    },
    validar_descripcionG() {
      if(this.state_registro)
        return (this.estudioForm.descripcion_grado == null) ? false : this.estudioForm.descripcion_grado.length > 0 && this.estudioForm.descripcion_grado.length <= 100;
      return (this.estudioForm.descripcion_grado == null) ? null : this.estudioForm.descripcion_grado.length > 0 && this.estudioForm.descripcion_grado.length <= 100;
    },
    // validar_sunedu() {
    //   return (this.state_registro && this.estudioForm.validado_sunedu == null) ?  false : true;
    // },
    validar_institucion() {
      return (this.state_registro && this.estudioForm.institucion_id == null) ?  false : true;
    },
    validar_fechaO() {
      return (this.state_registro && this.estudioForm.fecha_obtencion == null) ?  false : true;
    },
    validar_declaracion_jurada(){  
      return (this.state_check == false) ?  false : true;
    },
  },
  methods: {
    validar(){
      this.state_registro = true;

      if(this.validar_grado == false || this.validar_descripcionG == false || 
        //  this.validar_sunedu == false ||
         this.validar_institucion == false || this.validar_fechaO == false)
        return;

      // if(this.validar_declaracion_jurada == false || this.validar_declaracion_jurada == null)
      //   return;
      // this.estudioForm.desclaracion_jurada == null;
      if(this.estudioForm.grado_id){

      }
      
      
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      let mensaje="";
      let formData = new FormData();
      const json = JSON.stringify(this.estudioForm);
      formData.append("estudioForm", json);
       axios
       .post(`api/grad_tipos_academicos/temp_requisitos-grados`, formData, config)
        .then((response) => {
         
          console.log("lala",response);
          this.isRequisito = response.data.isResponse;
          if(this.isRequisito == "true"){
            if(this.accion == "Crear" && this.has_file == true){
                    this.registrar();
                  }
            else console.log("Debe subir archivo");      
            if(this.accion == "Editar" && this.has_file == true){
                      this.actualizar();
                    }
            else console.log("Debe subir archivo"); 
          }else{
            
            mensaje = response.data.mensaje;
            this.showMsgBoxTwo(mensaje);
            console.log("Le falta Requisito");
          }
          
        })
        .catch((error) => {
          console.log(error);
        });
          // console.log("Es requisito",this.isRequisito);
      
         
   
         
    },
    formatter (value, event) {
      // return String(value).substring(0,50).toUpperCase();
      const {
        target: {
          selectionEnd,
          selectionStart
        }
      } = event

      setTimeout(() => {
        event.target.selectionStart = selectionStart;
        event.target.selectionEnd = selectionEnd;
      })

      return value.replace(/\s+/g, ' ').toUpperCase();
    },
    isText (event) {
      if (!/^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$/g.test(event.key) || event.key === '.') return event.preventDefault();
    },
    verNombreArchivo(event) {
      console.log("cargando datos nombre");
      this.es_pdf = (event.target.files[0].type == "application/pdf") ? true : false
      //console.log("tamanio de la aplicacion", event.target.files[0].size);
      console.log("cargando datos tamanio", event.target.files[0].size);
      this.tamaño_maximo_archivo = (event.target.files[0].size < 60000000) ? true : false; 
      if(this.es_pdf && this.tamaño_maximo_archivo){
        this.$forceUpdate();

        this.estudioForm.actualizar_archivo = true;
        this.files.file_doc = event.target.files[0];
        this.files.status_doc =  true;
        this.has_file = true;
      }
    },
    showMsgBoxTwo(nombre) {
        this.boxTwo = ''
        this.$bvModal.msgBoxConfirm('Falta requisito de grado academico anterior'+ nombre, {
          title: '',
          size: 'sm',
          buttonSize: 'sm',
          okVariant: 'danger',
          okTitle: 'OK',
          cancelTitle: 'CANCELAR',
          footerClass: 'p-2',
          hideHeaderClose: true,
          centered: true
        })
          .then(value => {
            this.boxTwo = value
          })
          .catch(err => {
            // An error occurred
          })
      },
    requisitosGrados(){
  
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      let formData = new FormData();
      const json = JSON.stringify(this.estudioForm);
      formData.append("estudioForm", json);
       axios
          .post(`api/grad_tipos_academicos/temp_requisitos-grados`,formData,config)
          .then(function (response) {
          })
          .catch(function (error) {
            console.log(error);
          });  
    },
    registrar(){
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      console.log("registrar2");
      let formData = new FormData();
      formData.append("documento", this.files.file_doc);
      const json = JSON.stringify(this.estudioForm);
      formData.append("estudioForm", json);
      if(this.rol!=5){
        console.log("registrar");
           axios
        .post("escalafon/registrar-grados-estudio", formData, config)
        .then((response) => {
          if(response.data.status){
            this.estudio_id = response.data.estudio_id;
            if(this.files.file_doc != null) this.has_file = true;
            this.flag_is_escalafon = true;
            this.$emit('flag_is_escalafon', this.flag_is_escalafon)
            this.accion = "Mostrar";  
            this.show_mensaje(response.data.mensaje, response.data.status);
            setTimeout(location.reload(), 500);
          }
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
      }else{
            axios
        .post("trabajador/registrar-grados-estudio", formData, config)
        .then((response) => {
          if(response.data.status){
            this.estudio_id = response.data.estudio_id;
            if(this.files.file_doc != null) this.has_file = true;
            this.flag_update_label_estudio = true;
            this.$emit('flag_update_label_estudio', this.flag_update_label_estudio)
            this.accion = "Mostrar";  
            this.show_mensaje(response.data.mensaje, response.data.status);
            setTimeout(location.reload(), 500);
          }
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
      }
   
    },
    actualizar() {
      let id_estudio =  this.estudio_id == null ? this.info_estudio.id : this.estudio_id;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      let formData = new FormData();
      formData.append("documento", this.files.file_doc);
      const json = JSON.stringify(this.estudioForm);
      formData.append("estudioForm", json);

      if(this.rol!=5){
         axios
        .post(route("escalafon.actualizar_grado_estudio", id_estudio), formData, config)
        .then((response) => {
          if(this.files.file_doc != null) this.has_file = true;
          this.accion = "Mostrar";
          this.flag_is_escalafon = true;
          this.$emit('flag_is_escalafon', this.flag_is_escalafon)
          this.show_mensaje(response.data.mensaje, response.data.status);
          setTimeout(location.reload(), 500);
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
      }else{
         axios
        .post(route("trabajador.actualizar_grado_estudio", id_estudio), formData, config)
        .then((response) => {
          if(this.files.file_doc != null) this.has_file = true;
          this.accion = "Mostrar";
          this.flag_update_label_estudio = true;
          this.$emit('flag_update_label_estudio', this.flag_update_label_estudio)
          this.show_mensaje(response.data.mensaje, response.data.status);
          setTimeout(location.reload(), 500);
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
        this.estudioForm.grado_id = null;
        this.estudioForm.descripcion_grado = null;
        this.estudioForm.institucion_id = null;
        this.estudioForm.fecha_obtencion = null;
        this.estudioForm.validado_sunedu = null;
        this.files.status_doc = null;
        this.files.file_doc = null;
    },
    async buscarTipoGrados() {
      let me = this;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      me.optionsInstitucion = [];
      let formData = new FormData();
      const json = JSON.stringify(this.estudioForm);
      formData.append("estudioForm", json);
      if(this.rol != 5){
      await axios
        .post(`api/grad_tipos_academicos/tipo-grados-academicos`,formData,config)
        .then(function (response) {
          me.grados = response.data;
          me.is_loading = true;
        })
        .catch(function (error) {
          console.log(error);
        });
      }else{
         await axios
          .post(`api/grad_tipos_academicos/temp_tipo-grados-academicos`,formData,config)
          .then(function (response) {
            me.grados = response.data;
          })
          .catch(function (error) {
            console.log(error);
          });
      }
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
    async buscarInstTipoId(id) {
      let grado_id = this.estudioForm.grado_id;
      let ubigeo = (grado_id > 3) ? null : id;      
      let me = this;
      await axios
        // .get(`api/inst_tipos/tipo-instituciones`)
        .get(`api/inst_tipos/${grado_id}/${ubigeo}/tipo-instituciones`)
        .then(function (response) {
          me.optionsInstitucion = response.data;
          me.is_loading = true;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
    async loadDepartamentos() {
      await axios
        .get(`api/ubigeos/departamentos`)
        .then(response => {
          this.optionDepartamentoN = response.data;
        })
        .catch(error => {
          console.log(error);
        });

      // if (localStorage.getItem('departamento')) {
      //   try {
      //     this.optionDepartamentoN = JSON.parse(localStorage.getItem('departamento'));
      //   } catch(e) {
      //     localStorage.removeItem('departamento');
      //   }
      // }
    },
    async loadProvinciasN(departamento_id) {
      await axios
        .get(`api/ubigeos/${departamento_id}/provincias`)
        .then(response => {
          this.optionProvinciaN = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadDistritosN(provincia_id) {
      await axios
        .get(`api/ubigeos/${provincia_id}/distritos`)
        .then(response => {
          this.optionDistritoN = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async showDocument() {
      let id_estudio =  this.estudio_id == null ? this.info_estudio.id : this.estudio_id;
      if(this.rol!=5){
        // await axios
        // .get(`api/estudios/show/${id_estudio}`)
        //   .then(response => {
        //     console.log(response.data);
        //     window.open(process.env.MIX_APP_URL_SHOW + response.data,
        // "_blanck");
        //   })
        // .catch(error => {
        //   console.log(error);
        // });
        window.open(process.env.MIX_APP_URL + `api/grados/show/${id_estudio}`,
          "_blanck"
      );
        // window.open(process.env.MIX_APP_URL+ `api/estudios/show/${id_estudio}`,
        // "_blanck");
          // console.log("show",process.env.MIX_APP_URL_SHOW);
          // console.log(process.env.MIX_APP_URL+ `api/estudios/show/${id_estudio}`);
          // const url = process.env.MIX_APP_URL + value;
          // window.location.href = url;

      }else{
        // await axios
        // .get(`api/estudios_trabajador/show/${id_estudio}`)
        //   .then(response => {
        //     console.log(response.data);
            
        //      let params = '/storage/app/';
        //     window.open(process.env.MIX_APP_URL_SHOW+encodeURIComponent(params)+response.data,
        // "_blanck");
        //   })
        // .catch(error => {
        //   console.log(error);
        // });

         window.open(process.env.MIX_APP_URL + `api/grados_trabajador/show/${id_estudio}`,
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