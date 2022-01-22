<template>
  <app-layout>
    <div class="tw-min-h-screen tw-bg-gray-300 dark:tw-bg-gray-900 tw-py-6 tw-flex tw-flex-col center sm:tw-py-12">
      <div class="tw-grid lg:tw-grid-cols-4 md:tw-grid-cols-3 sm:tw-grid-cols-2 tw-grid-cols-1 tw-gap-4 tw-px-4">
        <!-- SMALL CARD ROUNDED -->
        <div v-for="insc in inscripciones" :key="insc.id" class="tw-bg-gray-100 tw-border-indigo-600 dark:tw-bg-gray-800 tw-bg-opacity-95 tw-border-opacity-60 | tw-p-4 tw-border-solid tw-rounded-3xl tw-border-2 | tw-flex tw-justify-around tw-cursor-pointer | hover:tw-bg-indigo-400 dark:hover:tw-bg-indigo-600 hover:tw-border-transparent | tw-transition-colors tw-duration-500">
          <img class="tw-object-scale-down tw-h-20 tw-w-full" src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/icono-inscripcion.png" alt="" />
          <br>
          <div class="tw-flex tw-flex-col tw-justify-center tw-px-4 tw-py-4">
            <p class="tw-text-gray-900 dark:tw-text-gray-300 tw-font-semibold">{{insc.proceso}} {{insc.tipo_extraordinario}} {{insc.fases}} {{insc.anho}}</p>
          </div>
        </div>
        <!-- END SMALL CARD ROUNDED -->
      </div>
    </div>

  </app-layout>
</template>

<script>
import AppLayout from "@/Layouts/AppLayout";
export default {
  props: ["postulante", "inscripciones"],
  components: {
    AppLayout,
  },
};
</script>

