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
        :header="`Datos del Documento de Identidad ${tipo}`"
        header-bg-variant="secondary"
        header-text-variant="white"
      >
        <!-- <h5 style="color: #64001D;">Datos del Documento de Identidad {{ tipo }}</h5> -->
        <b-row>
          <b-col>
            <b-form-group id="input-group-19" label="Tipo Documento:" label-for="input-19"
            :state="validar_tipoD"
            class="label"
            invaliPd-feedback="Debe seleccionar el tipo de documento"
            >
                <b-form-select 
                  v-model="documentoForm.tipo_documento_id" 
                  :options="tipo_documentos"
                  @change="onChange($event)"
                  :disabled="accion == 'Mostrar'"
                  class="mt-0 input"
                  trim  
                  >
                  <template v-slot:first>
                    <option :value="null" disabled>Seleccione tipo documento</option>
                  </template>
                </b-form-select>
            </b-form-group>
          </b-col>
          <b-col>
            <b-form-group   id="input-group-8" label="Número Documento:" label-for="input-8"
            :state="validar_numD"
            class="label"
            invalid-feedback="Debe ingresar el numero de documento"
            >
              <b-form-input
                id="input-8"
                class="input"
                v-model="documentoForm.numero_documento"
                placeholder="Ingrese número de documento"
                autocomplete="off"
                :formatter="formatter"
                :readonly="accion == 'Mostrar'"
                trim
              ></b-form-input>
              <label>
                <p v-b-modal.modal-1 class="text-primary">¿Si mi documento no tiene número?</p>
              </label>
            </b-form-group>
          </b-col>
          <b-modal id="modal-1" title="Mensaje">
            <p class="my-4">Si el documento que presenta no contiene numero de identificación, puede colocar el numero correlativo de emisión</p>
          </b-modal>
          <b-col v-if="!statusCaducidad">
            <b-form-group id="input-group-21" label="Fecha de Vencimiento:" label-for="input-2"
            :state="validar_fechaV"
            class="label"
            invalid-feedback="Indique la fecha de vencimiento"
            >
            
              <!-- <b-form-datepicker
                v-model="documentoForm.fecha_vencimiento"
                :disabled="accion == 'Mostrar'"
                placeholder="Fijar fecha"
                :min="min_final"
                :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                class="input"
                id="datepicker-dateformat2"
                locale="es-ES"
                trim
                >
                </b-form-datepicker> -->

          <div>
            <b-form-input
              :id="`type-${type}`"
              type="date"
              v-model="documentoForm.fecha_vencimiento"
              :disabled="accion == 'Mostrar'"
              placeholder="Fijar fecha"
              locale="es-ES"
            ></b-form-input>
          </div>
            </b-form-group>
          </b-col>
            <b-form-group id="input-group-21" label="Estado de Vencimiento:" label-for="input-2"
            class="label"
            >
            <b-form-checkbox
              id="checkbox-1"
              v-model="statusCaducidad"
              name="checkbox-1"
            >
              No caduca
            </b-form-checkbox>
          </b-form-group>
        </b-row>
        <b-row>
          <b-col v-if="documentoForm.tipo_documento_id == '5'">
            <b-form-group id="input-group-8" label="Categoría Licencia:" label-for="input-8"
              :state="validar_categoria"
              class="label"
              invalid-feedback="Debe ingresar la categoría"
            >
                <b-form-input
                id="input-8"
                class="input"
                v-model="documentoForm.categoria_licencia"
                placeholder="Ingrese categoría de licencia"
                autocomplete="off"
                :formatter="formatter"
                :readonly="accion == 'Mostrar'"
                ></b-form-input>
                <div v-if="$page.props.errors.categoria_licencia" class="text-danger">
                {{ $page.props.errors.categoria_licencia }}
                </div>
            </b-form-group>
          </b-col>
          <b-col>
          </b-col>
          <b-col>
          </b-col>
        </b-row>
  <!-- SI ES MILITAR -->
        <b-row>
          <b-col v-if="documentoForm.tipo_documento_id == '4'">
            <b-form-group id="input-group-11" label="Realizó Servicio Militar:" label-for="input-11"
              :state="validar_servicio"
              class="label"
              invalid-feedback="Debe indicar si realizo servicio militar"
              >
                    <b-form-radio
                      v-model="documentoForm.servicio_militar"
                      :disabled="accion == 'Mostrar'"
                      :value="true"
                      style="color: black;"
                      ><span style="font-weight: 100 !important">Si</span>
                    </b-form-radio>
                    <b-form-radio
                      v-model="documentoForm.servicio_militar"
                      :disabled="accion == 'Mostrar'"
                      :value="false"
                      style="color: black;"
                      ><span style="font-weight: 100 !important">No</span>
                    </b-form-radio>
                    <div v-if="$page.props.errors.servicio_militar" class="text-danger">
                    {{ $page.props.errors.servicio_militar }}
                    </div>
                </b-form-group>
          </b-col>
          <b-col v-if="documentoForm.servicio_militar && documentoForm.tipo_documento_id == '4'">
            <b-form-group id="input-group-8" label="Arma Militar:" label-for="input-8"
              :state="validar_arma"
              class="label"
              invalid-feedback="Debe ingresar el arma militar"
              >
                <b-form-input
                id="input-8"
                v-model="documentoForm.arma_militar"
                placeholder="Ingrese arma a la que pertenece."
                class="input"
                autocomplete="off"
                :formatter="formatter"
                :readonly="accion == 'Mostrar'"
                ></b-form-input>
                <div v-if="$page.props.errors.arma_militar" class="text-danger">
                {{ $page.props.errors.arma_militar }}
                </div>
            </b-form-group>
          </b-col>
          
        </b-row>
        <b-row>
          <b-col v-if="documentoForm.servicio_militar && documentoForm.tipo_documento_id == '4'">
            <b-form-group id="input-group-8" label="Clase Militar:" label-for="input-8"
              :state="validar_clase"
              class="label"
              invalid-feedback="Debe ingresar la clase militar"
            >
                <b-form-input
                id="input-8"
                v-model="documentoForm.clase_militar"
                class="input"
                placeholder="Ingrese clase a la que pertenece."
                autocomplete="off"
                :formatter="formatter"
                :readonly="accion == 'Mostrar'"
                ></b-form-input>
            </b-form-group>
          </b-col>
          <b-col v-if="documentoForm.servicio_militar && documentoForm.tipo_documento_id == '4'">
            <b-form-group id="input-group-8" label="Grado Militar:" label-for="input-8"
              :state="validar_grado"
              class="label"
              invalid-feedback="Debe ingresar el grado militar"
            >
                <b-form-input
                id="input-8"
                v-model="documentoForm.grado_militar"
                placeholder="Ingrese Grado militar a la que pertenece"
                autocomplete="off"
                class="input mt-0"
                :formatter="formatter"
                :readonly="accion == 'Mostrar'"
                ></b-form-input>
            </b-form-group>
          </b-col>
        </b-row>

        <b-row v-if="accion == 'Crear' || accion == 'Editar' || has_file">
          <b-card-body class="text-center tw-justify-items-center">
            <div
                class="border border-secondary rounded text-secondary p-3"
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
                          <div
                            v-if="files.status_doc == null || files.status_doc == false"
                            >
                            <span v-if="titleDocumento ==''">
                              Click para subir archivo
                            </span>
                            <span v-else>
                              Click para subir archivo de: <br v-if="titleDocumento.length > 8"><b>{{titleDocumento}}</b>
                            </span> 
                          </div>
                         
                          <span v-else>Click para cambiar archivo</span>
                          <input
                            @change="verNombreArchivo($event)"
                            type="file"
                            class="sr-only"
                            :readonly="accion == 'Mostrar'"
                          />
                        </label>
                    </div>
                  </div>
                </div>
                <!-- <div class="w-8 border-r px-1">
                    <div v-if="tamaño_maximo_archivo == false">
                      <b style="color: red;">El archivo supera el limite de tamaño permitido</b>
                    </div>
                </div> -->
              </div>
              <div v-if="this.es_pdf == false">
                <b-alert show variant="danger">(*) El archivo debe estar en formato PDF</b-alert>
              </div>              
              <div v-if="this.tamaño_maximo_archivo == false">
                <b-alert show variant="danger">(*) El archivo no debe superar los 2 MB.</b-alert>
              </div>
              <div v-if="this.has_file == false">
                <b-alert show variant="danger">(*) Se debe subir su documento en formato PDF y no debe superar los 10 MB.</b-alert>
              </div>
              <!-- <div v-if="accion != 'Mostrar'">
              <b-form-group
                  :state="validar_declaracion_jurada"
                  invalid-feedback="Debe Aceptar los Términos y Condiciones"               
              >
                <b-alert show variant="primary" class="text-left border rounded y m-3 p-3" size="sm">
                  <b-form-checkbox  v-model="documentoForm.desclaracion_jurada" size="sm" style="font-size: 14px; font-family: 'Poppins',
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
            <b-button squared v-if="accion == 'Crear'" @click="validar()" variant="success" :disabled="estado_boton_registro"
            >
              Registrar
            </b-button>
            <b-button squared
              v-if="accion == 'Mostrar'"
              @click="accion = 'Editar'"
              variant="warning"
              >Editar</b-button
            >
            <b-button squared v-if="accion == 'Editar'" @click="validar()" variant="success" :disabled="estado_boton_registro">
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
  name: "tabs-documentos",
  props: {
    persona_id: Number,
    principal: Boolean,
    info_documento: Object,
    rol: Number,
  },
  data() {
    return {
      estado_boton_registro: false,
      statusCaducidad: false,
      type: 'date',
      documento_id: null,
      accion: "",
      titleDocumento:"",
      tipo_documentos_filtro: [],
      tipo_documentos: [],
      tamaño_maximo_archivo:null,
      es_pdf:null,
      flag_update_label_documento:false,
      flag_doc_llenos:false,
      tipo_documento_temp: [],
      response2: [],
      documentoForm: {
        tipo_documento_id: null,
        numero_documento: null,
        fecha_vencimiento: new Date().toISOString().slice(0, 10),
        servicio_militar: false,
        arma_militar: null,
        clase_militar: null,
        grado_militar: null,
        categoria_licencia: null,
        persona_id: this.persona_id,
        es_principal: this.principal,
        tipo_documento_legajo_id: 1,
        desclaracion_jurada:null,
        actualizar_archivo:false,
        documento_legajo_id:null

      },
      files: {
        status_doc: null,
        file_doc: null,
      },
      tipo: null,
      has_file: false,
      state_registro: false,
      is_loading: false,
      flag_is_escalafon: false,
      min_final: new Date(),
    };
  },

  created() {
    
    if (!this.info_documento || !this.info_documento.id) {
      this.accion = "Crear";
    } else {
      if(!this.info_documento.fecha_vencimiento){
        this.statusCaducidad = true;
      }
      this.documentoForm = {
        tipo_documento_id: this.info_documento.tipo_documento_id,
        numero_documento: this.info_documento.numero_documento,
        fecha_vencimiento: this.info_documento.fecha_vencimiento,
        servicio_militar: this.info_documento.servicio_militar,
        arma_militar: this.info_documento.arma_militar,
        clase_militar: this.info_documento.clase_militar,
        grado_militar: this.info_documento.grado_militar,
        categoria_licencia: this.info_documento.categoria_licencia,
        persona_id: this.persona_id,
        es_principal: this.principal,
        documento_legajo_id:this.info_documento.documento_legajo_id,
        tipo_documento_legajo_id: 1,
        actualizar_archivo:false
        
      };
      // console.log("soy",this.documentoForm.tipo_documento_id);
      this.has_file = this.info_documento.documento_legajo_id ? true : false;
      this.accion = "Mostrar";
    }
    this.tipo = this.principal ? "Principal" : "Adicional";
    this.is_loading = true;
    this.buscarDocuTipo();
  },
  computed: {
    validar_tipoD() {
      return (this.state_registro && this.documentoForm.tipo_documento_id == null) ?  false : true;
    },
    validar_numD() {
      const num_doc_pattern = /[a-zA-Z0-9]{8,}/;
      if(this.state_registro)
        return (this.documentoForm.numero_documento == null) ? false : num_doc_pattern.test(this.documentoForm.numero_documento) && this.documentoForm.numero_documento.length > 0 && this.documentoForm.numero_documento.length <= 15;
      return (this.documentoForm.numero_documento == null) ? null : num_doc_pattern.test(this.documentoForm.numero_documento) && this.documentoForm.numero_documento.length > 0 && this.documentoForm.numero_documento.length <= 15;
    },
    validar_fechaV() {
      return (this.state_registro && this.documentoForm.fecha_vencimiento == null) ?  false : true;
    },
    validar_categoria() {
      if(this.state_registro)
        return (this.documentoForm.categoria_licencia == null) ? false : this.documentoForm.categoria_licencia.length > 0 && this.documentoForm.categoria_licencia.length <= 15;
      return (this.documentoForm.categoria_licencia == null) ? null : this.documentoForm.categoria_licencia.length > 0 && this.documentoForm.categoria_licencia.length <= 15;
    },
    validar_servicio() {
      return (this.state_registro && this.documentoForm.servicio_militar == null) ?  false : true;
    },
    validar_arma() {
      if(this.state_registro)
        return (this.documentoForm.arma_militar == null) ? false : this.documentoForm.arma_militar.length > 0 && this.documentoForm.arma_militar.length <= 50;
      return (this.documentoForm.arma_militar == null) ? null : this.documentoForm.arma_militar.length > 0 && this.documentoForm.arma_militar.length <= 50;
    },
    validar_clase() {
      if(this.state_registro)
        return (this.documentoForm.clase_militar == null) ? false : this.documentoForm.clase_militar.length > 0 && this.documentoForm.clase_militar.length <= 50;
      return (this.documentoForm.clase_militar == null) ? null : this.documentoForm.clase_militar.length > 0 && this.documentoForm.clase_militar.length <= 50;
    },
    validar_grado() {
      if(this.state_registro)
        return (this.documentoForm.grado_militar == null) ? false : this.documentoForm.grado_militar.length > 0 && this.documentoForm.grado_militar.length <= 50;
      return (this.documentoForm.grado_militar == null) ? null : this.documentoForm.grado_militar.length > 0 && this.documentoForm.grado_militar.length <= 50;
    },
    validar_declaracion_jurada(){
      return (this.state_registro && this.documentoForm.desclaracion_jurada == null) ?  false : true;
    },
  },
  watch: {
    "documentoForm.fecha_vencimiento" (val){
        if(val != null){
          // this.min_final = new Date(`${this.documentoForm.fecha_vencimiento}`);
          this.min_final.setDate(this.min_final.getDate() + 2);
        }        
    }
  },
  methods: {
    validar(){
      
      this.state_registro = true;

      if(this.validar_tipoD == false || this.validar_numD == false  || this.validar_discapacidadT == false )
        return;

      if(this.documentoForm.tipo_documento_id == '5' && this.validar_categoria == false)
        return;

      if(this.documentoForm.tipo_documento_id == '4'){
        if(this.validar_servicio == false)
          return;
        
        if(this.documentoForm.servicio_militar){
          if(this.validar_arma == false || this.validar_clase == false || this.validar_grado == false)
          return;
        }
      }
      this.estado_boton_registro = true;
      if(this.statusCaducidad){
        this.documentoForm.fecha_vencimiento = null;
      }
      
      if(this.accion == "Crear" && this.has_file == true){
        this.registrar();
      }
      else console.log("Debe subir archivo");      
      if(this.accion == "Editar" && this.has_file == true){
        this.actualizar();
      }
      else console.log("Debe subir archivo");
    },
    formatter (value) {
      return String(value).substring(0,15).toUpperCase();
    },
    isNumber (event) {
      if (!/^[0-9]+$/.test(event.key) || event.key === '.') return event.preventDefault();    
    },
    verNombreArchivo(event) {
      this.es_pdf = (event.target.files[0].type == "application/pdf") ? true : false
      this.tamaño_maximo_archivo = (event.target.files[0].size < 10000000) ? true : false; 
      if(this.es_pdf && this.tamaño_maximo_archivo){
        this.$forceUpdate();

        this.documentoForm.actualizar_archivo = true;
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
      const json = JSON.stringify(this.documentoForm);
      formData.append("documentoForm", json);

      if(this.rol != 5){
        axios
        .post("escalafon/registrar-documento", formData, config)
        .then((response) => {
          if(response.data.status){
            this.documento_id = response.data.documento_id;
            if(this.files.file_doc != null) this.has_file = true;
            this.flag_is_escalafon = true;
            this.$emit('flag_is_escalafon', this.flag_is_escalafon)
            this.accion = "Mostrar";
            this.show_mensaje(response.data.mensaje, response.data.status);
            this.estado_boton_registro = false;
          }
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
      }
      else {
        axios
        .post("trabajador/registrar-documento", formData, config)
        .then((response) => {
          if(response.data.status){
            this.documento_id = response.data.documento_id;
            if(this.files.file_doc != null) this.has_file = true;
            this.flag_update_label_documento = true;
            this.$emit('flag_update_label_documento', this.flag_update_label_documento)
            this.accion = "Mostrar";
            this.show_mensaje(response.data.mensaje, response.data.status);
            this.estado_boton_registro = false;
          }
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
      }
    },
    actualizar() {
      let id_documento =  this.documento_id == null ? this.info_documento.id : this.documento_id;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      let formData = new FormData();
      formData.append("documento", this.files.file_doc);
      const json = JSON.stringify(this.documentoForm);
      formData.append("documentoForm", json);

      if(this.rol != 5){
      axios
        .post(route("escalafon.actualizar_documento", id_documento), formData, config)
        .then((response) => {
          if(this.files.file_doc != null) this.has_file = true;
          this.accion = "Mostrar";
          this.flag_is_escalafon = true;
          this.$emit('flag_is_escalafon', this.flag_is_escalafon)
          this.show_mensaje(response.data.mensaje, response.data.status);
          this.estado_boton_registro = false;
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
      }else{
        // CODIGO PARA TRABAJADOR CONTROLLER
      axios
        .post(route("trabajador.actualizar_documento", id_documento), formData, config)
        .then((response) => {
          if(this.files.file_doc != null) this.has_file = true;
          this.accion = "Mostrar";
          this.flag_update_label_documento = true;
          this.$emit('flag_update_label_documento', this.flag_update_label_documento)
          this.show_mensaje(response.data.mensaje, response.data.status);
          this.estado_boton_registro = false;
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
        this.documentoForm.tipo_documento_id = null;
        this.documentoForm.numero_documento = null;
        this.documentoForm.fecha_vencimiento = null;
        this.documentoForm.servicio_militar = false;
        this.documentoForm.arma_militar = null;
        this.documentoForm.clase_militar = null;
        this.documentoForm.grado_militar = null;
        this.documentoForm.categoria_licencia = null;
        this.files.status_doc = null;
        this.files.file_doc = null;
    },
    async buscarDocuTipo() {

      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

    let formData = new FormData();
    const json = JSON.stringify(this.documentoForm);
    formData.append("documentoForm", json);
    console.log("soy2",this.documentoForm.tipo_documento_id);
    if(this.rol != 5){
      await axios
        .post(`api/docu_tipos/tipo-documentos`,formData,config)
        .then(response => {
          this.tipo_documentos = response.data;
          // this.is_loading = true;
        })
        .catch(error => {
          console.log(error);
        });
    }else{
      console.log("tipor",this.documentoForm.tipo_documento_id);
      if(this.documentoForm.tipo_documento_id!=null){
        console.log("nuevooo Ingrese");
        await axios
          .post(`api/docu_tipos/tipo-documentos_general_busqueda/${this.documentoForm.tipo_documento_id}`)
          .then(response => {
            this.tipo_documentos_filtro = response.data;
            console.log("filtro " ,this.tipo_documentos_filtro);
            // this.is_loading = true;
          })
          .catch(error => {
            console.log(error);
          });
      }
      await axios
        .post(`api/docu_tipos/tipo-documentos_temp/${this.persona_id}`)
        .then(response2 => {
           this.tipo_documentos= response2.data;

            console.log("lista Documentos25 ",this.tipo_documentos);
          // console.log(this.tipo_documentos);
           this.flag_doc_llenos = this.tipo_documentos.length == 0 ? true:false;
           this.$emit('flag_doc_llenos', this.flag_doc_llenos)
          //  this.is_loading = true;
          // this.tipo_documentos.push(this.tipo_documentos_filtro);
           if(this.info_documento || this.info_documento.id){
            //  console.log("filtrooo ",this.tipo_documentos);
              console.log("adsasdasd");
              this.tipo_documentos.push(this.tipo_documentos_filtro);
              // console.log("documentosss ",this.tipo_documentos);
              //flag_doc_llenos
              
              // this.is_loading = true;
           }
        })
         .catch(error => {
          console.log(error);
        });
    }
   
    },
    showDocument() {
      let id_documento =  this.documento_id == null ? this.info_documento.id : this.documento_id;
      // console.log("aaaa ",id_documento);
      if(this.rol!=5){
         window.open(process.env.MIX_APP_URL + `api/documentos/show/${id_documento}`,
          "_blanck");
      }else{
         window.open(process.env.MIX_APP_URL + `api/documentos_trabajador/show/${id_documento}`,
          "_blanck");
      }
    },
    async updateGeneralDocumento(num){
      var respo;
      await axios
        .post(`api/docu_tipos/tipo-documentos_general_busqueda/${num}`)
        .then(response => {
          this.titleDocumento = response.data.text;
        })
        .catch(error => {
          console.log(error);
      });
      // console.log("aaaa "+respo.text);
      //return respo.text;
    },
    onChange:function(event){

        // console.log("Mi SELECCIÓN ES " + event);
       this.updateGeneralDocumento(event);
        //  this.tipo_documentos.splice(event,1); 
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