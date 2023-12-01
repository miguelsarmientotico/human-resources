<template>
  <div>
    <FormulateInput
      :options="options_ingresos"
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
    name: "component.puesto_laboral.tipo_administrativo_cas",
    data() {
      return {
        options_ingresos: [],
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
        const tipo_ingresos = await axios.get('api/tipo_administrativo/cas/ingreso');
        if(tipo_ingresos.status === 200){
          const data = tipo_ingresos.data;
          this.options_ingresos = this.convert_data(data, 'id', 'codigo');
        }
      }
    }
  };
</script>
