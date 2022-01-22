<template>
  <div>
    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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
                  :href="route('login')"
                  style="background-color: #661122"
                >
                  <i class="fas fa-arrow-left"></i> Atrás</b-button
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
                  <strong>¡PRECAUCIÓN!</strong> Rellene sus datos correctamente.
                </div>
                <div>
                  <h3 style="color: white; text-align: center">
                    Información Personal
                  </h3>
                  <b-card-text style="color: white; text-align: justify">
                    Procura indicar un correo electrónico personal y de uso
                    frecuente, ya que por ese medio nos mantendremos en
                    comunicación. Todos tus datos serán considerados correctos,
                    completos, verdaderos y con caracter de
                    <b><u>DECLARACIÓN JURADA</u></b
                    >. Puede completar un dato asuente con guión (-). Si su
                    documento no es DNI ingrese solamente los primeros 8
                    dígitos.
                  </b-card-text>
                  <b-img
                    src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/icono-contrato2.png"
                    fluid
                    center
                    alt="Responsive image"
                    width="300"
                    height="300"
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
                    <b-form @submit.prevent="validacion()">
                      <b-row>
                        <b-col md="6">
                          <b-form-group label-for="docu">
                            <label for="docu_tipo"
                              >Tipo Documento <span>*</span></label
                            >
                            <select
                              v-model="form.docu_tipo_id"
                              class="custom-select"
                            >
                              <option
                                v-for="doc in docutipos"
                                :key="doc.id"
                                :value="doc.id"
                              >
                                {{ doc.desc }}
                              </option>
                            </select>
                          </b-form-group>
                        </b-col>

                        <b-col md="6">
                          <b-form-group>
                            <label for="ndoc"
                              >Documento de Identidad <span>*</span></label
                            >
                            <ValidationProvider
                              name="Documento de Identidad"
                              :rules="{ required: true, digits: 8 }"
                              v-slot="{ errors }"
                            >
                              <b-form-input
                                v-model="form.ndoc"
                                type="text"
                                name="ndoc"
                                id="ndoc"
                                autocomplete="ndoc"
                                placeholder="Ingrese su código de documento"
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
                      </b-row>
                      <b-row>
                        <b-col md="6">
                          <b-form-group>
                            <label for="fathername"
                              >Apellido Paterno <span>*</span></label
                            >
                            <ValidationProvider
                              name="Apellido Paterno"
                              :rules="{ required: true }"
                              v-slot="{ errors }"
                            >
                              <b-form-input
                                v-model="form.fathername"
                                :disabled="status_encontrado"
                                type="text"
                                name="fathername"
                                id="fathername"
                                autocomplete="fathername"
                                placeholder="Ingrese su apellido paterno"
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
                        <b-col md="6">
                          <b-form-group>
                            <label for="mothername"
                              >Apellido Materno <span>*</span></label
                            >
                            <ValidationProvider
                              name="Apellido Materno"
                              :rules="{ required: true }"
                              v-slot="{ errors }"
                            >
                              <b-form-input
                                v-model="form.mothername"
                                :disabled="status_encontrado"
                                type="text"
                                name="mothername"
                                id="mothername"
                                autocomplete="mothername"
                                placeholder="Ingrese su apellido materno"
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
                      </b-row>
                      <b-row>
                        <b-col md="6">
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
                                v-model="form.firstname"
                                :disabled="status_encontrado"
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
                        <b-col md="6">
                          <b-form-group>
                            <label for="email"
                              >Correo Electrónico <span>*</span></label
                            >
                            <ValidationProvider
                              name="Correo electrónico"
                              :rules="{ required: true, email: true }"
                              v-slot="{ errors }"
                            >
                              <b-form-input
                                v-model="form.email"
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
                        </b-col>
                      </b-row>
                      <b-row>
                        <b-col md="6">
                          <b-form-group>
                            <label for="password"
                              >Contraseña <span>*</span></label
                            >
                            <ValidationProvider
                              name="Contraseña"
                              vid="password"
                              :rules="{ required: true, min: 8 }"
                              v-slot="{ errors }"
                            >
                              <b-form-input
                                v-model="form.password"
                                type="password"
                                name="password"
                                id="password"
                                autocomplete="password"
                                placeholder="Ingrese su contraseña"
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

                        <b-col md="6">
                          <b-form-group>
                            <label for="password_confirmation"
                              >Confirmar Contraseña <span>*</span></label
                            >
                            <ValidationProvider
                              name="Confirmación de contraseña"
                              :rules="{
                                required: true,
                                min: 8,
                                confirmed: 'password',
                              }"
                              v-slot="{ errors }"
                            >
                              <b-form-input
                                v-model="form.password_confirmation"
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                autocomplete="password_confirmation"
                                placeholder="Ingrese nuevamente su contraseña"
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
                      </b-row>
                      <!--<b-form-group id="input-group-4" v-slot="{ ariaDescribedby }">
                        <b-form-checkbox-group
                          v-model="form.terms"
                          type="checkbox"
                          :aria-describedby="ariaDescribedby"
                        >
                          <b-form-checkbox value="me">
                            <a
                              class="enlace"
                              href="https://www.unsa.edu.pe/servicios/politica-proteccion-datos.html"
                              target="_blank"
                              >He leido la Político de Protección de Datos de la
                              Universidad Nacional de San Agustín de Arequipa</a
                            ></b-form-checkbox
                          >
                        </b-form-checkbox-group>
                      </b-form-group>-->
                      <br />
                      <b-form-group id="input-group-4">
                        <b-form-checkbox
                          id="checkbox-1"
                          v-model="form.terms"
                          name="checkbox-1"
                          :value="true"
                          :unchecked-value="false"
                        >
                          He leido la
                          <u
                            ><a
                              class="enlace"
                              href="https://www.unsa.edu.pe/servicios/politica-proteccion-datos.html"
                              target="_blank"
                              >Política de Protección de Datos
                            </a></u
                          >
                          de la Universidad Nacional de San Agustín de Arequipa.
                        </b-form-checkbox>
                        <b-form-checkbox
                          id="checkbox-2"
                          v-model="form.reglamento_admision"
                          name="checkbox-2"
                          :value="true"
                          :unchecked-value="false"
                        >
                          Comprendo y acepto lo establecido en el
                          <u
                            ><a
                              class="enlace"
                              href="https://www.unsa.edu.pe/transparencia/docs/admision/RCU-0082-2021.pdf"
                              target="_blank"
                              >Reglamento de Admisión
                            </a></u
                          >
                          de la Universidad Nacional de San Agustín de Arequipa.
                        </b-form-checkbox>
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
                      </b-form-group>
                      <show-errors :errors="errores_validacion" />
                      <div style="text-align: center">
                        <b-button
                          v-if="!enviado"
                          type="submit"
                          style="background-color: #661122"
                          :class="{
                            'opacity-25':
                              form.processing ||
                              !form.terms ||
                              !form.reglamento_admision ||
                              invalid ||
                              !form.validado,
                          }"
                          :disabled="
                            form.processing ||
                            !form.terms ||
                            !form.reglamento_admision ||
                            invalid ||
                            !form.validado
                          "
                          ><i class="fas fa-save"></i>
                          Registrar Datos
                        </b-button>
                        <b-button
                          v-if="enviado"
                          style="background-color: #661122"
                          disabled
                        >
                          <b-spinner small type="border"></b-spinner>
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
    "vue-recaptcha": VueRecaptcha,
  },
  //metainformacion de la página
  head() {
    return {
      title: "Registro",
      meta: [
        {
          hid: "registro",
          name: "registro-sisadmision",
          content: "Registro de SisAdmision",
        },
      ],
      htmlAttrs: {
        lang: "es",
      },
    };
  },
  props: {
    docutipos: Array,
  },
  data() {
    return {
      enviado: false,
      recaptcha: "",
      loadingPage: true,
      app_url: this.$root.app_url,
      status_encontrado: null,
      form: this.$inertia.form({
        fathername: "",
        mothername: "",
        firstname: "",
        email: "",
        password: "",
        password_confirmation: "",
        terms: "",
        docu_tipo_id: 1,
        ndoc: "",
        //terms: false,
        reglamento_admision: "",
        validado: false,
        tipdocs: [],
      }),
      errores_validacion: [],
    };
  },
  created() {
    /*console.log("docutipos");
    console.log(this.docutipos);*/
    this.docutipos.splice(1, 1);
  },
  mounted() {
    this.loadingPage = false;
  },
  watch: {
    "form.docu_tipo_id"(newValue) {
      this.form.ndoc = "";
      this.status_encontrado = false;
      this.form.fathername = "";
      this.form.mothername = "";
      this.form.firstname = "";
      if (newValue == 1) {
        this.getNameFromPostAntiguo(this.form.ndoc);
      }
    },
    "form.ndoc"(newValue, oldValue) {
      if (String(newValue).length == 8 && this.form.docu_tipo_id == 1) {
        this.getNameFromPostAntiguo(newValue);
      }

      /*if (String(newValue).length == 8) {
        this.getNameFromPostAntiguo(newValue);
        if (!this.status_encontrado){
          this.getNameFromSisacad(newValue);
          if (!this.status_encontrado){
            this.getNameFromApisPeru(newValue);
          }
        }

        //this.getNameFromApisPeru(newValue);
        //if (!this.status_encontrado) {
        //  this.getNameFromSisacad(newValue);
        //}
      }*/
    },
    status_encontrado(newValue) {
      if (!newValue) {
        this.form.fathername = "";
        this.form.mothername = "";
        this.form.firstname = "";
      }
    },
  },
  methods: {
    onCaptchaVerified: function (recaptchaToken) {
      this.recaptcha = recaptchaToken;
      this.validateCaptcha = true;
      this.form.validado = true;
    },
    onCaptchaExpired: function () {
      this.$refs.recaptcha.reset();
      this.form.validado = false;
    },
    async validacion() {
      this.errores_validacion = [];

      try {
        const response = await axios.get(`/validar/escuelas_por_dni`, {
          params: { ndoc: this.form.ndoc },
        });

        if (!response.data.error) {
          this.submit();
        } else {
          this.errores_validacion.push(response.data.mensaje);
        }
      } catch (error) {
        console.log(error);
      }
    },
    submit() {
      //console.log("ok");
      this.enviado = true;
      this.form.post(this.route("register"), {
        onFinish: () => {
          this.form.reset("password", "password_confirmation");
          this.enviado = false;
        },
        onError: (errors) => {
          this.enviado = false;
          if (typeof errors.email !== "undefined") {
            this.show_mensaje_email(errors.email);
          }
          if (typeof errors.ndoc !== "undefined") {
            this.show_mensaje_ndoc("");
          }
        },
      });
    },
    show_mensaje_email(error) {
      const h = this.$createElement;
      const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [
        /*"El correo ya se encuentra registrado en el sistema."*/ error,
      ]);
      const vNodesTitle = h(
        "div",
        { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
        [h("strong", { class: "mr-2" }, "Error al registrarse")]
      );
      this.$bvToast.toast([vNodesMsg], {
        title: [vNodesTitle],
        solid: true,
        toaster: "b-toaster-bottom-full",
        variant: "danger",
      });
    },
    show_mensaje_ndoc() {
      const h = this.$createElement;
      const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [
        "El documento de identidad ya se encuentra registrado en el sistema.",
      ]);
      const vNodesTitle = h(
        "div",
        { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
        [h("strong", { class: "mr-2" }, "Error al registrarse")]
      );
      this.$bvToast.toast([vNodesMsg], {
        title: [vNodesTitle],
        solid: true,
        toaster: "b-toaster-bottom-full",
        variant: "danger",
      });
    },
    async getNameFromApisPeru(dni) {
      await axios
        .get(
          `https://dniruc.apisperu.com/api/v1/dni/${dni}?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJlbWFpbCI6Im91aXNkZXNhcnJvbGxvQHVuc2EuZWR1LnBlIn0.Xv8voZ5qveUxuJNC35Nbg3OkixdzrIWgqL6dkyZaslE`
        )
        .then((response) => {
          //console.log("response: ");
          //console.log(response);
          if (response.data) {
            /*console.log("response.data: ");
            console.log(response.data);*/
            if (
              response.data.nombres === "" ||
              response.data.nombres === null
            ) {
              this.status_encontrado = false;
            } else {
              this.status_encontrado = true;
            }
            /*console.log("getNameFromApisPeru");
            console.log("this.status_encontrado: ");
            console.log(this.status_encontrado);*/
            this.$nextTick(() => {
              this.form.firstname = response.data.nombres;
              this.form.fathername = response.data.apellidoPaterno;
              this.form.mothername = response.data.apellidoMaterno;
            });
          }
        })
        .catch((error) => {
          this.status_encontrado = false;
          /*console.log(error);
          console.log("getNameFromApisPeru");
          console.log("this.status_encontrado: ");
          console.log(this.status_encontrado);*/
        });
    },
    async getNameFromSisacad(dni) {
      await axios
        .get(`api/datos/consulta-registro-sisacad/${dni}`)
        .then((response) => {
          if (response.data == "" || response.data == null) {
            this.status_encontrado = false;
            this.getNameFromApisPeru(dni);
          } else {
            this.status_encontrado = true;
            var apellido = response.data.split("/", -1);
            var nombre = apellido[1].split(", ", -1);
            this.form.fathername = apellido[0];
            this.form.mothername = nombre[0];
            this.form.firstname = nombre[1];
            /*console.log("getNameFromSisacad");
            console.log("this.status_encontrado: ");
            console.log(this.status_encontrado);*/
          }
        })
        .catch((error) => {
          this.status_encontrado = false;
          this.getNameFromApisPeru(dni);
          /*console.log("getNameFromSisacad");
          console.log("this.status_encontrado: ");
          console.log(this.status_encontrado);*/
        });
    },
    async getNameFromPostAntiguo(dni) {
      await axios
        .get(`api/datos/consulta-registro-postantiguo/${dni}`)
        .then((response) => {
          if (response.data == "" || response.data == null) {
            this.status_encontrado = false;
            this.getNameFromSisacad(dni);
          } else {
            this.status_encontrado = true;
            this.form.fathername = response.data.post_appa;
            this.form.mothername = response.data.post_apma;
            this.form.firstname = response.data.post_nomb;
            /*console.log("getNameFromPostAntiguo");
            console.log("this.status_encontrado: ");
            console.log(this.status_encontrado);*/
          }
        })
        .catch((error) => {
          this.status_encontrado = false;
          this.getNameFromSisacad(dni);
          /*console.log("getNameFromPostAntiguo");
          console.log("this.status_encontrado: ");
          console.log(this.status_encontrado);*/
        });
    },
  },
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
</style>

