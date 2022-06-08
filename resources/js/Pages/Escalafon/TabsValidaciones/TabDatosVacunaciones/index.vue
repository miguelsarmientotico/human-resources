<template>
  <validacion-layout :info_validaciones="info_validaciones">
    <div class="card">
      <div class="card-header">
        <b-row>
          <b-col>
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <inertia-link :href="route('escalafon.dependencias.index')">Inicio</inertia-link>
              </li>
              <li class="breadcrumb-item">
                <inertia-link :href="route('escalafon.dependencias.index')">Lista de Dependencias</inertia-link>
              </li>
              <li class="breadcrumb-item active">{{ accion }} Dependencia</li>
            </ol>
          </b-col>
        </b-row>
        <b-row>
          <b-col cols="auto" class="p-3 mr-auto">
            <b-button variant="warning" v-b-modal.modal-observacion>
              Observacion <b-icon icon="plus-circle"></b-icon>
              </b-button>
            <b-modal id="modal-observacion" size="xl" centered title="Observaciones">
              <p class="my-4">
                <b-form-textarea
                  id="textarea"
                  placeholder="Descripcion de la Obsernacion..."
                  rows="3"
                  max-rows="6"
                ></b-form-textarea>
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
        <b-row>
          <b-col>
            <b-row class="text-center">
              <b-col>
                <span class="p-2 text-white d-block bg-dark">Informacion del Vacuna</span>
              </b-col>
            </b-row>
            <div class="card-header" v-for="(original, i) in infoVacuna" :key="i">
              <b-row
              >
                <b-col>
                  <b-form-group label="Tipo de Vacuna:" class="label" label-size="sm">
                    <b-form-select
                    size="sm"
                    v-model="original.tipo_vacuna_id"   
                    :options="optionVacuna"                  
                    :disabled="accion == 'Mostrar'"
                    class="mt-0 input"
                    trim              
                    >
                    </b-form-select>
                  </b-form-group>                 
                </b-col>
                <b-col>
                  <b-form-group
                    label-size="sm" label="Número de Dosis:" class="label"
                    >
                      <b-form-select
                        size="sm"
                        v-model="original.numero_dosis"
                        class="input mt-0"
                        :options="optionNDosis"
                        trim
                        :disabled="accion == 'Mostrar'"
                      >
                      </b-form-select>
                    </b-form-group>
                </b-col>                             
              </b-row>
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Fecha de Vacunacion:" label-for="input-2"
                  label-size="sm"
                  >
                    <b-form-input
                    v-model="original.fecha_vacuna"
                    type= "date"
                    placeholder="Fecha de Vacunacion"
                    :readonly="accion == 'Mostrar'"
                    size="sm"
                    class="mb-2 input"
                    locale="es-ES"
                    :date-format-options="{
                      year: 'numeric',
                      month: 'numeric',
                      day: 'numeric',
                    }"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Fabricante - #Lote:" label-for="input-2"
                    label-size="sm"
                  >
                    <b-form-input
                    size="sm"
                    v-model="original.fabricante_lote"
                    placeholder="Fabricante - #Lote"
                    :readonly="accion == 'Mostrar'"
                    required   
                    class="input"          
                    trim       
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                             
              </b-row>
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Lugar de Vacunacion:" label-for="input-2"
                  label-size="sm"
                  >
                    <b-form-input
                    v-model="original.lugar_direccion"
                    :readonly="accion == 'Mostrar'"
                    placeholder="Ingrese el lugar de Vacunacion"
                    size="sm"
                    class="input"
                    required     
                    trim               
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                          
              </b-row>                           
            </div>
          </b-col>
          <b-col>
            <b-row class="text-center">
              <b-col>
                <span class="p-2 text-white d-block bg-dark">Visor de Informacion</span>
              </b-col>
            </b-row>
            <div class="card-header" role="tablist">
             <b-card no-body class="mb-1">
               <b-card-header header-tag="header" class="p-1" role="tab">
                 <b-button block v-b-toggle.accordion-1 variant="info">Informacion Almacenada del Trabajador</b-button>
               </b-card-header>
              <b-collapse id="accordion-1" visible accordion="my-accordion" role="tabpanel">
                <b-card-body>
                  <b-card-text>Informacion Antigua del Usuario</b-card-text>
                </b-card-body>
              </b-collapse>
             </b-card>

            <b-card no-body class="mb-1">
               <b-card-header header-tag="header" class="p-1" role="tab">
                 <b-button block v-b-toggle.accordion-2 variant="info">Documento 1</b-button>
               </b-card-header>
              <b-collapse id="accordion-2" visible accordion="my-accordion" role="tabpanel">
                <b-card-body>
                  <b-card-text>
                    <div  v-if="stateDoc === true">
                        <iframe v-bind:src="urlDoc" width="100%" height="800px"
                        title="website" style="border: 10px solid black;">
                        </iframe>
                    </div>
                    <div v-else>
                        No existe Documento
                    </div>
                 
                  </b-card-text>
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
                <b-button variant="warning">Editar</b-button>
              </b-col>
              <b-col>
                <b-button variant="success">Completo</b-button>
              </b-col>
              <b-col>
                <b-button variant="danger">Incompleto</b-button>
              </b-col>
            </b-row>
          </div>
        </b-col>
        <b-col>     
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
  props: ["info_validacion","info_validaciones","info_tempInfoVacunacion","infoVacuna"],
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
      stateDoc:false,
      urlDoc:"",
      accion: "",
      institucionForm: {
        parent_id: null,
      },
      optionVacuna:[],
      // ejemplo para los selects
      optionNDosis: [
        { value: "1  ", text: "Primera" },
        { value: "2", text: "Segunda" },
        { value: "3", text: "Tercera" },
      ],
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ]
      // datapicker'
    };
  },
  created() {
    console.log("info_validacion", this.info_validacion);
    console.log("info_validaciones", this.info_validaciones);
    console.log("info_tempInfoVacunacion", this.info_tempInfoVacunacion);
    console.log("infoVacuna", this.infoVacuna);
    this.showDocument();
    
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
    this.buscarTipoVacuna();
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