<template>
<app-layout-banner>
  <div>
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

    <body
      class="tw-font-sans tw-antialiased tw-text-gray-900 tw-leading-normal tw-tracking-wider tw-bg-cover"
      style="
        background-image: url('https://cdn.jsdelivr.net/gh/unsa-cdn/static/unsafront2.png');
      "
    >
      <div
        class="tw-max-w-4xl tw-flex tw-overflow-hidden tw-items-center tw-h-auto lg:tw-h-screen tw-flex-wrap tw-mx-auto tw-my-32 lg:tw-my-0"
      >
        <!--Main Col-->
        <div
          id="profile"
          class="tw-w-full lg:tw-w-3/5 tw-rounded-lg lg:tw-rounded-l-lg lg:tw-rounded-r-none tw-shadow-2xl tw-bg-white tw-opacity-100 tw-mx-6 lg:tw-mx-0"
        >
          <div class="tw-p-4 md:tw-p-12 tw-text-center lg:tw-text-left">
            <!-- Image for mobile view-->
            <div
              class="tw-block lg:tw-hidden tw-rounded-full tw-shadow-xl tw-mx-auto tw--mt-16 tw-h-48 tw-w-48 tw-bg-cover tw-bg-center"
              style="
                background-image: url('https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/sisadmision_sa.png');
              "
            ></div>
            <h1 class="tw-text-3xl tw-font-bold tw-pt-8 lg:tw-pt-0">
              Modalidades de Postulación
            </h1>
            <div
              class="tw-mx-auto lg:tw-mx-0 w-5/5 tw-pt-3 tw-border-b-2 tw-border-red-800 tw-opacity-25"
            ></div>
            <p class="tw-pt-8 tw-text-sm">
              Seleccione la modalidad de su preferencia, tomando en cuenta la
              descripción de cada proceso y sus características
            </p>
            <br />

            <div class="tw-shadow-md">
              <div
                v-for="(proceso, i) in procesos"
                :key="proceso.id"
                class="tab tw-w-full tw-overflow-hidden tw-border-t"
              >
                <input
                  :value="proceso"
                  type="radio"
                  name="tabs2"
                  :id="`${tabs[i]}`"
                  class="tw-form-radio tw-opacity-100 tw-hidden"
                  v-model="modalidad"
                />
                <label
                  class="tw-block tw-p-5 tw-leading-normal tw-cursor-pointer tw-border-red-800"
                  :for="`${tabs[i]}`"
                >
                  <span class="tw-ml-2"
                    >{{ proceso.proceso }} {{ proceso.fase }}
                    {{ proceso.anho }}</span
                  >
                </label>
                <div
                  class="tab-content tw-overflow-hidden tw-border-l-2 tw-bg-gray-100 tw-border-red-800 tw-leading-normal"
                >
                  <p class="tw-p-5">
                    Estas son las caracteristicas de este tipo d proceso
                  </p>
                  <div
                    v-show="proceso.proceso_id == 3"
                    class="tw-col-span-6 sm:tw-col-span-4"
                  >
                    <label
                      for="tipo_ext"
                      class="tw-block tw-text-sm tw-font-medium tw-text-red-900 tw-text-center tw-underline"
                      >Tipo de admisión Extraordinario</label
                    >
                    <div class="tw-px-20">
                      <select
                        id="tipo_ext"
                        name="tipo_ext"
                        autocomplete="tipo_ext"
                        class="tw-mt-1 tw-py-2 tw-px-3 tw-border tw-border-gray-300 tw-bg-white tw-rounded-md tw-shadow-sm focus:tw-outline-none focus:tw-ring-indigo-500 focus:tw-border-indigo-500 sm:tw-text-sm"
                        v-model="extraordinario"
                      >
                        <option value="" selected>
                          Seleccione tipo de Extraordinario
                        </option>
                        <option
                          v-for="ext in tipo_extraordinarios"
                          :key="ext.id"
                          :value="ext.id"
                        >
                          {{ ext.descripcion }}
                        </option>
                      </select>
                    </div>
                    <div class="tw-hidden sm:tw-block" aria-hidden="true">
                      <div class="tw-py-5">
                        <!--<div class="tw-border-t tw-border-red-900"></div>-->
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="tw-pt-12 tw-pb-8">
              <div>
                <button
                  class="tw-bg-red-800 hover:tw-bg-indigo-200 tw-text-white tw-font-bold tw-py-2 tw-px-4 
                  tw-rounded-full"
                  @click="goToPreinscribir"
                >
                  Elegir Modalidad
                </button>
              </div>
            </div>
          </div>
        </div>
        <!--Img Col-->
        <div class="tw-w-full lg:tw-w-2/5">
          <img
            src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/modalidad.png"
            class="tw-rounded-none lg:tw-rounded-lg tw-shadow-2xl tw-hidden lg:tw-block"
          />
        </div>
      </div>
    </body>
  </div>
</app-layout-banner>
</template>

<script>
import AppLayoutBanner from "@/Layouts/AppLayoutBanner";
export default {
  components: {
    AppLayoutBanner,
  },
  data() {
    return {
      tabs: [
        "tab-single-one",
        "tab-single-two",
        "tab-single-three",
        "tab-single-four",
        "tab-single-five",
        "tab-single-six",
        "tab-single-seven",
      ],
      modalidad: "",
      extraordinario: ""
    };
  },
  props: ["procesos", "tipo_extraordinarios"],
  methods: {
    goToPreinscribir() {
      window.location = this.route('preinscripciones.dirigir', { "proceso_fase_id" : this.modalidad.id, "tipo_extraordinario_id": this.extraordinario});
    }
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