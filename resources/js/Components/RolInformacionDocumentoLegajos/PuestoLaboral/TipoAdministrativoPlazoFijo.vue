<template>
  <div>
    <FormulateInput
      :options="options_ingreso"
      label="Ingreso"
      name="ingreso"
      placeholder="Seleccione el Ingreso"
      type="select"
      validation="required"
    />
    <FormulateInput
      :options="options_grupo_ocupacional"
      label="Grupo Ocupacional"
      name="grupo_ocupacional"
      placeholder="Seleccione el Grupo Ocupacional"
      type="select"
      validation="required"
    />
    <FormulateInput
      :options="options_nivel_remunerativo"
      label="Nivel Remunerativo"
      name="nivel_remunerativo"
      placeholder="Seleccione el Nivel Remunerativo"
      type="select"
      validation="required"
    />
  </div>
</template>
<script>
  export default {
    name: "component.puesto_laboral.tipo_administrativo_plazofijo",
    data() {
      return {
        options_ingreso: [],
        options_grupo_ocupacional: [],
        options_nivel_remunerativo: [],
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
        const tipo_ingresos = await axios.get('api/tipo_administrativo/plazo_fijo/ingreso');
        if(tipo_ingresos.status === 200){
          const data = tipo_ingresos.data;
          this.options_ingreso = this.convert_data(data, 'id', 'codigo');
        }
      },
      async grupo_ocupacional(){
        const grupo_ocupacional = await axios.get('api/tipo_administrativo/plazo_fijo/grupo_ocupacional');
        if(grupo_ocupacional.status === 200){
          const data = grupo_ocupacional.data;
          this.options_grupo_ocupacional = this.convert_data(data, 'id', 'codigo');
        }
      },
      async nivel_remunerativo(){
        const nivel_remunerativo = await axios.get('api/tipo_administrativo/plazo_fijo/nivel_remunerativo');
        if(nivel_remunerativo.status === 200){
          const data = nivel_remunerativo.data;
          this.options_nivel_remunerativo = this.convert_data(data, 'id', 'codigo');
        }
      }
    }
  };
</script>
