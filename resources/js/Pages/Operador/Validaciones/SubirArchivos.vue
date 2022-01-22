<template>
  <admin-layout>
    <form @submit.prevent="subirArchivos" enctype="multipart/form-data" method="POST">
      <b-card no-body>
        <b-card-body>
          <b-card-text>
            <div class="text-center"><b>SUBIR ARCHIVOS DEL POSTULANTE</b></div>
            <br />
            <div>
              <b-card no-body class="overflow-hidden border border-gray">
                <b-row no-gutters>
                  <b-col md="4" class="bg-light text-secondary">
                    <b-card-body>
                      <b-card-title>Observaciones</b-card-title>
                      <b-card-text>
                        {{ atencion.razon }}
                      </b-card-text>
                      <b-alert show variant="danger">
                        <b>Importante: </b> Si los documentos no cargan rápidamente revise su
                        conexión, recargue la página e inténtelo nuevamente.
                      </b-alert>
                    </b-card-body>
                  </b-col>
                  <b-col v-if="atencion.indicador == 'D'" md="8">
                    <b-card-body
                      title="Archivos requeridos"
                      class="text-center tw-justify-items-center"
                    >
                      <div
                        v-for="(documento, i) in documentacion"
                        :key="documento.id"
                        class="border border-secondary rounded text-secondary m-3 p-3"
                        style="border-width: 3px !important"
                      >
                        <div v-if="!status_loader[i]">
                          <div class="w-8 border-r px-1">
                            <div class="container">
                              <svg
                                v-show="status_docs[i] == null"
                                class="bi bi-file-earmark-richtext m-3"
                                style="width: 50px; height: 50px"
                                xmlns="http://www.w3.org/2000/svg"
                                width="16"
                                height="16"
                                fill="currentColor"
                                viewBox="0 0 16 16"
                              >
                                <path
                                  d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z"
                                />
                                <path
                                  d="M4.5 12.5A.5.5 0 0 1 5 12h3a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5zm0-2A.5.5 0 0 1 5 10h6a.5.5 0 0 1 0 1H5a.5.5 0 0 1-.5-.5zm1.639-3.708 1.33.886 1.854-1.855a.25.25 0 0 1 .289-.047l1.888.974V8.5a.5.5 0 0 1-.5.5H5a.5.5 0 0 1-.5-.5V8s1.54-1.274 1.639-1.208zM6.25 6a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5z"
                                />
                              </svg>
                              <div v-if="documento.tipodoc_id == 1" id="preview">
                                <img v-if="url" :src="url" />
                              </div>
                              <div>
                                <div v-if="status_docs[i]">
                                  <div class="m-1">
                                    <div v-if="documento.tipodoc_id == 1">
                                      <b-alert show variant="success"
                                        ><a href="#" class="alert-link"
                                          >Fotografía subida exitosamente!</a
                                        ></b-alert
                                      >
                                    </div>
                                    <div v-else>
                                      <b-alert show variant="success"
                                        ><a href="#" class="alert-link">
                                          {{ files_doc[i].name }} <br />
                                          Archivo subido exitosamente!</a
                                        ></b-alert
                                      >
                                    </div>
                                  </div>
                                </div>
                                <div v-if="status_docs[i] == false" class="m-1">
                                  <div>
                                    <div v-if="documento.tipodoc_id == 1">
                                      <div v-if="errorFoto">
                                        <b-alert show variant="danger">
                                          La fotografía no cumple con los requisitos
                                          establecidos:
                                          <ul>
                                            <li
                                              v-for="error in errorsFoto"
                                              :key="error.id"
                                              class="block"
                                            >
                                              {{ error }}
                                            </li>
                                          </ul>
                                        </b-alert>
                                      </div>
                                      <div v-else>
                                        <div v-if="error_csrf_f">
                                              <b-alert show variant="danger"
                                                >Recargue la página e inténtelo
                                                nuevamente!</b-alert
                                              >
                                            </div>
                                            <div v-else>
                                              <b-alert show variant="danger"
                                                >Ocurrió un error subiendo la fotografía,
                                                inténtelo nuevamente!</b-alert
                                              >
                                            </div>
                                      </div>
                                    </div>
                                    <div v-else>
                                      <div v-if="errorDoc">
                                            <div v-if="error_csrf_d">
                                              <b-alert show variant="danger"
                                                >Recargue la página e inténtelo
                                                nuevamente!</b-alert
                                              >
                                            </div>
                                            <div v-else>
                                              <b-alert show variant="danger">
                                                Ocurrió un error subiendo el archivo,
                                                inténtelo nuevamente!
                                                <ul>
                                                  <li
                                                    v-for="error in errorsDoc"
                                                    :key="error.id"
                                                    class="block"
                                                  >
                                                    {{ error }}
                                                  </li>
                                                </ul>
                                              </b-alert>
                                            </div>
                                          </div>
                                    </div>
                                  </div>
                                </div>
                              </div>

                              <div
                                v-if="documento.tipodoc_id == 1"
                                style="background-color: #6f42c1; width: 300px"
                                class="text-center text-light rounded container"
                              >
                                <label>
                                  <span
                                    v-if="
                                      status_docs[i] == null || status_docs[i] == false
                                    "
                                    >Subir {{ documento.titulo }}</span
                                  >
                                  <span v-else>Cambiar fotografía</span>
                                  <input
                                    @change="vistaPrevia($event, i)"
                                    type="file"
                                    class="sr-only"
                                  />
                                </label>
                              </div>

                              <div
                                v-else
                                style="background-color: #6f42c1; width: 300px"
                                class="text-center text-light rounded container"
                              >
                                <label>
                                  <span
                                    v-if="
                                      status_docs[i] == null || status_docs[i] == false
                                    "
                                    >Subir {{ documento.titulo }}</span
                                  >
                                  <span v-else>Cambiar documento</span>
                                  <input
                                    @change="verArchivo($event, i)"
                                    type="file"
                                    class="sr-only"
                                  />
                                </label>
                              </div>
                              <p>{{ documento.ext_permitida }} máximo de 2MB</p>
                            </div>
                          </div>
                        </div>
                        <div v-else class="p-3">
                          <div>
                            <b-spinner
                              style="width: 3rem; height: 3rem"
                              label="Large Spinner"
                            ></b-spinner>
                          </div>
                          <h4>Cargando...</h4>
                        </div>
                      </div>
                    </b-card-body>
                  </b-col>
                </b-row>
              </b-card>
            </div>

            <hr />
            <div v-if="atencion.indicador == 'D'">
              <button type="submit" class="btn btn-success float-right">Guardar</button>
            </div>
          </b-card-text>
        </b-card-body>
      </b-card>
    </form>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
export default {
  components: {
    AdminLayout,
  },
  props: ["atencion", "documentacion", "inscripcion", "postulante", "modalidad"],
  data() {
    return {
      _token: "{{ csrf_token() }}",
      id_docs: this.atencion.doc_observados,
      url: null,
      foto_cargada: false,
      errorsFoto: [],
      errorFoto: false,
      errorsDoc: [],
      errorDoc: false,
      file_foto: "",
      ids_files: [],
      status_docs: [],
      status_loader: [],
      files_doc: [],
      size: null,
      error_csrf_f: false,
      error_csrf_d: false,
    };
  },
  created() {
    for (var i = 0; i < this.documentacion.length; i++) {
      if (!this.id_docs.includes(this.documentacion[i].id)) {
        this.documentacion.splice(i, 1);
        i--;
      }
    }
    this.size = this.documentacion.length;
    this.ids_files = new Array(this.size);
    this.status_docs = new Array(this.size);
    this.status_loader = new Array(this.size).fill(false);
    this.files_doc = new Array(this.size);
  },
  methods: {
    verArchivo(event, i) {
      this.$forceUpdate();
      this.status_loader[i] = false;
      this.files_doc[i] = event.target.files[0];
      this.status_loader[i] = true;
      this.uploadDocument(this.files_doc[i], i);
    },
    vistaPrevia(event, i) {
      this.$forceUpdate();
      this.status_loader[i] = false;
      this.errorFoto = false;
      this.file_foto = event.target.files[0];
      this.status_loader[i] = true;
      this.uploadFoto(this.file_foto, i);
      this.$forceUpdate();
    },
    async subirArchivos() {
      var doc_completos = this.status_docs.every(function (element) {
        return element === true;
      });

      if (this.status_docs.length != this.size || !doc_completos) {
        this.show_mensaje_error("Los documentos están incompletos");
        return;
      }

      let tipodocs_ids = this.documentacion.map((x) => x.tipodoc_id);

      try {
        let formPayload = {
          tipodocs_ids: tipodocs_ids,
          documentos_ids: this.ids_files,
          inscripcion_id: this.inscripcion.id,
          documentacion: this.documentacion,
          user_id: this.postulante.user_id,
          atencion_id: this.atencion.id,
        };

        //console.log(formPayload);

        const response = await axios.post(`operador/actualizar-admin`, formPayload);
        //console.log(response.data);
        if (response.data.status) {
          this.show_mensaje_good("Documentos enviados!");
          window.location = this.route("operador.validaciones", {
            inscripcion_id: response.data.inscripcion_id,
          });
        } else {
          this.show_mensaje_error("No se pudo subir los documentos, algo salio mal");
        }
      } catch (error) {
        console.log(error);
      }
    },
    async uploadFoto(file, i) {
      var self = this;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
        },
      };

      // form data
      let formData = new FormData();
      formData.append("proceso_fase_id", this.inscripcion.proceso_fase_id);
      formData.append("user_id", this.postulante.user_id);
      formData.append("foto", file);
      // send upload request
      axios
        .post("operador/upload-photo-admin", formData, config)
        .then(function (response) {
          //console.log(response);
          self.status_loader[i] = false;
          self.status_docs[i] = true;
          let file_id = response.data.file_id;
          self.ids_files[i] = file_id;
          self.url = URL.createObjectURL(self.file_foto);
          self.$forceUpdate();
        })
        .catch((error) => {
          if (error.response.status != 419) {
            if (error.response) {
              this.errorFoto = true;
              self.status_loader[i] = false;
              this.errorsFoto = error.response.data.errors.foto;
              self.url = URL.createObjectURL(self.file_foto);
            }
          }else {
            this.error_csrf_f = true;
          }
          
          self.status_loader[i] = false;
          self.status_docs[i] = false;
          self.$forceUpdate();
          console.log("Error: " + error);
        });
    },
    async uploadDocument(file, i) {
      var self = this;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
        },
      };

      let formData = new FormData();
      formData.append("proceso_fase_id", this.inscripcion.proceso_fase_id);
      formData.append("user_id", this.postulante.user_id);
      formData.append("documento", file);

      axios
        .post("operador/upload-document-admin", formData, config)
        .then(function (response) {
          self.status_loader[i] = false;
          self.status_docs[i] = true;
          let file_id = response.data.file_id;
          self.ids_files[i] = file_id;
          self.$forceUpdate();
        })
        .catch(function (error) {
          if (error.response.status != 419) {
            if (error.response) {
              this.errorDoc = true;
              this.errorsDoc = error.response.data.errors.documento;
            }
          }else{
            this.errorDoc = true;
            this.error_csrf_d = true;
          }

          self.status_loader[i] = false;
          self.status_docs[i] = false;
          self.$forceUpdate();
          console.log("Error: " + error);
        });
    },
    show_mensaje_error(mensaje) {
      const h = this.$createElement;
      const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [mensaje]);
      const vNodesTitle = h(
        "div",
        { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
        [h("strong", { class: "mr-2" }, "Error!")]
      );
      this.$bvToast.toast([vNodesMsg], {
        title: [vNodesTitle],
        solid: true,
        variant: "danger",
      });
    },
    show_mensaje_good(mensaje) {
      const h = this.$createElement;
      const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [mensaje]);
      const vNodesTitle = h(
        "div",
        { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
        [h("strong", { class: "mr-2" }, "Documentos enviados!")]
      );
      this.$bvToast.toast([vNodesMsg], {
        title: [vNodesTitle],
        solid: true,
        variant: "success",
      });
    },
    getNombresDocs() {
      let nombres_docs = new Array(this.size);
      for (var i = 0; i < this.size; i++) {
        nombres_docs[i] =
          this.postulante.id +
          "_" +
          this.modalidad.id +
          "_" +
          this.documentacion[i].descripcion +
          "." +
          this.documentacion[i].ext_permitida;
      }
      return nombres_docs;
    },
  },
};
</script>
