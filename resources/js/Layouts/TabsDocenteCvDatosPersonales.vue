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
        :header="`Datos Personales`"
        header-bg-variant="secondary"
        header-text-variant="white"
      >
       <b-row >
          <b-card-body class="text-center tw-justify-items-center mt-0 mb-0 ml3 mr3 pt-0 pb-0 pl3 pr3">
            <b-row>
              <b-col>
                <b-form-group id="input-group-8" label="Nombres y Apellidos" label-for="input-8"                 
                  class="label text-left"
                  invalid-feedback="Debe ingresar su Nombres y Apellidos"                
                >
                <b-form-input
                    id="input-8"
                    class="input"
                    v-model="cvPersonaForm.nombres_apellidos"
                    placeholder="Ingrese nombre  y apellidos"
                    :readonly="accion == 'Mostrar' || this.status_encontrado == false"
                    :formatter="formatter"
                    required
                    autocomplete="off"
                    trim
                    ></b-form-input>
                  </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-8" label="DNI:" label-for="input-8"                 
                  class="label text-left"
                  invalid-feedback="Debe ingresar el dni del trabajador"                
                >
                <b-form-input
                    required
                    id="input-8"
                    class="input"
                    v-model="cvPersonaForm.dni"
                    placeholder="Ingrese dni"
                    @keypress="isNumber"
                    :readonly="accion == 'Mostrar' || this.status_encontrado == false"
                    :formatter="formatter"
                    maxlength="8"
                    autocomplete="off"
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-7" 
                  label="Correo Institucional"
                  class="label text-left"
                  label-for="input-7"
                  >
                  <b-form-input
                    id="input-8"
                    class="input"
                    v-model="cvPersonaForm.correo_institucional"
                    placeholder="Ingrese correo institucional"
                    :readonly="accion == 'Mostrar' || this.status_encontrado == false"
                    required
                    autocomplete="off"
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-8" label="Correo Personal" label-for="input-8"                 
                  class="label text-left"
                  invalid-feedback="Debe ingresar correo personal"                
                >
                <b-form-input
                    id="input-8"
                    class="input"
                    v-model="cvPersonaForm.correo_personal"
                    placeholder="Ingrese correo personal"
                    :readonly="accion == 'Mostrar' || this.status_encontrado == false"
                    required
                    autocomplete="off"
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-7" 
                  label="Direcciòn Real (donde vive):"
                  class="label text-left"
                  label-for="input-7"
                  invalid-feedback="Debe ingresar una direacción valida"
                  >
                  <b-form-input
                    id="input-8"
                    class="input"
                    v-model="cvPersonaForm.direccion_real"
                    placeholder="Ingrese dirección real"
                    :readonly="accion == 'Mostrar' || this.status_encontrado == false"
                    :formatter="formatter"
                    required
                    autocomplete="off"
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-8" label="Dirección registrada en el DNI:" label-for="input-8"                 
                  class="label text-left"
                  invalid-feedback="Debe ingresar el DNI"                
                >
                    <b-form-input
                    id="input-8"
                    class="input"
                    v-model="cvPersonaForm.direccion_dni"
                    placeholder="Ingrese dirección registrada de DNI"
                    :readonly="accion == 'Mostrar' || this.status_encontrado == false"
                    :formatter="formatter"
                    required
                    autocomplete="off"
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-7" 
                  label="Celular"
                  class="label text-left"
                  label-for="input-7"
                  invalid-feedback="Debe ingresar un número valido"
                  >
                    <b-form-input
                    id="input-7"
                    class="input"
                    v-model="cvPersonaForm.celular"
                    placeholder="Ingrese número valido"
                    :readonly="accion == 'Mostrar' || this.status_encontrado == false"
                    :formatter="formatter"
                    autocomplete="off"
                    required
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-8" label="Código docente UNSA " label-for="input-8"                 
                  class="label text-left"
                  invalid-feedback="Debe ingresar código docente"                
                >
                    <b-form-input
                    id="input-8"
                    class="input"
                    v-model="cvPersonaForm.codigo_docente"
                    placeholder="Ingrese código docente"
                    :readonly="accion == 'Mostrar' || this.status_encontrado == false"
                    :formatter="formatter"
                    required
                    autocomplete="off"
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-10" label="Nacionalidad:" label-for="input-10"
                :state="validar_nacionalidad"
                style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
                invalid-feedback="Debe seleccionar el pais del trabajador" 
                class="label text-left"       
                >
                  <v-select
                    size="lg"
                    v-model="cvPersonaForm.nacionalidad"
                    :options="optionPais"
                    class="input"
                    style="border-radius:8px;"
                    label="text"
                    value="value"
                    :reduce="(cargo) => cargo.value"
                    placeholder="Búsqueda por nombre de país"
                    trim
                  />
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-8" label="Año de ingreso a la UNSA" label-for="input-8"                 
                  class="label text-left"
                  invalid-feedback="Debe ingresar el año de ingreso"                
                >       <b-form-datepicker
                    v-model="cvPersonaForm.anio_ingreso"
                    class="input"
                    :disabled="accion == 'Mostrar' || this.status_encontrado == false"
                    placeholder="Ingrese ó seleccione fecha de nacimiento"
                    autocomplete="off"
                    id="datepicker-dateformat2"
                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                    locale="es-ES"
                    trim
                  >
                  </b-form-datepicker>
                    <!-- <b-form-input
                    id="input-8"
                    class="input"
                    v-model="cvPersonaForm.anio_ingreso"
                    placeholder="Ingrese año de ingreso a la UNSA"
                    :readonly="accion == 'Mostrar' || this.status_encontrado == false"
                    :formatter="formatter"
                    required
                    autocomplete="off"
                    trim
                    ></b-form-input> -->
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-7" 
                  label="Régimen de dedicación"
                  class="label text-left"
                  label-for="input-7"
                  invalid-feedback="Debe ingresar regimen de dedicación"
                  >
                    <b-form-input
                    id="input-7"
                    class="input"
                    v-model="cvPersonaForm.regimen"
                    placeholder="Ingrese regimen de dedicación"
                    :readonly="accion == 'Mostrar' || this.status_encontrado == false"
                    :formatter="formatter"
                    autocomplete="off"
                    required
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-8" label="Categoria docente" label-for="input-8"                 
                  class="label text-left"
                  invalid-feedback="Debe ingresar la categoria docente"                
                >
                    <b-form-input
                    id="input-8"
                    class="input"
                    v-model="cvPersonaForm.categoria"
                    placeholder="Ingrese categoria docente"
                    :readonly="accion == 'Mostrar' || this.status_encontrado == false"
                    :formatter="formatter"
                    required
                    autocomplete="off"
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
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
              <div v-if="this.es_pdf == false">
                <b-alert show variant="danger">(*) El archivo debe estar en formato PDF</b-alert>
              </div>              
              <div v-if="this.tamaño_maximo_archivo == false">
                <b-alert show variant="danger">(*) El archivo no debe superar los 10 MB.</b-alert>
              </div>
              <div v-if="accion != 'Mostrar'">          
                <b-form-group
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
  name: "tabs-docente-cv-datos-personales",
  props: {
    personal: Object,
  },
  data() {
    return {
      tamaño_maximo_archivo:null,
      es_pdf:null,
      id_archivo: null,
      accion: "",
      has_file: false,
      persona_id:null,
      files: {
        status_doc: null,
        file_doc: null,
      },
      status_encontrado: true,
      optionPais: [],
      cvPersonaForm:{
        nombres_apellidos:null,
        dni:null,
        direccion_real:null,
        direccion_dni:null,
        correo_institucional:null,
        correo_personal:null,
        celular:null,
        codigo_docente:null,
        nacionalidad:null,
        anio_ingreso:null,
        regimen:null,
        categoria:null,
      },
      infoDocAneCV:{
        persona_id: this.persona_id,
        desclaracion_jurada:null,
      },
      is_loading: false,
      state_registro:false,
      state_check: null,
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

    this.loadPaises();
    if (!this.personal || !this.personal.id) {
      this.accion = "Crear";

    } else {
      this.accion = "Mostrar";
      this.cvPersonaForm = {
        nombres_apellidos: this.personal.nombres_apellidos,
        dni: this.personal.dni,
        direccion_real: this.personal.direccion_real,
        direccion_dni: this.personal.direccion_dni,
        correo_institucional: this.personal.correo_institucional,
        correo_personal: this.personal.correo_personal,
        correo_institucional: this.personal.correo_institucional,
        celular: this.personal.celular,
        codigo_docente: this.personal.codigo_docente,
        nacionalidad: this.personal.nacionalidad,
        anio_ingreso: this.personal.anio_ingreso,
        regimen: this.personal.regimen,
        categoria: this.personal.categoria,
      };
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
     // },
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
  async loadPaises() {
      await axios
        .get(`api/ubigeos/paises`)
        .then(response => {
          this.optionPais = response.data;
        })
        .catch(error => {
          console.log(error);
        });
  },
  isNumber (event) {
      if (!/^[0-9]+$/.test(event.key) || event.key === '.') return event.preventDefault();
  },
  validar(){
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
    const json1 = JSON.stringify(this.cvPersonaForm);
    console.log("Este Objeto es ",json1);
    formData.append("personaForm",json1);
    //if(this.rol!=5){
      axios
        .post(route("trabajador.cvpersonales.store"), formData)
        .then(response => {
          if(response.data.status){
            this.accion = "Mostrar";
            this.persona_id = response.data.persona_id;
            this.show_mensaje(response.data.mensaje, response.data.status);
          }
        })
        .catch((error) => {
          console.log("Error: " + error);
        });
      //}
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
    let id_persona =  this.persona_id == null ? this.personal.id : this.persona_id;
    axios
        .put(route("trabajador.cvpersonales.update", id_persona), this.cvPersonaForm)
        .then(response => {
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
        })
        .catch((error) => {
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
.cv-container {
  background-color: #f8f8f8;
  padding: 20px;
  border: 1px solid #ddd;
  border-radius: 5px;
}

.cv-heading {
  font-size: 24px;
  font-weight: bold;
  margin-bottom: 10px;
}

.cv-name {
  font-size: 15px;
  font-weight: bold;
  color: rgb(80, 76, 76);
  margin-bottom: 10px;
}

.cv-contact {
  margin-bottom: 10px;
}

.cv-experience {
  margin-bottom: 20px;
}

.cv-skills {
  margin-bottom: 20px;
}

.cv-education {
  margin-bottom: 20px;
}
</style>
