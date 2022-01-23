<template>
  <div id="layout-wrapper">
    <top-bar-postulante />
    <hr />
    <br />
    <br />
    <div class="card">
      <div class="card-header">
        <h4>Nueva Solicitud de modificación de datos</h4>
      </div>

      <div class="card-body">
        <b-form
            @submit.prevent="crearSolicitud"
            class="present-form"
            id="demo-form"
          >
              <b-col sm="6" lg="6">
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

          <b-col sm="12" lg="12">
            <div class="card-header">
              Detalle de la solicitud:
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
                      El detalle de la solicitud no puede estar vacio
                  </div>
                </ValidationProvider>
              </div>
            </div>
          </b-col>
            <div class="mt-3 text-center" style="text-align: center">
              <b-button variant="danger"
                @click="cancelar">
                <i class="fas fa-arrow-left"></i> Cancelar
              </b-button>
              <b-button type="submit" variant="primary">
                Presentar <i class="fas fa-arrow-right"></i>
              </b-button>
            </div>
        </b-form>
      </div>
    </div>
  </div>
</template>

<script>
import TopBarPostulante from "@/Layouts/TopBarPostulante";

export default {
  components: {
    TopBarPostulante,
  },
  props: ["tipo_solicitudes"],

  data() {
    return {
      solicitud: {
        tipo_solicitud_id: null,
        detalle: null,
      },
      detalles: null,
      selected: false,
      detalle_empty: false,
    }
  },
  watch: {
    "solicitud.tipo_solicitud_id"(newValue) {
        this.detalles = this.tipo_solicitudes.find(
        (tipo) => tipo.id === newValue
      ).descripcion;
      this.selected = false;
    },
  },
  methods: {
    crearSolicitud(){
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

      this.$bvModal.msgBoxConfirm(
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
                  axios.post(route("postulantes.presentar"), this.solicitud)
                    .then((response) => {
                      if(response.data.status){
                        this.show_mensaje(response.data.mensaje, response.data.status);
                        setTimeout(function(){ window.history.go(-1); }, 2000);
                      } else {
                        this.show_mensaje(response.data.mensaje, response.data.status);
                      }
                });
              }
          });
    },
    show_mensaje(mensaje, status) {
      const h = this.$createElement;
      const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [mensaje]);
      const vNodesTitle = h(
        "div",
        { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
        [h("strong", { class: "mr-2" }, "Mensaje:")]
      );
      this.$bvToast.toast([vNodesMsg], {
        title: [vNodesTitle],
        solid: true,
        variant: status ? "success" : "danger",
      });
    },
    cancelar(){
      window.history.go(-1);
    }
  }
}
</script>

<style scoped>
    .present-form {
        padding: 2rem;
    }
</style>