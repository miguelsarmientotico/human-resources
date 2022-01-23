<template>
  <app-layout>
    <div class="tw-py-12">
      <div class="tw-max-w-7xl tw-mx-auto sm:tw-px-6 lg:tw-px-8">
        <div class="tw-bg-white tw-overflow-hidden tw-shadow-xl sm:tw-rounded-lg">
          <div
            class="container tw-mx-auto tw-flex tw-flex-col md:tw-flex-row tw-bg-red-900"
          >
            <div
              class="tw-flex tw-flex-col tw-w-full tw-sticky lg:tw-w-1/3 tw-px-8 tw-bg-gray-300"
            >
              <div class="">
                <img
                  class="tw-mx-auto"
                  src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/formulario-de-inscripcion.png"
                />
                <!--<p class="tw-ml-2 tw-text-yellow-300 tw-uppercase tracking-loose">SisAdmisión - UNSA</p>-->

                <p
                  class="tw-text-3xl md:tw-text-4xl tw-leading-normal md:tw-leading-relaxed tw-mb-2 tw-text-gray-900"
                >
                  Sistema de Admisión
                </p>
                <p
                  class="tw-text-sm md:tw-text-base tw-mb-4 tw-text-justify tw-text-gray-900"
                >
                  Aquí puedes visualizar el estado de cada etapa por la que pasa tu
                  expediente para la inscripción al examen de admisión según la modalidad
                  que seleccionaste.
                </p>

                <!--<a href="#"
                  class="tw-bg-transparent tw-mr-auto hover:tw-bg-yellow-300 tw-text-yellow-300 hover:tw-text-white tw-rounded tw-shadow hover:tw-shadow-lg tw-py-2 tw-px-4 tw-border tw-border-yellow-300 hover:tw-border-transparent">
                  Explore Now</a>-->

                <!--<div>Iconos diseñados por <a href="https://www.flaticon.es/autores/flat-icons" title="Flat Icons">Flat Icons</a> from <a href="https://www.flaticon.es/" title="Flaticon">www.flaticon.es</a></div>-->
              </div>
            </div>
            <div class="tw-ml-0 md:tw-ml-12 lg:tw-w-2/3 tw-sticky">
              <div class="container tw-mx-auto tw-w-full tw-h-full">
                <div
                  class="tw-relative wrap tw-overflow-hidden tw-p-10 tw-h-full tw-text-white"
                >
                  <div
                    class="border-2-2 tw-border-yellow-400 tw-absolute tw-h-full tw-border"
                    style="right: 50%; tw-border: 2px solid #ffc100; tw-border-radius: 1%"
                  ></div>
                  <div
                    class="border-2-2 tw-border-yellow-400 tw-absolute tw-h-full tw-border"
                    style="left: 50%; tw-border: 2px solid #ffc100; tw-border-radius: 1%"
                  ></div>

                  <div
                    class="tw-mb-8 tw-flex tw-justify-between tw-flex-row-reverse tw-items-center tw-w-full left-timeline"
                  >
                    <div class="tw-order-1 tw-w-5/12"></div>
                    <div
                      class="tw-order-1 tw-w-5/12 tw-px-1 tw-py-4 tw-text-right tw-border-b-2 tw-border-yellow-400"
                    >
                      <p class="tw-mb-3 tw-text-base tw-text-yellow-400">
                        Fecha: {{ inscrito[0] }}
                      </p>
                      <p class="tw-mb-3 tw-text-base tw-text-yellow-400">
                        Hora: {{ inscrito[1] }}
                      </p>
                      <h4
                        class="tw-mb-3 tw-font-bold tw-text-lg md:tw-text-2xl tw-text-white"
                      >
                        Preinscrito
                      </h4>
                      <p
                        class="tw-text-sm md:tw-text-base tw-leading-snug tw-text-white tw-text-opacity-100"
                      ></p>
                    </div>
                  </div>

                  <div
                    v-if="data_atencion.estado == 2"
                    class="tw-mb-8 tw-flex tw-justify-between tw-items-center tw-w-full left-timeline"
                  >
                    <div class="tw-order-1 tw-w-5/12"></div>
                    <div
                      class="tw-order-1 tw-w-5/12 tw-px-1 tw-py-4 tw-text-right tw-border-b-2 tw-border-yellow-400"
                    >
                      <p class="tw-mb-3 tw-text-base tw-text-yellow-400">
                        Fecha: {{ observado[0] }}
                      </p>
                      <p class="tw-mb-3 tw-text-base tw-text-yellow-400">
                        Hora: {{ observado[1] }}
                      </p>
                      <h4
                        class="tw-mb-3 tw-font-bold tw-text-lg md:tw-text-2xl tw-text-white"
                      >
                        Preinscripción observada
                      </h4>
                      <p
                        class="tw-text-sm md:tw-text-base tw-leading-snug tw-text-white tw-text-opacity-100"
                      ></p>
                      <inertia-link
                        :href="
                          route('preinscripciones.seguimiento.observaciones', {
                            inscripcion_id: this.inscripcion.id,
                            atencion_id: this.data_atencion.id,
                          })
                        "
                      >
                        <button
                          class="tw-inline-flex tw-justify-center tw-py-2 tw-px-4 tw-border tw-border-transparent tw-shadow-sm tw-text-sm tw-font-medium tw-rounded-md tw-text-white tw-bg-yellow-500 hover:tw-bg-red-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-offset-2 focus:tw-ring-red-900"
                        >
                          Ver observaciones
                        </button>
                      </inertia-link>
                    </div>
                  </div>

                  <div
                    v-if="data_atencion.estado == '1' && atenciones.length > 1"
                    class="tw-mb-8 tw-flex tw-justify-between tw-items-center tw-w-full right-timeline"
                  >
                    <div class="tw-order-1 tw-w-5/12"></div>
                    <div
                      class="tw-order-1 tw-w-5/12 tw-px-1 tw-py-4 tw-text-left tw-border-b-2 tw-border-yellow-400"
                    >
                      <p class="tw-mb-3 tw-text-base tw-text-yellow-400">
                        Fecha: {{ corregido[0] }}
                      </p>
                      <p class="tw-mb-3 tw-text-base tw-text-yellow-400">
                        Hora: {{ corregido[1] }}
                      </p>
                      <h4 class="tw-mb-3 tw-font-bold tw-text-lg md:tw-text-2xl">
                        Observaciones corregidas
                      </h4>
                      <p
                        class="tw-text-sm md:tw-text-base tw-leading-snug tw-text-gray-50 tw-text-opacity-100"
                      ></p>
                    </div>
                  </div>

                  <div
                    v-if="inscripcion.estado == 5"
                    class="tw-mb-8 tw-flex tw-justify-between tw-items-center tw-w-full right-timeline"
                  >
                    <div class="tw-order-1 tw-w-5/12"></div>
                    <div
                      class="tw-order-1 tw-w-5/12 tw-px-1 tw-py-4 tw-text-left tw-border-b-2 tw-border-yellow-400"
                    >
                      <p class="tw-mb-3 tw-text-base tw-text-yellow-400">
                        Fecha: {{ aceptado[0] }}
                      </p>
                      <p class="tw-mb-3 tw-text-base tw-text-yellow-400">
                        Hora: {{ aceptado[1] }}
                      </p>
                      <h4 class="tw-mb-3 tw-font-bold tw-text-lg md:tw-text-2xl">
                        Preinscripción aceptada
                      </h4>
                      <p
                        class="tw-text-sm md:tw-text-base tw-leading-snug tw-text-gray-50 tw-text-opacity-100"
                      ></p>
                      <button
                        @click="generarConstancia()"
                        class="tw-inline-flex tw-justify-center tw-py-2 tw-px-4 tw-border tw-border-transparent tw-shadow-sm tw-text-sm tw-font-medium tw-rounded-md tw-text-white tw-bg-yellow-500 hover:tw-bg-red-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-offset-2 focus:tw-ring-red-900"
                      >
                        Descargar Constancia de Preinscripción
                      </button>
                    </div>
                  </div>

                  <div
                    v-if="!seleccionado"
                    class="tw-mb-8 tw-flex tw-justify-between tw-flex-row-reverse tw-items-center tw-w-full left-timeline"
                  >
                    <div class="tw-order-1 tw-w-5/12"></div>
                    <div
                      class="tw-order-1 tw-w-5/12 tw-px-1 tw-py-4 tw-text-right tw-border-b-2 tw-border-yellow-400"
                    >
                      <h4 class="tw-mb-3 tw-font-bold tw-text-lg md:tw-text-2xl">
                        Selección de turno
                      </h4>
                      <p
                        class="tw-text-sm md:tw-text-base tw-leading-snug tw-text-gray-50 tw-text-opacity-100"
                      >
                        Elija el turno en el que desea tomar clases:
                      </p>
                      <button
                        v-bind:class="seleccionarTurno"
                        @click="seleccionarTurno"
                        class="tw-inline-flex tw-justify-center tw-py-2 tw-px-4 tw-border tw-border-transparent tw-shadow-sm tw-text-sm tw-font-medium tw-rounded-md tw-text-white tw-bg-yellow-500 hover:tw-bg-red-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-offset-2 focus:tw-ring-red-900"
                      >
                        Elegir turno Ceprunsa
                      </button>
                    </div>
                  </div>

                  <div
                    v-if="!seleccionado"
                    class="tw-mb-8 tw-flex tw-justify-between tw-flex-row-reverse tw-items-center tw-w-full left-timeline"
                  >
                    <div class="tw-order-1 tw-w-5/12"></div>
                    <div
                      class="tw-order-1 tw-w-5/12 tw-px-1 tw-py-4 tw-text-right tw-border-b-2 tw-border-yellow-400"
                    >
                      <h4 class="tw-mb-3 tw-font-bold tw-text-lg md:tw-text-2xl">
                        Confirmación del pago efectuado
                      </h4>
                      <p
                        class="tw-text-sm md:tw-text-base tw-leading-snug tw-text-gray-50 tw-text-opacity-100"
                      >
                        Conservar su constancia de preinscripción para el día de su
                        examen.
                      </p>
                      <button
                        @click="generarConstanciaFinal()"
                        class="tw-inline-flex tw-justify-center tw-py-2 tw-px-4 tw-border tw-border-transparent tw-shadow-sm tw-text-sm tw-font-medium tw-rounded-md tw-text-white tw-bg-yellow-500 hover:tw-bg-red-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-offset-2 focus:tw-ring-red-900"
                      >
                        Descargar Constancia final de Inscripción
                      </button>
                    </div>
                  </div>

                  <div
                    v-show="data_atencion.estado == 4"
                    class="tw-mb-8 tw-flex tw-justify-between tw-items-center tw-w-full right-timeline"
                  >
                    <div class="tw-order-1 tw-w-5/12"></div>
                    <div
                      class="tw-order-1 tw-w-5/12 tw-px-1 tw-py-4 tw-border-b-2 tw-border-yellow-400"
                    >
                      <p class="tw-mb-3 tw-text-base tw-text-yellow-400">2021</p>
                      <h4
                        class="tw-mb-3 tw-font-bold tw-text-lg md:tw-text-2xl tw-text-left"
                      >
                        Inscripción anulada
                      </h4>
                      <p
                        class="tw-text-sm md:tw-text-base tw-leading-snug tw-text-gray-50 tw-text-opacity-100"
                      >
                        Su inscripción fue anulada por...
                      </p>
                    </div>
                  </div>

                  <div
                    v-show="data_atencion.estado == 4"
                    class="tw-mb-8 tw-flex tw-justify-between tw-flex-row-reverse tw-items-center tw-w-full left-timeline"
                  >
                    <div class="tw-order-1 tw-w-5/12"></div>
                    <div
                      class="tw-order-1 tw-w-5/12 tw-px-1 tw-py-4 tw-text-right tw-border-b-2 tw-border-yellow-400"
                    >
                      <p class="tw-mb-3 tw-text-base tw-text-yellow-400">2021</p>
                      <h4 class="tw-mb-3 tw-font-bold tw-text-lg md:tw-text-2xl">
                        Postulación Apta
                      </h4>
                      <p
                        class="tw-text-sm md:tw-text-base tw-leading-snug tw-text-gray-50 tw-text-opacity-100"
                      >
                        The ultimate genius will be revealed by our judging panel on 10th
                        May, 2021 and the resukts will be announced on the whatsapp groups
                        and will be mailed to you.
                      </p>
                      <button
                        class="tw-inline-flex tw-justify-center tw-py-2 tw-px-4 tw-border tw-border-transparent tw-shadow-sm tw-text-sm tw-font-medium tw-rounded-md tw-text-white tw-bg-yellow-500 hover:tw-bg-red-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-offset-2 focus:tw-ring-red-900"
                      >
                        Descargar Carnet
                      </button>
                    </div>
                  </div>
                </div>
                <!--<img class="tw-mx-auto tw--mt-36 md:tw--mt-36" src="https://user-images.githubusercontent.com/54521023/116968861-ef21a000-acd2-11eb-95ac-a34b5b490265.png" />-->
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </app-layout>
</template>

<script>
import AppLayout from "@/Layouts/AppLayout";
import JetButton from "@/Jetstream/Button";
export default {
  props: ["inscripcion", "atenciones", "turnos"],
  components: {
    AppLayout,
    JetButton,
  },
  data() {
    return {
      inscrito: [],
      observado: [],
      aceptado: [],
      last: this.atenciones.length - 1,
      data_atencion: "",
      corregido: [],
      turnos_data: new Array(this.turnos.length),
      seleccionado: false,
    };
  },
  created() {
    //console.log(this.turnos_data);
    for (var i = 0; i < this.turnos.length; i++) {
      this.turnos_data[i] = this.turnos[i].turn_desc;
    }
    this.inscrito = this.inscripcion.created_at.split(" ", -1);
    this.data_atencion = this.atenciones[this.last];
    if (this.data_atencion.estado == "2") {
      this.observado = this.atenciones[this.last].fecha_atendido.split(" ", -1);
    }
    if (this.data_atencion.estado == "3") {
      this.aceptado = this.atenciones[this.last].fecha_atendido.split(" ", -1);
    }
    if (this.data_atencion.estado == "1" && this.atenciones.length > 1) {
      this.corregido = this.atenciones[this.last].fecha_asignado.split(" ", -1);
    }
  },
  methods: {
    generarConstancia() {
      //      console.log(inscripcion);
      window.open(route("preinscripciones.generarpdf", this.inscripcion.id), "_blank");
      // window.open(
      //   `/sisadmision/public/preinscripciones/generarpdf?inscripcion=${inscripcion}`,
      //   "_blank"
      // );
    },
    generarConstanciaFinal() {
      //    console.log(inscripcion);
      window.open(
        route("preinscripciones.generarpdffinal", this.inscripcion.id),
        "_blank"
      );

      // window.open(
      //   `/admision/public/preinscripciones/generarpdffinal?inscripcion=${inscripcion}`,
      //   "_blank"
      // );
    },
    seleccionarTurno() {
      const Swal = require("sweetalert2");
      var self = this;
      Swal.fire({
        title: "Seleccione el turno:",
        input: "select",
        inputOptions: this.turnos_data,
        inputPlaceholder: "Seleccione un horario",
        showCancelButton: true,
      }).then(function (inputValue) {
        if (inputValue) {
          //console.log(inputValue.value);
          self.$inertia.post(route("preinscripciones.matricula"), {
            inscripcion: self.inscripcion,
            turno: inputValue.value,
          });
        }
      });
    },
  },
};
</script>
