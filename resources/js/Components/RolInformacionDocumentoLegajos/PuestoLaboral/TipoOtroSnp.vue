<template>
  <div>
    <FormulateInput
      :options="options"
      label="Ingreso"
      name="ingreso"
      placeholder="Seleccione el Ingreso"
      type="select"
      validation="required"
    />
  </div>
</template>
<script>
  export default {
    name: "component.puesto_laboral.tipo_otro_snp",
    data() {
      return {
        options: [],
      };
    },
    mounted(){
      this.tipo_ingresos();
    },
    methods:{
      convert_data(arr, value, label){
        return arr.map(item => ({
          label: item[`${label}`],
          value: item[`${value}`],
        }));
      },
      async tipo_ingresos(){
        const tipo_ingresos = await axios.get('api/tipo_otro/snp/ingreso');
        if(tipo_ingresos.status === 200){
          const data = tipo_ingresos.data;
          this.options = this.convert_data(data, 'id', 'codigo');
        }
      }
    }
  };
</script>
