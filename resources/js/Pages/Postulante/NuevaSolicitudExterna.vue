<template>
    <div>
        <head>
            <meta charset="UTF-8" />
            <meta
                name="viewport"
                content="width=device-width, initial-scale=1.0"
            />
            <meta http-equiv="X-UA-Compatible" content="ie=edge" />
            <meta name="description" content="" />
            <meta name="keywords" content="" />
            <meta name="author" content="" />
        </head>
        <body>
            <div>
                <div class="p-5">
                    <div>
                        <div>
                            <b-img
                                src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/sisadmision_morado_transparente.png"
                                width="300%"
                                fluid
                                center
                                alt="Responsive image"
                            ></b-img>
                            <div class="mt-3 text-center">
                                <b-button
                                    style="background-color: #661122"
                                    @click="cancelar"
                                >
                                    <i class="fas fa-arrow-left"></i>
                                    Atrás</b-button
                                >
                            </div>
                            <br />
                        </div>
                    </div>
                    <div>
                        <b-row>
                            <b-col
                                md="4"
                                style="
                  border-radius: 10px 0px 0px 10px;
                  border: 5px solid #661122;
                  background: #661122;
                  padding: 20px;
                "
                            >
                                <div
                                    class="alert alert-warning"
                                    style="font-size: 18px; text-align: center"
                                >
                                    Rellene sus datos de contacto correctamente.
                                </div>
                                <br />
                                <div>
                                    <h3
                                        style="color: white; text-align: center"
                                    >
                                        Información de Contacto
                                    </h3>
                                    <br />
                                    <b-card-text
                                        style="color: white; text-align: justify"
                                    >
                                        Los datos ingresados por este medios
                                        serán usados por nuestro personal para
                                        ponerse en contacto con usted.
                                    </b-card-text>
                                    <br />
                                    <b-img
                                        src="https://portal.andina.pe/EDPfotografia3/Thumbnail/2020/03/11/000660129W.jpg"
                                        center
                                        fluid-grow
                                        alt="Responsive image"
                                        width="300"
                                        height="400"
                                    ></b-img>
                                </div>
                            </b-col>
                            <b-col
                                md="8"
                                class="bg-white text-dark"
                                style="
                  border-radius: 0px 10px 10px 0px;
                  border: 5px solid #661122;
                  padding: 30px;
                "
                            >
                                <div>
                                    <ValidationObserver v-slot="{ invalid }">
                                        <b-form @submit.prevent="crearSolicitud()">
                                            <div class="card-header">
                                                Ingrese sus Datos personales de
                                                contacto:
                                            </div>
                                            <b-row>
                                                <b-col md="6">
                                                    <b-form-group>
                                                        <label for="firstname"
                                                            >Nombres
                                                            <span
                                                                >*</span
                                                            ></label
                                                        >
                                                        <ValidationProvider
                                                            name="Nombres"
                                                            :rules="{
                                                                required: true
                                                            }"
                                                            v-slot="{ errors }"
                                                        >
                                                            <b-form-input
                                                                v-model="
                                                                    solicitud.nombre
                                                                "
                                                                type="text"
                                                                name="firstname"
                                                                id="firstname"
                                                                autocomplete="firstname"
                                                                placeholder="Ingrese sus nombres"
                                                                oninput="this.value = this.value.toUpperCase()"
                                                                required
                                                            ></b-form-input>
                                                            <div
                                                                v-if="
                                                                    errors.length
                                                                "
                                                                class="alert alert-danger"
                                                                role="alert"
                                                            >
                                                                {{ errors[0] }}
                                                            </div>
                                                        </ValidationProvider>
                                                    </b-form-group>
                                                </b-col>
                                            </b-row>
                                            <b-row>
                                                <b-col md="6">
                                                    <b-form-group>
                                                        <label for="appaterno">
                                                            Apellido
                                                            Paterno:<span
                                                                >*</span
                                                            >
                                                        </label>
                                                        <ValidationProvider
                                                            name="Nombres"
                                                            :rules="{
                                                                required: true
                                                            }"
                                                            v-slot="{ errors }"
                                                        >
                                                            <b-form-input
                                                                v-model="
                                                                    solicitud.appaterno
                                                                "
                                                                type="text"
                                                                name="appaterno"
                                                                id="appaterno"
                                                                autocomplete="appaterno"
                                                                placeholder="Ingrese apellido paterno"
                                                                oninput="this.value = this.value.toUpperCase()"
                                                                required
                                                            ></b-form-input>
                                                            <div
                                                                v-if="
                                                                    errors.length
                                                                "
                                                                class="alert alert-danger"
                                                                role="alert"
                                                            >
                                                                {{ errors[0] }}
                                                            </div>
                                                        </ValidationProvider>
                                                    </b-form-group>
                                                </b-col>
                                                <b-col md="6">
                                                    <b-form-group>
                                                        <label for="apmaterno">
                                                            Apellido Materno:
                                                            <span>*</span>
                                                        </label>
                                                        <ValidationProvider
                                                            name="Nombres"
                                                            :rules="{
                                                                required: true
                                                            }"
                                                            v-slot="{ errors }"
                                                        >
                                                            <b-form-input
                                                                v-model="
                                                                    solicitud.apmaterno
                                                                "
                                                                type="text"
                                                                name="apmaterno"
                                                                id="apmaterno"
                                                                autocomplete="apmaterno"
                                                                placeholder="Ingrese su apellido materno"
                                                                oninput="this.value = this.value.toUpperCase()"
                                                                required
                                                            ></b-form-input>
                                                            <div
                                                                v-if="
                                                                    errors.length
                                                                "
                                                                class="alert alert-danger"
                                                                role="alert"
                                                            >
                                                                {{ errors[0] }}
                                                            </div>
                                                        </ValidationProvider>
                                                    </b-form-group>
                                                </b-col>
                                            </b-row>
                                            <b-row>
                                                <b-col md="6">
                                                    <b-form-group>
                                                        <label for="email"
                                                            >Correo Electrónico:
                                                            <span
                                                                >*</span
                                                            ></label
                                                        >
                                                        <ValidationProvider
                                                            name="Correo electrónico"
                                                            :rules="{
                                                                required: true,
                                                                email: true
                                                            }"
                                                            v-slot="{ errors }"
                                                        >
                                                            <b-form-input
                                                                v-model="
                                                                    solicitud.correo
                                                                "
                                                                type="text"
                                                                name="email"
                                                                id="email"
                                                                autocomplete="email"
                                                                placeholder="Ingrese sus correo electrónico"
                                                                oninput="this.value = this.value.toLowerCase()"
                                                                required
                                                            ></b-form-input>
                                                            <div
                                                                v-if="
                                                                    errors.length
                                                                "
                                                                class="alert alert-danger"
                                                                role="alert"
                                                            >
                                                                {{ errors[0] }}
                                                            </div>
                                                        </ValidationProvider>
                                                    </b-form-group>
                                                </b-col>
                                            </b-row>
                                            <b-row>
                                                <b-col md="6">
                                                    <b-form-group>
                                                        <label for="ndoc"
                                                            >Número de DNI:
                                                            <span
                                                                >*</span
                                                            ></label
                                                        >
                                                        <ValidationProvider
                                                            name="Número de DNI"
                                                            :rules="{
                                                                required: true,
                                                                min: 8
                                                            }"
                                                            v-slot="{ errors }"
                                                        >
                                                            <b-form-input
                                                                v-model="
                                                                    solicitud.ndoc
                                                                "
                                                                type="text"
                                                                name="ndoc"
                                                                id="ndoc"
                                                                autocomplete="ndoc"
                                                                placeholder="Ingrese su número de documento"
                                                                required
                                                            ></b-form-input>
                                                            <div
                                                                v-if="
                                                                    errors.length
                                                                "
                                                                class="alert alert-danger"
                                                                role="alert"
                                                            >
                                                                {{ errors[0] }}
                                                            </div>
                                                        </ValidationProvider>
                                                    </b-form-group>
                                                </b-col>

                                                <b-col md="6">
                                                    <b-form-group>
                                                        <label for="email"
                                                            >Teléfono/Celular:
                                                            <span
                                                                >*</span
                                                            ></label
                                                        >
                                                        <ValidationProvider
                                                            name="Teléfono"
                                                            :rules="{
                                                                required: true,
                                                                min: 6,
                                                                max: 9,
                                                                numeric: true
                                                            }"
                                                            v-slot="{ errors }"
                                                        >
                                                            <b-form-input
                                                                id="input-6"
                                                                v-model="
                                                                    solicitud.telefono
                                                                "
                                                                type="text"
                                                                placeholder="Ingrese Teléfono/Celular"
                                                                required
                                                            ></b-form-input>
                                                            <div
                                                                v-if="
                                                                    errors.length
                                                                "
                                                                class="alert alert-danger"
                                                                role="alert"
                                                            >
                                                                {{ errors[0] }}
                                                            </div>
                                                        </ValidationProvider>
                                                    </b-form-group>
                                                </b-col>
                                            </b-row>

                                            <b-row>
                                                <b-col sm="12" lg="12">
                                                    <div class="card-header">
                                                        Selección del Tipo de Solicitud a presentar:
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="align-items-center my-1 text-white">
                                                        <b-form-select id="input-9" v-model="solicitud.tipo_solicitud_id">
                                                            <template v-slot:first>
                                                                <option :value="null" selected disabled>
                                                                Seleccione tipo de solicitud
                                                                </option>
                                                            </template>
                                                                <option
                                                                v-for="tipo_sol in tipo_solicitudes"
                                                                :key="tipo_sol.id"
                                                                :value="tipo_sol.id"
                                                                >
                                                                {{ tipo_sol.nombre }}
                                                                </option>
                                                            </b-form-select>
                                                        <div
                                                            v-if="selected"
                                                            class="alert alert-danger"
                                                            role="alert"
                                                        >
                                                            Seleccione tipo de solicitud
                                                        </div>
                                                        </div>
                                                    </div>
                                                </b-col>
                                            </b-row>

                                            <b-alert variant="warning" show dismissible>
                                                Para consultas técninas de error del sistema enviar un correo a <b>sisinscripcionadm@unsa.edu.pe</b>
                                            </b-alert>

                                            <b-row>
                                                <b-col>
                                                    <div
                                                        class="alert alert-danger"
                                                        role="alert"
                                                    >
                                                        Describa detalladamente
                                                        su problema bridando
                                                        toda la información
                                                        posible para ser
                                                        atendido a la brevedad
                                                        (Esto no es un chat). <b>SI SOLICITA CAMBIO DE CORREO INDIQUE CUAL ES EL NUEVO CORREO PARA REALIZARLO.</b>
                                                    </div>
                                                </b-col>
                                            </b-row>

                                            <b-row>
                                                <b-col sm="12" lg="12">
                                                    <div class="card-header">
                                                        Detalle su problema:
                                                    </div>
                                                    <div class="card-body">
                                                        <div
                                                            class="align-items-center my-1 text-white"
                                                        >
                                                            <ValidationProvider
                                                                name="detalle de solicitud"
                                                                :rules="{
                                                                    required: true,
                                                                    max: 500
                                                                }"
                                                                v-slot="{
                                                                    errors
                                                                }"
                                                            >
                                                                <b-form-textarea
                                                                    id="observacion"
                                                                    v-model="
                                                                        solicitud.detalle
                                                                    "
                                                                    placeholder="Ingrese el detalle de su solicitud"
                                                                    rows="4"
                                                                    max-rows="6"
                                                                    required
                                                                ></b-form-textarea>
                                                                <div
                                                                    v-if="
                                                                        errors.length
                                                                    "
                                                                    class="alert alert-danger"
                                                                    role="alert"
                                                                >
                                                                    {{
                                                                        errors[0]
                                                                    }}
                                                                </div>
                                                                <div
                                                                    v-if="
                                                                        detalle_empty
                                                                    "
                                                                    class="alert alert-danger"
                                                                    role="alert"
                                                                >
                                                                    El detalle
                                                                    de la
                                                                    solicitud no
                                                                    puede estar
                                                                    vacio
                                                                </div>
                                                            </ValidationProvider>
                                                        </div>
                                                    </div>
                                                </b-col>
                                            </b-row>
                                            <br />
                                            <b-form-group id="input-group-4">
                                                <div class="center">
                                                    <vue-recaptcha
                                                        v-model="
                                                            solicitud.validado
                                                        "
                                                        sitekey="6LdLf4scAAAAAI28A-AFWTAUIKTZbSyvdoCPAYul"
                                                        :loadRecaptchaScript="
                                                            true
                                                        "
                                                        ref="recaptcha"
                                                        type="invisible"
                                                        @verify="
                                                            onCaptchaVerified
                                                        "
                                                        @expired="
                                                            onCaptchaExpired
                                                        "
                                                    >
                                                    </vue-recaptcha>
                                                </div>
                                            </b-form-group>

                                            <div
                                                class="mt-3 text-center"
                                                style="text-align: center"
                                            >
                                                <b-button
                                                    variant="danger"
                                                    @click="cancelar"
                                                >
                                                    <i
                                                        class="fas fa-arrow-left"
                                                    ></i>
                                                    Cancelar
                                                </b-button>
                                                <b-button
                                                    type="submit"
                                                    variant="primary"
                                                    v-if="!enviado"
                                                    :disabled="
                                                        solicitud.processing ||
                                                            invalid ||
                                                            !solicitud.validado
                                                    "
                                                >
                                                    Presentar
                                                    <i
                                                        class="fas fa-arrow-right"
                                                    ></i>
                                                </b-button>
                                                <b-button
                                                    v-if="enviado"
                                                    variant="primary"
                                                    disabled
                                                >
                                                    <b-spinner
                                                        small
                                                        type="border"
                                                    ></b-spinner>
                                                    Cargando...
                                                </b-button>
                                            </div>
                                        </b-form>
                                    </ValidationObserver>
                                </div>
                            </b-col>
                        </b-row>
                    </div>
                </div>
            </div>
        </body>
    </div>
</template>

<script>
import JetButton from "@/Jetstream/Button";
import JetValidationErrors from "@/Jetstream/ValidationErrors";
import ShowErrors from "@/Components/ShowErrors";
import VueRecaptcha from "vue-recaptcha";

export default {
    components: {
        JetButton,
        JetValidationErrors,
        ShowErrors,
        "vue-recaptcha": VueRecaptcha
    },
    //metainformacion de la página
    head() {
        return {
            title: "Contacto",
            meta: [
                {
                    hid: "contacto",
                    name: "contacto-sisadmision",
                    content: "Contacto de SisAdmision"
                }
            ],
            htmlAttrs: {
                lang: "es"
            }
        };
    },
    props: ["tipo_solicitudes"],
    data() {
        return {
            enviado: false,
            recaptcha: "",
            loadingPage: true,
            solicitud: {
                nombre: "",
                appaterno: "",
                apmaterno: "",
                correo: "",
                ndoc: "",
                telefono: "",
                detalle: null,
                validado: false,
                tipo_solicitud_id: null,
            },
            detalles: null,
            selected: false,
            detalle_empty: false,
        };
    },
    mounted() {
        this.loadingPage = false;
    },
    watch: {
    "solicitud.tipo_solicitud_id"(newValue) {
      this.selected = false;
    },
  },
    methods: {
        onCaptchaVerified: function(recaptchaToken) {
            this.recaptcha = recaptchaToken;
            this.validateCaptcha = true;
            this.solicitud.validado = true;
        },
        onCaptchaExpired: function() {
            this.$refs.recaptcha.reset();
            this.solicitud.validado = false;
        },
        mounted() {
            this.loadingPage = false;
        },
        crearSolicitud() {
            if(this.solicitud.tipo_solicitud_id == null){
                this.selected = true;
                return;
            }
            if(this.solicitud.detalle == null){
                this.detalle_empty = true;
                return;
            }
            if(this.solicitud.detalle.length > 500){
                return;
            }

            this.$bvModal
                .msgBoxConfirm(
                    "IMPORTANTE: Debe estar atento al correo electrónico registrado en este formulario, se le notificará el resultado de su solicitud por ese medio.",
                    {
                        title: "Confirmar envío de solicitud",
                        okVariant: "danger",
                        okTitle: "SI",
                        cancelTitle: "NO",
                        centered: true
                    }
                )
                .then(value => {
                    if (value) {
                        axios
                            .post(route("presentar_externo"), this.solicitud)
                            .then(response => {
                                if (response.data.status) {
                                    this.show_mensaje(
                                        response.data.mensaje,
                                        response.data.status
                                    );
                                    setTimeout(function() {
                                        window.history.go(-1);
                                    }, 2000);
                                } else {
                                    this.show_mensaje(
                                        response.data.mensaje,
                                        response.data.status
                                    );
                                }
                            });
                    }
                });
        },
        show_mensaje(mensaje, status) {
            const h = this.$createElement;
            const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [
                mensaje
            ]);
            const vNodesTitle = h(
                "div",
                {
                    class: [
                        "d-flex",
                        "flex-grow-1",
                        "align-items-baseline",
                        "mr-2"
                    ]
                },
                [h("strong", { class: "mr-2" }, "Mensaje:")]
            );
            this.$bvToast.toast([vNodesMsg], {
                title: [vNodesTitle],
                solid: true,
                variant: status ? "success" : "danger"
            });
        },
        cancelar() {
            window.history.go(-1);
        }
    }
};
</script>

<style>
.modal {
    z-index: 1072;
    @apply hidden;
}

.modal.show {
    @apply block;
}

.modal-backdrop {
    z-index: 1040;
    width: 100vw;
    height: 100vh;
    @apply fixed;
}

.modal-backdrop.fade {
    @apply opacity-0;
}

.modal-backdrop.show {
    @apply opacity-50;
}

.modal.fade .modal-dialog {
    transition: -webkit-transform 0.3s ease-out;
    transition: transform 0.3s ease-out;
    transition: transform 0.3s ease-out, -webkit-transform 0.3s ease-out;
    -webkit-transform: translate(0, -50px);
    transform: translate(0, -50px);
}

.modal.show .modal-dialog {
    -webkit-transform: none;
    transform: none;
}

input:disabled {
    background: #ccc;
}
.form-register {
    background: #661122;
}

.button-register {
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    cursor: pointer;
}

.button-cancel {
    background-color: #717377;
    border-radius: 8px;
    color: white;
    padding: 20px;
    text-align: center;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    cursor: pointer;
}

.enlace {
    color: #661122;
}

.center {
    display: flex;
    justify-content: center;
}
.present-form {
    padding: 2rem;
}
</style>
