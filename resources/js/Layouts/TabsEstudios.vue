<template>
  <div>
    <b-container>
    <b-card>
        <h5 style="color: #64001D;">Datos para crear un nuevo estudio.</h5>
            <b-row>
              <b-col cols="4">
                <b-form-group label-size="sm" id="input-group-19" label="Grado Académico:" label-for="input-2">
                  <b-form-select
                    v-model="estudioForm.grado_id"
                    size="sm"
                    :disabled="accion == 'Desactivar'"
                    :options="grados">
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione grado</option>
                    </template>
                  </b-form-select>
                </b-form-group>
              </b-col>
              <b-col >
                <b-form-group label-size="sm" id="input-group-20" label="Descripcion Grado:" label-for="input-2">
                  <b-form-input
                    id="input-2"
                    v-model="estudioForm.descripcion_grado"
                    size="sm"
                    placeholder="Ingrese descripcion del grado"
                    :formatter="formatter"
                    autocomplete="off"
                    :disabled="accion == 'Desactivar'"
                  ></b-form-input>
                </b-form-group>
              </b-col>
              
            </b-row>
            <b-row>
              <b-col>
                <b-form-group label-size="sm" id="input-group-21" label="Institucion:" label-for="input-2">
                  <b-form-select
                    v-model="estudioForm.institucion_id"
                    size="sm"
                    :disabled="accion == 'Desactivar'"
                    :options="optionsInstitucion">
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione institución</option>
                    </template>
                  </b-form-select>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group label-size="sm" id="input-group-21" label="Fecha de Obtención:" label-for="input-2">
                  <b-form-datepicker
                    v-model="estudioForm.fecha_obtencion"
                    size="sm"
                    :disabled="accion == 'Desactivar'"
                    placeholder="Seleccione fecha"
                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                    class="mb-2">
                    </b-form-datepicker>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group label-size="sm" id="input-group-19" label="Validado por Sunedu:" label-for="input-2">
                  <!-- <b-form-select
                    v-model="estudioForm.validado_sunedu"
                    size="sm"
                    :disabled="accion == 'Desactivar'"
                    :options="optionsSINO">
                  </b-form-select> -->
                  <b-form-radio
                    v-model="estudioForm.validado_sunedu"
                    value= true
                    >Si
                  </b-form-radio>
                  <b-form-radio
                    v-model="estudioForm.validado_sunedu"
                    value= false
                    >No
                  </b-form-radio>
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
                      <div class="m-2" v-if="estudioForm.status_doc == null || estudioForm.status_doc == false">
                        Ningún archivo seleccionado
                      </div>
                      <div v-else class="m-2">
                        <b>Archivo cargado:</b> {{ files.file_doc.name }}
                      </div>
                      <div
                          style="background-color: #113b66; width: 300px"
                          class="text-center text-light rounded container"
                        >
                          <label>
                            <span
                              v-if="estudioForm.status_doc == null || estudioForm.status_doc == false"
                              >Click para subir archivo
                            </span>
                            <span v-else>Click para cambiar archivo</span>
                            <input
                              @change="verNombreArchivo($event)"
                              type="file"
                              class="sr-only"
                              :disabled="accion == 'Desactivar'"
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
              <b-button variant="danger" @click="limpiar">Limpiar</b-button>
              <b-button @click="registrar" variant="success">
                Registrar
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
      accion: "Habilitar",
      tabs: [],
      tabCounter: 1,
      grados: [],
      optionsInstitucion: [],
      estudioForm:{
          grado_id: null,
          tipo_documento_legajo_id: 4,
          descripcion_grado: this.descripcion_grado,
          institucion_id: null,
          fecha_obtencion: this.fecha_obtencion,
          validado_sunedu: null,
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
    };
  },
  created() {
    this.buscarIdioTipo();
    this.buscarInstTipo();
  },
  methods: {
    isNumber (event) {
      if (!/^[0-9]+$/.test(event.key) || event.key === '.') return event.preventDefault();    
    },
    formatter (value) {
      return value.toUpperCase();
    },
    verNombreArchivo(event) {
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.estudioForm.status_doc =  true;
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
          // console.log(response.data);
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
        this.estudioForm.descripcion_grado = '';
        this.estudioForm.institucion_id = null;
        this.estudioForm.fecha_obtencion = null;
        this.estudioForm.validado_sunedu = null;
        this.estudioForm.status_doc = null;
    },
    async buscarIdioTipo() {
      let me = this;
      await axios
        .get(`api/grad_tipos/tipo-grados`)
        .then(function (response) {
          me.grados = response.data;
          console.log("me.grados:", me.grados)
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
          console.log("me.optionsInstitucion:", me.optionsInstitucion)
        })
        .catch(function (error) {
          console.log(error);
        });
    },
  },
};
</script>