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
              <li class="breadcrumb-item active">{{ accion }} Documentos de Identidad</li>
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
                <b-form-textarea id="textarea" v-model="tempObservacion.observacion" placeholder="Descripcion de la Obsernacion..." rows="3" max-rows="6">
                </b-form-textarea>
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
      <b-row>
        <b-col>
          <b-row class="text-center">
            <b-col>
              <span class="p-2 text-white d-block bg-primary">Documentos de Identidad</span>
            </b-col>
          </b-row>
          <div class="card-header" role="tablist">
            <b-card no-body class="mb-1" v-for="(temp_documento_identidad, index) in tempInfoDocumentosIdentidad"
              :key="index">
              <b-card-header header-tag="header" class="p-1" role="tab">
                <b-button block v-b-toggle="'accordion-' + index" variant="info">
                  {{ temp_documento_identidad.tipo_documento.descripcion }}
                </b-button>
              </b-card-header>
              <b-collapse :id="'accordion-' + index" visible accordion="my-accordion" role="tabpanel">
                <b-card-body>
                  <b-row>
                    <b-col>
                      <b-row>
                        <h3 class="mx-auto mt-4">Informacion Anterior</h3>
                      </b-row>
                      <div v-if="documento_identidades.find((element)=>element.tipo_documento_id===temp_documento_identidad.tipo_documento_id)">
                        <b-row class="mb-2">
                          <b-form-group id="input-group-1" label="Tipo de Documento:" label-for="input-2">
                            {{documento_identidades.find((element)=>element.tipo_documento_id===temp_documento_identidad.tipo_documento_id).tipo_documento.descripcion}}
                          </b-form-group>
                        </b-row>
                        <b-row class="mb-2">
                          <b-form-group id="input-group-1" label="Numero Documento:" label-for="input-2">
                            {{documento_identidades.find((element)=>element.tipo_documento_id===temp_documento_identidad.tipo_documento_id).numero_documento}}
                          </b-form-group>
                        </b-row>
                        <b-row class="mb-2">
                          <b-form-group id="input-group-1" label="Fecha de Vencimiento:" label-for="input-2">
                            {{documento_identidades.find((element)=>element.tipo_documento_id===temp_documento_identidad.tipo_documento_id).fecha_vencimiento}}
                          </b-form-group>
                        </b-row>
                      </div>
                      <div v-else>
                        No Existe Ningunga informacion anterior que coincida con este elemento
                      </div>
                      <b-row class="border-top border-primary">
                        <h3 class="mx-auto mt-4">Informacion Nueva</h3>
                      </b-row>
                      <b-row class="mb-2">
                        <b-form-group id="input-group-1" label="Tipo de Documento:" label-for="input-2">
                          <b-form-select v-model="temp_documento_identidad.tipo_documento_id"
                            :disabled="accionTempDocumentosIdentidad[index]=='Mostrar'" class="mt-0 input" trim>
                            <option v-for="tipo_documento_identidad in tipo_documento_identidades" :key="tipo_documento_identidad.id" :value="tipo_documento_identidad.id">
                              {{ tipo_documento_identidad.descripcion }}
                            </option>
                          </b-form-select>
                        </b-form-group>
                      </b-row>
                      <b-row class="mb-2">
                        <b-form-group id="input-group-1" label="Numero Documento:" label-for="input-2">
                          <b-form-input v-model="temp_documento_identidad.numero_documento" id="input-1"
                            type="Numero Documento" placeholder="Numero Documento"
                            :readonly="accionTempDocumentosIdentidad[index]=='Mostrar'" required>
                          </b-form-input>
                        </b-form-group>
                      </b-row>
                      <b-row class="mb-2">
                        <b-form-group id="input-group-1" label="Fecha de Vencimiento 2:" label-for="input-2">
                          <b-form-input v-model="temp_documento_identidad.fecha_vencimiento" id="input-1" type="date"
                            placeholder="Fecha de Vencimiento"
                            :readonly="accionTempDocumentosIdentidad[index]=='Mostrar'" required>
                          </b-form-input>
                        </b-form-group>
                      </b-row>
                      <b-row class="justify-content-center">
                        <b-button v-if="accionTempDocumentosIdentidad[index]=='Mostrar'"
                          v-on:click="cambiarEstado(index,'Editar')" variant="warning">
                          Editar
                        </b-button>
                        <b-button v-if="accionTempDocumentosIdentidad[index]=='Editar'" variant="success"
                          @click="actualizarTempDocumemtoIdentidad(index)"
                        >
                          Actualizar
                        </b-button>
                      </b-row>
                    </b-col>
                    <b-col>
                      <iframe v-bind:src="showDocumentEspecific(temp_documento_identidad.documento_legajo)" width="100%"
                        height="800px" title="website" style="border: 10px solid black;">
                      </iframe>
                    </b-col>
                  </b-row>
                </b-card-body>
              </b-collapse>
            </b-card>
          </div>
        </b-col>
      </b-row>
    </div>
    <div class="card">
      <b-row>
        <b-col>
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
        </b-col>
      </b-row>
    </div>
  </validacion-layout>
</template>

<script>
import ValidacionLayout from "@/Layouts/ValidacionLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.dependencias.show",
  props: ["info_validacion", "info_validaciones", "info_tempDocumentoIdentidad", "documento_identidades", "tipo_documento_identidades", "persona"],
  components: {
    ValidacionLayout,
    TableCargoLaboral,
    FormCargoLaboral,
  },
  data() {
    return {
      tempInfoDocumentosIdentidad: [],
      stateDoc: false,
      urlDoc: "",
      accion: "",
      tempObservacion: {
        observacion: "",
      },
      tipo_documentos: [],
      documentoForm: [],
      institucionForm: {
        parent_id: null,
      },
      // ejemplo para los selects
      selected: null,
      options: [
        { value: null, text: 'Seleccione una opcion' }
      ],
      accionTempDocumentosIdentidad:[]
      // datapicker'
    };
  },
  created() {
      this.tempObservacion.observacion = this.info_validacion.observacion;
    this.info_tempDocumentoIdentidad.map(() => {
      this.accionTempDocumentosIdentidad.push("");
    });
    // this.documentoForm = this.info_tempDocumentoIdentidad;
    console.log("info validaciones", this.info_validaciones);
    //debugger;
    console.log("info Documento Identidad", this.info_tempDocumentoIdentidad);
    //this.showDocument();

     if (!this.info_tempDocumentoIdentidad) {
       this.accion = "Crear";
     } else {
       //this.institucionForm = {
         //nombre: this.dependencia.nombre,
         //parent_id: this.dependencia.parent_id,
         //acronimo: this.dependencia.acronimo,
         //short: this.dependencia.short,
       //};
       this.tempInfoDocumentosIdentidad = this.info_tempDocumentoIdentidad;
      this.info_tempDocumentoIdentidad.map((element, index)=>{
        this.accionTempDocumentosIdentidad[index] = "Mostrar";
      })
     }
    //this.buscarDocuTipo();
  },
  methods: {
    viewInfoAnterior(tipo_documento_id, value){
      const LastDocumento =  this.documento_identidades.find((element)=>element.tipo_documento_id===tipo_documento_id)[`${value}`];
      return LastDocumento;
    },
    cambiarEstado(index,value){
      // debugger;
      this.accionTempDocumentosIdentidad[index] = value;
      //debugger;
      //this.tempInfoDocumentosIdentidad = this.temp_info_numeros;
      this.$forceUpdate();
      // this.refreshTable();
    },
    formatter(value) {
      if (parseInt(value)) {
        return "";
      }
      return value.toUpperCase();
    },
    registrar() {
      this.$inertia.post(route("escalafon.dependencias.store"), this.institucionForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.dependencias.index"));
    },
    async buscarDocuTipo() {
      await axios
        .get(`api/docu_tipos/tipo-documentos`)
        .then(response => {
          this.tipo_documentos = response.data;
        })
        .catch(error => {
          console.log(error);
        });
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
    showDocumentEspecific(documento_legajo) {
      // console.log();
      if (documento_legajo === null) {
        return process.env.MIX_APP_URL + `api/documentos_general/show/${null}`;
      }
      return process.env.MIX_APP_URL + `api/documentos_general/show/${documento_legajo.archivo.id}`;
    },
    showDocument() {
      // console.log();
      let id_documento = this.info_tempDocumentoIdentidad[0].id;
      if (id_documento != null || id_documento != '') {
        this.stateDoc = true;
        this.urlDoc = process.env.MIX_APP_URL + `api/documentos_general/show/${id_documento}`;
      } else {
        this.stateDoc = false;
      }


      // window.open(process.env.MIX_APP_URL + `api/documentos_trabajador/show/${id_documento}`,
      //     "_blanck");
    },
    actualizarTempDocumemtoIdentidad(index) {
      //debugger;
      this.$inertia.put(route("escalafon.temp_documento_identidades.update", [this.info_tempDocumentoIdentidad[index].id]), this.tempInfoDocumentosIdentidad[index]);
      this.accionTempDocumentosIdentidad[index] = 'Mostrar';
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

.tab-content>.tab-pane {
  border: 1px solid;
  border-left: 0px none;
  border-color: #F6F6F6;
}
</style>
