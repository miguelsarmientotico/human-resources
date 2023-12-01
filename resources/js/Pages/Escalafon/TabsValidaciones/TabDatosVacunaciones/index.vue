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
              <li class="breadcrumb-item active">{{ accion }} Dependencia</li>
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
                <b-form-textarea id="textarea" v-model="tempObservacion.observacion" placeholder="Descripcion de la Observacion..." rows="3" max-rows="6">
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
              <span class="p-2 text-white d-block bg-primary">Datos de vacunacion</span>
            </b-col>
          </b-row>
          <div class="card-header" role="tablist">
            <b-card no-body class="mb-1" v-for="(temp_info_vacunacion, index) in tempInfoVacunaciones" :key="index">
              <b-card-header header-tag="header" class="p-1" role="tab">
                <b-button block v-b-toggle="'accordion-' + index" variant="info">
                  {{ temp_info_vacunacion.numero_dosis }} Dosis
                </b-button>
              </b-card-header>
              <b-collapse :id="'accordion-' + index" visible accordion="my-accordion" role="tabpanel">
                <b-card-body>
                  <b-row>
                    <b-col>
                      <b-row>
                        <h3 class="mx-auto mt-4">Informacion Anterior</h3>
                      </b-row>
                      <div
                        v-if="info_vacunaciones.find((element)=>parseInt(element.numero_dosis)===parseInt(temp_info_vacunacion.numero_dosis))">
                        <b-row class="mb-2">
                          <b-form-group id="input-group-1" label="Tipo de Vacuna:" label-for="input-2">
                            {{info_vacunaciones.find((element)=>parseInt(element.numero_dosis)===parseInt(temp_info_vacunacion.numero_dosis)).tipo_vacuna.descripcion}}
                          </b-form-group>
                        </b-row>
                        <b-row class="mb-2">
                          <b-form-group id="input-group-1" label="Numero de Dosis:" label-for="input-2">
                            {{info_vacunaciones.find((element)=>parseInt(element.numero_dosis)===parseInt(temp_info_vacunacion.numero_dosis)).numero_dosis}}
                          </b-form-group>
                        </b-row>
                        <b-row class="mb-2">
                          <b-form-group id="input-group-1" label="Fecha de Vacunacion:" label-for="input-2">
                            {{info_vacunaciones.find((element)=>parseInt(element.numero_dosis)===parseInt(temp_info_vacunacion.numero_dosis)).fecha_vacuna}}
                          </b-form-group>
                        </b-row>
                        <b-row class="mb-2">
                          <b-form-group id="input-group-1" label="Fabricante - #Lote:" label-for="input-2">
                            {{info_vacunaciones.find((element)=>parseInt(element.numero_dosis)===parseInt(temp_info_vacunacion.numero_dosis)).fabricante_lote}}
                          </b-form-group>
                        </b-row>
                        <b-row class="mb-2">
                          <b-form-group id="input-group-1" label="Lugar de Vacunacion:" label-for="input-2">
                            {{info_vacunaciones.find((element)=>parseInt(element.numero_dosis)===parseInt(temp_info_vacunacion.numero_dosis)).lugar_direccion}}
                          </b-form-group>
                        </b-row>
                      </div>
                      <div v-else>
                        No Existe Ningunga informacion anterior que coincida con este elemento
                      </div>
                      <b-row class="border-top border-dark">
                        <h3 class="mx-auto mt-4">Informacion Nueva</h3>
                      </b-row>
                      <b-row class="mb-2">
                        <b-form-group id="input-group-1" label="Tipo de Vacuna:" label-for="input-2">
                          <b-form-select v-model="temp_info_vacunacion.tipo_vacuna_id"
                            :disabled="accionTempInfoVacunaciones[index]=='Mostrar'" class="mt-0 input" trim>
                            <option v-for="tipo_vacuna in tipo_vacunas" :key="tipo_vacuna.id" :value="tipo_vacuna.id">
                              {{ tipo_vacuna.descripcion }}
                            </option>
                          </b-form-select>
                        </b-form-group>
                      </b-row>
                      <b-row class="mb-2">
                        <b-form-group id="input-group-1" label="Numero de Dosis:" label-for="input-2">
                          <b-form-select v-model="temp_info_vacunacion.numero_dosis" :options="optionNDosis"
                            :disabled="accionTempInfoVacunaciones[index]=='Mostrar'" class="mt-0 input" trim>
                          </b-form-select>
                        </b-form-group>
                      </b-row>
                      <b-row class="mb-2">
                        <b-form-group id="input-group-1" label="Fecha de Vacunacion:" label-for="input-2">
                          <b-form-input v-model="temp_info_vacunacion.fecha_vacuna" id="input-1" type="date"
                            placeholder=" Fecha de Vacunacion" :readonly="accionTempInfoVacunaciones[index]=='Mostrar'"
                            required>
                          </b-form-input>
                        </b-form-group>
                      </b-row>
                      <b-row class="mb-2">
                        <b-form-group id="input-group-1" label="Fabricante - #Lote:" label-for="input-2">
                          <b-form-input v-model="temp_info_vacunacion.fabricante_lote" id="input-1"
                            type="Numero Documento" placeholder="Fabricante Lote"
                            :readonly="accionTempInfoVacunaciones[index]=='Mostrar'" required>
                          </b-form-input>
                        </b-form-group>
                      </b-row>
                      <b-row class="mb-2">
                        <b-form-group id="input-group-1" label="Lugar de Vacunacion:" label-for="input-2">
                          <b-form-input v-model="temp_info_vacunacion.lugar_direccion" id="input-1"
                            type="Numero Documento" placeholder="Lugar de Vacunacion"
                            :readonly="accionTempInfoVacunaciones[index]=='Mostrar'" required>
                          </b-form-input>
                        </b-form-group>
                      </b-row>
                      <b-row class="justify-content-center">
                        <b-button v-if="accionTempInfoVacunaciones[index]=='Mostrar'"
                          v-on:click="cambiarEstado(index,'Editar')" variant="warning">
                          Editar
                        </b-button>
                        <b-button v-if="accionTempInfoVacunaciones[index]=='Editar'"
                          @click="actualizarTempInfoVacunacion(index)" variant="success">
                          Actualizar
                        </b-button>
                      </b-row>
                    </b-col>
                    <b-col>
                      <iframe v-bind:src="showDocumentEspecific(temp_info_vacunacion.documento_legajo)" width="100%"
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
  props: ["info_validacion","info_validaciones","temp_info_vacunaciones","info_vacunaciones", "tipo_vacunas", "persona"],
  components: {
    ValidacionLayout,
    TableCargoLaboral,
    FormCargoLaboral,
  },
  data() {
    return {
      stateDoc:false,
      urlDoc:"",
      accion: "",
      institucionForm: {
        parent_id: null,
      },
       tempObservacion: {
        observacion: "",
        id:"",
      },
      optionVacuna:[],
      // ejemplo para los selects
      optionNDosis: [
        { value: "1", text: "Primera" },
        { value: "2", text: "Segunda" },
        { value: "3", text: "Tercera" },
        { value: "4", text: "Cuarta" },
      ],
      selected: null,
      tempInfoVacunaciones: [],
      accionTempInfoVacunaciones: [],
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ]
      // datapicker'
    };
  },
  created() {
    this.tempInfoVacunaciones = [...this.temp_info_vacunaciones];
    this.tempObservacion.observacion = this.info_validacion.observacion;
    this.tempInfoVacunaciones.map(()=>{
      this.accionTempInfoVacunaciones.push("Mostrar");
    })
  },
  methods: {
     cambiarEstado(index,value){
      // debugger;
      this.accionTempInfoVacunaciones[index] = value;
      this.$forceUpdate();
      // this.refreshTable();
    },
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    registrar() {
      this.$inertia.post(route("escalafon.dependencias.store"), this.institucionForm);
    },
    actualizarTempInfoVacunacion(index) {
      this.$inertia.put(route("escalafon.temp_info_vacunas.update", [this.temp_info_vacunaciones[index].id]), this.tempInfoVacunaciones[index]);
      this.accionTempInfoVacunaciones[index] = 'Mostrar';
    },
    cancelar() {
      this.$inertia.get(route("escalafon.dependencias.index"));
    },   
    async buscarTipoVacuna() {
      await axios
        .get(`api/vacu_tipos/tipo-vacunas`)
        .then((response) => {
          this.optionVacuna = response.data;
        })
        .catch((error) => {
          console.log(error);
        });
    },
    showDocument() {
      // console.log();
      let id_documento =  this.infoVacuna[0].persona_id;
      if(id_documento!=null || id_documento!=''){
        this.stateDoc=true;
        this.urlDoc= process.env.MIX_APP_URL + `api/vacunas_trabajador/show/${id_documento}`;
        console.log(this.urlDoc);
      }else{
        this.stateDoc=false;
      }
    },
    showDocumentEspecific(documento_legajo) {
      // console.log();
      if (documento_legajo === null) {
        return process.env.MIX_APP_URL + `api/documentos_general/show/${null}`;
      }
      return process.env.MIX_APP_URL + `api/documentos_general/show/${documento_legajo.archivo.id}`;
    },
    cambiar_observacion() {
      this.tempObservacion.id=this.info_validacion.id;
      axios.post(route("escalafon.cambiar_observacion"), this.tempObservacion);
      this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 2);
    },
    completo() {
      this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 1);
    },
    incompleto() {
      this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 2);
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