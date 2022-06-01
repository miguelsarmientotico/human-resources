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
                <span class="p-2 text-white d-block bg-dark">Direccion de Nacimiento</span>
              </b-col>
            </b-row>
            <div class="card-header">
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Pais:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Pais"
                    placeholder="Pais"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>                 
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Departamento:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Departamento"
                    placeholder="Departamento"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                                             
              </b-row>
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Provincia:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Provincia"
                    placeholder="Provincia"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>                 
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Distrito:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Distrito"
                    placeholder="Distrito"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                                             
              </b-row>
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Direccion:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Direccion"
                    placeholder="Direccion"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>                 
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Referencia:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Referencia"
                    placeholder="Referencia"
                    required                    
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
                  <b-card-text>Informacion de PDF</b-card-text>
                </b-card-body>
              </b-collapse>
             </b-card>
            </div>
          </b-col>
        </b-row>       
        <b-row>
          <b-col>
            <b-row class="text-center">
              <b-col>
                <span class="p-2 text-white d-block bg-dark">Direccion del Domicilio Actual</span>
              </b-col>
            </b-row>
            <div class="card-header">
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Pais:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Pais"
                    placeholder="Pais"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>                 
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Departamento:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Departamento"
                    placeholder="Departamento"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                                             
              </b-row>
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Provincia:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Provincia"
                    placeholder="Provincia"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>                 
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Distrito:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Distrito"
                    placeholder="Distrito"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                                             
              </b-row>
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Direccion:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Direccion"
                    placeholder="Direccion"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>                 
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Referencia:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Referencia"
                    placeholder="Referencia"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                                             
              </b-row>                                                                                 
            </div>
          </b-col>
          <b-col>
          </b-col>        
        </b-row>
        <b-row>
          <b-col>
            <b-row class="text-center">
              <b-col>
                <span class="p-2 text-white d-block bg-dark">Direccion que registra en su DNI</span>
              </b-col>
            </b-row>
            <div class="card-header">
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Pais:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Pais"
                    placeholder="Pais"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>                 
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Departamento:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Departamento"
                    placeholder="Departamento"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                                             
              </b-row>
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Provincia:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Provincia"
                    placeholder="Provincia"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>                 
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Distrito:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Distrito"
                    placeholder="Distrito"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                                             
              </b-row>
              <b-row>
                <b-col>
                  <b-form-group id="input-group-1" label="Direccion:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Direccion"
                    placeholder="Direccion"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>                 
                </b-col>
                <b-col>
                  <b-form-group id="input-group-1" label="Referencia:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Referencia"
                    placeholder="Referencia"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>
                </b-col>                                             
              </b-row>                                                                                 
            </div>
          </b-col>
          <b-col>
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
  props: ["info_validaciones"],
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
    cancelar() {
      this.$inertia.get(route("escalafon.dependencias.index"));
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
