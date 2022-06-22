<template>
  <validacion-layout :info_validaciones="info_validaciones">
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
            <b-modal id="modal-observacion" size="xl" centered title="Observaciones" @ok="cambiar_observacion">
              <p class="my-4">
                <b-form-textarea id="textarea" placeholder="Descripcion de la Obsernacion..." rows="3" max-rows="6">
                </b-form-textarea>
              </p>
            </b-modal>
          </b-col>
          <b-col cols="auto" class="p-3">
            <inertia-link :href="route('escalafon.validaciones.index')">
              <b-button variant="success">Salir</b-button>
            </inertia-link>
          </b-col>
        </b-row>
      </div>
    </div>
    <div class="card">
      <div class="card-header" role="tablist">
        <b-card no-body class="mb-1" v-for="(temp_idioma, index) in temp_info_idiomas" :key="index">
          <b-card-header header-tag="header" class="p-1" role="tab">
            <b-button block v-b-toggle="'accordion-idioma-' + index" variant="info">{{temp_idioma.idioma.descripcion}}
            </b-button>
          </b-card-header>
          <b-collapse :id="'accordion-idioma-' + index" visible accordion="my-accordion" role="tabpanel">
            <b-card-body>
              <b-row>
                <b-col>
                  <div class="card-header">
                    <p>Informacion Anterior</p>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-1" label="Idioma:" label-for="input-2">
                          <b-form-input id="input-1" type="Academico" placeholder="Grado Academico"
                            :value="temp_idioma.idioma.descripcion" required>
                          </b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-1" label="Nivel Conversacion:" label-for="input-2">
                          <b-form-input id="input-1" type="Descripcion Grado" placeholder="Descripcion Grado"
                            :value="temp_idioma.nivel_conversacion" required>
                          </b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-1" label="Nivel Escritura:" label-for="input-2">
                          <b-form-input id="input-1" type="Descripcion Grado" placeholder="Descripcion Grado"
                            :value="temp_idioma.nivel_escritura" required>
                          </b-form-input>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <p>Informacion Nueva</p>
                    <b-row>
                      <b-col>
                        <b-form-group id="input-group-1" label="Idioma:" label-for="input-2">
                          <b-form-input id="input-1" type="Academico" placeholder="Grado Academico"
                            :value="temp_idioma.idioma.descripcion" required>
                          </b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-1" label="Nivel Conversacion:" label-for="input-2">
                          <b-form-input id="input-1" type="Descripcion Grado" placeholder="Descripcion Grado"
                            :value="temp_idioma.nivel_conversacion" required>
                          </b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col>
                        <b-form-group id="input-group-1" label="Nivel Escritura:" label-for="input-2">
                          <b-form-input id="input-1" type="Descripcion Grado" placeholder="Descripcion Grado"
                            :value="temp_idioma.nivel_escritura" required>
                          </b-form-input>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-button  @click="accion = 'Editar'" variant="warning">Editar Datos
                      </b-button>
                      <b-button v-if="accion == 'Editar'" @click="actualizar" variant="success">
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
        <b-card no-body class="mb-1" v-for="(temp_discapacidad, index) in temp_info_discapacidades" :key="index">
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
                      <b-col>
                        <b-form-group id="input-group-1" label="Discapacidad:" label-for="input-2">
                          <b-form-input id="input-1" type="Academico" placeholder="Grado Academico"
                            :value="temp_discapacidad.tipo_discapacidad.descripcion" required>
                          </b-form-input>
                        </b-form-group>
                      </b-col>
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
  props: ["info_validacion","info_validaciones","validacion", "temp_info_idiomas", "temp_info_discapacidades"],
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
      ]
      // datapicker'
    };
  },
  created() {
    console.log("idiomas",this.temp_info_idiomas);
    console.log("discapacidades",this.temp_info_discapacidades);
    if (!this.dependencia || !this.dependencia.id) {
      this.accion = "Crear";
    } else {
      this.institucionForm = {
        nombre: this.dependencia.nombre,
        parent_id: this.dependencia.parent_id,
        acronimo: this.dependencia.acronimo,
        short: this.dependencia.short,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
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
      this.$inertia.put(route("escalafon.observaciones.cambiar_observacion", [this.info_validacion.id]), this.tempObservacion);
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
      return process.env.MIX_APP_URL + `api/documentos_general/show/${documento_legajo.archivo.path}`;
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
