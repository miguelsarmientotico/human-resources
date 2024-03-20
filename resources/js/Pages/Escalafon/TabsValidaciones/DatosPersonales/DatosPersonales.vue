<template>
  <section class="contenedor-formulario">
    <div class="informacion">
      <div>
        <b-row class="text-start">
          <b-col class="b-col">
            <span class="font-weight-bold text-capitalize">nacionalidad: </span><br/>{{ data.persona.nacionalidad }}
          </b-col>
        </b-row>
        <b-row class="text-start">
          <b-col class="b-col">
            <span class="font-weight-bold text-capitalize">nombres: </span><br/>{{ data.persona.nombres }}
          </b-col>
          <b-col class="b-col">
            <span class="font-weight-bold text-capitalize">apellido paterno: </span><br/>{{ data.persona.apellido_paterno }}
          </b-col>
          <b-col class="b-col">
            <span class="font-weight-bold text-capitalize">apellido materno: </span><br/>{{ data.persona.apellido_materno }}
          </b-col>
        </b-row>
        <b-row class="start" style="background-color: white;">
          <b-col class="b-col">
            <span class="font-weight-bold text-capitalize">fecha de nacimiento: </span><br/>{{ data.persona.fecha_nacimiento }}
          </b-col>
          <b-col class="b-col">
            <span class="font-weight-bold text-capitalize">correo institucional: </span><br/>{{ data.persona.correo_institucional }}
          </b-col>
          <b-col class="b-col">
            <span class="font-weight-bold text-capitalize">correo principal: </span><br/>{{ data.persona.correo_principal }}
          </b-col>
        </b-row>
        <b-row class="text-start">
          <b-col class="b-col">
            <span class="font-weight-bold text-capitalize">grupo sanguineo: </span><br/>{{ data.persona.grupo_sanguineo }}
          </b-col>
          <b-col class="b-col">
            <span class="font-weight-bold text-capitalize">estado civil: </span><br/>{{ data.persona.estado_civil }}
          </b-col>
          <b-col>
            <span class="font-weight-bold text-capitalize">sexo: </span><br/>{{ data.persona.sexo }}
          </b-col>
        </b-row>
        <b-row class="text-start">
          <b-col>
            <span class="font-weight-bold text-capitalize">resumen ejecutivo: </span><br/>{{ data.persona.resumen_ejecutivo }}
          </b-col>
        </b-row>
      </div>
      <div class="mt-4">
        <b-row class="text-start font-weight-bold text-uppercase">
          <b-col>
            Numeros Telefonicos
          </b-col>
        </b-row>
        <b-row v-for="(numero, key) in data.numeros" class="grid text-start p-1" :style="key%2 === 0 ?'background-color: #ffdadc;':''">
          <b-col>
            <span class="font-weight-bold text-capitalize">numero: </span><br/>{{ numero.numero }}
          </b-col>
          <b-col>
            <span class="font-weight-bold text-capitalize">descripcion: </span><br/>{{ numero.descripcion }}
          </b-col>
          <b-col>
            <span class="font-weight-bold text-capitalize">estado: </span><br/>{{ numero.estado_numero === true? 'ACTIVO': 'INACTIVO' }}
          </b-col>
        </b-row>
      </div>
    </div>
    <div class="d-flex flex-column">
      <div v-if="store.datos_personales.observacion !== null" class="observaciones">
        {{ store.datos_personales.observacion }}
      </div>
      <div class="botones">

        <div style="font-size: 12px">Revision: </div>
        <b-button 
          size="sm"
          variant="success"
          @click="store.cambiarFormularioEstadoCompleto('datos_personales')"
        >
          Completo
        </b-button>
        <b-button 
          size="sm"
          variant="danger" 
          @click="store.cambiarFormularioEstadoIncompleto('datos_personales')"
        >
          Incompleto
        </b-button>
        <b-button 
          size="sm"
          variant="warning" 
          style="color:black"
          @click="show=true"
        >
          Asignar Observacion
        </b-button>
        <b-modal
          v-model="show"
          title="Asignar Observacion"
          header-bg-variant="light"
          header-text-variant="light"
          footer-bg-variant="light"
          @ok="handleOk"
        >
          <FormulateForm
            @submit="handleSubmit"
          >
            <FormulateInput
              type="textarea"
              label="Observacion"
              name="observacion"
              help="Ingrese la Observacion"
              validation="required"
              v-model="observacion"
            />
          </FormulateForm>
        </b-modal>
      </div>
    </div>
  </section>
</template>

<script>
import { useValidacionDatosPersonalesStore } from '../../../../Store/Validaciones/datos-personales';

export default {
  name: "datos_personales",
  components: {
  },
  data() {
    return {
      show: false,
      data: null,
      observacion: null,
    };
  },
  setup() {
    const store = useValidacionDatosPersonalesStore();
    return {
      store
    };
  },
  created() {
    this.getData();
    this.observacion = this.store.datos_personales.observacion;
  },
  methods: {
    async getData() {
      const data = await this.store.getDatosPersonales;
      this.data = data;
    },
    handleOk(form){
      form.preventDefault;
      this.handleSubmit();
    },
    async handleSubmit(data){
      await this.store.actualizarObservacion('datos_personales', {
        observacion: this.observacion,
      });
    },
    showDocumentEspecific(documento_legajo) {
      if (documento_legajo === null) {
        return process.env.MIX_APP_URL + `api/documentos_general/show/${null}`;
      }
      return process.env.MIX_APP_URL + `api/documentos_general/show/${documento_legajo.archivo.id}`;
    },
  },
};
</script>

<style>
  .contenedor-formulario{
    flex: 1;
    display: flex;
    flex-direction: column;
    background-color: transparent;
    padding: 0px;
    overflow: hidden;
  }
  .informacion{
    flex: 1;
    overflow: auto;
    display: flex;
    flex-direction: column;
    max-height: 100%;
  }
  .observaciones{
    width: 100%;
    min-height: 40px;
    height: 40px;
    background-color: rgb(248, 167, 167);
    border-radius: 8px;
    padding: 10px;
    color: black;
  }
  .botones{
    display: flex;
    min-height: 40px;
    height: 40px;
    flex-direction: row;
    align-items: center;
    justify-content: space-evenly;
  }

</style>