<template>
  <div id="layout-wrapper">
    <top-bar-postulante />
    <hr />
    <br />
    <br />
    <form @submit.prevent="subirArchivos" enctype="multipart/form-data" method="POST">
      <b-card no-body class="overflow-hidden border border-gray">
        <div
          class="card-group p-3 mb-2 bg-light text-dark container"
          style="background-color: #661122"
        >
          <div class="card m-2 p-3 bg-white rounded">
            <div
              class="card-header"
              style="background-color: #661122; color: #ffffff; font-size: 20px"
            >
              Datos del Postulante
            </div>
            <div class="card-body">
              <h5 class="card-title">Apellidos y nombres:</h5>
              <p class="card-text">
                {{ $page.props.user.fathername }}
                {{ $page.props.user.mothername }},
                {{ $page.props.user.firstname }}
              </p>
              <h5 class="card-title">Proceso y fase:</h5>
              <p class="card-text">
                {{ modalidad.nombre }}
              </p>
              <div v-if="modalidad.proceso_id == 3">
                <h5 class="card-title">Submodalidad:</h5>
                <p class="card-text">
                  {{ tipo_extraordinario.descripcion }}
                </p>
              </div>
              <b-alert show variant="danger">
                <b>Importante: </b> Si los documentos no cargan rápidamente o no guarda,
                recargue la página e inténtelo nuevamente.
              </b-alert>
            </div>
          </div>
          <div
            class="card m-2 p-3 rounded"
            style="background-color: #661122; font-size: 20px"
          >
            <div class="card-header" style="color: #661122">
              <b>Observaciones:</b>
            </div>
            <div class="card-body">
              <p class="card-text text-white">
                {{ atencion.razon }}
              </p>
            </div>
          </div>
        </div>
        <div v-for="(documento, i) in documentacion" :key="documento.id">
          <b-row no-gutters>
            <b-col md="4" class="text-secondary">
              <b-card-body>
                <div class="card">
                  <div class="card-body" style="background-color: #661122">
                    <h5 class="card-title text-white">
                      {{ documento.titulo }}
                    </h5>
                    <p class="card-text" v-html="documento.descripcion"></p>
                  </div>
                </div>
              </b-card-body>
            </b-col>
            <b-col md="8">
              <b-card-body class="text-center tw-justify-items-center">
                <div
                  class="border border-secondary rounded text-secondary p-3"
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
                                      >Recargue la página e inténtelo nuevamente!</b-alert
                                    >
                                  </div>
                                  <div v-else>
                                    <b-alert show variant="danger"
                                      >Ocurrió un error subiendo la fotografía, inténtelo
                                      nuevamente!</b-alert
                                    >
                                  </div>
                                </div>
                              </div>
                              <div v-else>
                                <div v-if="errorDoc">
                                  <div v-if="error_csrf_d">
                                    <b-alert show variant="danger"
                                      >Recargue la página e inténtelo nuevamente!</b-alert
                                    >
                                  </div>
                                  <div v-else>
                                    <b-alert show variant="danger">
                                      Ocurrió un error subiendo el archivo, inténtelo
                                      nuevamente!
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
                          style="background-color: #661122; width: 300px"
                          class="text-center text-light rounded container"
                        >
                          <label>
                            <span v-if="status_docs[i] == null || status_docs[i] == false"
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
                          style="background-color: #661122; width: 300px"
                          class="text-center text-light rounded container"
                        >
                          <label>
                            <span v-if="status_docs[i] == null || status_docs[i] == false"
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
                        <!--<div
                                style="
                                    width: 300px;
                                  "
                                  class="
                                    text-center text-light
                                    rounded
                                    container mt-1
                                  ">
                                  <b-button
                                    variant="warning"
                                    size="sm"
                                    @click="showDocument(archivo_ids[i])"
                                    title="Ver documento"
                                  >
                                    <i class="fa fa-eye">Ver documento</i>
                                  </b-button>
                                </div>-->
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
        </div>
      </b-card>
      <hr />
      <div>
        <button type="submit" class="btn btn-purple float-right m-3">Guardar</button>
      </div>
    </form>
  </div>
</template>

<script>
import TopBarPostulante from "@/Layouts/TopBarPostulante";

export default {
  components: {
    TopBarPostulante,
  },
  props: [
    "atencion",
    "documentacion",
    "inscripcion",
    "postulante",
    "modalidad",
    "tipo_extraordinario",
  ],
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
          //"nombres_docs": this.getNombresDocs(),
        };

        //console.log(formPayload);

        const response = await axios.post(`preinscripciones/actualizar`, formPayload);
        if (response.data.status) {
          this.show_mensaje_good("Documentos enviados!");

          this.$inertia.post(route("preinscripciones.dirigir"), {
            proceso_fase_id: this.inscripcion.proceso_fase_id,
            tipo_extraordinario_id: this.inscripcion.tipo_extraordinario_id,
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
      formData.append("foto", file);
      // send upload request
      axios
        .post("files/upload-photo", formData, config)
        .then(function (response) {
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
          } else {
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
      formData.append("documento", file);

      axios
        .post("files/upload-document", formData, config)
        .then(function (response) {
          self.status_loader[i] = false;
          self.status_docs[i] = true;
          let file_id = response.data.file_id;
          self.ids_files[i] = file_id;
          self.$forceUpdate();
        })
        .catch((error) => {
          if (error.response.status != 419) {
            if (error.response) {
              this.errorDoc = true;
              this.errorsDoc = error.response.data.errors.documento;
            }
          } else {
            this.errorDoc = true;
            this.error_csrf_d = true;
          }

          self.status_loader[i] = false;
          self.status_docs[i] = false;
          self.$forceUpdate();
          console.log("Error: " + error);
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
  },
};
</script>

<style>
.btn-purple {
  background-color: #661122;
}

#preview {
  display: flex;
  justify-content: center;
  align-items: center;
}

#preview img {
  max-width: 100%;
  max-height: 500px;
}

.loader {
  border-top-color: #3498db;
  -webkit-animation: spinner 1.5s linear infinite;
  animation: spinner 1.5s linear infinite;
}

@-webkit-keyframes spinner {
  0% {
    -webkit-transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
  }
}

@keyframes spinner {
  0% {
    transform: rotate(0deg);
  }
  100% {
    transform: rotate(360deg);
  }
}
</style>
