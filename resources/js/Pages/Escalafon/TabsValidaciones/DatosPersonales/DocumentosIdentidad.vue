<template>
  <section class="contenedor-formulario">
    <div class="informacion">
      <div class="accordion" role="tablist" v-for="(documento, key) in data">
        <b-card no-body class="mb-1">
          <b-card-header header-tag="header" class="p-1" role="tab">
            <b-button block v-b-toggle="`documento${key}`" variant="info">{{documento.tipo_documento.descripcion}}</b-button>
          </b-card-header>
          <b-collapse :id="`documento${key}`" visible accordion="my-accordion" role="tabpanel">
            <b-card-body>
              <b-row>
                <b-col>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">numero documento: </span><br/>{{ documento.numero_documento }}
                    </b-col>
                  </b-row>
                  <b-row class="text-start">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">fecha de vencimiento: </span><br/>{{ documento.fecha_vencimiento ? documento.fecha_vencimiento : 'NO EXISTE' }}
                    </b-col>
                  </b-row>
                </b-col>
                <b-col>
                  <iframe v-bind:src="showDocumentEspecific(documento.documento_legajo)" width="100%"
                    height="600px" title="website" style="border: 10px solid black;">
                  </iframe>
                </b-col>
              </b-row>
            </b-card-body>
          </b-collapse>
        </b-card>
      </div>
      <div>
        <b-row v-for="(numero, key) in data.numeros" class="grid text-start p-1" :style="key%2 === 0 ?'background-color: #ffdadc;':''">
          <b-col>
            <span class="font-weight-bold text-capitalize">numero: </span><br/>{{ numero.numero }}
          </b-col>
          <b-col>
            <span class="font-weight-bold text-capitalize">descripcion: </span><br/>{{ numero.descripcion }}
          </b-col>
          <b-col>
            <span class="font-weight-bold text-capitalize">estado: </span><br/>{{ numero.estado_numero === true? 'ACTIVO': 'INACTIVO' }}
          </b-col>
        </b-row>
      </div>
    </div>
    <div class="botones">
        <div style="font-size: 20px">Revision: </div>
        <b-button 
          variant="success"
          @click="store.cambiarFormularioEstadoCompleto('documentos_identidad')"
        >
          Completo
        </b-button>
        <b-button 
          variant="danger" 
          @click="store.cambiarFormularioEstadoIncompleto('documentos_identidad')"
        >
          Incompleto
      </b-button>
    </div>
  </section>
</template>

<script>
import { useValidacionDatosPersonalesStore } from '../../../../Store/Validaciones/datos-personales';

export default {
  name: "documentos_identidad",
  components: {
  },
  data() {
    return {
      data: null,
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
  },
  methods: {
    async getData() {
      const data = await this.store.getDocumentosIdentidad;
      this.data = data;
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
  }
  .botones{
    display: flex;
    min-height: 60px;
    height: 60px;
    flex-direction: row;
    align-items: center;
    justify-content: space-evenly;
  }

</style>