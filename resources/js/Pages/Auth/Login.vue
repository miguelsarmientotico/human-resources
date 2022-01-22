<template>
    <div>
        <div class="home-btn d-none d-sm-block">
            <a :href="`${app_url}`" class="text-dark"
                ><i class="mdi mdi-home-variant h2"></i
            ></a>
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
                                    <jet-validation-errors
                                        class="text-danger"
                                    />
                                    <form @submit.prevent="submit">
                                        <!--<div
                                            class="alert alert-danger"
                                            style="font-size: 14px; text-align: center"
                                        >
                                            <strong>INSCRIPCIONES CULMINADAS: YA NO HAY INSCRIPCIONES</strong>
                                            <br>Comunicarse con DUA (dua@unsa.edu.pe)
                                        </div>-->
                                        <div
                                            class="alert alert-danger"
                                            style="font-size: 14px; text-align: center"
                                        >
                                            <strong>¡PRECAUCIÓN!</strong>
                                            <u
                                                >Ingrese solo desde Computadora
                                                y use navegador Google Chrome</u
                                            >.
                                        </div>
                                        <div class="form-group">
                                            <label
                                                for="email"
                                                style="color: #661122; font-size: 15px"
                                                >Correo electrónico de
                                                usuario</label
                                            >
                                            <input
                                                type="email"
                                                v-model="form.email"
                                                class="form-control"
                                                id="email"
                                                placeholder="Ingrese su correo electrónico"
                                            />
                                        </div>

                                        <div class="form-group">
                                            <div class="float-right">
                                                <a
                                                    v-if="canResetPassword"
                                                    :href="
                                                        route(
                                                            'password.request'
                                                        )
                                                    "
                                                    class="text-muted"
                                                    style="color: black"
                                                    >¿Olvidó su contraseña?</a
                                                >
                                            </div>
                                            <label
                                                for="userpassword"
                                                style="color: #661122; font-size: 15px"
                                                >Contraseña</label
                                            >
                                            <input
                                                type="password"
                                                v-model="form.password"
                                                class="form-control"
                                                id="userpassword"
                                                placeholder="Ingrese su contraseña"
                                            />
                                        </div>

                                        <div
                                            class="custom-control custom-checkbox"
                                        >
                                            <input
                                                type="checkbox"
                                                v-model="form.remember"
                                                class="custom-control-input"
                                                id="auth-remember-check"
                                            />
                                            <label
                                                class="custom-control-label"
                                                for="auth-remember-check"
                                                style="color: black"
                                                >Recuérdame</label
                                            >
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
                                        <div class="mt-3 text-center">
                                            <b-button
                                                v-if="!enviado"
                                                class="btn btn-login col-12"
                                                type="submit"
                                                :class="{
                                                    'opacity-25': !form.validado
                                                }"
                                                :disabled="!form.validado"
                                            >
                                                <b-icon
                                                    icon="lock"
                                                    class="text-left"
                                                ></b-icon>
                                                INGRESAR
                                            </b-button>
                                            <b-button
                                                v-if="enviado"
                                                class="btn btn-login col-12"
                                                disabled
                                            >
                                                <b-spinner
                                                    small
                                                    type="border"
                                                ></b-spinner>
                                                Cargando...
                                            </b-button>
                                        </div>

                                        <div
                                            v-if="$page.props.errorLoginMessage"
                                            class="mt-3"
                                        >
                                            <p
                                                class="text-danger font-weight-bold"
                                            >
                                                ¡Acceso denegado!
                                            </p>
                                            <p class="text-danger">
                                                {{
                                                    $page.props
                                                        .errorLoginMessage
                                                }}
                                            </p>
                                        </div>

                                        <div class="mt-4 text-center">
                                            <p
                                                class="mb-0"
                                                style="color: black"
                                            >
                                                ¿No tienes una cuenta?
                                                <a
                                                    :href="route('register')"
                                                    style="color: red"
                                                >
                                                    REGÍSTRATE AHORA
                                                </a>
                                            </p>
                                        </div>
                                    </form>

                                    <div class="mt-4 text-center">
                                        <p class="mb-0">
                                            ¿Inconvenientes con el sistema? -
                                            Escríbenos a:
                                            <a
                                                class="font-weight-medium text-primary"
                                            >
                                                sisinscripcionadm@unsa.edu.pe </a
                                            >,<br />desde el correo que usará
                                            para su inscripción.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end container -->
            <b-modal ref="my-modal-pago" hide-footer title="IMPORTANTE:">
                <div class="d-block text-center">
                    <h4>EN CUMPLIMIENTO AL DECRETO SUPREMO 186-2021 PCM (ART 14.6): <br>
                    DEBE PRESENTAR SU CARNÉ FISICO QUE ACREDITE HABER COMPLETADO SU ESQUEMA DE VACUNACIÓN
                    CONTRA LA COVID-19.</h4>
                    <br>
                    <h4>En caso de alcanzar una vacante y se detecte falsedad en los documentos presentados, se aplicará
                        el Articulo N° 116 del Reglamento de Admisión.
                    </h4>
                </div>
                <b-button class="mt-3" variant="outline-info" block @click="hideModal">Aceptar</b-button>
            </b-modal>
        </div>
    </div>
</template>

<script>
import JetButton from "@/Jetstream/Button";
import JetCheckbox from "@/Jetstream/Checkbox";
import JetValidationErrors from "@/Jetstream/ValidationErrors";
import JetAuthenticationCard from "@/Jetstream/AuthenticationCard";
import JetAuthenticationCardLogo from "@/Jetstream/AuthenticationCardLogo";
import ShowErrors from "@/Components/ShowErrors";
import VueRecaptcha from "vue-recaptcha";

export default {
    components: {
        JetButton,
        JetCheckbox,
        JetValidationErrors,
        JetAuthenticationCard,
        JetAuthenticationCardLogo,
        ShowErrors,
        "vue-recaptcha": VueRecaptcha
    },
    head() {
        return {
            title: "Login",
            meta: [
                {
                    hid: "login",
                    name: "login-sisadmision",
                    content: "Login de SisAdmision"
                }
            ],
            htmlAttrs: {
                lang: "es"
            },
            filelist: []
        };
    },
    props: {
        canResetPassword: Boolean,
        status: String
    },
    data() {
        return {
            enviado: false,
            recaptcha: "",
            app_url: this.$root.app_url,
            form: this.$inertia.form({
                email: "",
                password: "",
                remember: false,
                validado: false
            })
        };
    },
    mounted() {
        this.showModal()
    },
    methods: {
        showModal() {
            this.$refs['my-modal-pago'].show()
        },
        hideModal() {
            this.$refs['my-modal-pago'].hide()
        },
        submit() {
            this.enviado = true;
            this.form
                .transform(data => ({
                    ...data,
                    remember: this.form.remember ? "on" : ""
                }))
                .post(this.route("login"), {
                    onFinish: () => {
                        this.form.reset("password");
                        this.refreshCsrfToken();
                    },
                    onError: errors => {
                        this.enviado = false;
                    }
                });
        },
        onCaptchaVerified: function(recaptchaToken) {
            this.recaptcha = recaptchaToken;
            this.validateCaptcha = true;
            this.form.validado = true;
        },
        onCaptchaExpired: function() {
            this.$refs.recaptcha.reset();
            this.form.validado = false;
        },
        refreshCsrfToken: function() {
            axios
                .get("/refreshtokens")
                .then(response => {
                    window.axios.defaults.headers.common["X-CSRF-TOKEN"] =
                        response.data.csrfToken;
                })
                .catch(error => {
                    /** handle error **/
                });
        }
    }
};
</script>

<style scoped>
/*label,
input {
  display: block;
}*/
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
label {
    font-size: 12px;
    /*text-transform: uppercase;
  color: #b0bec5;*/
    margin-bottom: 10px;
}
input {
    /*width: 100%;
  padding: 10px;
  outline: 0;
  border: 2px solid #b0bec5;
  text-transform: uppercase;*/
}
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
.center {
    display: flex;
    justify-content: center;
}
</style>
