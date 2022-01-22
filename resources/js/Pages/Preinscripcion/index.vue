<template>
  <div id="layout-wrapper">
    <top-bar-postulante />
    <hr />
    <br />
    <br />
    <form @submit.prevent="validacion" enctype="multipart/form-data" method="POST">
      <b-card no-body>
        <b-card-body>
          <b-card-text>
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
                    <h5 class="card-title">Modalidad:</h5>
                    <p class="card-text">
                      {{ tipo_extraordinario.descripcion }}
                    </p>
                  </div>
                </div>

                <div
                  v-if="
                    modalidad.proceso_id == 3 &&
                    (tipo_extraordinario.id == 3 || tipo_extraordinario.id == 5)
                  "
                >
                  <div
                    class="card-header"
                    style="
                      background-color: #661122;
                      color: #ffffff;
                      font-size: 20px;
                      text-decoration: underline;
                    "
                  >
                    Seleccione su universidad de procedencia:
                  </div>
                  <div class="card-body">
                    <div class="align-items-center my-1 text-white">
                      <select v-model="universidad" class="custom-select">
                        <option value="" selected disabled>
                          Seleccione universidad de Procedencia
                        </option>
                        <option
                          v-for="univ in universidades"
                          :key="univ.id"
                          :value="univ.id"
                        >
                          {{ univ.nombre }}
                        </option>
                      </select>
                      <div
                        v-if="error_universidad"
                        class="alert alert-danger"
                        role="alert"
                      >
                        Seleccione universidad de Procedencia
                      </div>
                    </div>
                  </div>
                </div>

                <div v-if="modalidad.proceso_id == 3 && tipo_extraordinario.id == 4">
                  <div
                    class="card-header"
                    style="
                      background-color: #661122;
                      color: #ffffff;
                      font-size: 20px;
                      text-decoration: underline;
                    "
                  >
                    Seleccione su escuela de procedencia:
                  </div>
                  <div class="card-body">
                    <div class="align-items-center my-1 text-white">
                      <select v-model="escuela_anterior" class="custom-select">
                        <option value="" selected disabled>
                          Seleccione escuela de Procedencia
                        </option>
                        <option
                          v-for="escuela_pre in escuelas_origen"
                          :key="escuela_pre.escuela.nues"
                          :value="escuela_pre.escuela.nues"
                        >
                          {{ escuela_pre.escuela.nesc }}
                        </option>
                      </select>
                      <div
                        v-if="error_escuela_anterior"
                        class="alert alert-danger"
                        role="alert"
                      >
                        Seleccione escuela de Procedencia
                      </div>
                    </div>

                    <div v-show="especialidades_anterior.length" class="align-items-center my-1">
                      <label>Indique Especialidad:</label>
                      <select v-model="especialidad_anterior" class="custom-select">
                        <option value="0" selected disabled>Seleccione especialidad de proveniencia</option>
                        <option
                          v-for="especialidad in especialidades_anterior"
                          :key="especialidad.id"
                          :value="especialidad.numesp"
                        >
                          {{ especialidad.nomesp }}
                        </option>
                      </select>
                      <div v-if="error_espe_anterior" class="alert alert-danger" role="alert">
                        Seleccione una especialidad de proveniencia
                      </div>
                    </div>

                  </div>
                </div>
                <b-alert show variant="danger">
                  <b>Importante: </b> Si los documentos no cargan rápidamente o no guarda,
                  recargue la página e inténtelo nuevamente.
                </b-alert>
              </div>
              <div
                class="card m-2 p-3 rounded"
                style="background-color: #661122; font-size: 20px"
              >
                <div class="card-header" style="text-decoration: underline">
                  Selección del Programa de estudios:
                </div>
                <div class="card-body">
                  <div v-if="modalidad.proceso_id == 3 && tipo_extraordinario.id == 7">
                    <p class="card-text text-white">
                      Indique su disciplina deportiva
                    </p>
                    <b-form-input
                      id="input-6"
                      v-model="detalle"
                      type="text"
                      ></b-form-input>
                      <div
                        v-if="error_detalle"
                        class="alert alert-danger"
                        role="alert"
                      >
                        Indique su disciplina deportiva
                      </div>
                  </div>

                  <div v-if="modalidad.proceso_id == 3 && tipo_extraordinario.id == 'D'">
                    <p class="card-text text-white">
                      Indique su discapacidad
                    </p>
                    <b-form-input
                      id="input-6"
                      v-model="detalle"
                      type="text"
                      ></b-form-input>
                      <div
                        v-if="error_detalle"
                        class="alert alert-danger"
                        role="alert"
                      >
                        Indique su discapacidad
                      </div>
                  </div>

                  <p class="card-text text-white">
                    Selecciona el Programa de Estudios de
                    <b>tu preferencia</b> dentro de toda la oferta de carreras de la
                    Universidad:
                  </p>

                  <div class="align-items-center my-1 text-white">
                    <select v-model="escuela" class="custom-select">
                      <option value="" selected disabled>
                        Seleccione programa de estudios
                      </option>
                      <option
                        v-for="escuela in escuelas_admision"
                        :key="escuela.admision_escuela.escuela_dufa.nues"
                        :value="escuela.admision_escuela.escuela_dufa.nues"
                      >
                        {{ escuela.admision_escuela.escuela_dufa.nesc }}
                      </option>
                    </select>
                    <div v-if="error_escuela" class="alert alert-danger" role="alert">
                      Seleccione un programa de estudios
                    </div>
                  </div>

                  <div v-show="especialidades.length" class="align-items-center my-1">
                    <label class="text-white">Especialidad:</label>
                    <select v-model="especialidad" class="custom-select">
                      <option value="0" selected disabled>Seleccione especialidad</option>
                      <option
                        v-for="especialidad in especialidades"
                        :key="especialidad.id"
                        :value="especialidad.numesp"
                      >
                        {{ especialidad.nomesp }}
                      </option>
                    </select>
                    <div v-if="error_espe" class="alert alert-danger" role="alert">
                      Seleccione una especialidad
                    </div>
                  </div>

                  <div
                    v-show="escuela == 471 && especialidad == 1"
                    class="align-items-center my-1"
                  >
                    <label class="text-white">Instrumento musical:</label>
                    <select v-model="instrumento" class="custom-select">
                      <option value="" selected disabled>Seleccione instrumento</option>
                      <option
                        v-for="instrumento in instrumentos"
                        :key="instrumento.id"
                        :value="instrumento.id"
                      >
                        {{ instrumento.nombre }}
                      </option>
                    </select>
                    <div v-if="error_instru" class="alert alert-danger" role="alert">
                      Seleccione un instrumento
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <br />
            <div>
              <b-card no-body class="overflow-hidden border border-gray">
                <div
                  v-for="(documento, i) in documentacion_para_proceso"
                  :key="documento.id"
                >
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
                                  style="background-color: #661122; width: 300px"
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
            </div>

            <hr />
            <show-errors :errors="errores_validacion" />
            <div class="mx-auto text-center">
              <b-form-checkbox
                id="checkbox-2"
                v-model="reglamento_admision"
                name="checkbox-2"
                :value="true"
                :unchecked-value="false"
              >
                Comprendo y acepto lo establecido en el
                <u
                  ><a
                    class="enlace"
                    href="https://www.unsa.edu.pe/transparencia/docs/admision/RCU-0082-2021.pdf"
                    target="_blank"
                    >Reglamento de Admisión
                  </a></u
                >
                de la Universidad Nacional de San Agustín de Arequipa.
              </b-form-checkbox>
              <div>
                <button
                  type="submit"
                  class="btn btn-purple mt-3"
                  :class="{
                    'opacity-25': !reglamento_admision,
                  }"
                  :disabled="!reglamento_admision"
                >
                  Guardar
                </button>
              </div>
            </div>
          </b-card-text>
        </b-card-body>
      </b-card>
    </form>
  </div>
</template>

<script>
import TopBarPostulante from "@/Layouts/TopBarPostulante";
import ShowErrors from "@/Components/ShowErrors";

export default {
  components: {
    TopBarPostulante,
    ShowErrors,
  },
  props: [
    "postulante",
    "modalidad",
    "tipo_extraordinario",
    "escuelas_pre",
    "escuelas_origen",
    "documentacion_para_proceso",
  ],
  data() {
    return {
      _token: "{{ csrf_token() }}",
      reglamento_admision: "",
      especialidades: [],
      especialidades_anterior: [],
      instrumentos: [],
      instrumento: "",
      escuela: "",
      especialidad: "",
      especialidad_anterior: "",
      subtipo: "",
      url: null,
      foto_cargada: false,
      errorsFoto: [],
      errorFoto: false,
      errorsDoc: [],
      errorDoc: false,
      file_foto: "",
      ids_files: new Array(this.size),
      size: this.documentacion_para_proceso.length,
      status_docs: new Array(this.size),
      status_loader: new Array(this.size).fill(false),
      files_doc: new Array(this.size),
      mensaje: "",
      error_escuela: false,
      error_espe: false,
      error_espe_anterior: false,
      error_instru: false,
      errores_validacion: [],
      error_csrf_f: false,
      error_csrf_d: false,
      archivo_ids: new Array(this.size),
      universidades: [],
      error_universidad: false,
      error_escuela_anterior: false,
      error_espe_anterior: false,
      error_detalle: false,
      universidad: "",
      escuela_anterior: "",
      detalle: "",
      escuelas_admision: this.escuelas_pre,
      especialidad_origen: "",
      escuela_origen: "",
    };
  },
  created() {
    if (this.modalidad.proceso_id == 3) {
      //window.location = this.route("modalidades");
      switch (this.tipo_extraordinario.id) {
        case "3": //titulados
          this.loadUniversidadesGeneral();
          break;
        case "4": // traslados internos
          this.escuelas_admision = null;
          break;
        case "5": // traslados externos
          if (this.modalidad.tipo_procedencia == 1) {
            this.loadUniversidadesGeneral();
          } else if (this.modalidad.tipo_procedencia == 2) {
            this.loadUniversidadesLisenciadas();
          } else {
            this.loadUniversidadesNoLisenciadas();
          }
          //this.loadUniversidadesGeneral();
          break;
      }
    }
  },
  watch: {
    universidad(newValue) {
      this.error_universidad = false;
    },
    escuela_anterior(newValue) {
      const escuela = this.escuelas_origen.find(
        (escuela) => escuela.escuela.nues === newValue
      );
      this.escuela_origen = escuela.escuela.nues;
      this.error_escuela_anterior = false;
      this.especialidad_origen = escuela.espe;
      this.loadEspecialidadesTrasladosOrigen(this.escuela_origen, this.postulante.user.ndoc);
    },
    detalle(newValue) {
      this.error_detalle = false;
    },
    escuela(newValue, oldValue) {
      const escuela = this.escuelas_admision.find(
        (escuela) => escuela.admision_escuela.escuela_dufa.nues === newValue
      );
      this.error_escuela = false;
      if (escuela.admision_escuela.estado_especialidad) {
        // Si tiene al menos una especialidad
        this.especialidad = "";
        if(this.modalidad.proceso_id == 3 && this.tipo_extraordinario.id == 4){
          this.loadEspecialidadesTrasladosNuevo(newValue, this.escuela_anterior, this.especialidad_origen);
        } else {
          this.loadEspecialidades(newValue);
        }
      } else {
        this.especialidades = [];
      }
    },
    especialidad(newValue, oldValue) {
      this.error_espe = false;
      if (newValue == 1) {
        this.instrumento = "";
        this.loadInstrumentos();
      }
    },
    especialidad_anterior(newValue) {
      this.cargarEscuelasTraslados(this.escuela_origen, this.especialidad_origen);
      this.error_espe_anterior = false;
    },
    instrumento(newValue) {
      this.error_instru = false;
    },
  },
  methods: {
    async cargarEscuelasTraslados(nues, espe){
      try {
        const response = await axios.get(
          `api/escuelas/${nues}/${espe}/pregrado`
        );
          this.escuelas_admision = response.data;
        } catch (error) {
          console.log(error);
        }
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
    /*async loadEscuelas(nues) {
      try {
        const response = await axios.get(`api/escuelas/${nues}/escuelas-area`);
        this.escuelas_pre = response.data;
      } catch (error) {
        console.log(error);
      }
    },*/
    async loadEspecialidadesTrasladosOrigen(nues, ndoc) {
      try {
        const response = await axios.get(
          `api/escuelas/${nues}/${ndoc}/especialidades`
        );
          this.especialidades_anterior = response.data;
          if(this.especialidades_anterior.length == 0)
            this.cargarEscuelasTraslados(this.escuela_origen, this.especialidad_origen);
        } catch (error) {
          console.log(error);
        }
    },
    async loadEspecialidades(nues) {
      try {
        const response = await axios.get(`api/escuelas/${nues}/especialidades`);
        this.especialidades = response.data;
      } catch (error) {
        console.log(error);
      }
    },
    async loadEspecialidadesTrasladosNuevo(nues_nueva, nues_anterior, espe) {
      try {
        const response = await axios.get(`api/escuelas/${nues_nueva}/${nues_anterior}/${espe}/especialidades-nuevo`);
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
    async loadUniversidadesGeneral() {
      try {
        const response = await axios.get(`api/escuelas/universidades`);
        this.universidades = response.data;
      } catch (error) {
        console.log(error);
      }
    },
    async loadUniversidadesLisenciadas() {
      try {
        const response = await axios.get(`api/escuelas/universidades-lisenciadas`);
        this.universidades = response.data;
      } catch (error) {
        console.log(error);
      }
    },
    async loadUniversidadesNoLisenciadas() {
      try {
        const response = await axios.get(`api/escuelas/universidades-no-lisenciadas`);
        this.universidades = response.data;
      } catch (error) {
        console.log(error);
      }
    },
    async validacion() {
      this.errores_validacion = [];

      if (
        this.modalidad.proceso_id == 3 &&
        (this.tipo_extraordinario.id == 7 || this.tipo_extraordinario.id == 'D') &&
        this.detalle == ""
      ) {
        var mssge = "Llene el campo obligatorio";
        this.error_detalle = true;
        this.show_mensaje_error(mssge);
        return;
      }
      if (
        this.modalidad.proceso_id == 3 &&
        (this.tipo_extraordinario.id == 3 || this.tipo_extraordinario.id == 5) &&
        this.universidad == ""
      ) {
        var mssge = "Seleccione una universidad de Procedencia";
        this.error_universidad = true;
        this.show_mensaje_error(mssge);
        return;
      }
      if (
        this.modalidad.proceso_id == 3 &&
        this.tipo_extraordinario.id == 4 &&
        this.escuela_anterior == ""
      ) {
        var mssge = "Seleccione una escuela de Procedencia";
        this.error_escuela_anterior = true;
        this.show_mensaje_error(mssge);
        return;
      }
      if (this.especialidades_anterior.length && this.especialidad_anterior == "") {
        var mssge = "Seleccione una especialidad de origen";
        this.error_espe_anterior = true;
        this.show_mensaje_error(mssge);
        return;
      }
      if (this.escuela == "") {
        var mssge = "Seleccione un programa de estudios";
        this.error_escuela = true;
        this.show_mensaje_error(mssge);
        return;
      }
      if (this.especialidades.length && this.especialidad == "") {
        var mssge = "Seleccione una especialidad";
        this.error_espe = true;
        this.show_mensaje_error(mssge);
        return;
      }
      if (this.escuela == 471 && this.especialidad == 1 && this.instrumento == "") {
        var mssge = "Seleccione un instrumento";
        this.error_instru = true;
        this.show_mensaje_error(mssge);
        return;
      }

      axios
        .get("/validar/escuelas_por_codigo_especialidad", {
          params: {
            apellidos:
              this.postulante.user.fathername + "/" + this.postulante.user.mothername,
            nombres: this.postulante.user.firstname,
            ndoc: this.postulante.user.ndoc,
            fecha_nac: this.postulante.fnac,
            nues: this.escuela,
            espe: this.especialidad,
          },
        })
        .then((response) => {
          if (response.data.error) {
            this.errores_validacion.push(response.data.mensaje);
          }
          this.preinscribir();
        })
        .catch((e) => {
          console.log(e);
        });
      /*try {
        const response = await axios.get(`/validar/escuelas_por_codigo_especialidad`, {
          params: {
            apellidos:
              this.postulante.user.fathername + "/" + this.postulante.user.mothername,
            nombres: this.postulante.user.firstname,
            ndoc: this.postulante.user.ndoc,
            fecha_nac: this.postulante.fnac,
            nues: this.escuela,
            espe: this.especialidad,
          },
        });

        if (!response.data.error) {
          this.preinscribir();
        } else {
          this.errores_validacion.push(response.data.mensaje);
        }
      } catch (error) {
        console.log(error);
      }*/
    },
    async preinscribir() {
      var doc_completos = this.status_docs.every(function (element) {
        return element === true;
      });
      if (this.status_docs.length != this.size || !doc_completos) {
        this.show_mensaje_error("Los documentos están incompletos");
        return;
      }

      if (!this.especialidades.length) {
        this.especialidad = "";
        this.instrumento = "";
      }
      this.escuela == 471 && this.especialidad == 2 ? (this.instrumento = "") : null;

      let tipodocs_ids = this.documentacion_para_proceso.map((x) => x.tipodoc_id);

      try {
        let formPayload = {
          postulante_id: this.postulante.id,
          proceso_fase_id: this.modalidad.id,
          tipo_extraordinario_id: this.tipo_extraordinario
            ? this.tipo_extraordinario.id
            : null,
          nues: this.escuela,
          numesp: this.especialidad,
          instrumento_id: this.instrumento,
          subtipo: this.subtipo,
          documentos_ids: this.ids_files,
          tipodocs_ids: tipodocs_ids,
          universidad_id: this.universidad,
          detalle: this.detalle,
          nues_anterior: this.escuela_anterior,
          espe_anterior: this.especialidad_anterior,
          nombres_docs: this.getNombresDocs(),
        };

        //console.log(formPayload);

        const response = await axios.post(`preinscripciones/preinscribir`, formPayload);
        //console.log(response.data);
        if (response.data.status) {
          this.show_mensaje_good("Inscripción exitosa!");

          this.$inertia.post(route("preinscripciones.dirigir"), {
            proceso_fase_id: this.modalidad.id,
            tipo_extraordinario_id: this.tipo_extraordinario
              ? this.tipo_extraordinario.id
              : null,
          });
        } else {
          this.show_mensaje_error("No se inscribio, algo salio mal");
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
          /*"X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
            .content,*/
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
          if (error.response.status != 419) {
            if (error.response) {
              this.errorFoto = true;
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
          /*"X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
            .content,*/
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
          self.archivo_ids[i] = response.data.file_id;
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
    showDocument(id) {
      var self = this;
      axios
        .get(route("files.load", { archivo_id: id }))
        .then(
          function (response) {
            const res = Buffer.from(response.data).toString("utf8");
            //console.log(res);
            window.open(response.data, "_blank");
            return;
            /*let fileName =
              response.headers["content-disposition"].split("filename=")[1];
            fileName = fileName.replace(/['"]+/g, "");*/

            /*if (window.navigator && window.navigator.msSaveOrOpenBlob) {
              // IE variant
              window.navigator.msSaveOrOpenBlob(
                new Blob([response.data], {
                  type: response.headers["content-type"],
                }),
                fileName
              );
            } else {
              const url = window.URL.createObjectURL(
                new Blob([response.data], {
                  type: response.headers["content-type"],
                })
              );
              if (
                response.headers["content-type"] ===
                "application/pdf;charset=UTF-8"
              ) {
                window.open(url);
              } else {
                const link = document.createElement("a");
                link.href = url;
                link.setAttribute("download", fileName);
                document.body.appendChild(link);
                link.click();
              }
            }*/
            //window.open(response)
          }.bind(this)
        )
        .catch(function (error) {
          console.log(error);
          if (error.response) {
            // Request made and server responded
            console.log(error.response);
            if (error.response.status == 413) {
              self.show_mensaje_error(
                "El documento aun no se encuentra en el almacenamiento."
              );
            }
          } else if (error.request) {
            // The request was made but no response was received
            console.log(error.request);
          } else {
            // Something happened in setting up the request that triggered an Error
            self.show_mensaje_error(
              "No se puede mostrar el documento, algo paso. Contacte con soporte."
            );
          }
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
