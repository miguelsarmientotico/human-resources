<template>
    <div>
        <br>
        <b-card
            style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
            border-variant="secondary"
            :header="`Información de Datos Medicos y Clínicos`"
            header-bg-variant="secondary"
            header-text-variant="white"        
        >
        <b-row>
          <b-col>
            <b-form-group label="Examen médico:" 
              style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
              label-size="sm"
              :state="validar_examen_medico"
              invalid-feedback="Debe ingresar el concepto"
            >
              <b-form-input
                    v-model="infoMedicaForm.descripcion_examen"
                    :readonly="accion == 'Mostrar'"
                    
                    size="sm"
                    :formatter="formatter"
                    autocomplete="off"
                    placeholder="Ingrese descripción y/o nombre del examen medico ha registrar"
                    class="input"
                    trim
              ></b-form-input>
            </b-form-group>
          </b-col>          
          <b-col cols="4">
            <b-form-group label="Fecha examén:" 
              style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
              label-size="sm"
              invalid-feedback="Debe fijar la fecha del exámen"
            >
              <b-form-datepicker
                    v-model="infoMedicaForm.fecha_examen"
                    :disabled="accion == 'Mostrar'"
                    :state="validar_fecha"
                    size="sm"
                    class="mb-2 input"
                    placeholder="Fijar fecha exámen"
                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                    trim
              >
              </b-form-datepicker>
            </b-form-group>
          </b-col>
        </b-row>
        <b-row>
          <b-col cols="4">
            <b-form-group label="Fecha inicial descanso medico:" 
              style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
              label-size="sm"
              :state="validar_fecha_inicio"
              invalid-feedback="Debe fijar la fecha inicio del descanso"
            >
              <b-form-datepicker
                v-model="infoMedicaForm.fecha_inicio_descanso"
                :disabled="accion == 'Mostrar'"
                size="sm"
                class="mb-2 input"
                placeholder="Fije fecha inicio"
                :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                trim
              >
              </b-form-datepicker>
            </b-form-group>
          </b-col>
          <b-col cols="4">
            <b-form-group label="Fecha final descanso medico:" 
              style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
              label-size="sm"
              :state="validar_fecha_fin"
              invalid-feedback="Debe fijar la fecha fin del descanso"
            >
              <b-form-datepicker
                v-model="infoMedicaForm.fecha_fin_descanso"
                :disabled="accion == 'Mostrar'"
                size="sm"
                :min="min_final"
                class="mb-2 input"
                placeholder="Fije fecha fin"
                :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                trim
              >
              </b-form-datepicker>
            </b-form-group>
          </b-col>
          <b-col cols="4">
            <b-form-group label="Horas descanso:" 
              style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
              label-size="sm"
            >
              <b-form-input
                    v-model="infoMedicaForm.horas_descanso"
                    size="sm"
                    :readonly="true"
                    autocomplete="off"
                    placeholder="Ingrese las horas del descanso medico"
                    class="input"
                    @keypress="isNumber($event)"
                    trim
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
          </div>
        </b-card-body>
      </b-row>
        <b-row class="text-center">
          <b-col>
                <b-button squared v-if="accion == 'Crear' || accion == 'Editar'" variant="danger" @click="limpiar">Limpiar</b-button>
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
    </div>
</template>
<script>
export default {
    name: "tabs-datos-medicos",
    props: {
      persona_id: Number,
      info_datos_medicos: Array,
    },
    data() {
      const now = new Date();
      const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
      const minDate = new Date(today);
      return {
          accion: "",
          has_file: false,
          files: {
            status_doc: null,
            file_doc: null,
          },
          infoMedicaForm:{
            persona_id: this.persona_id,
            descripcion_examen: null,
            fecha_examen: null,
            fecha_inicio_descanso: null,
            fecha_fin_descanso: null,
            horas_descanso: null,
            tipo_documento_legajo_id: 7,
          },
          min_inicial: minDate,
          min_final: null,
          state_registro: false,
      }
    },
    created(){
      // console.log("this.info_datos_medicos", this.persona_id);      
      if(!this.info_datos_medicos || this.info_datos_medicos.length == 0){
        this.accion = "Crear";
      } else {
        this.infoMedicaForm = {
            id: this.info_datos_medicos[0].id,
            persona_id: this.persona_id,
            descripcion_examen: this.info_datos_medicos[0].descripcion_examen,
            fecha_examen: this.info_datos_medicos[0].fecha_examen,
            fecha_inicio_descanso: this.info_datos_medicos[0].fecha_inicio_descanso,
            fecha_fin_descanso: this.info_datos_medicos[0].fecha_fin_descanso,
            horas_descanso: this.info_datos_medicos[0].horas_descanso,
            tipo_documento_legajo_id: 7,
        };
        this.accion = "Mostrar";
        this.has_file = this.info_datos_medicos[0].documento_legajo_id ? true : false;
      }
    },
    computed: {
      validar_examen_medico(){
        if(this.state_registro)
          return (this.infoMedicaForm.descripcion_examen == null) ? false : this.infoMedicaForm.descripcion_examen.length >= 5 && this.infoMedicaForm.descripcion_examen.length <= 50;
        return (this.infoMedicaForm.descripcion_examen == null) ? null : this.infoMedicaForm.descripcion_examen.length >= 5 && this.infoMedicaForm.descripcion_examen.length <= 50;
      },
      validar_fecha(){
        return (this.state_registro && this.infoMedicaForm.fecha_examen == null) ?  false : true;
      },
      validar_fecha_inicio(){
        return (this.state_registro && this.infoMedicaForm.fecha_inicio_descanso == null) ?  false : true;
      },
      validar_fecha_fin(){
        return (this.state_registro && this.infoMedicaForm.fecha_fin_descanso == null) ?  false : true;
      }
    },
    watch: {
      "infoMedicaForm.fecha_fin_descanso" (val){
        let inicial = new Date(`${this.infoMedicaForm.fecha_inicio_descanso}`);
        let final = new Date(`${this.infoMedicaForm.fecha_fin_descanso}`);
        // inicial = this.infoMedicaForm.fecha_inicio_descanso;
        // final = this.infoMedicaForm.fecha_fin_descanso;
        if(val != null){
          this.infoMedicaForm.horas_descanso = Math.abs(inicial - final) / 36e5;
        }
      },
      "infoMedicaForm.fecha_inicio_descanso" (val){
        if(val != null){
          this.min_final = new Date(`${this.infoMedicaForm.fecha_inicio_descanso}`);
          this.min_final.setDate(this.min_final.getDate() + 2);
        }        
      }
    },
    methods:{
      validar(){
        this.state_registro = true;
        if(
          this.validar_examen_medico == false || this.validar_examen_medico == null ||
          this.validar_fecha == false || this.validar_fecha == null ||
          this.validar_fecha_inicio == false || this.validar_fecha_inicio == null ||
          this.validar_fecha_fin == false || this.validar_fecha_fin == null
        )
        return;

        if(this.accion == "Crear")
          this.registrar();
        else if(this.accion == "Editar")
          this.actualizar();

      },
      formatter (value) {
        return String(value).substring(0,50).toUpperCase();
      },
      limpiar(){
        
      },
      isNumber (event) {
        if (!/^[0-9]+$/.test(event.key) || event.key === '.') return event.preventDefault();
      },
      registrar(){
        const config = {
          headers: {
            "content-type": "multipart/form-data",
          },
        };

        let formData = new FormData();
        formData.append("documento", this.files.file_doc);
        const json = JSON.stringify(this.infoMedicaForm);
        formData.append("infoMedicaForm", json);
        // console.log(">>>", this.infoMedicaForm);

        axios
          .post("escalafon/registrar-datos-medicos", formData, config)
          .then(response => {
              if(response.data.status){
                if (this.files.file_doc != null) this.has_file = true;
                this.accion = "Mostrar";
                this.show_mensaje(response.data.mensaje, response.data.status);
              }
            }
          ).catch(
            (error) => {
              console.log("Error:" + error);
            }
          )
      },
      actualizar(){        
        const config = {
          headers: {
            "content-type": "multipart/form-data",
          },
        };

        let formData = new FormData();
        formData.append("documento", this.files.file_doc);
        const json = JSON.stringify(this.infoMedicaForm);
        formData.append("infoMedicaForm", json);

        axios
        .post(route("escalafon.actualizar_datos_medicos"), formData, config)
        .then((response) => {
          if (this.files.file_doc != null) this.has_file = true;
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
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
      showDocument() {
        window.open(
          process.env.MIX_APP_URL + `api/info_medica/show/${this.persona_id}`,
          "_blanck"
        );
      },
      verNombreArchivo(event) {
        this.$forceUpdate();
        this.files.file_doc = event.target.files[0];
        this.files.status_doc = true;
      },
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
