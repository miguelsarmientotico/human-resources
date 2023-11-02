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
      :options="options_clasificacion"
      label="Clasificacion"
      name="clasificacion"
      placeholder="Seleccione la Clasificacion"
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
        options_clasificacion: [],
      };
    },
    mounted(){
      this.tipo_modalidades();
      this.tipo_clasificaciones();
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
      async tipo_clasificaciones(){
        const tipo_clasificaciones = await axios.get('api/tipo_docente/contratado/clasificacion');
        if(tipo_clasificaciones.status === 200){
          const data = tipo_clasificaciones.data;
          this.options_clasificacion = this.convert_data(data, 'id', 'codigo');
        }
      }
    }
  };
</script>
