<template>
  <div>
    <b-container>
      <b-card>
        <h5 style="color: #64001D;">Datos para crear un nuevo Documento de Identidad</h5>
        <b-row>
          <b-col>
            <b-form-group id="input-group-19" label="Tipo Documento:" label-for="input-19">
                <b-form-select 
                  v-model="documentoForm.tipo_documento_id" 
                  :options="tipo_documentos" 
                  class="mt-0"
                  :disabled="accion == 'Desactivar'"
                  >
                  <template v-slot:first>
                    <option :value="null" disabled>Seleccione tipo documento</option>
                  </template>
                </b-form-select>
                <div v-if="$page.props.errors.tipo_documento_id" class="text-danger">
                {{ $page.props.errors.tipo_documento_id }}
                </div>
            </b-form-group>
          </b-col>
          <b-col>
            <b-form-group id="input-group-8" label="Número documento:" label-for="input-8">
                <b-form-input
                id="input-8"
                v-model="documentoForm.numero_documento"
                placeholder="Ingrese número de documento"
                autocomplete="off"
                :formatter="formatter"
                :disabled="accion == 'Desactivar'"
                ></b-form-input>
                <div v-if="$page.props.errors.numero_documento" class="text-danger">
                {{ $page.props.errors.numero_documento }}
                </div>
            </b-form-group>
          </b-col>
          <b-col>
            <b-form-group label-size="sm" id="input-group-21" label="Fecha de Vencimiento:" label-for="input-2">
              <b-form-datepicker
                v-model="documentoForm.fecha_vencimiento"
                size="sm"
                :disabled="accion == 'Desactivar'"
                placeholder="Fijar fecha expiración"
                :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                class="mb-2">
                </b-form-datepicker>
            </b-form-group>
          </b-col>
        </b-row>
        <b-row>
          <b-card-body class="text-center tw-justify-items-center">
            <div
                class="border border-secondary rounded text-secondary p-3"
                style="border-width: 3px !important"
              >
                <div class="w-8 border-r px-1">
                  <div class="container">
                    <div class="m-2" v-if="documentoForm.status_doc == null || documentoForm.status_doc == false">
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
                            v-if="documentoForm.status_doc == null || documentoForm.status_doc == false"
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
  name: "tabs-documentos",
  props: {
    persona_id: Number,
    principal: Boolean,
  },
  data() {
    return {
      accion: "Habilitar",
      tipo_documentos: [],
      documentoForm: {
        tipo_documento_id: null,
        // tipo_documento_id: 1,
        // tipo_documento_id: this.tipo_documentos,
        numero_documento: null,
        servicio_militar: null,
        arma_militar: null,
        clase_militar: null,
        grado_militar: null,
        persona_id: this.persona_id,
        fecha_vencimiento: null,
        es_principal: this.principal,
        status_doc: null,
        tipo_documento_legajo_id: 1,
      },
      files: {
        status_doc: null,
        file_doc: null,
      },
    };
  },
  created() {
    this.buscarDocuTipo();
  },
  methods: {
    formatter (value) {
      return value.toUpperCase();
    },
    isNumber (event) {
      if (!/^[0-9]+$/.test(event.key) || event.key === '.') return event.preventDefault();    
    },
    verNombreArchivo(event) {
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.documentoForm.status_doc =  true;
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
      const json = JSON.stringify(this.documentoForm);
      formData.append("documentoForm", json);

      axios
        .post("escalafon/registrar-documento", formData, config)
        .then(function (response) {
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
      // debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      // this.$inertia.put(route("escalafon.legajos.update", [this.legajo.id]), this.legajoForm);
    },
    limpiar() {
      // this.$inertia.get(route("escalafon.legajos.index"));
        this.documentoForm.tipo_documento_id = null;
        this.documentoForm.numero_documento = '';
        this.documentoForm.fecha_vencimiento = null;
        this.documentoForm.status_doc = null;
    },
    async buscarDocuTipo() {
      await axios
        .get(`api/docu_tipos/tipo-documentos`)
        .then(response => {
          this.tipo_documentos = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
  },
};
</script>