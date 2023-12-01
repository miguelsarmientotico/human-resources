<template>
  <div>
    <FormulateInput
      v-model="tipo_otro_value"
      label="Tipo"
      name="tipo_otro"
      placeholder="Seleccione el tipo"
      type="select"
      :options="options"
      validation="required"
    />
    <tipo-otro-snp v-if="tipo_otro_value === 'snp'" />
    <tipo-otro-jefe-practica v-if="tipo_otro_value === 'jefe_practica'" />
  </div>
</template>
<script>
  import TipoOtroSnp from './TipoOtroSnp.vue';
  import TipoOtroJefePractica from './TipoOtroJefePractica.vue';
  export default {
    name: "component.select.tipo_otro",
    components: {
      TipoOtroSnp,
      TipoOtroJefePractica,
    },
    data() {
      return {
        options: [],
        tipo_otro_value: null
      };
    },
    mounted(){
      this.tipo_otros();
    },
    methods:{
      convert_data(arr, value, label){
        return arr.map(item => ({
          label: item[`${label}`],
          value: item[`${value}`],
        }));
      },
      async tipo_otros(){
        const tipo_otros = await axios.get('api/tipo_otro');
        if(tipo_otros.status === 200){
          const data = tipo_otros.data;
          this.options = this.convert_data(data, 'value', 'label');
        }
        return [];
      }
    }
  };
</script>
