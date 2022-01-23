<template>
    <div id="layout-wrapper">
        <hr />
        <br />
        <br />
        <div class="card">
            <div class="card-header">
                <h4>Contáctanos</h4>
            </div>

            <div class="card-body">
                <ValidationObserver v-slot="{ invalid }">
                    <b-form
                        @submit.prevent="crearSolicitud"
                        class="present-form"
                        id="demo-form"
                    >
                        <b-col sm="12" lg="12">
                            <div class="card-header">
                                Ingrese sus Datos personales de contacto:
                            </div>
                            <div class="card-body">
                              <b-col sm="4" lg="4">
                                <b-form-group>
                                    <label for="firstname"
                                        >Nombres <span>*</span></label
                                    >
                                    <ValidationProvider
                                        name="Nombres"
                                        :rules="{ required: true }"
                                        v-slot="{ errors }"
                                    >
                                        <b-form-input
                                            v-model="solicitud.nombre"
                                            type="text"
                                            name="firstname"
                                            id="firstname"
                                            autocomplete="firstname"
                                            placeholder="Ingrese sus nombres"
                                            oninput="this.value = this.value.toUpperCase()"
                                            required
                                        ></b-form-input>
                                        <div
                                            v-if="errors.length"
                                            class="alert alert-danger"
                                            role="alert"
                                        >
                                            {{ errors[0] }}
                                        </div>
                                    </ValidationProvider>
                                </b-form-group>
                              </b-col>

                              <b-col sm="4" lg="4">
                                <b-form-group>
                                    <label for="appaterno"
                                        >Apellido paterno: <span>*</span></label
                                    >
                                    <ValidationProvider
                                        name="Nombres"
                                        :rules="{ required: true }"
                                        v-slot="{ errors }"
                                    >
                                        <b-form-input
                                            v-model="solicitud.appaterno"
                                            type="text"
                                            name="appaterno"
                                            id="appaterno"
                                            autocomplete="appaterno"
                                            placeholder="Ingrese apellido paterno"
                                            oninput="this.value = this.value.toUpperCase()"
                                            required
                                        ></b-form-input>
                                        <div
                                            v-if="errors.length"
                                            class="alert alert-danger"
                                            role="alert"
                                        >
                                            {{ errors[0] }}
                                        </div>
                                    </ValidationProvider>
                                </b-form-group>
                              </b-col>

                              <b-col sm="4" lg="4">
                                <b-form-group>
                                    <label for="apmaterno"
                                        >Apellido materno: <span>*</span></label
                                    >
                                    <ValidationProvider
                                        name="Nombres"
                                        :rules="{ required: true }"
                                        v-slot="{ errors }"
                                    >
                                        <b-form-input
                                            v-model="solicitud.apmaterno"
                                            type="text"
                                            name="apmaterno"
                                            id="apmaterno"
                                            autocomplete="apmaterno"
                                            placeholder="Ingrese apellido materno"
                                            oninput="this.value = this.value.toUpperCase()"
                                            required
                                        ></b-form-input>
                                        <div
                                            v-if="errors.length"
                                            class="alert alert-danger"
                                            role="alert"
                                        >
                                            {{ errors[0] }}
                                        </div>
                                    </ValidationProvider>
                                </b-form-group>
                              </b-col>

                                <b-form-group>
                                    <label for="email"
                                        >Correo Electrónico
                                        <span>*</span></label
                                    >
                                    <ValidationProvider
                                        name="Correo electrónico"
                                        :rules="{ required: true, email: true }"
                                        v-slot="{ errors }"
                                    >
                                        <b-form-input
                                            v-model="solicitud.correo"
                                            type="text"
                                            name="email"
                                            id="email"
                                            autocomplete="email"
                                            placeholder="Ingrese su correo electrónico"
                                            oninput="this.value = this.value.toLowerCase()"
                                            required
                                        ></b-form-input>
                                        <div
                                            v-if="errors.length"
                                            class="alert alert-danger"
                                            role="alert"
                                        >
                                            {{ errors[0] }}
                                        </div>
                                    </ValidationProvider>
                                </b-form-group>

                                <b-form-group>
                                    <label for="ndoc"
                                    >Número de DNI: <span>*</span></label
                                    >
                                    <ValidationProvider
                                    name="Número de DNI"
                                    :rules="{ required: true, digits: 8 }"
                                    v-slot="{ errors }"
                                    >
                                    <b-form-input
                                        v-model="solicitud.ndoc"
                                        type="text"
                                        name="ndoc"
                                        id="ndoc"
                                        autocomplete="ndoc"
                                        placeholder="Ingrese su número de documento"
                                        required
                                    ></b-form-input>
                                    <div
                                        v-if="errors.length"
                                        class="alert alert-danger"
                                        role="alert"
                                    >
                                        {{ errors[0] }}
                                    </div>
                                    </ValidationProvider>
                                </b-form-group>

                                <b-form-group>
                                    <label for="email"
                                        >Teléfono/Celular: <span>*</span></label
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
                                            v-model="solicitud.telefono"
                                            type="text"
                                            placeholder="Ingrese Teléfono/Celular"
                                        ></b-form-input>
                                        <div
                                            v-if="errors.length"
                                            class="alert alert-danger"
                                            role="alert"
                                        >
                                            {{ errors[0] }}
                                        </div>
                                    </ValidationProvider>
                                </b-form-group>
                            </div>
                        </b-col>

                        <b-col sm="12" lg="12">
                            <div class="card-header">
                                Detalle su problema:
                            </div>
                            <div class="card-body">
                                <div class="align-items-center my-1 text-white">
                                    <ValidationProvider
                                        name="detalle de solicitud"
                                        :rules="{ required: true, max: 500 }"
                                        v-slot="{ errors }"
                                    >
                                        <b-form-textarea
                                            id="observacion"
                                            v-model="solicitud.detalle"
                                            placeholder="Ingrese el detalle de su solicitud"
                                            rows="4"
                                            max-rows="6"
                                            required
                                        ></b-form-textarea>
                                        <div
                                            v-if="errors.length"
                                            class="alert alert-danger"
                                            role="alert"
                                        >
                                            {{ errors[0] }}
                                        </div>
                                        <div
                                            v-if="detalle_empty"
                                            class="alert alert-danger"
                                            role="alert"
                                        >
                                            El detalle de la solicitud no puede
                                            estar vacio
                                        </div>
                                    </ValidationProvider>
                                </div>
                            </div>
                        </b-col>
                          <div class="center">
                              <vue-recaptcha
                                  v-model="solicitud.validado"
                                  sitekey="6LdLf4scAAAAAI28A-AFWTAUIKTZbSyvdoCPAYul"
                                  :loadRecaptchaScript="true"
                                  ref="recaptcha"
                                  type="invisible"
                                  @verify="onCaptchaVerified"
                                  @expired="onCaptchaExpired"
                              >
                              </vue-recaptcha>
                          </div>
                        <div
                            class="mt-3 text-center"
                            style="text-align: center"
                        >
                            <b-button variant="danger" @click="cancelar">
                                <i class="fas fa-arrow-left"></i> Cancelar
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
                                Presentar <i class="fas fa-arrow-right"></i>
                            </b-button>
                            <b-button v-if="enviado" variant="primary" disabled>
                                <b-spinner small type="border"></b-spinner>
                                Cargando...
                            </b-button>
                        </div>
                    </b-form>
                </ValidationObserver>
            </div>
        </div>
    </div>
</template>

<script>
import VueRecaptcha from "vue-recaptcha";
export default {
    components: {
        "vue-recaptcha": VueRecaptcha
    },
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
                validado: false
            },
            detalles: null,
            selected: false,
            detalle_empty: false
        };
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
        crearSolicitud() {
            if (this.solicitud.detalle.length > 500) {
                return;
            }

            this.$bvModal
                .msgBoxConfirm(
                    "IMPORTANTE: Debe estar atento a su correo electrónico con el que se registró, se le notificará el resultado de su solicitud por ese medio.",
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
                            .post(
                                route("presentar_externo"),
                                this.solicitud
                            )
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
    },
    mounted() {
        this.loadingPage = false;
    }
};
</script>

<style scoped>
.present-form {
    padding: 2rem;
}
</style>
