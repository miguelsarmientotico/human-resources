<template>
  <section class="contenedor-formulario">
    <div class="informacion">
      <div class="accordion" role="tablist" v-for="(publicacion, key) in data">
        <b-card no-body class="mb-1">
          <b-card-header header-tag="header" class="p-1" role="tab">
            <b-button block v-b-toggle="`publicacion${key}`" variant="info">{{publicacion.titulo}}</b-button>
          </b-card-header>
          <b-collapse :id="`publicacion${key}`" visible accordion="my-accordion" role="tabpanel">
            <b-card-body>
              <b-row>
                <b-col>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">titulo </span><br/>{{ publicacion.titulo}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">co autores </span><br/>{{ publicacion.co_autores}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">doi </span><br/>{{ publicacion.DOI_URL}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">tipo de publicacion </span><br/>{{ publicacion.tipo_publicacion}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">fecha </span><br/>{{ publicacion.fecha}}
                    </b-col>
                  </b-row>
                </b-col>
                <b-col>
                  <iframe v-bind:src="showDocumentEspecific(publicacion.archivo_id)" width="100%"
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
      <div v-if="store.datos_publicaciones.observacion !== null" class="observaciones">
        {{ store.datos_publicaciones.observacion }}
      </div>
      <div class="botones">

        <div style="font-size: 12px">Revision: </div>
        <b-button 
          size="sm"
          variant="success"
          @click="store.cambiarFormularioEstadoCompleto('datos_publicaciones')"
        >
          Completo
        </b-button>
        <b-button 
          size="sm"
          variant="danger" 
          @click="store.cambiarFormularioEstadoIncompleto('datos_publicaciones')"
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
import { useValidacionCvStore } from '../../../../Store/Validaciones/cv';

export default {
  name: "datos_publicaciones",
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
    const store = useValidacionCvStore();
    return {
      store
    };
  },
  created() {
    this.getData();
    this.observacion = this.store.datos_publicaciones.observacion;
  },
  methods: {
    async getData() {
      const data = await this.store.getDatosPublicaciones;
      console.log('datassssss', data);
      this.data = data;
    },
    handleOk(form){
      form.preventDefault;
      this.handleSubmit();
    },
    async handleSubmit(data){
      await this.store.actualizarObservacion('datos_publicaciones', {
        observacion: this.observacion,
      });
    },
    showDocumentEspecific(archivo_id) {
      if (archivo_id === null) {
        return process.env.MIX_APP_URL + `api/documentos_general/show/${null}`;
      }
      return process.env.MIX_APP_URL + `api/documentos_general/show/${archivo_id}`;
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