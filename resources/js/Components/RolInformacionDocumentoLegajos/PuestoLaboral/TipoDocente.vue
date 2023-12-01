<template>
  <div>
    <FormulateInput
      v-model="tipo_docente_value"
      label="Tipo Docente"
      name="tipo_docente"
      placeholder="Seleccione el Tipo"
      type="select"
      :options="options"
      validation="required"
    />
    <tipo-docente-nombrado v-if="tipo_docente_value === 'nombrado'" />
    <tipo-docente-contratado v-if="tipo_docente_value === 'contratado'" />
    <tipo-docente-extraordinario v-if="tipo_docente_value === 'extraordinario'" />
  </div>
</template>
<script>
  import TipoDocenteNombrado from './TipoDocenteNombrado.vue';
  import TipoDocenteContratado from './TipoDocenteContratado.vue';
  import TipoDocenteExtraordinario from './TipoDocenteExtraordinario.vue';
  export default {
    name: "component.select.tipo_docente",
    components: {
      TipoDocenteNombrado,
      TipoDocenteContratado,
      TipoDocenteExtraordinario,
    },
    data() {
      return {
        options: [],
        tipo_docente_value: null
      };
    },
    mounted(){
      this.tipo_docentes();
    },
    methods:{
      convert_data(arr, value, label){
        return arr.map(item => ({
          label: item[`${label}`],
          value: item[`${value}`],
        }));
      },
      async tipo_docentes(){
        const tipo_docentes = await axios.get('api/tipo_docente');
        if(tipo_docentes.status === 200){
          const data = tipo_docentes.data;
          this.options = this.convert_data(data, 'value', 'label');
        }
        return [];
      }
    }
  };
</script>
