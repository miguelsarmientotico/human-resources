<template>
  <section class="contenedor-formulario">
    <div class="informacion">
      <div class="accordion" role="tablist" v-if="data">
        <b-card no-body class="mb-1">
          <b-card-header header-tag="header" class="p-1" role="tab">
            <b-button block v-b-toggle.direccion_nacimiento variant="info">Direccion de Nacimiento</b-button>
          </b-card-header>
          <b-collapse id="direccion_nacimiento" visible accordion="my-accordion" role="tabpanel">
            <b-card-body>
              <b-row v-if="data.direccion_nacimiento.pais === null">
                <b-col>
                  <span class="font-weight-bold text-capitalize">region </span><br/>{{ data.direccion_nacimiento.region }}
                </b-col>
                <b-col>
                  <span class="font-weight-bold text-capitalize">provincia </span><br/>{{ data.direccion_nacimiento.provincia }}
                </b-col>
                <b-col>
                  <span class="font-weight-bold text-capitalize">distrito </span><br/>{{ data.direccion_nacimiento.distrito }}
                </b-col>
              </b-row>
              <b-row v-else>
                <b-col>
                  <span class="font-weight-bold text-capitalize">pais </span><br/>{{ data.direccion_nacimiento.pais }}
                </b-col>
              </b-row>
              <b-row>
                <b-col>
                  <span class="font-weight-bold text-capitalize">direccion </span><br/>{{ data.direccion_nacimiento.direccion }}
                </b-col>
                <b-col>
                  <span class="font-weight-bold text-capitalize">referencia </span><br/>{{ data.direccion_nacimiento.referencia }}
                </b-col>
              </b-row>
            </b-card-body>
          </b-collapse>
        </b-card>
        <b-card no-body class="mb-1">
          <b-card-header header-tag="header" class="p-1" role="tab">
            <b-button block v-b-toggle.direccion_dni variant="info">Direccion de DNI</b-button>
          </b-card-header>
          <b-collapse id="direccion_dni" visible accordion="my-accordion" role="tabpanel">
            <b-card-body>
              <b-row v-if="data.direccion_dni.pais === null">
                <b-col>
                  <span class="font-weight-bold text-capitalize">region </span><br/>{{ data.direccion_dni.region }}
                </b-col>
                <b-col>
                  <span class="font-weight-bold text-capitalize">provincia </span><br/>{{ data.direccion_dni.provincia }}
                </b-col>
                <b-col>
                  <span class="font-weight-bold text-capitalize">distrito </span><br/>{{ data.direccion_dni.distrito }}
                </b-col>
              </b-row>
              <b-row v-else>
                <b-col>
                  <span class="font-weight-bold text-capitalize">pais </span><br/>{{ data.direccion_dni.pais }}
                </b-col>
              </b-row>
              <b-row>
                <b-col>
                  <span class="font-weight-bold text-capitalize">direccion </span><br/>{{ data.direccion_dni.direccion }}
                </b-col>
                <b-col>
                  <span class="font-weight-bold text-capitalize">referencia </span><br/>{{ data.direccion_dni.referencia }}
                </b-col>
              </b-row>
            </b-card-body>
          </b-collapse>
        </b-card>
        <b-card no-body class="mb-1">
          <b-card-header header-tag="header" class="p-1" role="tab">
            <b-button block v-b-toggle.direccion_actual variant="info">Direccion actual</b-button>
          </b-card-header>
          <b-collapse id="direccion_actual" visible accordion="my-accordion" role="tabpanel">
            <b-card-body>
              <b-row v-if="data.direccion_actual.pais === null">
                <b-col>
                  <span class="font-weight-bold text-capitalize">region </span><br/>{{ data.direccion_actual.region }}
                </b-col>
                <b-col>
                  <span class="font-weight-bold text-capitalize">provincia </span><br/>{{ data.direccion_actual.provincia }}
                </b-col>
                <b-col>
                  <span class="font-weight-bold text-capitalize">distrito </span><br/>{{ data.direccion_actual.distrito }}
                </b-col>
              </b-row>
              <b-row v-else>
                <b-col>
                  <span class="font-weight-bold text-capitalize">pais </span><br/>{{ data.direccion_actual.pais }}
                </b-col>
              </b-row>
              <b-row>
                <b-col>
                  <span class="font-weight-bold text-capitalize">direccion </span><br/>{{ data.direccion_actual.direccion }}
                </b-col>
                <b-col>
                  <span class="font-weight-bold text-capitalize">referencia </span><br/>{{ data.direccion_actual.referencia }}
                </b-col>
              </b-row>
            </b-card-body>
          </b-collapse>
        </b-card>
      </div>
    </div>
    <div class="d-flex flex-column">
      <div v-if="store.datos_direcciones.observacion !== null" class="observaciones">
        {{ store.datos_direcciones.observacion }}
      </div>
      <div class="botones">

        <div style="font-size: 12px">Revision: </div>
        <b-button 
          size="sm"
          variant="success"
          @click="store.cambiarFormularioEstadoCompleto('datos_direcciones')"
        >
          Completo
        </b-button>
        <b-button 
          size="sm"
          variant="danger" 
          @click="store.cambiarFormularioEstadoIncompleto('datos_direcciones')"
        >
          Incompleto
        </b-button>
        <b-button 
          size="sm"
          variant="warning" 
          style="color:black"
          @click="show=true"
        >
          Asignar Observacion
        </b-button>
        <b-modal
          v-model="show"
          title="Asignar Observacion"
          header-bg-variant="light"
          header-text-variant="light"
          footer-bg-variant="light"
          @ok="handleOk"
        >
          <FormulateForm
            @submit="handleSubmit"
          >
            <FormulateInput
              type="textarea"
              label="Observacion"
              name="observacion"
              help="Ingrese la Observacion"
              validation="required"
              v-model="observacion"
            />
          </FormulateForm>
        </b-modal>
      </div>
    </div>
  </section>
</template>

<script>
import { useValidacionDatosPersonalesStore } from '../../../../Store/Validaciones/datos-personales';

export default {
  name: "datos_direcciones",
  components: {
  },
  data() {
    return {
      show: false,
      data: null,
      observacion: null,
    };
  },
  setup() {
    const store = useValidacionDatosPersonalesStore();
    return {
      store
    };
  },
  created() {
    this.getData();
    this.observacion = this.store.datos_direcciones.observacion;
  },
  methods: {
    async getData() {
      const data = await this.store.getDatosDirecciones;
      this.data = data;
    },
    handleOk(form){
      form.preventDefault;
      this.handleSubmit();
    },
    async handleSubmit(data){
      await this.store.actualizarObservacion('datos_direcciones', {
        observacion: this.observacion,
      });
    },
    showDocumentEspecific(documento_legajo) {
      console.log(documento_legajo);
      if (documento_legajo === null) {
        return process.env.MIX_APP_URL + `api/documentos_general/show/${null}`;
      }
      return process.env.MIX_APP_URL + `api/documentos_general/show/${documento_legajo.archivo.id}`;
    },
  },
};
</script>

<style>
  .contenedor-formulario{
    flex: 1;
    display: flex;
    flex-direction: column;
    background-color: transparent;
    padding: 0px;
    overflow: hidden;
  }
  .informacion{
    flex: 1;
    overflow: auto;
    display: flex;
    flex-direction: column;
    max-height: 100%;
  }
  .observaciones{
    width: 100%;
    min-height: 40px;
    height: 40px;
    background-color: rgb(248, 167, 167);
    border-radius: 8px;
    padding: 10px;
    color: black;
  }
  .botones{
    display: flex;
    min-height: 40px;
    height: 40px;
    flex-direction: row;
    align-items: center;
    justify-content: space-evenly;
  }

</style>