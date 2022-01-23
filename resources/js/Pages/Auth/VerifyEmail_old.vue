<template>
  <jet-authentication-card>
    <!--<template #logo>-->
      <jet-authentication-card-logo />
    <!--</template>-->

    <div class="tw-mb-4 tw-text-sm tw-text-gray-600 tw-text-justify">
      Gracias por registrarte! Antes de continuar, debes verificar tu correo
      electronico al hacer click en el link que acabamos de enviarte. Si no
      recibiste el correo, te podemos enviar otro.
    </div>

    <div
      class="tw-mb-4 tw-font-medium tw-text-sm tw-text-red-600 tw-text-justify"
      v-if="verificationLinkSent"
    >
      Un link para la verificacion ha sido enviado a la direccion email proveida
      durante el proceso de registro.
    </div>

    <form @submit.prevent="submit">
      <div class="tw-mt-4 tw-flex tw-items-center tw-justify-between">
        <jet-button
          :class="{ 'tw-opacity-25': form.processing } "
          class="tw-inline-flex tw-items-center tw-px-4 tw-py-2 tw-bg-red-900 tw-border tw-border-transparent tw-rounded-md tw-font-semibold tw-text-xs tw-text-white tw-uppercase tw-tracking-widest hover:tw-bg-red-600 active:tw-bg-red-900 focus:tw-outline-none focus:tw-border-red-900 focus:tw-ring focus:tw-ring-red-300 disabled:tw-opacity-25 tw-transition"
          :disabled="form.processing"
        >
          Reenviar email de verificación
        </jet-button>

        <inertia-link
          :href="route('logout')"
          method="post"
          as="button"
          class="tw-underline tw-text-sm tw-text-gray-600 hover:tw-text-gray-900"
          >Salir</inertia-link
        >
      </div>
    </form>
  </jet-authentication-card>
</template>

<script>
import JetAuthenticationCard from "@/Jetstream/AuthenticationCard";
import JetAuthenticationCardLogo from "@/Jetstream/AuthenticationCardLogo";
import JetButton from "@/Jetstream/Button";

export default {
  components: {
    JetAuthenticationCard,
    JetAuthenticationCardLogo,
    JetButton,
  },

  props: {
    status: String,
  },

  data() {
    return {
      form: this.$inertia.form(),
    };
  },

  methods: {
    submit() {
      this.form.post(this.route("verification.send"));
    },
  },

  computed: {
    verificationLinkSent() {
      return this.status === "verification-link-sent";
    },
  },
};
</script>
