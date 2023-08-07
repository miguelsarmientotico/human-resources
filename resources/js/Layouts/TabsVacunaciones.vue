<template>
  <div>
    <br />
    <div v-if="this.is_loading == false" class="text-center d-flex justify-content-center">
      <b-spinner
        variant="danger"
        size="lg"
      ></b-spinner>
    </div>
    <b-alert v-if="this.observaciones != 'S/O'" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación: </b>{{ this.observaciones }} </b-alert>
    <b-card v-if="this.is_loading == true "
      style="
        font-size: 16px;
        font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
      "
      border-variant="secondary"
      :header="`Información de Vacuna`"
      header-bg-variant="secondary"
      header-text-variant="white"
    >
      <div v-for="(input, i) in vacunaForm" :key="i">
        <b-row>
          <b-col>
            <!-- <label for="duration" style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
                    variant="secondary" >{{counter+1}}° Dosis:</label> -->
            <label
              for="duration"
              style="
                font-size: 16px;
                font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
              "
              variant="secondary"
              >Ingrese datos de vacunación</label
            >
          </b-col>
          <b-col 
            v-if="info_vacunas != undefined"
            class="text-right">
            <b-button
              v-if="i >= info_vacunas.length"
              style="background-color: white; border-color: white"
              @click="remove(i)"
              size="sm"
            >
              <b-icon icon="x-circle" size="lg" variant="danger"></b-icon>
            </b-button>
          </b-col>
        </b-row>
        <b-row>
          <b-col>
            <b-form-group 
              :state="v_tipo_vacuna(i)"
              label-size="sm" label="Tipo de Vacuna:" class="label"
              invalid-feedback="Debe seleccionar el tipo de vacuna"
              >
              <b-form-select
                size="sm"
                v-model="input.tipo_vacuna_id"
                class="input mt-0"
                :disabled="accion == 'Mostrar'"
                :options="optionVacuna"
                trim
              >
                <template v-slot:first>
                  <option :value="null" disabled>Seleccione vacuna</option>
                </template>
              </b-form-select>
            </b-form-group>
          </b-col>
          <b-col>
            <b-form-group
            :state="v_numero_dosis(i)"
             label-size="sm" label="Número de Dosis:" class="label"
             invalid-feedback="Debe seleccionar el número de la dosis"
             >
              <b-form-select
                size="sm"
                v-model="input.numero_dosis"
                class="input mt-0"
                :options="optionNDosis"
                trim
                :disabled="accion == 'Mostrar'"
              >
                <template v-slot:first>
                  <option :value="null" disabled>Seleccione # dosis</option>
                </template>
              </b-form-select>
            </b-form-group>
          </b-col>
        </b-row>
        <b-row>
          <b-col>
            <b-form-group 
              :state="v_fecha(i)"
              label="Fecha de vacunación:" class="label" label-size="sm"
              invalid-feedback="Debe ingresar la fecha de vacunación"
              >
              <!-- <b-form-datepicker
                v-model="input.fecha_vacuna"
                :disabled="accion == 'Mostrar'"
                size="sm"
                class="mb-2 input"
                id="datepicker-dateformat2"
                locale="es-ES"
                placeholder="Fijar fecha"
                :date-format-options="{
                  year: 'numeric',
                  month: 'numeric',
                  day: 'numeric',
                }"
                trim
              >
              </b-form-datepicker> -->
              
              <b-form-input
                      :id="`type-${type}`"
                      type="date"
                      v-model="input.fecha_vacuna"
                      :disabled="accion == 'Mostrar'"
                      placeholder="Fijar fecha"
                      locale="es-ES"
                      trim
                    ></b-form-input>
            </b-form-group>
          </b-col>
          <b-col>
            <b-form-group label="Fabricante - #Lote:" class="label" label-size="sm"
            :state="v_fabricante_lote(i)"
            invalid-feedback="Debe ingresar el fabricante - lote"
            >
              <b-form-input
                v-model="input.fabricante_lote"
                size="sm"
                :formatter="formatter"
                :readonly="accion == 'Mostrar'"
                class="input"
                placeholder="Ingrese el fabricante y el número de lote"
                autocomplete="off"
                required
                trim
              >
              </b-form-input>
            </b-form-group>
          </b-col>
        </b-row>
        <b-row>
          <b-col>
            <b-form-group label="Lugar de vacunación:" class="label" label-size="sm"
              :state="v_lugar_vacuna(i)"
              invalid-feedback="Debe ingresar el lugar de vacunacion"
            >
              <b-form-input
                size="sm"
                v-model="input.lugar_direccion"
                :formatter="formatter"
                class="input"
                :readonly="accion == 'Mostrar'"
                placeholder="Ingrese el lugar de vacunación"
                autocomplete="off"
                required
                trim
              >
              </b-form-input>
            </b-form-group>
          </b-col>
        </b-row>
        <hr />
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
          Añadir Dosis&nbsp;&nbsp;&nbsp;
        </b-button>
      </div>
      <b-row v-if="accion == 'Crear' || accion == 'Editar' || has_file">
        <b-card-body class="text-center tw-justify-items-center"> 
          <div
            class="border border-secondary rounded text-secondary m-3 p-3"
            style="border-width: 3px !important"
          >
            <div
              v-if="has_file"
              class="m-0 text-light rounded container"
              style="text-align: center !important"
            >
              <b-button
                style="background-color: #311b92; width: 300px"
                size="sm"
                @click="showDocument()"
                title="Ver documento"
              >
                <span style="font-size: 14px">Ver Documento</span>
                <i class="fa fa-eye" style="color: white !important"></i>
              </b-button>
            </div>
            <div class="w-8 border-r px-1">
              <div class="container">
                <div
                  class="m-2"
                  v-if="files.status_doc == null || files.status_doc == false"
                >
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
                    <span v-if="files.status_doc == null || files.status_doc == false"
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
            <b-alert show variant="danger">(*) El archivo no debe superar los 10 MB.</b-alert>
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
              <b-form-checkbox  v-model="vacunaForm.desclaracion_jurada" size="sm" style="font-size: 14px; font-family: 'Poppins',
              'Arial', 'Helvetica Neue', sans-serif; display: -webkit-box; -webkit-line-clamp: 2 !important;-webkit-box-orient: horizontal;
              "><b>Importante: </b>Todos los datos consignados en este formulario, serán considerados con carácter de Declaración Jurada. Los datos que no registren, serán obviados de su legajo personal.</b-form-checkbox>
            </b-alert>
          </b-form-group>
          </div> -->
        </b-card-body>
      </b-row>
      <b-row class="text-center">
        <b-col>
          <!-- <b-button
            squared
            v-if="accion == 'Crear' || accion == 'Editar'"
            variant="danger"
            @click="limpiar"
            >Limpiar</b-button
          > -->
          <b-button
            squared
            v-if="accion == 'Crear'"
            @click="validar()"
            variant="success"
          >
            Registrar
          </b-button>
          <b-button
            squared
            v-if="accion == 'Mostrar'"
            @click="accion = 'Editar'"
            variant="warning"
            >Editar</b-button
          >
          <b-button
            squared
            v-if="accion == 'Editar'"
            @click="validar()"
            variant="success"
          >
            Actualizar
          </b-button>
        </b-col>
      </b-row>
    </b-card>
  </div>
</template>
<script>
export default {
  name: "tabs-vacunaciones",
  props: {
    persona_id: Number,
    info_vacunas: Array,
    rol: Number,
    info_vacunas_obs: Object,
  },
  data() {
    return {
      type: 'date',
      vacuna_id: null,
      has_file: false,
      accion: "",
      files: {
        status_doc: null,
        file_doc: null,
      },
      optionVacuna: [
        // { value: 1, text: 'COVID-19' },
      ],
      optionNDosis: [
        { value: "1", text: "Primera" },
        { value: "2", text: "Segunda" },
        { value: "3", text: "Tercera" },
        { value: "4", text: "Cuarta" },
      ],
      vacunaForm: [
        {
          id: null,
          persona_id: this.persona_id,
          tipo_vacuna_id: null,
          numero_dosis: null,
          fecha_vacuna: null,
          fabricante_lote: null,
          lugar_direccion: null,
          tipo_documento_legajo_id: 6,
          desclaracion_jurada:null,
        },
      ],
      state_registro: false,  
      flag_tipo_vacuna: null,
      flag_numero_dosis: null,
      flag_fecha_vacuna: null,
      flag_fabricante_lote: null,
      flag_lugar_direccion: null,
      is_loading: false,
      tamaño_maximo_archivo:null,
      es_pdf:null,
      state_check: null,
      observaciones: 'S/O',
    };
  },
  beforeUpdate(){    
    if(this.vacunaForm.desclaracion_jurada == undefined || this.vacunaForm.desclaracion_jurada == false)
      this.state_check = false;
    if(this.vacunaForm.desclaracion_jurada == true)
      this.state_check = true;    
    // console.log("this.legajoForm.desclaracion_jurada", this.state_check);
  },
  created() {
    console.log("info_vacunas_obs", this.info_vacunas_obs);
    if(this.info_vacunas_obs != null) this.observaciones = this.info_vacunas_obs.observacion;   
    console.log("info_vacunas", this.info_vacunas);
    this.buscarTipoVacuna();
    if (!this.info_vacunas || this.info_vacunas.length == 0) {
      this.accion = "Crear";
    } else {
      for (let i = 0; i < this.info_vacunas.length; i++) {
        //this.ids_vacunas[i] = this.info_vacunas[i].id;
        if (i == 0) {
          this.vacunaForm[0] = {
            id: this.info_vacunas[i].id,
            tipo_vacuna_id: this.info_vacunas[i].tipo_vacuna_id,
            persona_id: this.persona_id,
            numero_dosis: this.info_vacunas[i].numero_dosis.trim(),
            fecha_vacuna: this.info_vacunas[i].fecha_vacuna,
            fabricante_lote: this.info_vacunas[i].fabricante_lote,
            lugar_direccion: this.info_vacunas[i].lugar_direccion,
            tipo_documento_legajo_id: 6,
          };
        } else {
          this.vacunaForm.push({
            id: this.info_vacunas[i].id,
            tipo_vacuna_id: this.info_vacunas[i].tipo_vacuna_id,
            persona_id: this.persona_id,
            numero_dosis: this.info_vacunas[i].numero_dosis.trim(),
            fecha_vacuna: this.info_vacunas[i].fecha_vacuna,
            fabricante_lote: this.info_vacunas[i].fabricante_lote,
            lugar_direccion: this.info_vacunas[i].lugar_direccion,
            tipo_documento_legajo_id: 6,
          });
        }
      }
      // console.log(this.info_vacunas[0]);
      this.has_file = this.info_vacunas[0].documento_legajo_id ? true : false;
      this.accion = "Mostrar";
    }
    //    this.actualizar();
    this.is_loading = true;
  },
  computed: {
    validar_declaracion_jurada(){  
      return (this.state_check == false) ?  false : true;
    },
  },
  methods: {
    v_tipo_vacuna(idx){
      this.flag_tipo_vacuna = (this.state_registro && this.vacunaForm[idx].tipo_vacuna_id == null) ?  false : true;
      return (this.state_registro && this.vacunaForm[idx].tipo_vacuna_id == null) ?  false : true;
    },
    v_numero_dosis(idx){
      this.flag_numero_dosis = (this.state_registro && this.vacunaForm[idx].numero_dosis == null) ?  false : true;
      return (this.state_registro && this.vacunaForm[idx].numero_dosis == null) ?  false : true;
    },
    v_fecha(idx){
      this.flag_fecha_vacuna = (this.state_registro && this.vacunaForm[idx].fecha_vacuna == null) ?  false : true;
      return (this.state_registro && this.vacunaForm[idx].fecha_vacuna == null) ?  false : true;
    },
    v_fabricante_lote(idx){
      this.flag_fabricante_lote = (this.vacunaForm[idx].fabricante_lote == null) ? false : this.vacunaForm[idx].fabricante_lote.length >= 3 && this.vacunaForm[idx].fabricante_lote.length <= 50;
      if(this.state_registro)
        return (this.vacunaForm[idx].fabricante_lote == null) ? false : this.vacunaForm[idx].fabricante_lote.length >= 3 && this.vacunaForm[idx].fabricante_lote.length <= 50;
      return (this.vacunaForm[idx].fabricante_lote == null) ? null : this.vacunaForm[idx].fabricante_lote.length >= 3 && this.vacunaForm[idx].fabricante_lote.length <= 50;
    },
    v_lugar_vacuna(idx){
      this.flag_lugar_direccion = (this.vacunaForm[idx].fabricante_lote == null) ? false : this.vacunaForm[idx].fabricante_lote.length >= 10 && this.vacunaForm[idx].fabricante_lote.length <= 50;
      if(this.state_registro)
        return (this.vacunaForm[idx].lugar_direccion == null) ? false : this.vacunaForm[idx].lugar_direccion.length >= 10 && this.vacunaForm[idx].lugar_direccion.length <= 50;
      return (this.vacunaForm[idx].lugar_direccion == null) ? null : this.vacunaForm[idx].lugar_direccion.length >= 10 && this.vacunaForm[idx].lugar_direccion.length <= 50;
    },
    validar(){
      this.state_registro = true;
      // if(
      //   this.flag_tipo_vacuna == false || this.flag_tipo_vacuna == null ||
      //   this.flag_numero_dosis == false || this.flag_numero_dosis == null ||
      //   this.flag_fecha_vacuna == false || this.flag_fecha_vacuna == null ||
      //   this.flag_fabricante_lote == false || this.flag_fabricante_lote == null ||
      //   this.flag_lugar_direccion == false || this.flag_lugar_direccion == null 
      //   )
      //     return;
      for(let i=0; i<this.vacunaForm.length; i++){
        if(
          this.v_tipo_vacuna(i) == false || this.v_tipo_vacuna(i) == null ||
          this.v_numero_dosis(i) == false || this.v_numero_dosis(i) == null ||
          this.v_fecha(i) == false || this.v_fecha(i) == null ||
          this.v_fabricante_lote(i) == false || this.v_fabricante_lote(i) == null ||
          this.v_lugar_vacuna(i) == false || this.v_lugar_vacuna(i) == null 
          )
        return;
      }

      // if(this.validar_declaracion_jurada == false || this.validar_declaracion_jurada == null)
      //   return;
      // this.vacunaForm.desclaracion_jurada == null;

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
      return String(value).substring(0,50).toUpperCase();
    },
    add() {
      this.vacunaForm.push({
        id: null,
        persona_id: this.persona_id,
        tipo_vacuna_id: null,
        numero_dosis: null,
        fecha_vacuna: null,
        fabricante_lote: null,
        lugar_direccion: null,
      });
    },

    remove(index) {
      this.vacunaForm.splice(index, 1);
      //console.log(this.vacunaForm)
    },

    verNombreArchivo(event) {
      this.es_pdf = (event.target.files[0].type == "application/pdf") ? true : false
      this.tamaño_maximo_archivo = (event.target.files[0].size < 2000000) ? true : false; 
      if(this.es_pdf && this.tamaño_maximo_archivo){
        this.$forceUpdate();
        this.files.file_doc = event.target.files[0];
        this.files.status_doc =  true;
        this.has_file = true;
      }
    },
    limpiar() {},
    registrar() {
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      let formData = new FormData();
      formData.append("documento", this.files.file_doc);
      const json = JSON.stringify(this.vacunaForm);
      formData.append("vacunaForm", json);

      if(this.rol != 5){
        axios
        .post("escalafon/registrar-vacunas", formData, config)
        .then((response) => {
          if (response.data.status) {
            this.vacuna_id = response.data.persona_id;
            if (this.files.file_doc != null) this.has_file = true;
            this.accion = "Mostrar";
            this.show_mensaje(response.data.mensaje, response.data.status);
          }
        })
        .catch((error) => {
          console.log("Error:" + error);
        });
      }else{        
        axios
        .post("trabajador/registrar-vacunas", formData, config)
        .then((response) => {
          if (response.data.status) {
            this.vacuna_id = response.data.persona_id;
            if (this.files.file_doc != null) this.has_file = true;
            this.accion = "Mostrar";
            this.show_mensaje(response.data.mensaje, response.data.status);
          }
        })
        .catch((error) => {
          console.log("Error:" + error);
        });
      }
    },
    actualizar() {
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      let formData = new FormData();
      formData.append("documento", this.files.file_doc);
      const json = JSON.stringify(this.vacunaForm);
      formData.append("vacunaForm", json);

      if(this.rol != 5){
        axios
        .post(route("escalafon.actualizar_vacuna"), formData, config)
        .then((response) => {
          if (this.files.file_doc != null) this.has_file = true;
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
          // location.reload();
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
      } else {
        axios
        .post(route("trabajador.actualizar_vacuna"), formData, config)
        .then((response) => {
          if (this.files.file_doc != null) this.has_file = true;
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
          // location.reload();
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
      }
    },
    async buscarTipoVacuna() {
      await axios
        .get(`api/vacu_tipos/tipo-vacunas`)
        .then((response) => {
          this.optionVacuna = response.data;
          // this.is_loading = true;
        })
        .catch((error) => {
          console.log(error);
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
    showDocument() {
      if(this.rol!=5){
         window.open(
        process.env.MIX_APP_URL + `api/vacunas/show/${this.persona_id}`,
        "_blanck"
      );
      }else{
           window.open(
        process.env.MIX_APP_URL + `api/vacunas_trabajador/show/${this.info_vacunas[0].persona_id}`,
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
  color: #74788d;
  font-size: 14px;
  font-family: "Poppins", "Arial", "Helvetica Neue", sans-serif;
}
.input {
  border: #74788d solid 1px;
}
</style>
