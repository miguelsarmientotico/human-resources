<template>
  <section class="contenedor-formulario">
    <div class="informacion">
      <p>hola datos personales</p>
      {{ data }}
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
    }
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