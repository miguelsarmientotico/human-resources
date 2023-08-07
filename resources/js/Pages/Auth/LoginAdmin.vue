<template>
  <div>
    <div class="my-4 account-pages pt-sm-4">
      <div class="container">
        <div class="row align-items-center justify-content-center" >
          <div class="col-lg-12">
            <div class="text-center">
              <a href="#" class="mx-auto d-block auth-logo">
        <div class="mb-4 row align-items-center justify-content-center" >
                <img
                  src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/recursoshumanos/recursoshumanos_guinda_negro_recortada.png"
                  alt=""
                  height="85"
                  class="logo logo-dark"
                />
              </div>
              </a>
            </div>
          </div>
        </div>
        <div class="row align-items-center justify-content-center" >
          <div class="col-md-6 col-lg-6 col-xl-8">
            <div class="card">
              <div class="p-1 card-body">
                <div class="mt-2 text-center">
                  <h5 style="color:#64001D; font-weight:500; font-size:1.125rem; line-heigth:1.2;">Bienvenid@!</h5>
                  <p class="text-muted" style="color: #e21c1c; font-weight:400; font-size:0.9rem; line-heigth:1.5;">
                    Inicie sesión con su cuenta para ingresar al SISTEMA DE <br> SUBDIRECCION DE RECURSOS HUMANOS
                  </p>
                </div>
                <div class="p-2 mt-3">
                  <jet-validation-errors class="mb-4" />
                    <div class="m-4 text-center">
                      <b-button
                        class="mb-4"
                        size="lg"
                        pill
                        inline
                        variant="danger"
                        @click="iniciarSesionConGoogle"
                        :href="`google`"
                      >
                        <b-icon icon="google"></b-icon> Iniciar sesion con Google
                      </b-button>

                      <div v-if="$page.props.errorLoginMessage" class="mt-3">
                        <p class="text-danger font-weight-bold">¡Acceso denegado!</p>
                        <p class="text-danger">{{ $page.props.errorLoginMessage }}</p>
                      </div>
                    </div>
                  <div class="mt-4 text-center">
                    <p class="mb-0" style="color: #64001D; font-weight:400; font-size:0.9rem; line-heigth:1.5;">
                      Si no tiene correo institucional, no conoce su contraseña o tiene
                      algún problema para ingresar, póngase en contacto con
                      <a class="font-weight-medium text-primary" href="soportecorreo@unsa.edu.pe">
                        soportecorreo@unsa.edu.pe
                      </a>
                      desde su correo particular.
                    </p><br>
                    <p class="mb-0" style="color: #64001D; font-weight:400; font-size:0.9rem; line-heigth:1.5;">
                      Si tiene dudas acerca del uso del sistema, puede escribirnos a:
                      <a class="font-weight-medium text-primary" href="sisrrhhadm@unsa.edu.pe">
                        sisrrhhadm@unsa.edu.pe
                      </a><br>
                      desde su correo UNSA.
                    </p><br>
                    <p class="mb-0" style="color: #64001D; font-weight:400; font-size:0.9rem; line-heigth:1.5;">
                      Si desea una atención en vivo y personalizada puede ingresar a:<br>
                      Sala de soporte Sistema de Recursos Humanos (Mañana) Lunes a Viernes 9:00 am - 1:00pm<br>
                      <a class="font-weight-medium text-primary" href="https://meet.google.com/ikp-usxo-ngw">
                        Enlace de la videollamada: https://meet.google.com/ikp-usxo-ngw
                      </a>
                      desde su correo UNSA.<br><br>
                      Sala de soporte Sistema de Recursos Humanos (Tarde) Lunes a Viernes 4:00 pm - 8:00pm<br>
                      <a class="font-weight-medium text-primary" href="https://meet.google.com/hnn-bicu-ssy">
                        Enlace de la videollamada: https://meet.google.com/hnn-bicu-ssy
                      </a>
                      desde su correo UNSA.
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="mt-3 text-center" style="color:#64001D;">
              <p>SISTEMA DE RECURSOS HUMANOS © 2023 OTI-UNSA</p> 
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
  methods:{
    iniciarSesionConGoogle() {
      const modalOpened = localStorage.getItem('modalOpened');
      if (modalOpened) {
        localStorage.removeItem('modalOpened');
      }
    },
  }
};
</script>
<style scoped>
.login_redes_sociales {
  color: #e21c1c;
}
</style>
