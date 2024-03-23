<template>
  <section class="contenedor-formulario">
    <div class="informacion">
      <div class="accordion" role="tablist">
        <b-card no-body class="mb-1">
          <b-card-header header-tag="header" class="p-1" role="tab">
            <b-button block v-b-toggle="`idiomas`" variant="info">Idiomas</b-button>
          </b-card-header>
          <b-collapse :id="`idiomas`" visible accordion="idiomas-accordion" role="tabpanel">
            <b-card-body>
              <div class="accordion" role="tablist" v-for="(idioma, key) in data.idiomas">
                <b-card no-body class="mb-1">
                  <b-card-header header-tag="header" class="p-1" role="tab">
                    <b-button block v-b-toggle="`idioma${key}`" variant="info">{{idioma.idioma.descripcion}}</b-button>
                  </b-card-header>
                  <b-collapse :id="`idioma${key}`" visible accordion="idiomas" role="tabpanel">
                    <b-card-body>
                      <b-row>
                        <b-col>
                          <b-row class="text-start">
                            <b-col>
                              <span class="font-weight-bold text-capitalize">idioma: </span><br/>{{ idioma.idioma.descripcion }}
                            </b-col>
                          </b-row>
                          <b-row class="text-start">
                            <b-col>
                              <span class="font-weight-bold text-capitalize">Es principal: </span><br/>{{ idioma.es_principal ? 'SI': 'NO' }}
                            </b-col>
                          </b-row>
                          <b-row class="text-start">
                            <b-col>
                              <span class="font-weight-bold text-capitalize">nivel de conversacion: </span><br/>{{ idioma.nivel_conversacion }}
                            </b-col>
                          </b-row>
                          <b-row class="text-start">
                            <b-col>
                              <span class="font-weight-bold text-capitalize">nivel de escritura: </span><br/>{{ idioma.nivel_escritura }}
                            </b-col>
                          </b-row>
                        </b-col>
                        <b-col>
                          <iframe v-bind:src="showDocumentEspecific(idioma.documento_legajo)" width="100%"
                            height="600px" title="website" style="border: 10px solid black;">
                          </iframe>
                        </b-col>
                      </b-row>
                    </b-card-body>
                  </b-collapse>
                </b-card>
              </div>
            </b-card-body>
          </b-collapse>
        </b-card>
        <b-card no-body class="mb-1">
          <b-card-header header-tag="header" class="p-1" role="tab">
            <b-button block v-b-toggle="`discapacidades`" variant="info">Discapacidades</b-button>
          </b-card-header>
          <b-collapse :id="`discapacidades`" visible accordion="discapacidades-accordion" role="tabpanel">
            <b-card-body>
              <div class="accordion" role="tablist" v-for="(discapacidad, key) in data.discapacidades">
                <b-card no-body class="mb-1">
                  <b-card-header header-tag="header" class="p-1" role="tab">
                    <b-button block v-b-toggle="`discapacidad${key}`" variant="info">{{discapacidad.tipo_discapacidad.descripcion}}</b-button>
                  </b-card-header>
                  <b-collapse :id="`discapacidad${key}`" visible accordion="discapacidades" role="tabpanel">
                    <b-card-body>
                      <b-row>
                        <b-col>
                          <b-row class="text-start">
                            <b-col>
                              <span class="font-weight-bold text-capitalize">discapacidad: </span><br/>{{ discapacidad.tipo_discapacidad.descripcion }}
                            </b-col>
                          </b-row>
                        </b-col>
                        <b-col>
                          <iframe v-bind:src="showDocumentEspecific(discapacidad.documento_legajo)" width="100%"
                            height="600px" title="website" style="border: 10px solid black;">
                          </iframe>
                        </b-col>
                      </b-row>
                    </b-card-body>
                  </b-collapse>
                </b-card>
              </div>
            </b-card-body>
          </b-collapse>
        </b-card>
      </div>
    </div>
    <div class="d-flex flex-column">
      <div v-if="store.idiomas_discapacidades.observacion !== null" class="observaciones">
        {{ store.idiomas_discapacidades.observacion }}
      </div>
      <div class="botones">

        <div style="font-size: 12px">Revision: </div>
        <b-button 
          size="sm"
          variant="success"
          @click="store.cambiarFormularioEstadoCompleto('idiomas_discapacidades')"
        >
          Completo
        </b-button>
        <b-button 
          size="sm"
          variant="danger" 
          @click="store.cambiarFormularioEstadoIncompleto('idiomas_discapacidades')"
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
  name: "idiomas_discapacidades",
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
    this.observacion = this.store.idiomas_discapacidades.observacion;
  },
  methods: {
    async getData() {
      const data = await this.store.getIdiomasDiscapacidad;
      this.data = data;
    },
    handleOk(form){
      form.preventDefault;
      this.handleSubmit();
    },
    async handleSubmit(data){
      await this.store.actualizarObservacion('idiomas_discapacidades', {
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