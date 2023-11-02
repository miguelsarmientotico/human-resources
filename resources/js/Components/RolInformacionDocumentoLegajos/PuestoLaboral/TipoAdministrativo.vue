<template>
  <div>
    <FormulateInput
      v-model="tipo_administrativo_value"
      label="Tipo Administrativo"
      name="tipo_administrativo"
      placeholder="Seleccione el Tipo"
      type="select"
      :options="options"
      validation="required"
    />
    <tipo-administrativo-nombrado v-if="tipo_administrativo_value === 'nombrado'" />
    <tipo-administrativo-cas v-if="tipo_administrativo_value === 'cas'" />
    <tipo-administrativo-plazo-fijo v-if="tipo_administrativo_value === 'plazo_fijo'" />
  </div>
</template>
<script>
  import TipoAdministrativoNombrado from './TipoAdministrativoNombrado.vue';
  import TipoAdministrativoCas from './TipoAdministrativoCas.vue';
  import TipoAdministrativoPlazoFijo from './TipoAdministrativoPlazoFijo.vue';
  export default {
    name: "component.select.tipo_administrativo",
    components: {
      TipoAdministrativoNombrado,
      TipoAdministrativoCas,
      TipoAdministrativoPlazoFijo,
    },
    data() {
      return {
        options: [],
        tipo_administrativo_value: null
      };
    },
    mounted(){
      this.tipo_administrativos();
    },
    methods:{
      convert_data(arr, value, label){
        return arr.map(item => ({
          label: item[`${label}`],
          value: item[`${value}`],
        }));
      },
      async tipo_administrativos(){
        const tipo_administrativos = await axios.get('api/tipo_administrativo');
        if(tipo_administrativos.status === 200){
          const data = tipo_administrativos.data;
          this.options = this.convert_data(data, 'value', 'label');
        }
        return [];
      }
    }
  };
</script>
