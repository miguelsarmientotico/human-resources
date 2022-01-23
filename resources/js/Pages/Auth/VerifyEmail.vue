<template>
  <div>
    <div class="home-btn d-none d-sm-block">
      <a href="#" class="text-dark"><i class="mdi mdi-home-variant h2"></i></a>
    </div>
    <div class="account-pages my-4 pt-sm-4">
      <div class="container">
        <div class="row align-items-center justify-content-center mt-5">
          <div class="col-md-8 col-lg-6 col-xl-5">
            <div class="card">
              <div class="row">
                <div class="col-lg-12 mt-3">
                  <div class="text-center">
                    <a href="#" class="d-block auth-logo">
                      <img
                        src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/sisadmision_morado_transparente.png"
                        alt=""
                        height="140"
                        class="mx-auto logo logo-dark"
                      />
                    </a>
                  </div>
                </div>
              </div>
              <div class="card-body p-3">
                <div class="p-2">
                  <div v-if="verificationLinkSent" class="alert alert-info">
                    <strong>REVISA TU CORREO!</strong> Te enviamos un enlace de
                    verificación.
                  </div>
                  <div
                    class="mb-4 text-center"
                    style="color: black; font-size: 18px"
                  >
                    TE ENVIAMOS UN CORREO A: <b>{{ user_email }}</b> .<br />
                    Recibirás un link de verificación. Si tu correo no es el
                    correcto, VUELVE A REGISTRARTE.
                  </div>
                  <div class="center">
                          <vue-recaptcha
                            v-model="form.validado"
                            sitekey="6LdLf4scAAAAAI28A-AFWTAUIKTZbSyvdoCPAYul"
                            :loadRecaptchaScript="true"
                            ref="recaptcha"
                            type="invisible"
                            @verify="onCaptchaVerified"
                            @expired="onCaptchaExpired"
                          >
                          </vue-recaptcha>
                        </div>
                  <form @submit.prevent="submit">
                    <div class="mt-3 text-center">
                      <button
                        v-if="!enviado"
                        class="btn btn-login col-12"
                        type="submit"
                        style="font-size: 16px"
                        :class="{
                            'opacity-25':
                              !validado,
                          }"
                          :disabled="
                            !validado
                          "
                      >
                        Click aquí y revisa tu correo
                      </button>
                      <b-button
                        v-if="enviado"
                        class="btn btn-login col-12"
                        style="font-size: 16px"
                        disabled
                      >
                        <b-spinner small type="border"></b-spinner>
                        Cargando...
                      </b-button>
                    </div>
                    <br />
                    <!--<div class="text-center">
                      <inertia-link
                        :href="route('logout')"
                        method="post"
                        class="text-center text-dark"
                        style="text-decoration: underline"
                        >Salir</inertia-link
                      >
                    </div>-->
                  </form>
                </div>
              </div>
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
import ShowErrors from "@/Components/ShowErrors";
import VueRecaptcha from "vue-recaptcha";

export default {
  components: {
    JetAuthenticationCard,
    JetAuthenticationCardLogo,
    JetButton,
    ShowErrors,
    "vue-recaptcha": VueRecaptcha,
  },

  props: {
    status: String,
  },

  data() {
    return {
      recaptcha: "",
      validado: false,
      enviado: false,
      form: this.$inertia.form(),
      user_email: null,
    };
  },
  created() {
    axios.get(route("usuarios.get_email")).then((resp) => {
      this.user_email = resp.data;
    });
    //console.log("a es: " + this.a);
  },
  methods: {
    onCaptchaVerified: function (recaptchaToken) {
      this.recaptcha = recaptchaToken;
      this.validateCaptcha = true;
      this.validado = true;
    },
    onCaptchaExpired: function () {
      this.$refs.recaptcha.reset();
      this.validado = false;
    },
    submit() {
      this.enviado = true;
      this.form.post(this.route("verification.send"), {
        onFinish: () => this.form.post(this.route("logout")),
        onError: (errors) => {
          this.enviado = false;
        }
      });
    },
  },

  computed: {
    verificationLinkSent() {
      return this.status === "verification-link-sent";
    },
  },
};
</script>
<style scoped>
.btn-login,
.btn-login:active,
.btn-login:visited {
  background-color: #7e2525 !important;
  color: white;
}
.btn-login:hover {
  background-color: #af2828 !important;
  color: white;
}
.center {
display: flex;
justify-content: center;
}
</style>
