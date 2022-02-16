<template>
  <div>
    <b-container>
    <b-card>
        <h5 style="color: #64001D;">Datos para crear un nuevo estudio.</h5>
            <b-row>
              <b-col>
                <b-form-group label-size="sm" id="input-group-19" label="Seleccione Grado:" label-for="input-2">
                  <b-form-select
                    size="sm"
                    :options="grados">
                  </b-form-select>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group label-size="sm" id="input-group-20" label="Descripcion Grado:" label-for="input-2">
                  <b-form-input
                    id="input-2"
                    size="sm"
                    placeholder="Ingrese descripcion del grado"
                    autocomplete="off"
                  ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group label-size="sm" id="input-group-21" label="Institucion:" label-for="input-2">
                  <b-form-select
                    size="sm"
                    :options="optionsInstitucion">
                  </b-form-select>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group label-size="sm" id="input-group-21" label="Fecha de Obtencion:" label-for="input-2">
                  <b-form-datepicker
                    size="sm"
                    class="mb-2">
                    </b-form-datepicker>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group label-size="sm" id="input-group-19" label="País:" label-for="input-2">
                  <b-form-select
                    size="sm"
                    :options="optionPais">
                  </b-form-select>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group label-size="sm" id="input-group-19" label="Realiza Investigación:" label-for="input-2">
                  <b-form-select
                    size="sm"
                    :options="optionsSINO">
                  </b-form-select>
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
                      <div class="m-2" v-if="idiomaForm.status_doc == null || idiomaForm.status_doc == false">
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
                              v-if="idiomaForm.status_doc == null || idiomaForm.status_doc == false"
                              >Click para subir archivo
                            </span>
                            <span v-else>Click para cambiar archivo</span>
                            <input
                              @change="verNombreArchivo($event)"
                              type="file"
                              class="sr-only"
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
              <b-button variant="danger">Limpiar</b-button>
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
  props: ["grados"],
  data() {
    return {
      tabs: [],
      tabCounter: 1,

      documentoForm: {
        tipo_documento_id: 1,
        numero_documento: null,
        servicio_militar: null,
        arma_militar: null,
        clase_militar: null,
        grado_militar: null,
        persona_id: 1,
        fecha_vencimiento: null,
        es_principal: true,
        status_doc: null,
        tipo_documento_legajo_id: 1,
      },
      //PARA ENVIAR A LOS DATOS DE LA TABLA INFO_IDIOMAS
      idiomaForm:{
          idioma_id: 1,
          documento_legajo_id: 1,
          es_principal: null,
          nivel_conversacion: null,
          nivel_escritura: null,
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
      optionsInstitucion:[
          { value: 'UNIVERSIDAD NACIONAL SAN AGUSTIN', text: 'UNIVERSIDAD NACIONAL SAN AGUSTIN' },
          { value: 'UNIVERSISDAD NACIONAL DE INGENIERIAS', text: 'UNIVERSISDAD NACIONAL DE INGENIERIAS' },
          { value: 'UNIVERSIDAD TECNOLOGICA DEL PERU', text: 'UNIVERSIDAD TECNOLOGICA DEL PERU' },
          { value: 'UNIVERSODAD CATOLICA SANTA MARIA', text: 'UNIVERSODAD CATOLICA SANTA MARIA' },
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
    };
  },
  created() {
    
  },
  methods: {
    verNombreArchivo(event) {
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.idiomaForm.status_doc =  true;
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
      const json = JSON.stringify(this.idiomaForm);
      formData.append("idiomaForm", json);

      axios
        .post("escalafon/subir-archivo", formData, config)
        .then(function (response) {
          console.log(response.data);
        })
        .catch((error) => {
          self.$forceUpdate();
          console.log("Error: " + error);
        });
    },
    actualizar() {
    },
    limpiar() {
    },
    closeTab(x) {
      this.tabs.splice(x - 1, 1);
      this.tabCounter--;
    },
    newTab() {
      this.tabs.push(this.tabCounter++);
    },

    changeTabIndex: function (value) {
      this.$emit("child-tabIndex", value);
    },
  },
};
</script>