<template>
  <div>
    <fieldset>
      <legend>DATOS PRINCIPALES DEL PERSONAL</legend>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Código:</b>
          </b-col>
          <b-col>{{ consulta.codigo }}</b-col>
          <!-- <b-col sm="3" class="text-sm-right">
            <b>Tipo de Convenio:</b>
          </b-col>
          <b-col>{{ consulta.tipo_convenio.nombre }}</b-col> -->
        </b-row>
        <!-- <b-row class="mb-2" v-if="consulta.parent_id">
          <b-col sm="3" class="text-sm-right">
            <b>Nombre del convenio relacionado:</b>
          </b-col>
          <b-col>{{ consulta.parent_id.nombre_convenio }}</b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Resolución del convenio relacionado:</b>
          </b-col>
          <b-col>{{ consulta.parent_id.resolucion }}</b-col>
        </b-row> -->
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Estado:</b>
          </b-col>
          <b-col>{{ consulta.estado }}</b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Vinculo Laboral:</b>
          </b-col>
          <b-col>{{ consulta.vinculo_laboral }}</b-col>
        </b-row>
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Duración de horas/semana:</b>
          </b-col>
          <b-col>{{ consulta.duracion_semanal_actividades }}</b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Categoría:</b>
          </b-col>
          <b-col>{{ consulta.categoria }}</b-col>
        </b-row>
        <!-- <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Institución 1:</b>
          </b-col>
          <b-col>{{ consulta.institucion_1.nombre }}</b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Firmante 1:</b>
          </b-col>
          <b-col>{{ consulta.firmante_1 }}</b-col>
        </b-row> -->
        <!-- <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Institución 2:</b>
          </b-col>
          <b-col>{{ consulta.institucion_2.nombre }}</b-col>
          <b-col sm="3" class="text-sm-right">
            <b>Firmante 2:</b>
          </b-col>
          <b-col>{{ consulta.firmante_2 }}</b-col>
        </b-row> -->
        <b-row class="mb-2">
          <b-col sm="3" class="text-sm-right">
            <b>Observaciones:</b>
          </b-col>
          <b-col><span v-html="consulta.observacion" /></b-col>
        </b-row>
        </fieldset>
        <!-- <fieldset v-if="consulta.children_id.length">
            <legend>CONVENIOS DEPENDIENTES</legend>
            <b-row class="mb-2" v-for="d in consulta.children_id" :key="d.id">
            <b-col sm="3" class="text-sm-right">
                <b>Nombre:</b>
            </b-col>
            <b-col>{{ d.nombre_convenio }}</b-col>
            </b-row>
        </fieldset>
        <fieldset v-if="consulta.children_id.length">
            <legend>CORDINADORES</legend>
            <b-row class="mb-2" v-for="e in consulta.coordinadores_id" :key="e.id">

            <b-col sm="3" class="text-sm-right">
                <b>Nombre:</b>
            </b-col>
            <b-col>{{ e.usuario.full_name }}</b-col>

            </b-row>
        </fieldset> -->
  </div>
</template>
<script>
export default {
  name: "data-legajo",
  props: {
    consulta: Object,
  },
  data() {
    return {
      depen: [],
    };
  },
  created() {
    this.legajos_dependientes();
  },
  methods: {
        legajos_dependientes() {
          let legajo_d =[];
      axios
        .get(`/escalafon/legajos/${this.consulta.id}`)
        .then(function (response) {
          legajo_d = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
  },
};
</script>
<style scoped>
fieldset {
  margin-bottom: 10px;
  display: block;
  border-radius: 4px;
  border: 1px solid #ddd;
  padding: 5px;
}

legend {
  background-color: #fff;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
  font-weight: bold;
  padding: 3px 5px 3px 7px;
  width: auto;
  margin: 0 auto;
}
</style>