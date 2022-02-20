<template>
  <div>
    <b-container>
    <b-card>
        <h5 style="color: #64001D;">Datos para crear un nuevo idioma.</h5>
            <b-row>
            <b-col>
            <b-form-group id="input-group-23" label="Seleccione Idioma:" label-for="input-23">
                <b-form-select 
                    v-model="idiomaForm.idioma_id" 
                    :options="tipo_idiomas" 
                    :disabled="accion == 'Desactivar'"
                    class="mt-0">
                </b-form-select>
                </b-form-group>
            </b-col>
            <b-col>
                <b-form-group id="input-group-23" label="Nivel Conversación:" label-for="input-23">
                <b-form-select 
                    v-model="idiomaForm.nivel_conversacion" 
                    :options="optionsNivelIdioma" 
                    :disabled="accion == 'Desactivar'"
                    class="mt-0">
                </b-form-select>
                </b-form-group>
            </b-col>
            <b-col>
                <b-form-group id="input-group-23" label="Nivel Escritura:" label-for="input-23">
                <b-form-select 
                    v-model="idiomaForm.nivel_escritura" 
                    :options="optionsNivelIdioma" 
                    :disabled="accion == 'Desactivar'"
                    class="mt-0">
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
  name: "tabs-idiomas",
  props: {
     persona_id: Number,
     principal: Boolean,
    //  idiomas: Array,
  },
  data() {
    return {
      // tabs: [],
      // tabCounter: 1,
      // documentoForm: {
      //   tipo_documento_id: 1,
      //   numero_documento: null,
      //   servicio_militar: null,
      //   arma_militar: null,
      //   clase_militar: null,
      //   grado_militar: null,
      //   persona_id: 1,
      //   fecha_vencimiento: null,
      //   es_principal: true,
      //   status_doc: null,
      //   tipo_documento_legajo_id: 1,
      // },
      //PARA ENVIAR A LOS DATOS DE LA TABLA INFO_IDIOMAS
      tipo_idiomas: [],
      idiomaForm:{
          idioma_id: this.idioma_id,
          tipo_documento_legajo_id: 1,
          es_principal: this.principal,
          nivel_conversacion: 1,
          nivel_escritura: 2,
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
    };
  },
  created() {
    this.buscarIdioTipo();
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
        .post("escalafon/registrar-idioma", formData, config)
        .then(function (response) {
          console.log(response.data);
        })
        .catch((error) => {
          self.$forceUpdate();
          console.log("Error: " + error);
        });
      this.accion = this.accion === "Desactivar" ? "Habilitar" : "Desactivar";
    },
    actualizar() {
    },
    limpiar() {
      this.idiomaForm.idioma_id = null;
      this.idiomaForm.nivel_conversacion = null;
      this.idiomaForm.nivel_escritura = null;
      this.idiomaForm.status_doc = null;

    },
    async buscarIdioTipo() {
      let me = this;
      await axios
        .get(`api/idio_tipos/tipo-idiomas`)
        .then(function (response) {
          me.tipo_idiomas = response.data;
          console.log("me.tipo_idiomas:", me.tipo_idiomas)
        })
        .catch(function (error) {
          console.log(error);
        });
    },
  },
};
</script>