<template>
  <div>
    form
    {{formValues}}
    <FormulateInput
      label="Tipo Trabajador"
      name="tipo_trabajador"
      placeholder="Seleccione el Tipo"
      type="select"
      :options="convert_data(options_tipo_trabajador, 'id', 'nombre')"
      validation="required"
    />
    <div v-if="formValues !== null && (formValues.tipo_trabajador !== null || formValues.tipo_trabajador !== undefined)">
      <FormulateInput
        v-model="tipo_contrato"
        :label="`Tipo ${valueTipoTrabajador().label}`"
        name="tipo_contrato"
        placeholder="Seleccione el Tipo"
        type="select"
        :options="convert_data(filter_data(options_tipo_contrato, 'tipo_trabajador_id', tipo_trabajador), 'id', 'nombre')"
        validation="required"
      />
      <div v-if="tipo_contrato !== null">
        <div v-for="(tipo_detalle, index) in convert_data(filter_data(options_tipo_detalle, 'tipo_contrato_id', tipo_contrato), 'id', 'nombre')" :key="index">
          <FormulateInput
            :label="tipo_detalle.label"
            :name="tipo_detalle.value"
            placeholder="Seleccione el Tipo Detalle"
            type="select"
            :options="convert_data(filter_data(options_detalle, 'tipo_detalle_id', tipo_detalle.value), 'id', 'codigo')"
            validation="required"
          />
        </div>
      </div>
    </div>
  </div>
</template>
<script>
  import TipoOtro from './TipoOtro.vue';
  import TipoDocente from './TipoDocente.vue';
  import TipoAdministrativo from './TipoAdministrativo.vue';
  export default {
    name: "component.select.tipo_trabajador",
    props: ['props_tipo_trabajador', 'props_tipo_contrato', 'props_detalles', 'formValues'],
    components: {
      TipoOtro,
      TipoDocente,
      TipoAdministrativo,
    },
    data() {
      return {
        options: [],
        options_tipo_trabajador: [],
        options_tipo_contrato: [],
        options_tipo_detalle: [],
        options_detalle: [],
        tipo_trabajador: null,
        tipo_contrato: null,
        detalle: [],
      };
    },
    mounted(){
      this.tipo_trabajadores();
      this.tipo_contratos();
      this.tipo_detalles();
      this.detalles();
    },
    created(){
      console.log('formmmmmm',this.formValues);
      //if(this.tipo_trabajador !== null){
        //this.tipo_trabajador = this.props_tipo_trabajador;
        //this.tipo_contrato = this.props_tipo_contrato;
        //this.detalle = this.props_detalles;
      //}
    },
    methods:{
      convert_data(arr, value, label){
        return arr.map(item => ({
          label: item[`${label}`],
          value: item[`${value}`],
        }));
      },
      filter_data(arr, param, id){
        return arr.filter(element => parseInt(element[param]) === parseInt(id));
      },
      async tipo_trabajadores(){
        const tipo_trabajadores = await axios.get('api/tipo_trabajador');
        if(tipo_trabajadores.status === 200){
          const data = tipo_trabajadores.data;
          this.options_tipo_trabajador = data;
        }
        return [];
      },
      async tipo_contratos(){
        const tipo_contratos = await axios.get(`api/tipo_contrato`);
        if(tipo_contratos.status === 200){
          const data = tipo_contratos.data;
          this.options_tipo_contrato = data;
        }
        return [];
      },
      async tipo_detalles(){
        const tipo_detalles = await axios.get(`api/tipo_detalle`);
        if(tipo_detalles.status === 200){
          const data = tipo_detalles.data;
          this.options_tipo_detalle = data;
        }
        return [];
      },
      async detalles(){
        const detalles = await axios.get(`api/detalle`);
        if(detalles.status === 200){
          const data = detalles.data;
          this.options_detalle = data;
        }
        return [];
      },
      valueTipoTrabajador(){
        const tipo_trabajadores = this.convert_data(this.options_tipo_trabajador, 'id', 'nombre');
        const response = tipo_trabajadores.find((opt) => parseInt(opt.value) === parseInt(this.tipo_trabajador));
        return response
      },
      handleTipoTrabajador(value){
        const tipo_trabajadores = this.convert_data(this.options_tipo_trabajador, 'id', 'nombre');
        this.tipo_trabajador = tipo_trabajadores.find((opt) => parseInt(opt.value) === parseInt(value));
      },
      handleTipoContrato(value){
        const tipo_contratos = this.convert_data(this.options_tipo_contrato, 'id', 'nombre');
        this.tipo_contrato = tipo_contratos.find((opt) => parseInt(opt.value) === parseInt(value));
      },
    },
  };
</script>
