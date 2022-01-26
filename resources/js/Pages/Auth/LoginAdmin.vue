<template>
  <div>
    <div class="account-pages my-4 pt-sm-4">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="text-center">
              <a href="#" class="mb-4 d-block auth-logo">
                <img
                  src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/recursoshumanos/recursoshumanos_guinda_negro_recortada.png"
                  alt=""
                  height="85"
                  class="logo logo-dark"
                />
              </a>
            </div>
          </div>
        </div>
        <div class="row align-items-center justify-content-center" >
          <div class="col-md-8 col-lg-6 col-xl-5">
            <div class="card">
              <div class="card-body p-3">
                <div class="text-center mt-2">
                  <h5 style="color:#64001D; font-weight:500; font-size:1.125rem; line-heigth:1.2;">Bienvenid@!</h5>
                  <p class="text-muted" style="color: #74788D; font-weight:400; font-size:0.9rem; line-heigth:1.5;">
                    Inicie sesión para ingresar al SISTEMA DE <br> SUBDIRECCION DE RECURSOS HUMANOS.
                  </p>
                </div>
                <div class="p-2 mt-3">
                  <jet-validation-errors class="mb-4" />
                  <form @submit.prevent="submit">
                    <div class="m-4 text-center">
                      <b-button
                        class="mb-4"
                        size="lg"
                        pill
                        inline
                        variant="danger"
                        :href="`google`"
                      >
                        <b-icon icon="google"></b-icon> Iniciar sesion con Google
                      </b-button>

                      <div v-if="$page.props.errorLoginMessage" class="mt-3">
                        <p class="text-danger font-weight-bold">¡Acceso denegado!</p>
                        <p class="text-danger">{{ $page.props.errorLoginMessage }}</p>
                      </div>
                    </div>
                  </form>
                  <div class="mt-4 text-center">
                    <p class="mb-0" style="color: #000000; font-weight:400; font-size:0.9rem; line-heigth:1.5;">
                      Si no tiene correo institucional, no conoce su contraseña o tiene
                      algún problema para ingresar, póngase en contacto con
                      <a class="font-weight-medium text-primary">
                        soportecorreo@unsa.edu.pe
                      </a>
                      desde su correo particular.
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="mt-3 text-center" style="color:white;">
              <!-- <p>SISTEMA DE RECURSOS HUMANOS © 2022. Elaborado por OUIS-UNSA</p> -->
            </div>
          </div>
        </div>
      </div>
      <!-- end container -->
    </div>
  </div>
</template>
<script>
import JetAuthenticationCard from "@/Jetstream/AuthenticationCard";
import JetAuthenticationCardLogo from "@/Jetstream/AuthenticationCardLogo";
import JetButton from "@/Jetstream/Button";
import JetInput from "@/Jetstream/Input";
import JetCheckbox from "@/Jetstream/Checkbox";
import JetLabel from "@/Jetstream/Label";
import JetValidationErrors from "@/Jetstream/ValidationErrors";

export default {
  components: {
    JetAuthenticationCard,
    JetAuthenticationCardLogo,
    JetButton,
    JetInput,
    JetCheckbox,
    JetLabel,
    JetValidationErrors,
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

  created() {
    let sitebody = document.body;
    sitebody.classList.add("authentication-bg");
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
.login_redes_sociales {
  color: #a6b0cf;
}
</style>
