<template>
  <section class="contenedor-formulario">
    <div class="informacion">
      <p>historiales</p>
      {{ data }}
    </div>
  </section>
</template>

<script>
import { useValidacionDatosPersonalesStore } from '../../../../Store/Validaciones/datos-personales';

export default {
  name: "historial",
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
      const data = await this.store.getHistorial;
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

</style>