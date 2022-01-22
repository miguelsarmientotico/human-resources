<template>
  <div>
    <app-layout-banner>
      <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <title>Tailwind Profile Card Template : Tailwind Toolbox</title>
        <meta name="description" content="" />
        <meta name="keywords" content="" />
        <meta name="author" content="" />
        <link
          rel="stylesheet"
          href="https://unpkg.com/tailwindcss/dist/tailwind.min.css"
        />
        <link
          href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css"
          rel="stylesheet"
        />
      </head>
      <body class="antialiased font-sans">
        <div
          class="bg-gray-100 max-w-4xl flex overflow-hidden items-center h-auto flex-wrap mx-auto my-32 lg:my-0"
        >
          <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <form
              @submit.prevent="preinscribir"
              enctype="multipart/form-data"
              method="POST"
            >
              <!-- Seccion 1 -->
              <div class="mt-10 sm:mt-1 bg-red-900 sm:rounded-md">
                <div class="hidden sm:block" aria-hidden="true">
                  <div class="py-2"></div>
                </div>
                <div class="md:grid md:grid-cols-2 md:gap-2">
                  <div class="md:col-span-1">
                    <div class="px-4 sm:px-3 text-white">
                      <h3 class="text-lg font-medium leading-6">
                        <span class="underline">Selección de Programa de Estudios</span>
                      </h3>
                      <br />
                      <label for="doc" class="block text-lg font-medium"
                        ><span class="font-semibold">Estimado(a):</span>
                        {{ $page.props.user.fathername }}
                        {{ $page.props.user.mothername }}
                        {{ $page.props.user.firstname }}</label
                      >
                      <label for="doc" class="block text-lg font-medium"
                        ><span class="font-semibold">Modalidad:</span>
                        {{ $props.modalidad.proceso }} {{ modalidad.fase }}
                        {{ modalidad.anho }}</label
                      >
                    </div>
                    <div class="grid grid-cols-1 text-white"></div>
                    <div class="grid grid-cols-1"></div>
                  </div>
                  <div class="mt-5 md:mt-0 md:col-span-1 mr-5">
                    <div
                      class="shadow overflow-hidden sm:rounded-md border-2 border-red-900"
                    >
                      <div class="px-4 py-5 bg-white sm:p-6">
                        <p class="mt-1 text-sm text-justify">
                          Selecciona el Programa de Estudios de
                          <b>tu preferencia</b> dentro de toda la oferta de carreras de la
                          Universidad:
                        </p>
                        <div class="grid grid-cols-1 gap-1">
                          <div class="col-span-1 sm:col-span-1">
                            <!--<label for="escuela" class="block text-sm font-medium text-gray-900"><span class="font-semibold">Programa de Estudios:</span></label>-->
                            <select
                              v-model="escuela"
                              id="escuela"
                              name="escuela"
                              autocomplete="escuela"
                              class="mt-1 block w-full py-2 px-3 border bg-white focus:ring-green-500 focus:border-green-500 rounded-md shadow-sm focus:outline-none sm:text-sm"
                            >
                              <option value="" selected>
                                Seleccione programa de estudios
                              </option>
                              <option
                                v-for="escuela in escuelas_pre"
                                :key="escuela.nues"
                                :value="escuela.nues"
                              >
                                {{ escuela.nesc }}
                              </option>
                            </select>
                          </div>
                          <div
                            v-show="especialidades.length"
                            class="col-span-6 sm:col-span-4"
                          >
                            <label
                              for="especialidad"
                              class="block text-sm font-medium text-gray-900"
                              >Especialidad</label
                            >
                            <select
                              v-model="especialidad"
                              id="especialidad"
                              name="especialidad"
                              autocomplete="especialidad"
                              class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm"
                            >
                              <option value="" selected>Seleccione Especialidad</option>
                              <option
                                v-for="especialidad in especialidades"
                                :key="especialidad.id"
                                :value="especialidad.numesp"
                              >
                                {{ especialidad.nomesp }}
                              </option>
                            </select>
                          </div>
                          <div
                            v-show="escuela == 471 && especialidad == 1"
                            class="col-span-6 sm:col-span-4"
                          >
                            <label
                              for="instrumento"
                              class="block text-sm font-medium text-gray-900"
                              >Instrumento musical</label
                            >
                            <select
                              v-model="instrumento"
                              id="instrumento"
                              name="instrumento"
                              autocomplete="instrumento"
                              class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm"
                            >
                              <option value="" selected>Seleccione Instrumento</option>
                              <option
                                v-for="instrumento in instrumentos"
                                :key="instrumento.id"
                                :value="instrumento.id"
                              >
                                {{ instrumento.nombre }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <br />
                        <div
                          v-if="
                            tipo_extraordinario_id == '7' || tipo_extraordinario_id == 'V'
                          "
                          class="col-span-6 sm:col-span-3"
                        >
                          <label
                            v-if="tipo_extraordinario_id == '7'"
                            for="subtipo"
                            class="block text-sm font-medium text-gray-700"
                            >Indique su disciplina deportiva:</label
                          >

                          <label
                            v-if="tipo_extraordinario_id == 'V'"
                            for="subtipo"
                            class="block text-sm font-medium text-gray-700"
                            >Indique su discapacidad:</label
                          >
                          <input
                            v-model="subtipo"
                            type="text"
                            name="subtipo"
                            id="subtipo"
                            autocomplete="subtipo"
                            class="block w-full border shadow-sm border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-indigo-500 focus:border-red-900 focus:z-10 sm:text-sm"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="hidden sm:block" aria-hidden="true">
                  <div class="py-2"></div>
                </div>
              </div>
              <!-- Fin Seccion 1 -->
              <div class="hidden sm:block bg-gray-100" aria-hidden="true">
                <div class="py-5">
                  <div class="border-t border-red-900"></div>
                </div>
              </div>
              <!-- Seccion 2 -->
              <div
                v-for="(documento, i) in documentacion_para_proceso"
                :key="documento.id"
              >
                <div class="flex justify-center mt-10 sm:mt-1 bg-red-900 sm:rounded-md">
                  <div class="hidden sm:block" aria-hidden="true">
                    <div class="py-2"></div>
                  </div>
                  <div class="items-center md:grid md:grid-cols-3 md:gap-2">
                    <div class="md:col-span-1">
                      <div
                        class="relative bg-yellow-100 py-6 px-6 rounded-3xl w-64 my-4 sm:px-3 shadow-xl"
                      >
                        <div
                          class="text-white flex items-center absolute rounded-full py-4 px-4 shadow-xl bg-red-700 left-4 -top-6"
                        >
                          <svg
                            v-if="documento.tipodoc_id == 1"
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-8 w-8"
                            viewBox="0 0 20 20"
                            fill="currentColor"
                          >
                            <path
                              fill-rule="evenodd"
                              d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                              clip-rule="evenodd"
                            />
                          </svg>
                          <svg
                            v-else
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-8 w-8"
                            viewBox="0 0 20 20"
                            fill="currentColor"
                          >
                            <path
                              fill-rule="evenodd"
                              d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"
                              clip-rule="evenodd"
                            />
                          </svg>
                        </div>
                        <div class="mt-8">
                          <h3 class="text-xl font-semibold my-2 text-gray-900">
                            {{ documento.titulo }}
                          </h3>
                          <div class="flex space-x-2 text-gray-900 text-base">
                            <div v-html="documento.descripcion"></div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="mt-5 md:mt-0 md:col-span-2">
                      <div
                        class="shadow overflow-hidden sm:rounded-md border-2 border-gray-900"
                      >
                        <div class="px-4 py-5 bg-white sm:p-6">
                          <div
                            class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-purple-900 border-dashed rounded-md"
                          >
                            <div v-if="!status_loader[i]" class="space-y-1 text-center">
                              <div>
                                <svg
                                  v-show="status_docs[i] == null"
                                  class="mx-auto h-12 w-12 text-purple-900"
                                  stroke="currentColor"
                                  fill="none"
                                  viewBox="0 0 48 48"
                                  aria-hidden="true"
                                >
                                  <path
                                    d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                  />
                                </svg>
                              </div>
                              <div v-if="documento.tipodoc_id == 1" id="preview">
                                <img v-if="url" :src="url" />
                              </div>
                              <div>
                                <div
                                  v-if="status_docs[i]"
                                  class="flex items-center text-white max-w-sm w-full bg-green-500 shadow-md rounded-lg overflow-hidden mx-auto"
                                >
                                  <div class="w-8 border-r px-1">
                                    <svg
                                      class="w-6 h-6"
                                      fill="none"
                                      stroke="currentColor"
                                      viewBox="0 0 24 24"
                                      xmlns="http://www.w3.org/2000/svg"
                                    >
                                      <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"
                                      ></path>
                                    </svg>
                                  </div>
                                  <div class="flex items-center px-1 py-2">
                                    <div v-if="documento.tipodoc_id == 1" class="mx-3">
                                      Fotografía subida exitosamente!
                                    </div>
                                    <div v-else class="mx-3">
                                      {{ files_doc[i].name }} <br />
                                      Archivo subido exitosamente!
                                    </div>
                                  </div>
                                </div>
                                <div
                                  v-if="status_docs[i] == false"
                                  class="flex items-center text-white max-w-sm w-full bg-red-500 shadow-md rounded-lg overflow-hidden mx-auto"
                                >
                                  <div class="w-10 border-r px-2">
                                    <svg
                                      class="w-6 h-6"
                                      fill="none"
                                      stroke="currentColor"
                                      viewBox="0 0 24 24"
                                      xmlns="http://www.w3.org/2000/svg"
                                    >
                                      <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"
                                      ></path>
                                    </svg>
                                  </div>
                                  <div class="flex items-center px-1 py-2">
                                    <div v-if="documento.tipodoc_id == 1" class="mx-3">
                                      <div v-if="errorFoto">
                                        La fotografía no cumple con los requisitos
                                        establecidos:
                                        <ul>
                                          <li
                                            v-for="error in errorsFoto"
                                            :key="error.id"
                                            class="block"
                                          >
                                            * {{ error }}
                                          </li>
                                        </ul>
                                      </div>
                                      <div v-else>
                                        Ocurrió un error subiendo la fotografía, inténtelo
                                        nuevamente!
                                      </div>
                                    </div>
                                    <div v-else class="mx-3">
                                      Ocurrió un error subiendo el archivo, inténtelo
                                      nuevamente!
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <br />
                              <div
                                v-if="documento.tipodoc_id == 1"
                                class="text-sm text-gray-600 text-center"
                              >
                                <label
                                  class="relative px-6 py-1 mb-2 text-base block cursor-pointer border-purple-300 border-b bg-purple-200 rounded-md font-semibold text-purple-700 hover:bg-purple-300 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500"
                                >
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
                              <div v-else class="text-sm text-gray-600 text-center">
                                <label
                                  class="relative px-6 py-1 mb-2 text-base block cursor-pointer border-purple-300 border-b bg-purple-200 rounded-md font-semibold text-purple-700 hover:bg-purple-300 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500"
                                >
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
                              <p class="text-base text-gray-900">
                                {{ documento.ext_permitida }} máximo de 10MB
                              </p>
                            </div>
                            <div v-else class="flex flex-col items-center justify-center">
                              <div
                                class="loader ease-linear rounded-full border-4 border-t-4 border-gray-200 h-12 w-12 mb-4"
                              ></div>
                              <h2
                                class="text-center text-gray-500 text-base font-semibold"
                              >
                                Cargando...
                              </h2>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="hidden sm:block" aria-hidden="true">
                    <div class="py-2"></div>
                  </div>
                </div>
                <!-- Fin Seccion 2 -->
              </div>

              <div class="px-4 py-3 bg-gray-100 float-right sm:px-6">
                <button
                  type="submit"
                  class="bg-red-700 text-white p-2 rounded leading-none flex items-center"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-10 w-10"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 1.414L10.586 9H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z"
                      clip-rule="evenodd"
                    />
                  </svg>
                  <span>Pre-Inscribirse</span>
                </button>
              </div>
              <!-- Fin Seccion 5 -->
            </form>
          </div>
        </div>
      </body>
    </app-layout-banner>
  </div>
</template>

<script>
import AppLayoutBanner from "@/Layouts/AppLayoutBanner";

export default {
  components: {
    AppLayoutBanner,
  },
  props: [
    "postulante",
    "modalidad",
    "tipo_extraordinario_id",
    "escuelas_pre",
    "documentacion_para_proceso",
  ],
  data() {
    return {
      _token: "{{ csrf_token() }}",
      especialidades: [],
      instrumentos: [],
      instrumento: "",
      escuela: "",
      especialidad: "",
      subtipo: "",
      url: null,
      foto_cargada: false,
      errorsFoto: [],
      errorFoto: false,
      file_foto: "",
      ids_files: new Array(this.size),
      size: this.documentacion_para_proceso.length,
      status_docs: new Array(this.size),
      status_loader: new Array(this.size).fill(false),
      files_doc: new Array(this.size),
    };
  },
  watch: {
    escuela(newValue, oldValue) {
      const escuela = this.escuelas_pre.find((escuela) => escuela.nues === newValue);
      if (escuela.especialidad) {
        // Si tiene al menos una especialidad
        this.especialidad = "";
        this.loadEspecialidades(newValue);
      } else {
        this.especialidades = [];
      }
    },
    especialidad(newValue, oldValue) {
      if (newValue == 1) {
        this.instrumento = "";
        this.loadInstrumentos();
      }
    },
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
    async loadEspecialidades(nues) {
      try {
        const response = await axios.get(`api/escuelas/${nues}/especialidades`);
        this.especialidades = response.data;
      } catch (error) {
        console.log(error);
      }
    },
    async loadInstrumentos() {
      try {
        const response = await axios.get(`api/escuelas/instrumentos`);
        this.instrumentos = response.data;
      } catch (error) {
        console.log(error);
      }
    },
    async preinscribir() {
      let tipodocs_ids = this.documentacion_para_proceso.map((x) => x.tipodoc_id);

      try {
        let formPayload = {
          postulante_id: this.postulante.id,
          proceso_fase_id: this.modalidad.id,
          tipo_extraordinario_id: this.tipo_extraordinario_id,
          nues: this.escuela,
          numesp: this.especialidad,
          instrumento_id: this.instrumento,
          subtipo: this.subtipo,
          documentos_ids: this.ids_files,
          tipodocs_ids: tipodocs_ids,
          nombres_docs: this.getNombresDocs(),
        };

        //console.log(formPayload);

        const response = await axios.post(`preinscripciones/preinscribir`, formPayload);
        //console.log(response.data);
        if (response.data.status) {
          alert("Inscrito!");
          window.location = this.route("preinscripciones.seguimiento.mostrar", {
            inscripcion_id: response.data.inscripcion_id,
          });
        } else {
          alert("No se inscribio, algo salio mal");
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
      formData.append("proceso_fase_id", this.modalidad.id);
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
          if (error.response) {
            this.errorFoto = true;
            this.errorsFoto = error.response.data.errors.foto;
            self.url = URL.createObjectURL(self.file_foto);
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
      formData.append("proceso_fase_id", this.modalidad.id);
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
        .catch(function (error) {
          self.status_loader[i] = false;
          self.status_docs[i] = false;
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
          this.documentacion_para_proceso[i].titulo +
          "." +
          this.documentacion_para_proceso[i].ext_permitida;
      }
      return nombres_docs;
    },
  },
};
</script>

<style>
body {
  background-repeat: no-repeat;
  background-attachment: fixed;
  background-size: cover;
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
