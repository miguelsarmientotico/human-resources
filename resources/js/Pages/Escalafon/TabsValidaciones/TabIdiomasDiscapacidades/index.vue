<template>
  <validacion-layout :info_validaciones="info_validaciones">
    <b-card
      style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
      border-variant="dark"
      header-border-variant="dark"
      header= "Datos Personales del Trabajador"
      header-text-variant="white"
      header-tag="header"
      header-bg-variant="darkred"
      body-bg-variant="white"
      body-border-variant="dark"
      footer=" "
      footer-tag="footer"
      footer-bg-variant="darkred"
      footer-border-variant="dark"
      align="center"
    >
      <b-card-text>
        <!-- Header and footers variants. -->
        <b-row>
          <b-col class="text-right">
            <b-badge variant="darkred" align="right">Nombres:</b-badge>
          </b-col>
          <b-col class="text-left">
            <span>
              <b> {{this.persona.nombres}} </b>
            </span>
          </b-col>
        </b-row>
        <b-row>
          <b-col class="text-right">
            <b-badge variant="darkred" align="right">Apellido Paterno:</b-badge>
          </b-col>
          <b-col class="text-left">
            <span>
              <b> {{this.persona.apellido_paterno}} </b>
            </span>
          </b-col>
        </b-row>
        <b-row>
          <b-col class="text-right">
            <b-badge variant="darkred" align="right">Apellido Materno:</b-badge>
          </b-col>
          <b-col class="text-left">
            <span>
              <b> {{this.persona.apellido_materno}} </b>
            </span>
          </b-col>
        </b-row>
      </b-card-text>
    </b-card>
    <div class="card">
      <div class="card-header">
        <b-row>
          <b-col>
            <ol class="breadcrumb">
              <li class="breadcrumb-item active">{{ accion }} Idiomas y Discapacidades</li>
            </ol>
          </b-col>
        </b-row>
        <b-row>
         <b-col cols="auto" class="p-3 mr-auto">
            <b-button variant="warning" v-b-modal.modal-observacion>
              Observacion <b-icon icon="plus-circle"></b-icon>
            </b-button>
            <b-modal
              id="modal-observacion"
              size="xl"
              centered
              title="Observaciones"
              @ok="cambiar_observacion"
            >
              <p class="my-4">
                <b-form-textarea
                  id="textarea"
                  v-model="tempObservacion.observacion"
                  placeholder="Descripcion de la Obsernacion..."
                  rows="3"
                  max-rows="6"
                ></b-form-textarea>
              </p>
            </b-modal>
          </b-col>
          <b-col cols="auto" class="p-3">
            <inertia-link :href="route('escalafon.validaciones.specific',1)">
              <b-button variant="success">Salir</b-button>
            </inertia-link>
          </b-col>

        </b-row>
      </div>
    </div>
    <b-card bg-variant="default" header="Observaciones" class="text-center">
      <b-card-text>{{tempObservacion.observacion}}</b-card-text>
    </b-card>
    <div class="card">
      <div class="card-header" role="tablist">
        <b-card no-body class="mb-1" v-for="(temp_idioma, index) in tempInfoIdiomas" :key="index">
          <b-card-header header-tag="header" class="p-1" role="tab">
            <b-button block v-b-toggle="'accordion-idioma-' + index" variant="info">{{temp_idioma.idioma.descripcion}}
            </b-button>
          </b-card-header>
          <b-collapse :id="'accordion-idioma-' + index" visible accordion="my-accordion" role="tabpanel">
            <b-card-body>
              <b-row>
                <b-col>
                  <div class="card-header">
                    <b-row>
                      <h3 class="mx-auto mt-4">Informacion Anterior</h3>
                    </b-row>
                    <div v-if="info_idiomas.find((element)=>element.idioma_id===temp_idioma.idioma_id)">
                      <b-row class="mb-2">
                        <b-form-group id="input-group-1" label="Idioma:" label-for="input-2">
                          {{info_idiomas.find((element)=>element.idioma_id===temp_idioma.idioma_id).idioma.descripcion}}
                        </b-form-group>
                      </b-row>
                      <b-row class="mb-2">
                        <b-form-group id="input-group-1" label="Nivel Conversacion:" label-for="input-2">
                          {{info_idiomas.find((element)=>element.idioma_id===temp_idioma.idioma_id).nivel_conversacion}}
                        </b-form-group>
                      </b-row>
                      <b-row class="mb-2">
                        <b-form-group id="input-group-1" label="Nivel Escritura:" label-for="input-2">
                          {{info_idiomas.find((element)=>element.idioma_id===temp_idioma.idioma_id).nivel_escritura}}
                        </b-form-group>
                      </b-row>
                    </div>
                    <div v-else>
                      No existe informacion del tipo de elemnto
                    </div>
                    <b-row class="border-top border-dark">
                      <h3 class="mx-auto mt-4">Informacion Nueva</h3>
                    </b-row>
                    <b-row class="mb-2">
                      <b-form-group id="input-group-1" label="Idioma:" label-for="input-2">
                        <b-form-select v-model="temp_idioma.idioma_id" :disabled="accionTempIdiomas[index]=='Mostrar'"
                          class="mt-0 input" trim>
                          <option v-for="idioma in idiomas" :key="idioma.id" :value="idioma.id">
                            {{ idioma.descripcion }}
                          </option>
                        </b-form-select>
                      </b-form-group>
                    </b-row>
                    <b-row class="mb-2">
                      <b-form-group id="input-group-1" label="Nivel Conversacion:" label-for="input-2">
                        <b-form-select v-model.trim="temp_idioma.nivel_conversacion" class="mt-0 input"
                          :disabled="accionTempIdiomas[index]=='Mostrar'" :options="optionsIdiomasNivel" trim>
                        </b-form-select>
                      </b-form-group>
                    </b-row>
                    <b-row class="mb-2">
                      <b-form-group id="input-group-1" label="Nivel Escritura:" label-for="input-2">
                        <b-form-select v-model.trim="temp_idioma.nivel_escritura" class="mt-0 input"
                          :disabled="accionTempIdiomas[index]=='Mostrar'" :options="optionsIdiomasNivel" trim>
                        </b-form-select>
                      </b-form-group>
                    </b-row>
                    <b-row>
                      <b-button v-if="accionTempIdiomas[index]=='Mostrar'"
                        v-on:click="cambiarEstadoIdioma(index,'Editar')" variant="warning">
                        Editar
                      </b-button>
                      <b-button v-if="accionTempIdiomas[index]=='Editar'" variant="success"
                        @click="actualizarTempIdiomas(index)">
                        Actualizar
                      </b-button>
                    </b-row>
                  </div>
                </b-col>
                <b-col>

                  <b-card-text>

                    <iframe v-bind:src="showDocumentEspecific(temp_idioma.documento_legajo)" width="100%" height="800px"
                      title="website" style="border: 10px solid black;">
                    </iframe>
                    <!-- <b-row class="text-center"> <b-col>
                        <span class="p-2 text-white d-block bg-dark">Datos del Documento de Identidad</span>
                      </b-col>
                    </b-row> -->

                  </b-card-text>
                </b-col>
              </b-row>
            </b-card-body>
          </b-collapse>
        </b-card>
      </div>
    </div>
    <div class="card">
      <div class="card-header" role="tablist">
        <b-card no-body class="mb-1" v-for="(temp_discapacidad, index) in tempInfoDiscapacidades" :key="index">
          <b-card-header header-tag="header" class="p-1" role="tab">
            <b-button block v-b-toggle="'accordion-discapacidad-' + index" variant="info">
              {{temp_discapacidad.tipo_discapacidad.descripcion}}
            </b-button>
          </b-card-header>
          <b-collapse :id="'accordion-discapacidad-' + index" visible accordion="my-accordion" role="tabpanel">
            <b-card-body>
              <b-row>
                <b-col>
                  <div class="card-header">
                    <b-row>
                      <h3 class="mx-auto mt-4">Informacion Anterior</h3>
                    </b-row>
                    <div v-if="info_discapacidades.find((element)=>element.tipo_discapacidad_id===temp_discapacidad.tipo_discapacidad_id)">
                      <b-row>
                        <b-form-group id="input-group-1" label="Discapacidad:" label-for="input-2">
                        {{info_discapacidades.find((element)=>element.tipo_discapacidad_id===temp_discapacidad.tipo_discapacidad_id).tipo_discapacidad.descripcion}}
                        </b-form-group>
                      </b-row>
                    </div>
                    <div v-else>
                      No existe registro previo.
                    </div>
                    <b-row class="border-top border-dark">
                      <h3 class="mx-auto mt-4">Informacion Nueva</h3>
                    </b-row>
                    <b-row>
                      <b-form-group id="input-group-1" label="Discapacidad:" label-for="input-2">
                        <b-form-select v-model="temp_discapacidad.tipo_discapacidad_id"
                          :disabled="accionTempDiscapacidades[index]=='Mostrar'" class="mt-0 input" trim>
                          <option v-for="discapacidad in tipo_discapacidades" :key="discapacidad.id"
                            :value="discapacidad.id">
                            {{ discapacidad.descripcion }}
                          </option>
                        </b-form-select>
                      </b-form-group>
                    </b-row>
                    <b-row class="justify-content-center">
                      <b-button v-if="accionTempDiscapacidades[index]=='Mostrar'"
                        v-on:click="cambiarEstadoDiscapacidad(index,'Editar')" variant="warning">
                        Editar
                      </b-button>
                      <b-button v-if="accionTempDiscapacidades[index]=='Editar'" variant="success"
                        @click="actualizarTempDiscapacidades(index)">
                        Actualizar
                      </b-button>
                    </b-row>
                  </div>
                </b-col>
                <b-col>

                  <b-card-text>

                    <iframe v-bind:src="showDocumentEspecific(temp_discapacidad.documento_legajo)" width="100%"
                      height="800px" title="website" style="border: 10px solid black;">
                    </iframe>
                    <!-- <b-row class="text-center"> <b-col>
                        <span class="p-2 text-white d-block bg-dark">Datos del Documento de Identidad</span>
                      </b-col>
                    </b-row> -->

                  </b-card-text>
                </b-col>
              </b-row>
            </b-card-body>
          </b-collapse>
        </b-card>

      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <b-row class="text-center">
          <b-col>
            <b-button variant="success" @click="completo">Completo</b-button>
          </b-col>
          <b-col>
            <b-button variant="danger" @click="incompleto">Incompleto</b-button>
          </b-col>
        </b-row>
      </div>
    </div>
  </validacion-layout>
</template>

<script>
import ValidacionLayout from "@/Layouts/ValidacionLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.dependencias.show",
  props: ["info_validacion","info_validaciones","validacion", "temp_info_idiomas", "temp_info_discapacidades", "idiomas", "tipo_discapacidades", "info_idiomas", "info_discapacidades", "persona"],
  components: {
    ValidacionLayout,
    TableCargoLaboral,
    FormCargoLaboral,
  },
  data() {
    //const responseTipoInstituciones = await axios.get(`escalafon/tipo_instituciones`);
    //const responseUbigeos = await axios.get(`escalafon/ubigeos`);
    //console.log(responseTipoInstituciones);
    //console.log(responseUbigeos);
    return {
      accion: "",
      optionsIdiomasNivel:[
        {value: 'BÁSICO', text: 'BÁSICO'},
        {value: 'INTERMEDIO', text: 'INTERMEDIO'},
        {value: 'AVANZADO', text: 'AVANZADO'},
      ],
      tempObservacion: {
        observacion: ""
      },
      institucionForm: {
        parent_id: null,
      },
      // ejemplo para los selects
      selected: null,
      options: [
        { value: null, text: 'Seleccione una opcion' }
      ],
      tempInfoIdiomas: [],
      tempInfoDiscapacidades: [],
      accionTempIdiomas: [],
      accionTempDiscapacidades: [],
      // datapicker'
    };
  },
  created() {
    this.temp_info_idiomas.map(()=>{
      this.accionTempIdiomas.push("");
    });
    this.temp_info_discapacidades.map(()=>{
      this.accionTempDiscapacidades.push("");
    });
    if (!this.temp_info_idiomas && this.temp_info_discapacidades ) {
      this.accion = "Crear";
    } else {
      this.tempObservacion.observacion = this.info_validacion.observacion;
      this.tempInfoIdiomas = this.temp_info_idiomas;
      this.tempInfoDiscapacidades = this.temp_info_discapacidades;
      this.temp_info_idiomas.map((element, index)=>{
        this.accionTempIdiomas[index]="Mostrar";
      });
      this.temp_info_discapacidades.map((element, index)=>{
        this.accionTempDiscapacidades[index]="Mostrar";
      });
    }
  },
  methods: {
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    cambiarEstadoIdioma(index,value){
      // debugger;
      this.accionTempIdiomas[index] = value;
      this.$forceUpdate();
      // this.refreshTable();
    },
    cambiarEstadoDiscapacidad(index,value){
      // debugger;
      this.accionTempDiscapacidades[index] = value;
      this.$forceUpdate();
      // this.refreshTable();
    },
    registrar() {
      this.$inertia.post(route("escalafon.dependencias.store"), this.institucionForm);
    },
    actualizar() {
      // debugger;
      console.log("this.legajoForm:", this.institucionForm);
      this.$inertia.put(route("escalafon.dependencias.update", [this.dependencia.id]), this.institucionForm);
    },

    cambiar_observacion() {
      console.log("observacionessss");
      this.tempObservacion.id=this.info_validacion.id;
      axios.post(route("escalafon.cambiar_observacion"), this.tempObservacion);
      this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 2);
      //this.$inertia.put(route("escalafon.observaciones.cambiar_observacion", [this.info_validacion.id]), this.tempObservacion);
      //this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 2);
    },
    completo() {
      this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 1);
    },
    incompleto() {
      this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 2);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.dependencias.index"));
    },   
    showDocumentEspecific(documento_legajo) {
      // console.log();
      if(documento_legajo===null){
        return process.env.MIX_APP_URL + `api/documentos_general/show/${null}`;
      }
      return process.env.MIX_APP_URL + `api/documentos_general/show/${documento_legajo.archivo.id}`;
    },
    actualizarTempIdiomas(index) {
      this.$inertia.put(route("escalafon.temp_info_idiomas.update", [this.temp_info_idiomas[index].id]), this.tempInfoIdiomas[index]);
      this.accionTempIdiomas[index] = 'Mostrar';
      //this.$inertia.put(route("escalafon.tab_datos_personales.update", [this.info_validacion.id]), this.tempPersonaForm);
    },
    actualizarTempDiscapacidades(index) {
      this.$inertia.put(route("escalafon.temp_info_discapacidades.update", [this.temp_info_discapacidades[index].id]), this.tempInfoDiscapacidades[index]);
      this.accionTempDiscapacidades[index] = 'Mostrar';
      //this.$inertia.put(route("escalafon.tab_datos_personales.update", [this.info_validacion.id]), this.tempPersonaForm);
    },
  },
};
</script>
<style scoped>

::v-deep .nav-pills .mytab .nav-link:not(.active) {
  background-color: #F6F6F6 !important;
}

::v-deep .nav-pills .mytab .nav-link {
  background-color: #64001D !important;
}

.tab-content > .tab-pane {
  border: 1px solid;
  border-left: 0px none;
  border-color: #F6F6F6;
}
</style>
