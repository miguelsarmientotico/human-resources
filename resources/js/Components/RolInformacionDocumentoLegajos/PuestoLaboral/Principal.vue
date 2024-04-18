<template>
  <FormulateForm
    @submit="submitHandler"
    v-model="formValues"
  >
    <FormulateInput
      label="Codigo"
      name="codigo"
      placeholder="Ingrese el codigo"
      validation="required"
    />
    <FormulateInput
      label="Estado"
      name="estado"
      placeholder="Seleccione el Estado"
      type="select"
      :options="{'A': 'Activo', 'I': 'Inactivo'}"
      validation="required"
    />
    <FormulateInput
      label="Puesto Laboral"
      name="puesto_laboral"
      placeholder="Ingrese el Puesto Laboral"
      type="select"
      :options="options_tipo_puesto_laboral"
      validation="required"
    />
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
        :label="`Tipo Contrato`"
        name="tipo_contrato"
        placeholder="Seleccione el Tipo"
        type="select"
        :options="convert_data(filter_data(options_tipo_contrato, 'tipo_trabajador_id', formValues.tipo_trabajador), 'id', 'nombre')"
        validation="required"
      />
      <div v-if="formValues.tipo_contrato !== null">
        <div v-for="(tipo_detalle, index) in convert_data(filter_data(options_tipo_detalle, 'tipo_contrato_id', formValues.tipo_contrato), 'id', 'nombre')" :key="index">
          <FormulateInput
            :label="tipo_detalle.label"
            :name="tipo_detalle.value"
            placeholder="Seleccione el Tipo Detalle"
            type="select"
            :options="convert_data(filter_data(options_detalle, 'tipo_detalle_id', tipo_detalle.value), 'id', 'nombre')"
            validation="required"
          />
        </div>
      </div>
    </div>
    <br/>
    <FormulateInput
      label="Jefe de Dependencia?"
      name="es_jefe"
      :options="[
        { value: '1', label: 'Es Jefe'},
        { value: '0', label: 'No es Jefe'},
      ]"
      validation="required"
      type="select"
      placeholder="Seleccione si es Jefe de Dependencia"
    />
    <FormulateInput
      type="submit"
      :disabled="isLoading"
      :label="isLoading ? 'Loading...' : 'Crear'"
      v-if="local_rol_informacion_documento_legajo === null"
    />
    <FormulateInput
      type="submit"
      :disabled="isLoading"
      :label="isLoading ? 'Loading...' : 'Actualizar'"
      v-else
    />
  </FormulateForm>
</template>

<script>
  import TipoTrabajador from "./TipoTrabajador";
  export default {
    name: "component.puesto_laboral.principal",
    props: ['props_tipo_trabajador', 'props_tipo_contrato', 'props_detalles'],
    inject: ['persona_id', 'rol_informacion_documento_legajo', 'setRol'],
    components: {
      TipoTrabajador,
    },
    mounted(){
      this.tipo_trabajadores();
      this.tipo_contratos();
      this.tipo_detalles();
      this.detalles();
      this.puestos_laborales();
      this.local_rol_informacion_documento_legajo = this.rol_informacion_documento_legajo;
    },
    data() {
      return {
        isLoading: false,
        options_tipo_puesto_laboral: [],
        local_rol_informacion_documento_legajo: null,
        rol_informacion_documento_legajo: this.rol_informacion_documento_legajo,
        formValues: {
          es_jefe: false,
        },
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
    computed:{
    },
    created(){
      console.log('rol informacion documento legajo', this.rol_informacion_documento_legajo);
      if(this.rol_informacion_documento_legajo !== null){
        let temp = {};
        for(let contrato_detalle of this.rol_informacion_documento_legajo.contrato_detalles){
          temp = {
            ...temp,
            [`${contrato_detalle.tipo_detalle_id}`]: contrato_detalle.detalle_id,
          };
        }
        console.log('es jefe', this.rol_informacion_documento_legajo.es_jefe);
        this.formValues = {
          ...this.formValues,
          ...temp,
          codigo: this.rol_informacion_documento_legajo.codigo,
          estado: this.rol_informacion_documento_legajo.estado,
          puesto_laboral: this.rol_informacion_documento_legajo.tipo_puesto_laboral_id,
          es_jefe: this.convert_boolean(this.rol_informacion_documento_legajo.es_jefe),
          tipo_trabajador: this.rol_informacion_documento_legajo.tipo_trabajador_id,
          tipo_contrato: this.rol_informacion_documento_legajo.tipo_contrato_id,

        };
      }
    },
    methods: {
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
      async submitHandler(data) {
        //this.isLoading = true;
        if(this.local_rol_informacion_documento_legajo === null){
          console.log('data', data);
          const response = await axios.post('escalafon/puestos_laborales/detalle_persona/save', {
            ...data,
            persona_id: this.persona_id,
          });
          if(response.status === 200){
            this.show_mensaje(response.status);
            this.setRol(response.data);
            this.local_rol_informacion_documento_legajo = response.data;
            this.isLoading = false;
          }
        }
        else{
          const response = await axios.put(`escalafon/puestos_laborales/detalle_persona/update/${this.local_rol_informacion_documento_legajo.id}`, {
            ...data,
            persona_id: this.persona_id,
          });
          if(response.status === 200){
            this.show_mensaje(response.status);
            this.setRol(response.data);
            this.local_rol_informacion_documento_legajo = response.data;
            this.isLoading = false;
          }
        }
      },
      show_mensaje(status) {
        const h = this.$createElement;
        const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, ['Se actualizo la informacion']);
        const vNodesTitle = h(
          "div",
          { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
          [h("strong", { class: "mr-2" }, "Mensaje:")]
        );
        this.$bvToast.toast([vNodesMsg], {
          title: [vNodesTitle],
          solid: true,
          variant: status === 200 ? "success" : "danger",
        });
      },
      convert_data(arr, value, label){
        return arr.map(item => ({
          label: item[`${label}`],
          value: item[`${value}`],
        }));
      },
      async puestos_laborales(){
        const puestos_laborales = await axios.get('api/tipo_puesto_laboral');
        if(puestos_laborales.status === 200){
          const data = puestos_laborales.data;
          this.options_tipo_puesto_laboral = this.convert_data(data, 'id', 'nombre');
        }
        return [];
      },
      convert_boolean(bool_value){
        if(bool_value){
          return '1';
        }
        else{
          return '0';
        }
      }
    }
  };
</script>
