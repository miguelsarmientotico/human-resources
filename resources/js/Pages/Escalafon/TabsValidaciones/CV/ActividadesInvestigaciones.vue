<template>
  <section class="contenedor-formulario">
    <div class="informacion">
      <div class="accordion" role="tablist" v-for="(actividad, key) in data">
        <b-card no-body class="mb-1">
          <b-card-header header-tag="header" class="p-1" role="tab">
            <b-button block v-b-toggle="`actividad${key}`" variant="info">{{actividad.linea_investigacion}}</b-button>
          </b-card-header>
          <b-collapse :id="`actividad${key}`" visible accordion="my-accordion" role="tabpanel">
            <b-card-body>
              <b-row>
                <b-col>
                  <b-row class="text-start" v-if="actividad.tipo_actividad !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">tipo de actividad </span><br/>{{ actividad.tipo_actividad}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.tipo_participacion !== ''">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">tipo de participacion </span><br/>{{ actividad.tipo_participacion}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.fecha !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">fecha </span><br/>{{ actividad.fecha}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.linea_investigacion !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">linea de investigacion </span><br/>{{ actividad.linea_investigacion}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.docente_investigador !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">docente investigador </span><br/>{{ actividad.docente_investigador}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.docente_renacyt !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">docente renacyt </span><br/>{{ actividad.docente_renacyt}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.codigo_registro !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">codigo registro </span><br/>{{ actividad.codigo_registro}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.nivel !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">nivel </span><br/>{{ actividad.nivel}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.asesor_tesis !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">asesor tesis </span><br/>{{ actividad.asesor_tesis}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.proyecto_investigacion !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">proyecto de investigacion </span><br/>{{ actividad.proyecto_investigacion}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.produccion_cientifica !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">produccion cientifica </span><br/>{{ actividad.produccion_cientifica}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.registro_propiedad_intelectual !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">registro de propiedad intelectual </span><br/>{{ actividad.registro_propiedad_intelectual}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.patente_producto !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">patente del producto </span><br/>{{ actividad.patente_producto}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.universidad !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">universidad </span><br/>{{ actividad.universidad}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.titulo !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">titulo </span><br/>{{ actividad.titulo}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.tesista !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">tesista </span><br/>{{ actividad.tesista}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.linea_academica_profesional !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">linea academica profesional </span><br/>{{ actividad.linea_academica_profesional}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.tipo_programa !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">tipo de programa </span><br/>{{ actividad.tipo_programa}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.fecha_aceptacion !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">fecha de aceptacion </span><br/>{{ actividad.fecha_aceptacion}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.area_investigacion !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">area de investigacion </span><br/>{{ actividad.area_investigacion}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.investigador_principal !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">investigador principal </span><br/>{{ actividad.investigador_principal}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.otros_investigador !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">otros investigadores </span><br/>{{ actividad.otros_investigador}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.entidad_financia !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">entidad financiadora </span><br/>{{ actividad.entidad_financia}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.fecha_inicio !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">fecha de inicio </span><br/>{{ actividad.fecha_inicio}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.fecha_fin !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">fecha de finalizacion </span><br/>{{ actividad.fecha_fin}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.tipo_produccion !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">tipo de produccion </span><br/>{{ actividad.tipo_produccion}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.primer_autor_editor !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">primer autor </span><br/>{{ actividad.primer_autor_editor}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.fecha_publicacion !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">fecha de publicacion </span><br/>{{ actividad.fecha_publicacion}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.editorial !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">editorial </span><br/>{{ actividad.editorial}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.tipo_propiedad_intelectual !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">tipo de propiedad intelectual </span><br/>{{ actividad.tipo_propiedad_intelectual}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.pais_registro !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">pais de registro </span><br/>{{ actividad.pais_registro}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.tipo_desarrollo !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">tipo de desarrollo </span><br/>{{ actividad.tipo_desarrollo}}
                    </b-col>
                  </b-row>
                  <b-row class="text-start" v-if="actividad.denominacion !== null">
                    <b-col>
                      <span class="font-weight-bold text-capitalize">denominacion </span><br/>{{ actividad.denominacion}}
                    </b-col>
                  </b-row>
                </b-col>
                <b-col>
                  <iframe v-bind:src="showDocumentEspecific(actividad.archivo_id)" width="100%"
                    height="600px" title="website" style="border: 10px solid black;">
                  </iframe>
                </b-col>
              </b-row>
            </b-card-body>
          </b-collapse>
        </b-card>
      </div>
    </div>
    <div class="d-flex flex-column">
      <div v-if="store.actividades_investigaciones.observacion !== null" class="observaciones">
        {{ store.actividades_investigaciones.observacion }}
      </div>
      <div class="botones">

        <div style="font-size: 12px">Revision: </div>
        <b-button 
          size="sm"
          variant="success"
          @click="store.cambiarFormularioEstadoCompleto('actividades_investigaciones')"
        >
          Completo
        </b-button>
        <b-button 
          size="sm"
          variant="danger" 
          @click="store.cambiarFormularioEstadoIncompleto('actividades_investigaciones')"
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
import { useValidacionCvStore } from '../../../../Store/Validaciones/cv';

export default {
  name: "actividades_investigaciones",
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
    const store = useValidacionCvStore();
    return {
      store
    };
  },
  created() {
    this.getData();
    this.observacion = this.store.actividades_investigaciones.observacion;
  },
  methods: {
    async getData() {
      const data = await this.store.getActividadesInvestigaciones;
      console.log('datassssss', data);
      this.data = data;
    },
    handleOk(form){
      form.preventDefault;
      this.handleSubmit();
    },
    async handleSubmit(data){
      await this.store.actualizarObservacion('actividades_investigaciones', {
        observacion: this.observacion,
      });
    },
    showDocumentEspecific(archivo_id) {
      if (archivo_id === null) {
        return process.env.MIX_APP_URL + `api/documentos_general/show/${null}`;
      }
      return process.env.MIX_APP_URL + `api/documentos_general/show/${archivo_id}`;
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