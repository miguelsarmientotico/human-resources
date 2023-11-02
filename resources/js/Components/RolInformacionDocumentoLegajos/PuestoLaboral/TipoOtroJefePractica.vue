<template>
  <div>
    <FormulateInput
      :options="options"
      label="Tiempo"
      name="tiempo"
      placeholder="Seleccione el Tiempo"
      type="select"
      validation="required"
    />
  </div>
</template>
<script>
  export default {
    name: "component.puesto_laboral.tipo_otro_jefepractica",
    data() {
      return {
        options: [],
      };
    },
    mounted(){
      this.tipo_tiempos();
    },
    methods:{
      convert_data(arr, value, label){
        return arr.map(item => ({
          label: item[`${label}`],
          value: item[`${value}`],
        }));
      },
      async tipo_tiempos(){
        const tipo_tiempos = await axios.get('api/tipo_otro/jefe_practica/tiempo');
        if(tipo_tiempos.status === 200){
          const data = tipo_tiempos.data;
          this.options = this.convert_data(data, 'id', 'codigo');
        }
      }
    }
  };
</script>
