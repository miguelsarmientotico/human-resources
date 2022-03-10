<template>
  <div>
    <b-container>
    <b-card>
        <h5 style="color: #64001D;">Datos del Idioma {{ tipo }}</h5>
            <b-row>
            <b-col>
            <b-form-group id="input-group-23" label="Idioma:" label-for="input-23"
            :state="validar_idiomaT"
            invalid-feedback="Debe seleccionar el idioma"
            >
                <b-form-select 
                    v-model="idiomaForm.idioma_id" 
                    :options="tipo_idiomas"
                    :disabled="accion == 'Mostrar'"
                    class="mt-0"
                    trim
                    >
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione idioma</option>
                    </template>
                </b-form-select>
                </b-form-group>
            </b-col>
            <b-col>
                <b-form-group id="input-group-23" label="Nivel Conversación:" label-for="input-23"
                  :state="validar_idiomaNC"
                  invalid-feedback="Debe seleccionar el nivel de conversacion"
                >
                <b-form-select 
                    v-model="idiomaForm.nivel_conversacion" 
                    :options="optionsNivelIdioma" 
                    :disabled="accion == 'Mostrar'"
                    class="mt-0"
                    trim
                    >
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione</option>
                    </template>
                </b-form-select>
                </b-form-group>
            </b-col>
            <b-col>
                <b-form-group id="input-group-23" label="Nivel Escritura:" label-for="input-23"
                  :state="validar_idiomaNE"
                  invalid-feedback="Debe seleccionar el nivel de escritura"               
                >
                <b-form-select 
                    v-model="idiomaForm.nivel_escritura" 
                    :options="optionsNivelIdioma" 
                    :disabled="accion == 'Mostrar'"
                    class="mt-0"
                    trim
                    >
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione</option>
                    </template>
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
                v-if="accion == 'Mostrar'"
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
  name: "tabs-idiomas",
  props: {
     persona_id: Number,
     principal: Boolean,
     info_idioma: Object,
  },
  data() {
    return {
      accion: "",
      tipo_idiomas: [],
      idiomaForm:{
          idioma_id: null,
          nivel_conversacion: null,
          nivel_escritura: null,
          tipo_documento_legajo_id: 2,
          persona_id: this.persona_id,
          es_principal: this.principal,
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
      tipo: null,
      state_registro: false,
    };
  },
  created() {
    if(!this.persona_id || !this.info_idioma || !this.info_idioma.id){
      this.accion = "Crear";
    } else {
      this.idiomaForm = {
        idioma_id: this.info_idioma.idioma_id,
        nivel_conversacion: this.info_idioma.nivel_conversacion,
        nivel_escritura: this.info_idioma.nivel_escritura,
        tipo_documento_legajo_id: 2,
        persona_id: this.persona_id,
        es_principal: this.principal,
      }
      console.log("el idioma:", this. idiomaForm);
      this.accion = "Mostrar";
    }
    this.tipo = this.principal ? "Principal" : "Adicional";
    this.buscarIdioTipo();
  },
  computed: {
    validar_idiomaT() {
      // if(this.idiomaForm.idioma_id == null) return null;
      // if(this.idiomaForm.idioma_id != null) return this.idiomaForm.idioma_id > 0 ? true : false;
      return (this.state_registro && this.idiomaForm.idioma_id == null) ?  false : true;
    },
    validar_idiomaNC() {
      // if(this.idiomaForm.nivel_conversacion == null) return null;
      // if(this.idiomaForm.nivel_conversacion != null) return this.idiomaForm.nivel_conversacion > 0 ? true : false;
      if(this.state_registro)
        return (this.idiomaForm.nivel_conversacion == null) ? false : this.idiomaForm.nivel_conversacion.length > 0 && this.idiomaForm.nivel_conversacion.length < 251;
      return (this.idiomaForm.nivel_conversacion == null) ? null : this.idiomaForm.nivel_conversacion.length > 0 && this.idiomaForm.nivel_conversacion.length < 251;
    },
    validar_idiomaNE() {
      // if(this.idiomaForm.nivel_escritura == null) return null;
      // if(this.idiomaForm.nivel_escritura != null) return this.idiomaForm.nivel_escritura > 0 ? true : false;
      if(this.state_registro)
        return (this.idiomaForm.nivel_escritura == null) ? false : this.idiomaForm.nivel_escritura.length > 0 && this.idiomaForm.nivel_escritura.length < 251;
      return (this.idiomaForm.nivel_escritura == null) ? null : this.idiomaForm.nivel_escritura.length > 0 && this.idiomaForm.nivel_escritura.length < 251;

    },
  },
  methods: {
    validar_state(){
      this.state_registro = true;
      if(this.validar_idiomaT == false)
        return;
      if(
        // this.validar_idiomaT == null || this.validar_idiomaT == false ||
        this.validar_idiomaNC == null || this.validar_idiomaNC == false ||
        this.validar_idiomaNE == null || this.validar_idiomaNE == false 
        )
        return;
      this.registrar();
    },
    verNombreArchivo(event) {
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.files.status_doc =  true;
    },
    registrar(){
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
        .then((response) => {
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
    actualizar() {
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
        .post(route("escalafon.actualizar_idioma", this.info_idioma.id), formData, config)
        .then((response) => {
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
    },
    limpiar() {
      this.idiomaForm.idioma_id = null;
      this.idiomaForm.nivel_conversacion = null;
      this.idiomaForm.nivel_escritura = null;
      this.files.status_doc = null;
      this.files.file_doc = null;
    },
    async buscarIdioTipo() {
      let me = this;
      await axios
        .get(`api/idio_tipos/tipo-idiomas`)
        .then(function (response) {
          me.tipo_idiomas = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
  },
};
</script>