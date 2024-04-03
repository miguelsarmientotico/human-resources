<template>
  <section class="contenedor-formulario">
    <div class="informacion">
      <b-timeline
        :items="data"
        :reverse="false"
        date-format="dd/MM/yy HH:mm:ss"
        variant="primary"
      />
    </div>
  </section>
</template>

<script>
import { useValidacionDatosPersonalesStore } from '../../../../Store/Validaciones/datos-personales';
import BootstrapVueTimeline from 'bootstrap-vue-timeline';

export default {
  name: "historial",
  components: {
    'b-timeline': BootstrapVueTimeline,
  },
  data() {
    return {
      data: null,
      timelineItems: [
        {
          timestamp: Date.parse('2021-05-29T20:20:46.444Z'),
          title: 'Dolore ullamco exercitation commodo',
          content: 'Esse dolore consectetur aliqua laboris sunt aliqua do non.'
        },
        {
          timestamp: Date.parse('2021-05-28T20:20:46.444Z'),
          title: 'Voluptate pariatur dolore laborum eu'
        },
      ],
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
      const dataTimeline = data.map(obj => {
        return {
          timestamp: Date.parse(obj.created_at),
          title: obj.tipo_estado,
          content: `revisado por ${obj.user_atencion_id === null ? 'null' : obj.user.name}`,
        };
      });
      this.data = dataTimeline;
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
    padding-top: 10px;
  }

</style>