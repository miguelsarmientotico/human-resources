<template>
<jet-authentication-card>
      <div class="tw-max-w-md tw-w-full tw-space-y-8">
        <jet-authentication-card-logo />
        <!--<form
          class="tw-mt-8 tw-space-y-6"
          action="#"
          method="POST"
          @submit.prevent="Ingresar"
        >-->
        <jet-validation-errors class="tw-mb-4" />
        <form @submit.prevent="submit">
          <input type="hidden" name="recuerdame" value="true" />
          <div class="tw-rounded-md tw-shadow-sm tw--space-y-px">
            <div>
              <label for="correo_electronico" class="tw-sr-only"
                >Correo Electrónico</label
              >
              <input
                minlength="4"
                v-model="form.email"
                id="correo_electronico"
                name="correo_electronico"
                type="email"
                autocomplete="correo_electronico"
                class="tw-appearance-none tw-rounded-none tw-relative tw-block tw-w-full tw-px-3 tw-py-2 tw-border tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                placeholder="Correo Electrónico"
                autofocus
              />
            </div>
            <div>
              <label for="password" class="tw-sr-only">Contraseña</label>
              <input
                minlength="4"
                v-model="form.password"
                id="password"
                name="password"
                title="Ingrese un contraseña"
                type="password"
                class="tw-appearance-none tw-rounded-none tw-relative tw-block tw-w-full tw-px-3 tw-py-2 tw-border tw-border-gray-300 tw-placeholder-gray-500 tw-text-gray-900 tw-rounded-t-md focus:tw-outline-none focus:tw-border-red-900 focus:tw-z-10 sm:tw-text-sm"
                placeholder="Contraseña"
                autocomplete="current-password"
              />
            </div>
          </div>
          <br>
          <div class="tw-flex tw-items-center tw-justify-between">
            <!--<div class="tw-flex tw-items-center">
              <input
                id="recuerdame"
                name="recuerdame"
                type="checkbox"
                class="tw-h-4 tw-w-4 tw-text-indigo-600 focus:tw-ring-indigo-500 tw-border-gray-300 tw-rounded"
              />
              <label for="recuerdame" class="tw-ml-2 tw-block tw-text-sm tw-text-gray-900">
                Recuerdame
              </label>
            </div>-->
            <div class="tw-block tw-mt-4">
              <label class="tw-flex tw-items-center">
                <jet-checkbox name="remember" v-model="form.remember" class="tw-ring-red-600 focus:tw-ring-red-500 tw-border-gray-300"/>
                <span class="tw-ml-2 tw-text-sm tw-text-gray-600">Recuerdame</span>
              </label>
            </div>
            <div class="tw-text-sm">
              <div class="tw-text-sm">
                <inertia-link
                  :href="route('register')"
                  class="tw-underline tw-text-sm tw-text-gray-600 hover:tw-text-gray-900"
                >
                  Regístrate
                </inertia-link>
              </div>
              
              <inertia-link
                v-if="canResetPassword"
                :href="route('password.request')"
                class="tw-underline tw-text-sm tw-text-gray-600 hover:tw-text-gray-900"
              >
                ¿Olvidaste tu contraseña?
              </inertia-link>
            </div>
          </div>
          <br>
          <div>
            <jet-button
              class="group tw-relative tw-w-full tw-flex tw-justify-center tw-py-2 tw-px-4 tw-border tw-border-transparent tw-text-sm tw-font-medium tw-rounded-md tw-text-white tw-bg-red-900 hover:tw-bg-red-700 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-offset-2 focus:tw-ring-red-900"
              :class="{ 'tw-opacity-25': form.processing }"
              :disabled="form.processing"
            >
            <span class="tw-absolute tw-left-0 tw-inset-y-0 tw-flex tw-items-center tw-pl-3">
                        <!-- Heroicon name: solid/lock-closed -->
                        <svg class="tw-h-5 tw-w-5 tw-text-white group-hover:tw-text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                        </svg>
                    </span>
              Ingresar
            </jet-button>
          </div>
        </form>
      </div>

</jet-authentication-card>
</template>

<script>
import JetButton from "@/Jetstream/Button";
import JetCheckbox from "@/Jetstream/Checkbox";
import JetValidationErrors from "@/Jetstream/ValidationErrors";
import JetAuthenticationCard from '@/Jetstream/AuthenticationCard';
import JetAuthenticationCardLogo from '@/Jetstream/AuthenticationCardLogo';

export default {
  components: {
    JetButton,
    JetCheckbox,
    JetValidationErrors,
    JetAuthenticationCard,
    JetAuthenticationCardLogo,
  },
  head() {
    return {
      title: "Login",
      meta: [
        {
          hid: "login",
          name: "login-sisadmision",
          content: "Login de SisAdmision",
        },
      ],
      htmlAttrs: {
        lang: "es",
      },
      filelist: [],
    };
  },
  props: {
    canResetPassword: Boolean,
    status: String,
  },
  data() {
    return {
      form: this.$inertia.form({
        email: "",
        password: "",
        remember: false,
      }),
    };
  },
  methods: {
    submit() {
      this.form
        .transform((data) => ({
          ...data,
          remember: this.form.remember ? "on" : "",
        }))
        .post(this.route("login"), {
          onFinish: () => this.form.reset("password"),
        });
    },
  },
};
</script>

<style scoped>
/*label,
input {
  display: block;
}*/
label {
  font-size: 12px;
  text-transform: uppercase;
  color: #b0bec5;
  margin-bottom: 10px;
}
/*input {
  width: 100%;
  padding: 10px;
  outline: 0;
  border: 2px solid #b0bec5;
}*/
input:invalid {
  border-color: #dd2c00;
}

#notify {
  margin-top: 5px;
  padding: 10px;
  font-size: 12px;
  width: 100%;
  color: #fff;
  display: block;
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
}
#notify.error {
  background-color: #dd2c00;
}
</style>