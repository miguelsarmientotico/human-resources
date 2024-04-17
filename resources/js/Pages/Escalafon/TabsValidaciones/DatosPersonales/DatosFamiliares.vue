<template>
  <section class="contenedor-formulario">
    <div class="informacion">
      <div class="accordion" role="tablist" v-for="(familiar, key) in data">
        <b-card no-body class="mb-1">
          <b-card-header header-tag="header" class="p-1" role="tab">
            <b-button block v-b-toggle="`familiar${key}`" variant="info">{{familiar.tipo_familia.descripcion}}</b-button>
          </b-card-header>
          <b-collapse :id="`familiar${key}`" visible accordion="my-accordion" role="tabpanel">
            <b-card-body>
              <b-row>
                <b-col>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">es trabajodor de la universidad: </span><br/>{{ familiar.trabajador_unsa? 'SI':'NO' }}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">tipo de familiar: </span><br/>{{ familiar.tipo_familia.descripcion }}
                    </b-col>
                    <b-col>
                      <span class="font-weight-bold text-capitalize">relacion familiar: </span><br/>{{ familiar.relacion_trabajador? familiar.relacion_trabajador: familiar.tipo_familia.descripcion }}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">nombres: </span><br/>{{ familiar.familiar_persona.nombres }}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">apellido paterno: </span><br/>{{ familiar.familiar_persona.apellido_paterno }}
                    </b-col>
                    <b-col>
                      <span class="font-weight-bold text-capitalize">apellido materno: </span><br/>{{ familiar.familiar_persona.apellido_materno }}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">Numeros Telefonicos: </span>
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-for="(info_numero, key) in familiar.familiar_persona.info_numeros" :key="key">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">Descripcion: </span><br/>{{ info_numero.descripcion }}
                    </b-col>
                    <b-col>
                      <span class="font-weight-bold text-capitalize">numero: </span><br/>{{ info_numero.numero }}
                    </b-col>
                  </b-row>
                </b-col>
                <b-col>
                  <iframe v-bind:src="showDocumentEspecific(familiar.documento_legajo)" width="100%"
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
      <div v-if="store.datos_familiares.observacion !== null" class="observaciones">
        {{ store.datos_familiares.observacion }}
      </div>
      <div class="botones">

        <div style="font-size: 12px">Revision: </div>
        <b-button 
          size="sm"
          variant="success"
          @click="store.cambiarFormularioEstadoCompleto('datos_familiares')"
        >
          Completo
        </b-button>
        <b-button 
          size="sm"
          variant="danger" 
          @click="store.cambiarFormularioEstadoIncompleto('datos_familiares')"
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
  name: "datos_familiares",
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
    this.observacion = this.store.datos_familiares.observacion;
  },
  methods: {
    async getData() {
      const data = await this.store.getDatosFamiliares;
      this.data = data;
    },
    handleOk(form){
      form.preventDefault;
      this.handleSubmit();
    },
    async handleSubmit(data){
      await this.store.actualizarObservacion('datos_familiares', {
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