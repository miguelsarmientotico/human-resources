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
         <!--<b-card no-body>
        <b-card-body>
          <b-card-text>
            <br />
            <b-card no-body class="overflow-hidden border border-gray">
              <b-row no-gutters>
                <b-col md="4" class="bg-light text-secondary">
                  <b-card-body>
                    <div class="card" style="background-color: #661122">
                      <div class="card-body text-white">
                        <h5
                          class="card-title bg-white"
                          style="color: #661122; font-size: 20px; text-align: center"
                        >
                          Observaciones
                        </h5>
                        <p class="card-text">
                          <ul>
                          <b><li>{{ atencion.razon }}</li></b>
                          </ul>
                        </p>
                      </div>
                    </div>
                  </b-card-body>
                  <div
                      class="alert alert-danger"
                      style="font-size: 14px; text-align: center"
                    >
                      <strong>¡PRECAUCIÓN!</strong>
                      <u>Ingrese solo desde Computadora y use navegador Google Chrome. 
                        Para que sus documentos actuales sean enviados correctamente 
                        limpie su memoria cache, borre los datos de navegación y 
                        carge de nuevo Google Chrome</u>.
                    </div>
                    
                  <b-alert show variant="danger">
                    <b>Importante: </b> Si los documentos no cargan rápidamente revise su
                    conexión, recargue la página e inténtelo nuevamente. 
                  </b-alert>

                  <b-alert show variant="primary">
                    <b>Documentos: </b> <br><br>
                    <u><b> Formato Declaración de Salud: </b></u>
                    <p>Debe subir su Declaración Jurada de responsabilidad voluntaria, <u>debidamente llenado:</u></p>
                    <p><b><u>MAYORES DE EDAD: </u></b> <a href="https://admision.unsa.edu.pe/wp-content/uploads/2021/11/DECLARACION-JURADA-DE-RESPONSABILIDAD-VOLUNTARIA-MAYOR-DE-EDAD-CEPRUNSA-II-FASE.pdf" target="_blank">CLICK AQUÍ PARA DESCARGAR - Declaración de responsabilidad - <b>Mayores de edad</b></a><br>
                    <p><b><u>MENORES DE EDAD: </u></b> <a href="https://admision.unsa.edu.pe/wp-content/uploads/2021/11/DECLARACION-JURADA-DE-RESPONSABILIDAD-VOLUNTARIA-MENORES-DE-EDAD-6.pdf" target="_blank">CLICK AQUÍ PARA DESCARGAR - Declaración de responsabilidad - <b>Menores de edad</b></a><br>
            <br><br>
                    <u><b> Formato Declaracion Jurada Pago Pensiones: </b></u>
                    <p>Debe subir su Declaracion Jurada Pago Pensiones, <u>debidamente llenado:</u>
            <a href="https://admision.unsa.edu.pe/wp-content/uploads/2021/11/Declaracion-Jurada-POSTULANTES-2022-II-F-1.pdf" target="_blank">CLICK AQUÍ PARA DESCARGAR - Declaracion Jurada Pago Pensiones</a></p>
                  </b-alert>
                </b-col>
                <b-col md="8">
                  <b-card-body class="text-center tw-justify-items-center">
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
                              style="background-color: #661122; width: 300px"
                              class="text-center text-light rounded container"
                            >
                              <label>
                                <span
                                  v-if="status_docs[i] == null || status_docs[i] == false"
                                  >Subir {{ documento.descripcion }}</span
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
                                <span
                                  v-if="status_docs[i] == null || status_docs[i] == false"
                                  >Subir {{ documento.descripcion }}</span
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

            <hr />
            <div>
              <button type="submit" class="btn btn-purple float-right">Guardar</button>
            </div>
          </b-card-text>
        </b-card-body>
      </b-card>-->
        <div
          class="bg-gray-100 max-w-4xl flex overflow-hidden items-center h-auto flex-wrap mx-auto my-32 lg:my-0"
        >
          <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <form
              @submit.prevent="subirArchivos"
              enctype="multipart/form-data"
              method="POST"
            >
              <!-- Seccion 1 -->
              <div class="hidden sm:block bg-gray-100" aria-hidden="true">
                <div class="py-5">
                  <div class="border-t border-red-900"></div>
                </div>
              </div>
              <!-- Seccion 2 -->
              <div>
                <div
                  class="flex justify-center mt-10 sm:mt-1 bg-red-900 sm:rounded-md p-5"
                >
                  <div class="md:col-span-1">
                    <div
                      class="relative bg-yellow-100 py-6 px-6 rounded-3xl w-64 my-4 sm:px-3 shadow-xl"
                    >
                      <div
                        class="text-white flex items-center absolute rounded-full py-4 px-4 shadow-xl bg-red-700 left-4 -top-6"
                      >
                        <svg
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
                          Observaciones
                        </h3>
                        <div class="flex space-x-2 text-gray-900 text-base">
                          <p>{{ atencion.razon }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div
                    v-if="atencion.indicador == 'D'"
                    class="items-center md:grid md:grid-cols-2 md:gap-2"
                  >
                    <div
                      v-for="(documento, i) in documentacion"
                      :key="documento.id"
                      class="mt-5 md:mt-0 md:col-span-2"
                    >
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
                                    >Subir {{ documento.descripcion }}</span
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
                                    >Subir {{ documento.descripcion }}</span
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

              <div
                v-if="atencion.indicador == 'D'"
                class="px-4 py-3 bg-gray-100 float-right sm:px-6"
              >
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
                  <span>Enviar</span>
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
  props: ["atencion", "documentacion", "inscripcion", "postulante", "modalidad"],
  data() {
    return {
      _token: "{{ csrf_token() }}",
      id_docs: this.atencion.doc_observados,
      url: null,
      foto_cargada: false,
      errorsFoto: [],
      errorFoto: false,
      file_foto: "",
      ids_files: [],
      status_docs: [],
      status_loader: [],
      files_doc: [],
    };
  },
  created() {
    for (var i = 0; i < this.documentacion.length; i++) {
      if (!this.id_docs.includes(this.documentacion[i].id)) {
        this.documentacion.splice(i, 1);
        i--;
      }
    }
    this.ids_files = new Array(this.documentacion.length);
    this.status_docs = new Array(this.documentacion.length);
    this.status_loader = new Array(this.documentacion.length).fill(false);
    this.files_doc = new Array(this.documentacion.length);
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
          alert("Documentos enviados!");
          window.location = this.route("preinscripciones.seguimiento.mostrar", {
            inscripcion_id: response.data.inscripcion_id,
          });
        } else {
          //alert("No se pudo subir los documentos, algo salio mal");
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
          this.documentacion[i].descripcion +
          "." +
          this.documentacion[i].ext_permitida;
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
