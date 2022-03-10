<template>
  <div>
  <b-container >
    <b-card>
        <h5 style="color: #64001D;">Datos para crear una discapacidad.</h5>
            <b-row>
                <b-col>
                <b-form-group id="input-group-23" label="Discapacidad:" label-for="input-23"
                :state="validar_discapacidadT"
                invalid-feedback="Debe seleccionar el tipo de discapacidad"
                >
                <b-form-select 
                    v-model="discapacidadForm.tipo_discapacidad_id" 
                    :options="tipo_discapacidades"
                    :disabled="accion == 'Mostrar'"
                    class="mt-0"
                    aria-describedby="input-live-feedback"
                    trim
                    >
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione discapacidad</option>
                    </template>
                </b-form-select>
                </b-form-group>
                </b-col>
                <b-col>
                </b-col>
                <b-col>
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
  name: "tabs-discapacidades",
  props: {
     persona_id: Number,
     info_discapacidad: Object,
  },
  data() {
    return {
      accion: "",
      tipo_discapacidades: [],
      discapacidadForm:{
        tipo_discapacidad_id: null,
        tipo_documento_legajo_id: 3,
        persona_id: this.persona_id,
      },
      files: {
        status_doc: null,
        file_doc: null,
      },
      state_registro:false,
    };
  },
  created() {
    console.log("this.info_discapacidad", this.info_discapacidad)
    if(!this.persona_id || !this.info_discapacidad || !this.info_discapacidad.id){
      this.accion = "Crear";
    }
    else{
      this.discapacidadForm = {
        tipo_discapacidad_id: this.info_discapacidad.tipo_discapacidad_id,
        tipo_documento_legajo_id: 3,
        persona_id: this.persona_id,
      };
      this.accion = "Mostrar";
    }
    this.buscarTipoDiscapacidad();
  },
  computed: {
    validar_discapacidadT() {
      return (this.state_registro && this.discapacidadForm.tipo_discapacidad_id == null) ?  false : true;
    },
  },
  methods: {
    validar_state(){
      this.state_registro = true;   
      if(this.validar_discapacidadT == false)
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
      const json = JSON.stringify(this.discapacidadForm);
      formData.append("discapacidadForm", json);

      axios
        .post("escalafon/registrar-discapacidad", formData, config)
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
      const json = JSON.stringify(this.discapacidadForm);
      formData.append("discapacidadForm", json);

      axios
        .post(route("escalafon.actualizar_discapacidad", this.info_discapacidad.id), formData, config)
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
      this.discapacidadForm.tipo_discapacidad_id = null;
      this.files.status_doc = null;
      this.files.file_doc = null;
    },
    async buscarTipoDiscapacidad() {
      let me = this;
      await axios
        .get(`api/disc_tipos/tipo-discapacidades`)
        .then(function (response) {
          me.tipo_discapacidades = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
  },
};
</script>