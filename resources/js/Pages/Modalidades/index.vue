<template>
  <div id="layout-wrapper">
    <top-bar-postulante />
    <hr />
    <br />
    <br />
    <b-card no-body>
      <b-card-body>
        <b-card-text>
          <div>
            <b-card no-body class="overflow-hidden border border-gray">
              <div>
                <b-row no-gutters>
                  <b-col md="6">
                    <b-card-body class="text-center tw-justify-items-center">
                      <div
                        class="rounded text-secondary p-3"
                        style="border-width: 3px !important"
                      >
                        <div class="w-8 border-r px-1">
                          <div class="container">
                            <b-carousel
                              id="carousel-1"
                              v-model="slide"
                              :interval="4000"
                              controls
                              indicators
                              background="#ababab"
                              style="text-shadow: 1px 1px 2px #333"
                              @sliding-start="onSlideStart"
                              @sliding-end="onSlideEnd"
                            >
                            <b-carousel-slide>
                                <template #img>
                                  <img
                                    class="d-block img-fluid m-auto"
                                    src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/modalidades/proceso_extraordinario.png"
                                    alt="image slot"
                                  />
                                </template>
                              </b-carousel-slide>
                              <b-carousel-slide>
                                <template #img>
                                  <img
                                    class="d-block img-fluid m-auto"
                                    src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/modalidades/traslados_externos.png"
                                    alt="image slot"
                                  />
                                </template>
                              </b-carousel-slide>
                              <b-carousel-slide>
                                <template #img>
                                  <img
                                    class="d-block img-fluid m-auto"
                                    src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/modalidades/ceprunsa.png"
                                    alt="image slot"
                                  />
                                </template>
                              </b-carousel-slide>
                              <b-carousel-slide>
                                <template #img>
                                  <img
                                    class="d-block img-fluid m-auto"
                                    src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/modalidades/procesoordinario.png"
                                    alt="image slot"
                                  />
                                </template>
                              </b-carousel-slide>
                            </b-carousel>
                          </div>
                        </div>
                      </div>
                    </b-card-body>
                  </b-col>
                  <b-col md="6" class="bg-light text-secondary">
                    <b-card-body>
                      <div class="card">
                        <div class="card-body" style="background-color: #661122">
                          <div
                            class="card m-2 p-3 bg-white rounded"
                            v-if="procesos.length"
                          >
                            <div class="card-header" style="font-size: 1.5 rem">
                              <b
                                >Selecciona el Proceso de Admisión al cual se presenta:</b
                              >
                            </div>
                            <div class="card-body">
                              <div class="form-check">
                                <div v-for="proceso in procesos" :key="proceso.id">
                                  <input
                                    v-model="modalidad"
                                    class="form-check-input"
                                    type="radio"
                                    :value="proceso"
                                    autocomplete="off"
                                    :id="proceso.id"
                                  />
                                  <label class="form-check-label" :for="proceso.id">
                                    {{ proceso.nombre }}
                                  </label>
                                </div>
                              </div>
                              <div
                                v-show="extraordinario_selected"
                                class="align-items-center my-1"
                              >
                                <label>Tipo extraordinario:</label>
                                <select v-model="extraordinario" class="custom-select">
                                  <option value="" selected disabled>
                                    Seleccione modalidad de extraordinario
                                  </option>
                                  <option
                                    v-for="ext in tipo_extraordinarios"
                                    :key="ext.id"
                                    :value="ext.id"
                                  >
                                    {{ ext.descripcion }}
                                  </option>
                                </select>
                                <div
                                  v-if="error_extraordinario"
                                  class="alert alert-danger"
                                  role="alert"
                                >
                                  Seleccione modalidad de extraordinario
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="card m-2 p-3 bg-white rounded" v-else>
                            <div class="card-body">
                              No hay procesos de admisión activos en este momento.
                            </div>
                          </div>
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
          <b-alert show variant="success" v-if="$page.props.successMessage">
            {{ $page.props.successMessage }}
          </b-alert>
          <b-alert show variant="danger" v-if="$page.props.errorMessage">
            {{ $page.props.errorMessage }}
          </b-alert>
          <div>
            <b-button
              @click="validacion"
              v-if="!enviado"
              class="btn btn-darkred float-right"
              :disabled="!seleccionado"
            >
              Seleccionar
            </b-button>
            <b-button v-if="enviado" class="btn btn-darkred float-right" disabled>
              <b-spinner small type="border"></b-spinner>
              Cargando...
            </b-button>
          </div>
        </b-card-text>
      </b-card-body>
    </b-card>
  </div>
</template>

<script>
import TopBarPostulante from "@/Layouts/TopBarPostulante";
import ShowErrors from "@/Components/ShowErrors";

export default {
  name: "Escoger.Modalidades",
  components: {
    TopBarPostulante,
    ShowErrors,
  },
  props: ["postulante", "procesos", "tipo_extraordinarios"],
  data() {
    return {
      enviado: false,
      modalidad: "",
      extraordinario: "",
      extraordinario_selected: false,
      slide: 0,
      sliding: null,
      seleccionado: false,
      errores_validacion: [],
      error_extraordinario: false,
    };
  },
  mounted() {
    history.pushState(null, null, location.href);
    window.onpopstate = function () {
      history.go(1);
    };
  },
  watch: {
    "modalidad.proceso_id"(newValue) {
      newValue == 3
        ? ((this.extraordinario_selected = true), (this.extraordinario = ""))
        : (this.extraordinario_selected = false);
      this.seleccionado = true;
    },
    extraordinario(newValue) {
      this.error_extraordinario = false;
    },
  },
  methods: {
    onSlideStart(slide) {
      this.sliding = true;
    },
    onSlideEnd(slide) {
      this.sliding = false;
    },
    async validacion() {
      this.errores_validacion = [];
      if (this.modalidad.proceso_id == 3 && this.extraordinario == "") {
        var mssge = "Seleccione modalidad de extraordinario";
        this.error_extraordinario = true;
        return;
      }

      axios
        .get("/validar/ingresantes_por_proceso", {
          params: {
            ndoc: this.postulante.user.ndoc,
            apPaterno: this.postulante.user.fathername,
            apMaterno: this.postulante.user.mothername,
            apellidos:
              this.postulante.user.fathername + "/" + this.postulante.user.mothername,
            nombres: this.postulante.user.firstname,
            fecha_nac: this.postulante.fnac,
            sexo: this.postulante.sexo,
            anio_ingreso: this.modalidad.anho,
            proceso_fase_id: this.modalidad.id,
            postulante_id: this.postulante_id,
          },
        })
        .then((response) => {
          if (response.data.error) {
            this.errores_validacion.push(response.data.mensaje);
            return;
          }
          this.goToPreinscribir();
        })
        .catch((e) => {
          this.enviado = false;
          console.log(e);
        });
    },
    //función modificada
    goToPreinscribir() {
      this.enviado = true;
      this.$inertia.post(route("preinscripciones.dirigir"), {
        proceso_fase_id: this.modalidad.id,
        tipo_extraordinario_id: this.extraordinario,
      })
      .then(() => {
         this.enviado = false;
        });
    },
  },
};
</script>

<style>
/* Tab content - closed */
.tab-content {
  max-height: 0;
  -webkit-transition: max-height 0.35s;
  -o-transition: max-height 0.35s;
  transition: max-height 0.35s;
}
/* :checked - resize to full height */
.tab input:checked ~ .tab-content {
  max-height: 100vh;
}
/* Label formatting when open */
.tab input:checked + label {
  /*@apply text-xl p-5 border-l-2 border-red-800 bg-gray-100 text-indigo*/
  font-size: 1.25rem; /*.text-xl*/
  padding: 1.25rem; /*.p-5*/
  border-left-width: 2px; /*.border-l-2*/
  border-color: #991b1b; /*.border-indigo*/
  background-color: #f8fafc; /*.bg-gray-100 */
  color: #991b1b; /*.text-indigo*/
}
/* Icon */
.tab label::after {
  float: right;
  right: 0;
  top: 0;
  display: block;
  width: 1.5em;
  height: 1.5em;
  line-height: 1.5;
  font-size: 1.25rem;
  text-align: center;
  -webkit-transition: all 0.35s;
  -o-transition: all 0.35s;
  transition: all 0.35s;
}
/* Icon formatting - closed */
.tab input[type="checkbox"] + label::after {
  content: "+";
  font-weight: bold; /*.font-bold*/
  border-width: 1px; /*.border*/
  border-radius: 9999px; /*.rounded-full */
  border-color: #b8c2cc; /*.border-grey*/
}
.tab input[type="radio"] + label::after {
  content: "\25BE";
  font-weight: bold; /*.font-bold*/
  border-width: 1px; /*.border*/
  border-radius: 9999px; /*.rounded-full */
  border-color: #b8c2cc; /*.border-grey*/
}
/* Icon formatting - open */
.tab input[type="checkbox"]:checked + label::after {
  transform: rotate(315deg);
  background-color: #991b1b; /*.bg-indigo*/
  color: #f8fafc; /*.text-grey-lightest*/
}
.tab input[type="radio"]:checked + label::after {
  transform: rotateX(180deg);
  background-color: #991b1b; /*.bg-indigo*/
  color: #f8fafc; /*.text-grey-lightest*/
}
</style>
