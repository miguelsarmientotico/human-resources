<template>
  <div>
    <b-container>
    <b-card>
        <h5 style="color: #64001D;">Datos para crear un nuevo estudio.</h5>
            <b-row>
              <b-col cols="4">
                <b-form-group label-size="sm" id="input-group-19" label="Grado Académico:" label-for="input-2"
                :state="validar_grado"
                invalid-feedback="Debe seleccionar el grado académico"
                >
                  <b-form-select
                    v-model="estudioForm.grado_id"
                    size="sm"
                    :disabled="accion == 'Mostrar' || accion == 'Mostrar_estudio'"
                    :options="grados"
                    trim
                    >
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione grado</option>
                    </template>
                  </b-form-select>
                </b-form-group>
              </b-col>
              <b-col >
                <b-form-group label-size="sm" id="input-group-20" label="Descripcion Grado:" label-for="input-2"
                :state="validar_descripcionG"
                invalid-feedback="Debe ingresar la descripción"
                >
                  <b-form-input
                    id="input-2"
                    v-model="estudioForm.descripcion_grado"
                    size="sm"
                    placeholder="Ingrese descripcion del grado"
                    :formatter="formatter"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_estudio'"
                    trim
                  ></b-form-input>
                </b-form-group>
              </b-col>
              
            </b-row>
            <b-row>
              <b-col>
                <b-form-group label-size="sm" id="input-group-19" label="Validado por Sunedu:" label-for="input-2"
                :state="validar_sunedu"
                invalid-feedback="Debe seleccionar SI/NO"                
                >
                  <b-form-radio
                    v-model="estudioForm.validado_sunedu"
                    :disabled="accion == 'Mostrar' || accion == 'Mostrar_estudio'"
                    value= true
                    trim
                    >Si
                  </b-form-radio>
                  <b-form-radio
                    v-model="estudioForm.validado_sunedu"
                    :disabled="accion == 'Mostrar' || accion == 'Mostrar_estudio'"
                    value= false
                    trim
                    >No
                  </b-form-radio>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group label-size="sm" id="input-group-21" label="Institucion:" label-for="input-2"
                :state="validar_institucion"
                invalid-feedback="Debe seleccionar la institucion"  
                >
                  <b-form-select
                    v-model="estudioForm.institucion_id"
                    size="sm"
                    :disabled="accion == 'Mostrar' || accion == 'Mostrar_estudio'"
                    :options="optionsInstitucion"
                    trim
                    >
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione institución</option>
                    </template>
                  </b-form-select>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group label-size="sm" id="input-group-21" label="Fecha de Obtención:" label-for="input-2"
                :state="validar_fechaO"
                invalid-feedback="Fije la fecha de obtencion"  
                >
                  <b-form-datepicker
                    v-model="estudioForm.fecha_obtencion"
                    size="sm"
                    :disabled="accion == 'Mostrar' || accion == 'Mostrar_estudio'"
                    placeholder="Seleccione fecha"
                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                    class="mb-2"
                    trim
                    >
                    </b-form-datepicker>
                </b-form-group>
              </b-col>
            </b-row>
          <b-row>
            <b-card-body class="text-center tw-justify-items-center">
              <div
                  class="border border-secondary rounded text-secondary m-3 p-3"
                  style="border-width: 3px !important"
                >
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
                              :disabled="accion == 'Mostrar' || accion == 'Mostrar_estudio'"
                            />
                          </label>
                        </div>
                    </div>
                  </div>
                </div>
            </b-card-body>
          </b-row>
          <b-row>
            <b-col class="text-center">
              <b-button v-if="accion == 'Crear' || accion == 'Editar'" variant="danger" @click="limpiar">Limpiar</b-button>
              <b-button v-if="accion == 'Crear'" @click="validar_state()" variant="success"
              >
                Registrar
              </b-button>
              <b-button
                v-if="accion == 'Mostrar' || accion == 'Mostrar_estudio'"
                @click="accion = 'Editar'"
                variant="warning"
                >Editar</b-button
              >
              <b-button v-if="accion == 'Editar'" @click="actualizar" variant="success">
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
  name: "tabs-estudios",
  props: {
    persona_id: Number,
  },
  data() {
    return {
      accion: "",
      tabs: [],
      tabCounter: 1,
      grados: [],
      optionsInstitucion: [],
      estudioForm:{
          grado_id: null,
          descripcion_grado: null,
          institucion_id: null,
          fecha_obtencion: this.fecha_obtencion,
          validado_sunedu: null,
          tipo_documento_legajo_id: 4,
          persona_id: this.persona_id,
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
      // optionsInstitucion:[
      //     { value: 'UNIVERSIDAD NACIONAL SAN AGUSTIN', text: 'UNIVERSIDAD NACIONAL SAN AGUSTIN' },
      //     { value: 'UNIVERSISDAD NACIONAL DE INGENIERIAS', text: 'UNIVERSISDAD NACIONAL DE INGENIERIAS' },
      //     { value: 'UNIVERSIDAD TECNOLOGICA DEL PERU', text: 'UNIVERSIDAD TECNOLOGICA DEL PERU' },
      //     { value: 'UNIVERSODAD CATOLICA SANTA MARIA', text: 'UNIVERSODAD CATOLICA SANTA MARIA' },
      // ],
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
      state_registro:false,
    };
  },
  created() {
    this.buscarIdioTipo();
    this.buscarInstTipo();
    this.accion = "Crear";
  },
  computed: {
    // validar_state(){
    //   if(
    //     this.validar_grado == null || this.validar_grado == false ||
    //     this.validar_descripcionG == null || this.validar_descripcionG == false ||
    //     this.validar_sunedu == null || this.validar_sunedu == false ||
    //     this.validar_institucion == null || this.validar_institucion == false ||
    //     this.validar_fechaO == null || this.validar_fechaO == false
    //     ){
    //     return true;
    //   }
    //   else{
    //     return false;
    //   }
    // },
    validar_grado() {
      // if(this.estudioForm.grado_id == null) return null;
      // if(this.estudioForm.grado_id != null) return this.estudioForm.grado_id > 0 ? true : false;
      return (this.state_registro && this.estudioForm.grado_id == null) ?  false : true;
    },
    validar_descripcionG() {
      // if(this.estudioForm.descripcion_grado == null) return null;
      // if(this.estudioForm.descripcion_grado != null) return this.estudioForm.descripcion_grado.length > 0 ? true : false;
      if(this.state_registro)
        return (this.estudioForm.descripcion_grado == null) ? false : this.estudioForm.descripcion_grado.length > 0 && this.estudioForm.descripcion_grado.length < 251;
      return (this.estudioForm.descripcion_grado == null) ? null : this.estudioForm.descripcion_grado.length > 0 && this.estudioForm.descripcion_grado.length < 251;
    },
    validar_sunedu() {
      // if(this.estudioForm.validado_sunedu == null) return null;
      // if(this.estudioForm.validado_sunedu != null) return this.estudioForm.validado_sunedu.length > 0 ? true : false;
      if(this.state_registro)
        return (this.estudioForm.validado_sunedu == null) ? false : this.estudioForm.validado_sunedu.length > 0 && this.estudioForm.validado_sunedu.length < 251;
      return (this.estudioForm.validado_sunedu == null) ? null : this.estudioForm.validado_sunedu.length > 0 && this.estudioForm.validado_sunedu.length < 251;
    },
    validar_institucion() {
      // if(this.estudioForm.institucion_id == null) return null;
      // if(this.estudioForm.institucion_id != null) return this.estudioForm.institucion_id > 0 ? true : false;
      return (this.state_registro && this.estudioForm.institucion_id == null) ?  false : true;
    },
    validar_fechaO() {
      // if(this.estudioForm.fecha_obtencion == null) return null;
      // if(this.estudioForm.fecha_obtencion != null) return this.estudioForm.fecha_obtencion.length > 0 ? true : false;
      if(this.state_registro)
        return (this.estudioForm.fecha_obtencion == null) ? false : this.estudioForm.fecha_obtencion.length > 0 && this.estudioForm.fecha_obtencion.length < 251;
      return (this.estudioForm.fecha_obtencion == null) ? null : this.estudioForm.fecha_obtencion.length > 0 && this.estudioForm.fecha_obtencion.length < 251;
    },
  },
  methods: {
    validar_state(){
      this.state_registro = true;
      if(this.validar_tipoD == false || this.validar_institucion == false)
        return;
      if(
        // this.validar_grado == null || this.validar_grado == false ||
        this.validar_descripcionG == null || this.validar_descripcionG == false ||
        this.validar_sunedu == null || this.validar_sunedu == false ||
        // this.validar_institucion == null || this.validar_institucion == false ||
        this.validar_fechaO == null || this.validar_fechaO == false
        )
        return;
      this.registrar();
    },
    isNumber (event) {
      if (!/^[0-9]+$/.test(event.key) || event.key === '.') return event.preventDefault();    
    },
    formatter (value) {
      return value.toUpperCase();
    },
    verNombreArchivo(event) {
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.files.status_doc =  true;
    },
    registrar(){
       var self = this;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      let formData = new FormData();
      formData.append("documento", this.files.file_doc);
      const json = JSON.stringify(this.estudioForm);
      formData.append("estudioForm", json);

      axios
        .post("escalafon/registrar-estudio", formData, config)
        .then(function (response) {
          self.accion = "Mostrar_estudio";
          self.show_mensaje(response.data.mensaje, response.data.status);
        })
        .catch((error) => {
          self.$forceUpdate();
          console.log("Error: " + error);
        });
      // this.accion = this.accion === "Desactivar" ? "Habilitar" : "Desactivar";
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
    actualizar() {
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
    async buscarIdioTipo() {
      let me = this;
      await axios
        .get(`api/grad_tipos/tipo-grados`)
        .then(function (response) {
          me.grados = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
    async buscarInstTipo() {
      let me = this;
      await axios
        .get(`api/inst_tipos/tipo-instituciones`)
        .then(function (response) {
          me.optionsInstitucion = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
  },
};
</script>