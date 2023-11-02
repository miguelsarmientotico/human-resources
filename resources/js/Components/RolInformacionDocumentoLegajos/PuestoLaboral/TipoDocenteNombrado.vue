<template>
  <div>
    <FormulateInput
      :options="options_categoria"
      label="Categoria"
      name="categoria"
      placeholder="Seleccione la Categoria"
      type="select"
      validation="required"
    />
    <FormulateInput
      :options="options_regimen"
      label="Regimen"
      name="regimen"
      placeholder="Seleccione el Regimen"
      type="select"
      validation="required"
    />
  </div>
</template>
<script>
  export default {
    name: "component.puesto_laboral.tipo_docente_nombrado",
    data() {
      return {
        options_categoria: [],
        options_regimen: [],
      };
    },
    mounted(){
      this.tipo_regimenes();
      this.tipo_categorias();
    },
    methods:{
      convert_data(arr, value, label){
        return arr.map(item => ({
          label: item[`${label}`],
          value: item[`${value}`],
        }));
      },
      async tipo_categorias(){
        const tipo_categorias = await axios.get('api/tipo_docente/nombrado/categoria');
        if(tipo_categorias.status === 200){
          const data = tipo_categorias.data;
          this.options_categoria = this.convert_data(data, 'id', 'codigo');
        }
      },
      async tipo_regimenes(){
        const tipo_regimenes = await axios.get('api/tipo_docente/nombrado/regimen');
        if(tipo_regimenes.status === 200){
          const data = tipo_regimenes.data;
          this.options_regimen = this.convert_data(data, 'id', 'codigo');
        }
      }
    }
  };
</script>
