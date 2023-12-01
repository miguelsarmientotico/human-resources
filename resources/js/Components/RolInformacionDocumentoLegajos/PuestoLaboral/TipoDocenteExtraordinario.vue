<template>
  <div>
    <FormulateInput
      :options="options_modalidad"
      label="Modalidad"
      name="modalidad"
      placeholder="Seleccione la Modalidad"
      type="select"
      validation="required"
    />
    <FormulateInput
      :options="options_tiempo"
      label="Tiempo"
      name="tiempo"
      placeholder="Seleccione la Tiempo"
      type="select"
      validation="required"
    />
  </div>
</template>
<script>
  export default {
    name: "component.puesto_laboral.tipo_docente_contratado",
    data() {
      return {
        options_modalidad: [],
        options_tiempo: [],
      };
    },
    mounted(){
      this.tipo_modalidades();
    },
    methods:{
      convert_data(arr, value, label){
        return arr.map(item => ({
          label: item[`${label}`],
          value: item[`${value}`],
        }));
      },
      async tipo_modalidades(){
        const tipo_modalidades = await axios.get('api/tipo_docente/contratado/modalidad');
        if(tipo_modalidades.status === 200){
          const data = tipo_modalidades.data;
          this.options_modalidad = this.convert_data(data, 'id', 'codigo');
        }
      },
      async tipo_tiempos(){
        const tipo_tiempos = await axios.get('api/tipo_docente/contratado/tiempo');
        if(tipo_tiempos.status === 200){
          const data = tipo_tiempos.data;
          this.options_tiempo = this.convert_data(data, 'id', 'codigo');
        }
      }
    }
  };
</script>
