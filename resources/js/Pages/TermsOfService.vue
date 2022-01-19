<template>
  <app-layout>
    <div>
      <b-card
        overlay
        class="text-center"
        img-src="https://picsum.photos/900/250/?image=3"
        img-alt="Card Image"
      >
        <b-card-title style="color: white; font-size: 50px"
          >Denuncias App</b-card-title
        >
        <b-card-text style="color: white; font-size: 30px">
          Realice su denuncia y reciba su respuesta de forma inmediata
        </b-card-text>
      </b-card>
    </div>
    <b-container>
      <b-row>
        <b-card
          border-variant="light"
          header="Registrar denuncia"
          class="text-center"
          style="width: 100%"
        >
          <b-card-text
            >En la seccion de formulario deberia registrar sus datos personales
            como los detalles de la denuncia que se desea registrar</b-card-text
          >
        </b-card>
      </b-row>

      <br />

      <b-row>

        <b-card
          border-variant="light"
          header="Seguimiento de denuncia"
          class="text-center"
          style="width: 100%"
        >
          <b-card-text
            >En la seccion de mis denuncias podra hacerle seguimiento a todas sus denuncias realizadas y en que estado se encuentren, si estan recibidas o atendidas</b-card-text
          >
        </b-card>
      </b-row>
    </b-container>
  </app-layout>
<!--
    <div class="font-sans text-gray-900 antialiased">
        <div class="pt-4 bg-gray-100">
            <div class="min-h-screen flex flex-col items-center pt-6 sm:pt-0">
                <div>
                    <jet-authentication-card-logo />
                </div>

                <div v-html="terms" class="w-full sm:max-w-2xl mt-6 p-6 bg-white shadow-md overflow-hidden sm:rounded-lg prose">
                </div>
            </div>
        </div>
    </div>
    -->
</template>

<script>
// import JetAuthenticationCardLogo from '@/Jetstream/AuthenticationCardLogo'
import AppLayout from "@/Layouts/AppLayout";

export default {
    // props: ['terms'],
    components: {
        // JetAuthenticationCardLogo,
        AppLayout,
    },
}
</script>
