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
          :header="`Datos de la Capacitación`"
          header-bg-variant="secondary"
          header-text-variant="white"
        >
                <!-- <h5 style="color: #64001D;">Datos del Idioma {{ tipo }}</h5> -->
          <b-row>
              <b-col cols="6">
                <b-form-group id="input-group-20" label="Nombre de la Capacitación" label-for="input-2"
                :class="{ 'required': !ticsForm.tipo_tics }"
                :invalid-feedback="ticsForm.tipo_tics ? null : 'Nombre de la capacitación es obligatorio'"
                :state="(!ticsForm.tipo_tics && save) ? false : true"
                
                >
                  <b-form-input
                    id="input-2"
                    v-model="ticsForm.tipo_tics"
                    class="input"
                    placeholder="Ingrese Nombre"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    trim
                    :state="validar_input(ticsForm.tipo_tics)"
                  ></b-form-input>
                  <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span> 
                </b-form-group>
              <!-- <b-form-group id="input-group-23" label="Tics" label-for="input-23"
                    :state="validar_idiomaT"
                    class="label"
                    invalid-feedback="Debe seleccionar el tipo de TICs"
                    >
                        <b-form-select 
                            v-model="ticsForm.tipo_tics" 
                            :options="optionsTipoTics"
                            :disabled="accion == 'Mostrar'"
                            class="mt-0 input"
                            trim
                            >
                            <template v-slot:first>
                                <option :value="null" disabled>Seleccione tics</option>
                            </template>
                        </b-form-select>
              </b-form-group> -->
              </b-col>
    
              <b-col cols="6">
                  <b-form-group id="input-group-23" label="Nivel" label-for="input-23"
                  >
                  <b-row class="no-gutters">
                    <b-col cols="10">
                        <b-form-select 
                            v-model="ticsForm.nivel_tics" 
                            :options="optionsNivelTics" 
                            :disabled="accion === 'Mostrar'"
                            class="mt-0 input"
                            trim
                            filter
                        >
                            <template v-slot:first>
                                <option :value="null" disabled>Seleccione</option>
                            </template>
                        </b-form-select>
                    </b-col>
                    <b-col cols="2" class="d-flex align-items-end">
                        <button :disabled="accion === 'Mostrar'" @click="deseleccionarOpcion" class="btn btn-secondary">X</button>
                    </b-col>
                </b-row>
                  </b-form-group>
              </b-col>
                <!-- <b-col cols="2">
                    <b-form-group
                        label="¿ Presenta certificado ?"
                        class="label"
                        invalid-feedback="Certificado" 
                      >
                        <b-form-checkbox
                          id="docenteInvestigador"
                          v-model="ticsForm.certificado"
                          :readonly="accion == 'Mostrar'"
                          class="mt-1" 
                          :aria-describedby="'tipoParticipacionHelpText'"
                        >
                        Si/No
                        </b-form-checkbox>
                    </b-form-group>
                  </b-col> -->
                  <b-col cols="6">
                    <b-form-group  id="input-group-21" label="Fecha de Emisión:" label-for="input-2"
                    :class="{ 'required': !ticsForm.fecha_emision }"
                    :invalid-feedback="ticsForm.fecha_emision ? null : 'Fecha emisión es obligatorio'"
                    :state="(!ticsForm.fecha_emision && save) ? false : true"       
                    >
                        <b-form-input
                          :id="`type-${type}`"
                          type="date"
                          v-model="ticsForm.fecha_emision"
                          :disabled="accion == 'Mostrar'"
                          placeholder="Fijar fecha"
                          locale="es-ES"
                          :state="validar_input(ticsForm.fecha_emision)"
                          pattern="\d{2}/\d{2}/\d{4}" 
                          maxlength="8"
                          trim
                        ></b-form-input>
                        <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span> 
                    </b-form-group>
                  </b-col>

              <b-col cols="6">
                  <b-form-group id="input-group-23" label="Centro de Estudios" label-for="input-23"
                    :class="{ 'required': !ticsForm.centro_estudio_id }"
                    :invalid-feedback="ticsForm.centro_estudio_id ? null : 'Centro de estudios es obligatorio'"
                    :state="(!ticsForm.centro_estudio_id && save) ? false : true"             
                  >
                  <v-select
                      v-model="ticsForm.centro_estudio_id"
                      :options="optionsInstitucion"
                      label="text"
                      value="value"
                      :reduce="(intitucion) => intitucion.value"
                      placeholder="Búsqueda por nombre de institución"
                      :disabled="accion == 'Mostrar'"
                      class="mt-0 input"
                      size="sm"
                      :state="validar_input(ticsForm.centro_estudio_id)"
                      trim
                  />
                    <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                  </b-form-group>
              </b-col>

              <b-col cols="6">
                  <b-form-group id="input-group-23" label="Lugar de obtención" label-for="input-23"
                    :class="{ 'required': !ticsForm.pais_estudio_id }"
                    :invalid-feedback="ticsForm.pais_estudio_id ? null : 'Lugar de obtención es obligatorio'"
                    :state="(!ticsForm.pais_estudio_id && save) ? false : true"                  
                  >
                  <!-- <template #label>
                    Lugar de obtención
                    <span style="position: absolute; top: 0; right: 0; color: rgb(73, 77, 17); font-size: 12px;">
                        <i class="fa fa-question-circle" style="color: rgb(73, 77, 17);"></i> 
                    </span>
                </template> -->
                  <v-select
                      v-model="ticsForm.pais_estudio_id"
                      :options="optionPais"
                      label="text"
                      value="id"
                      :reduce="(pais) => pais.id"
                      placeholder="Búsqueda del Pais"
                      :disabled="accion == 'Mostrar'"
                      class="mt-0 input"
                      size="sm"
                      style="border-radius:8px;"
                      trim
                  />
                  <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                  <!-- <span style="position: absolute; top: 10px; right: 20px; color: rgb(73, 77, 17); font-size: 12px;">
                    <i class="fa fa-question-circle" style="color: rgb(73, 77, 17);"></i> 
                  </span> -->
                  </b-form-group>
              </b-col>

             <b-col cols="3" >
                <b-form-group  id="input-group-20" label="Número Creditos" label-for="input-2"
                class="label"
                invalid-feedback="Debe ingresar número de creditos"
                >
                  <b-form-input
                    id="input-2"
                    v-model="ticsForm.creditos"
                    class="input"
                    placeholder="Ingrese creditos"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    @keydown="soloNumeros"
                    trim
                  ></b-form-input>
                </b-form-group>
              </b-col>
                 <b-col cols="3" >
                <b-form-group  id="input-group-20" label="Número Horas:" label-for="input-2"
                class="label"
                invalid-feedback="Debe ingresar número de horas"
                >
                  <b-form-input
                    id="input-2"
                    v-model="ticsForm.nro_horas"
                    class="input"
                    placeholder="Ingrese horas"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    @keydown="soloNumeros"
                    trim
                  ></b-form-input>
                </b-form-group>
              </b-col>
            <b-col cols="6">
                <b-form-group  id="input-group-21" label="Fecha de Inicio:" label-for="input-2"
                class="label"
                invalid-feedback="Fije la fecha de obtencion"  
                >
                    <b-form-input
                      :id="`type-${type}`"
                      type="date"
                      v-model="ticsForm.fecha_inicio"
                      :disabled="accion == 'Mostrar'"
                      placeholder="Fijar fecha"
                      locale="es-ES"
                      trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col cols="6">
                <b-form-group  id="input-group-21" label="Fecha Fin:" label-for="input-2"
                class="label"
                invalid-feedback="Fije la fecha Fin"  
                >
                    <b-form-input
                      :id="`type-${type}`"
                      type="date"
                      v-model="ticsForm.fecha_fin"
                      :disabled="accion == 'Mostrar'"
                      placeholder="Fijar fecha"
                      locale="es-ES"
                      trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
          
              

            
            </b-row>
            <div>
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
                      <b-alert show variant="danger">(*) El archivo no debe superar los 2 MB.</b-alert>
                    </div>
                    <div v-if="this.has_file == false">
                      <b-alert show variant="danger">(*) Se debe subir un documento en formato PDF y no debe superar los 10 MB.</b-alert>
                    </div>
                    
                </b-card-body>
              </b-row>
            </div>
            <b-col cols="12" class="d-flex justify-content-center">
              <!-- AQUI UN PROGRESS BAR INFINITO -->
              <b-spinner v-if="this.load" variant="primary" ></b-spinner>
              <br><br>
            </b-col>
            <!-- <div v-if="accion != 'Mostrar'" class="text-center tw-justify-items-center">
              <b-form-group
                :state="validar_declaracion_jurada"
                invalid-feedback="Debe Aceptar los Términos y Condiciones"               
              >
                <b-alert show variant="primary" class="text-left border rounded y m-3 p-3" size="sm">
                  <b-form-checkbox  
                  v-model="ticsForm.desclaracion_jurada" 
                  size="sm" 
                  style="font-size: 14px; font-family: 'Poppins',
                  'Arial', 'Helvetica Neue', sans-serif; display: -webkit-box; -webkit-line-clamp: 2 !important;-webkit-box-orient: horizontal;
                  "><b>Importante: </b>Todos los datos consignados en este formulario, serán considerados con carácter de Declaración Jurada. Los datos que no registren, serán obviados de su legajo personal.</b-form-checkbox>
                </b-alert>
              </b-form-group>
            </div> -->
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
    name: "tabs-tics",
    props: {
       persona_id: Number,
       info_tics: Object,
       rol: Number,
       principal: Boolean,
    },
    data() {
      return {
        type: 'date',
        tipo_tics: null,
        accion: "",
        es_pdf:null,
        tamaño_maximo_archivo:null,
        tipo_idiomas: [],
        tipo_idiomas_filtro: [],
        flag_update_label_tics:false,
        optionsInstitucion: [],
        optionPais:[],
        load:false,
        save:false,
        ticsForm:{
            tipo_tics: null,
            nivel_tics: null,
            certificado:false,
            centro_estudio_id:null,
            pais_estudio_id:null,
            fecha_emision:null,
            creditos:null,
            nro_horas:null,
            fecha_inicio:null,
            fecha_fin:null,
            tipo_documento_legajo_id: 13,
            persona_id: this.persona_id,
            es_principal: this.principal,
            desclaracion_jurada:null,
            documento_legajo_id:null,
            actualizar_archivo:false
        },
        files: {
          status_doc: null,
          file_doc: null,
        },
        optionsNivelTics:[
          { value: 'Basico', text: 'Basico' },
          { value: 'Intermedio', text: 'Intermedio' },
          { value: 'Avanzado', text: 'Avanzado' },
        ],
        optionsNivelIdioma:[
          { value: 'BÁSICO', text: 'BÁSICO' },
          { value: 'INTERMEDIO', text: 'INTERMEDIO' },
          { value: 'AVANZADO', text: 'AVANZADO' },
        ],
        optionsTipoTics:[
          { value: 'WORD', text: 'WORD' },
          { value: 'EXCEL', text: 'EXCEL' },
          { value: 'POWER POINT', text: 'POWER POINT' },
        ],
        tipo: null,
        state_registro: false,
        has_file: false,
        is_loading: false,
        flag_is_escalafon: false,
        state_check: null,
      };
    },
    beforeUpdate(){    
    //   if(this.ticsForm.desclaracion_jurada == undefined || this.ticsForm.desclaracion_jurada == false)
    //     this.state_check = false;
    //   if(this.ticsForm.desclaracion_jurada == true)
    //     this.state_check = true;    
      // console.log("this.legajoForm.desclaracion_jurada", this.state_check);
    },
    created() {
      
      console.log("info_tics F", this.info_tics);
      this.buscarInstTipo();
      this.loadPaises();
      if(!this.info_tics || !this.info_tics.id){
        this.accion = "Crear";
      } else {
        this.ticsForm = {
          tipo_tics: this.info_tics.tipo_tics,
          nivel_tics: this.info_tics.nivel_tics,
          certificado:this.info_tics.certificado,
          centro_estudio_id:this.info_tics.centro_estudio_id,
          pais_estudio_id:this.info_tics.pais_estudio_id,
          creditos:this.info_tics.creditos,
          fecha_emision:this.info_tics.fecha_emision,
          nro_horas:this.info_tics.nro_horas,
          fecha_inicio:this.info_tics.fecha_inicio,
          fecha_fin:this.info_tics.fecha_fin,
          tipo_documento_legajo_id: 13,
          documento_legajo_id:this.info_tics.documento_legajo_id,
          persona_id: this.persona_id,
          actualizar_archivo:false
          
        }
        this.has_file = this.info_tics.documento_legajo_id ? true : false;
        this.accion = "Mostrar";
      }
      // this.buscarIdioTipo();
    //   this.tipo = this.principal ? "Lengua Materna" : "Adicional";
    //   if(this.tipo == "Lengua Materna"){
    //     this.has_file = true;
    //   }
      this.is_loading = true;
    },
    computed: {
   
      validar_idiomaT() {
        return (this.state_registro && this.ticsForm.tipo_tics == null) ?  false : true;
      },
      validar_idiomaNC() {
        return (this.state_registro && this.ticsForm.nivel_conversacion == null) ?  false : true;
      },
      // validar_idiomaNE() {
      //   return (this.state_registro && this.ticsForm.nivel_escritura == null) ?  false : true;
      // },
      validar_declaracion_jurada(){  
        return (this.state_check == false) ?  false : true;
      },
    },
    methods: {
      deseleccionarOpcion() {
        // Establecer el valor del modelo a null o a un valor vacío
        this.ticsForm.nivel_tics = null; // o this.ticsForm.nivel_tics = '';
      },
      
      validar(){
        this.state_registro = true;
        this.save=true;
        if(!this.validarCampos()){
          if(this.accion == "Crear")
            this.registrar();
          if(this.accion == "Editar")
            this.actualizar();
        }
       
      },
      validar_input(param){
        if (this.state_registro)
            return (param == null || param == '') ? false : param.length > 0 && param.length <= 200;
          return (param == null || param == '') ? null : param.length > 0 && param.length <= 200;
      },
      soloNumeros(event) {
      // Obtener el código de la tecla presionada
      const keyCode = event.keyCode;
      // Permitir teclas de navegación como flechas y teclas de retroceso
      if (
        (keyCode >= 48 && keyCode <= 57) || // números del teclado principal
        (keyCode >= 96 && keyCode <= 105) || // números del teclado numérico
        keyCode == 8 || // tecla de retroceso
        keyCode == 9 || // tecla de tabulación
        keyCode == 37 || // flecha izquierda
        keyCode == 39 || // flecha derecha
        keyCode == 46 // tecla de suprimir
      ) {
        // Permitir la entrada
        return true;
      } else {
        // Detener la entrada
        event.preventDefault();
        return false;
      }
    },
      validarCampos(){
        var state = false;
        if(!this.ticsForm.tipo_tics||this.ticsForm.tipo_tics =='' 
          //&& !this.ticsForm.nivel_tics || this.ticsForm.nivel_tics == ''
          && !this.ticsForm.fecha_emision || this.ticsForm.fecha_emision == ''
          && !this.ticsForm.centro_estudio_id || this.ticsForm.centro_estudio_id == ''
          && !this.ticsForm.pais_estudio_id || this.ticsForm.pais_estudio_id == ''){
          this.show_mensaje("Falta completar campos");
          state =true;  
        }
    if(state) 
      return true; 
    else 
      return false;
      },
      verNombreArchivo(event) {
        this.es_pdf = (event.target.files[0].type == "application/pdf") ? true : false
        this.tamaño_maximo_archivo = (event.target.files[0].size < 2000000) ? true : false; 
        
        if(this.es_pdf && this.tamaño_maximo_archivo){
          this.$forceUpdate();

          this.ticsForm.actualizar_archivo = true;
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
        const json = JSON.stringify(this.ticsForm);
        formData.append("ticsForm", json);
        this.load=true;
        if(this.rol != 5){
           axios
          .post("escalafon/registrar-tics", formData, config)
          .then((response) => {
            if(response.data.status){
              // this.tipo_tics = response.data.tipo_tics;
              this.load=false;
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
          .post("trabajador/registrar-tics", formData, config)
          .then((response) => {
            
            if(response.data.status){
              this.load=false;
              // this.tipo_tics = response.data.tipo_tics;
              if(this.files.file_doc != null) this.has_file = true;
              this.flag_update_label_tics = true;
              this.$emit('flag_update_label_tics', this.flag_update_label_tics)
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
        let id_tics =  this.tipo_tics == null ? this.info_tics.id : this.tipo_tics;
        const config = {
          headers: {
            "content-type": "multipart/form-data",
          },
        };
  
        let formData = new FormData();
        formData.append("documento", this.files.file_doc);
        const json = JSON.stringify(this.ticsForm);
        formData.append("ticsForm", json);
        this.load=true;
        console.log("Listo para Actualizar",this.ticsForm);
        if(this.rol != 5){
           axios
            .post(route("escalafon.actualizar_tics", id_tics), formData, config)
            .then((response) => {
              this.load=false;
              if(this.files.file_doc != null) this.has_file = true;
              this.flag_is_escalafon = true;
              this.$emit('flag_is_escalafon', this.flag_is_escalafon)
              this.accion = "Mostrar";
              this.show_mensaje(response.data.mensaje, response.data.status);
            })
            .catch((error) => {
              this.$forceUpdate();
              console.log("Error: " + error);
            });
        }else{
          axios
            .post(route("trabajador.actualizar_tics", id_tics), formData, config)
            .then((response) => {
             
              if(this.files.file_doc != null) this.has_file = true;
              this.flag_update_label_tics = true;
              this.load=false;
              this.$emit('flag_update_label_tics', this.flag_update_label_tics)
              this.accion = "Mostrar";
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
    async loadPaises() {
      await axios
        .get(`api/ubigeos/paises`)
        .then(response => {
          this.optionPais = response.data;
          console.log("Todos los paises",this.optionPais);
        })
        .catch(error => {
          console.log(error);
        });
    },
    async buscarInstTipo() {
      let me = this;
      me.optionsInstitucion = [];
      await axios
        .get(`api/inst_tipos/tipo-instituciones_uni`)
        .then(function (response) {
          me.optionsInstitucion = response.data;
          console.log("Las Instituciones son",me.optionsInstitucion);
          // me.is_loading = true;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
      limpiar() {
        this.ticsForm.tipo_tics = null;
        this.ticsForm.nivel_conversacion = null;
        this.ticsForm.nivel_escritura = null;
        this.files.status_doc = null;
        this.files.file_doc = null;
      },
      async buscarIdioTipo() {
        let me = this;
  
        const config = {
          headers: {
            "content-type": "multipart/form-data",
          },
        };
        let formData = new FormData();
        const json = JSON.stringify(this.ticsForm);
        formData.append("ticsForm", json);
        if(this.rol != 5){
          await axios
            .post(`api/idio_tipos/tipo-idiomas`,formData,config)
            .then(function (response) {
              me.tipo_idiomas = response.data;
            })
            .catch(function (error) {
              console.log(error);
            });
        }else{
          if(this.ticsForm.tipo_tics!=null){
            await axios
            .post(`api/idio_tipos/tipo-idiomas_general_busqueda/${this.ticsForm.tipo_tics}`)
            .then(response => {
              this.tipo_idiomas_filtro = response.data;
            })
            .catch(error => {
              console.log(error);
            });
          }
          await axios
          .post(`api/idio_tipos/tipo-idioma_temp/${this.persona_id}`)
          .then(response2 => {
              this.tipo_idiomas = response2.data;
             if(this.info_tics || this.info_tics.id){
                this.tipo_idiomas.push(this.tipo_idiomas_filtro);
             }
          })
           .catch(error => {
            console.log(error);
          });
        }
      },
      showDocument() {
        let id_tics =  this.tipo_tics == null ? this.info_tics.id : this.tipo_tics;
        if(this.rol!=5){
           window.open(process.env.MIX_APP_URL + `api/tics_trabajador/show/${id_tics}`,
            "_blanck"
        );
        }else{
            window.open(process.env.MIX_APP_URL + `api/tics_trabajador/show/${id_tics}`,
            "_blanck"
        );
        }
       
      },
    },
  };
  </script>
  <style scoped>
  /* estilo label */

 
  </style>