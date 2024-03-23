<template>
  <section class="contenedor-formulario">
    <div class="informacion">
      <div class="accordion" role="tablist" v-for="(capacitacion, key) in data">
        <b-card no-body class="mb-1">
          <b-card-header header-tag="header" class="p-1" role="tab">
            <b-button block v-b-toggle="`capacitacion${key}`" variant="info">{{capacitacion.tipo_tics}}</b-button>
          </b-card-header>
          <b-collapse :id="`capacitacion${key}`" visible accordion="my-accordion" role="tabpanel">
            <b-card-body>
              <b-row>
                <b-col>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">capacitacion: </span><br/>{{ capacitacion.tipo_tics }}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">nivel: </span><br/>{{ capacitacion.nivel_tics }}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">centro de estudios: </span><br/>{{ capacitacion.centro_estudio.descripcion }}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">pais: </span><br/>{{ capacitacion.pais_estudio.description }}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">numero de creditos: </span><br/>{{ capacitacion.creditos }}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">numero de horas: </span><br/>{{ capacitacion.nro_horas }}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">fecha de inicio: </span><br/>{{ capacitacion.fecha_inicio }}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">fecha de finalizacion: </span><br/>{{ capacitacion.fecha_fin }}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">fecha de emision: </span><br/>{{ capacitacion.fecha_emision }}
                    </b-col>
                  </b-row>
                </b-col>
                <b-col>
                  <iframe v-bind:src="showDocumentEspecific(capacitacion.documento_legajo)" width="100%"
                    height="600px" title="website" style="border: 10px solid black;">
                  </iframe>
                </b-col>
              </b-row>
            </b-card-body>
          </b-collapse>
        </b-card>
      </div>
    </div>
    <div class="d-flex flex-column">
      <div v-if="store.datos_capacitaciones.observacion !== null" class="observaciones">
        {{ store.datos_capacitaciones.observacion }}
      </div>
      <div class="botones">

        <div style="font-size: 12px">Revision: </div>
        <b-button 
          size="sm"
          variant="success"
          @click="store.cambiarFormularioEstadoCompleto('datos_capacitaciones')"
        >
          Completo
        </b-button>
        <b-button 
          size="sm"
          variant="danger" 
          @click="store.cambiarFormularioEstadoIncompleto('datos_capacitaciones')"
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
  name: "datos_capacitaciones",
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
    this.observacion = this.store.datos_capacitaciones.observacion;
  },
  methods: {
    async getData() {
      const data = await this.store.getDatosCapacitaciones;
      this.data = data;
    },
    handleOk(form){
      form.preventDefault;
      this.handleSubmit();
    },
    async handleSubmit(data){
      await this.store.actualizarObservacion('datos_capacitaciones', {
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