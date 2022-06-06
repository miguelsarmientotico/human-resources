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
                  <!-- <b-form-group id="input-group-1" label="Pais:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Pais"
                    placeholder="Pais"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group>                  -->
                <b-form-group id="input-group-21" label="País:" label-for="input-21"
                style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
                >
                  <v-select
                    v-model="form.paisN"
                    :options="optionPais"
                    label="text"
                    value="value"
                    :reduce="(pais) => pais.value"
                    placeholder="Búsqueda por nombre de país"
                    :disabled="accion == 'Mostrar'"
                    class="mt-0 input"
                    size="lg"
                    style="border-radius:8px;"
                    trim
                  />
                </b-form-group>
                </b-col>
                <b-col>
                  <!-- <b-form-group id="input-group-1" label="Departamento:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Departamento"
                    placeholder="Departamento"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group> -->
                <b-form-group id="input-group-22" label="Departamento:" label-for="input-22"
                class="label"
                invalid-feedback="Indique departamento">
                    <v-select
                      v-model="form.departamentoN"
                      :options="optionDepartamentoN"
                      label="text"
                      value="value"
                      :reduce="(departamento) => departamento.value"
                      placeholder="Búsqueda por nombre de departamento"
                      :disabled="accion == 'Mostrar'"
                      class="mt-0 input"
                      size="lg"
                      style="border-radius:8px;"
                      trim
                    />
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
  props: ["info_validaciones","temp_direccion_N","temp_direccion_U","temp_direccion_D","ubicaciones"],
  components: {
    ValidacionLayout,
    TableCargoLaboral,
    FormCargoLaboral,
  },
  data() {
    return {
      accion: "",
      institucionForm: {
        parent_id: null,
      },

      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ],
      // datapicker'
      optionPais:[],
      form_nacimiento: {
        ubigeo_id: null,
        direccion: "No Disponible",
        referencia: "No Disponible",
        tipo: 'N',
        persona_id: this.persona_id,
      },

      form_direccion: {
        ubigeo_id: null,
        direccion: null,
        referencia: null,
        tipo: 'U',
        persona_id: this.persona_id,
      },

      form_dni: {
        ubigeo_id: null,
        direccion: null,
        referencia: null,
        tipo: 'D',
        persona_id: this.persona_id,
      },
      form: {
        paisN: "PERU",
        departamentoN: null,
        provinciaN: null,

        paisDA: "PERU",
        departamentoDA: null,
        provinciaDA: null,

        paisDNI: "PERU",
        departamentoDNI: null,
        provinciaDNI: null,
      },
      optionPais:[],

      optionDepartamentoN:[],
      optionDepartamentoDA:[],
      optionDepartamentoDNI:[],

      optionProvinciaN:[],
      optionProvinciaDA:[],
      optionProvinciaDNI:[],

      optionDistritoN: [],
      optionDistritoDA: [],
      optionDistritoDNI: [],
      state_registro: false,
    };
    
  },
  created() {
    // if (!this.dependencia || !this.dependencia.id) {
    //   this.accion = "Crear";
    // } else {
    //   this.institucionForm = {
    //     nombre: this.dependencia.nombre,
    //     parent_id: this.dependencia.parent_id,
    //     acronimo: this.dependencia.acronimo,
    //     short: this.dependencia.short,
    //   };

    //   this.accion = "Mostrar";
    // }
    console.log(this.ubicaciones);
    for (let u of this.ubicaciones) {
      console.log(u.tipo);
        switch (u.tipo) {
          case "N":
            this.form_nacimiento = {
              ubigeo_id: u.ubigeo_id,
              direccion: u.direccion,
              referencia: u.referencia,
              tipo: 'N',
              persona_id: this.persona_id,
            }
            this.form.paisN = u.pais;
            console.log("paiss " +u.pais);
            this.form.departamentoN = u.departamento;
            this.form.provinciaN = u.provincia;
            
            break;
          case "U": 
            this.form_direccion = {
              ubigeo_id: u.ubigeo_id,
              direccion: u.direccion,
              referencia: u.referencia,
              tipo: 'U',
              persona_id: this.persona_id,
            }
            this.form.paisDA = u.pais;
            this.form.departamentoDA = u.departamento;
            this.form.provinciaDA = u.provincia;
            break;
          case "D":
            this.form_dni = {
              ubigeo_id: u.ubigeo_id,
              direccion: u.direccion,
              referencia: u.referencia,
              tipo: 'D',
              persona_id: this.persona_id,
            }
            this.form.paisDNI = u.pais;
            this.form.departamentoDNI = u.departamento;
            this.form.provinciaDNI = u.provincia;
            break;
        }
      }
    this.loadPaises();
    this.loadDepartamentos();
  },
  watch: {
    "form.departamentoN" (val) {
      if (val != null) {
        this.loadProvinciasN(val);
        if(this.accion == 'Crear' || this.accion == 'Editar'){
          this.form.provinciaN = null;
          this.form_nacimiento.ubigeo_id = null;
        }
      }
    },
    "form.departamentoDA" (val) {
      if (val != null) {
        this.loadProvinciasDA(val);
        if(this.accion == 'Crear' || this.accion == 'Editar'){
          this.form.provinciaDA = null;
          this.form_direccion.ubigeo_id = null;
        }
      }
    },
    "form.departamentoDNI" (val) {
      if (val != null) {
        this.loadProvinciasDNI(val);
        if(this.accion == 'Crear' || this.accion == 'Editar'){
          this.form.provinciaDNI = null;
          this.form_dni.ubigeo_id = null;
        }
      }
    },
    "form.provinciaN" (val) {
      if (val != null) {
        this.loadDistritosN(val);
        if(this.accion == 'Crear' || this.accion == 'Editar'){
          this.form_nacimiento.ubigeo_id = null;
        }
      }
    },
    "form.provinciaDA" (val) {
      if (val != null) {
        this.loadDistritosDA(val);
        if(this.accion == 'Crear' || this.accion == 'Editar'){
          this.form_direccion.ubigeo_id = null;
        }
      }
    },
    "form.provinciaDNI" (val) {
      if (val != null) {
        this.loadDistritosDNI(val);
        if(this.accion == 'Crear' || this.accion == 'Editar'){
          this.form_dni.ubigeo_id = null;
        }
      }
    },
    "form.paisN" (val) {
      if (this.form.paisN != "PERU") {
        if(this.optionPais.length){
          var found = this.optionPais.find((element) => element.value == this.form.paisN);
          this.form_nacimiento.ubigeo_id = found.id;
        }
      } else {
        this.form.departamentoN = null;
        this.form.provinciaN = null;
        this.form_nacimiento.ubigeo_id = null;
      }
    },
    "form.paisDA" (val) {
      if (this.form.paisDA != "PERU") {
        if(this.optionPais.length){
          var found = this.optionPais.find((element) => element.value == this.form.paisDA);
          this.form_direccion.ubigeo_id = found.id;
        }
      } else {
        this.form.departamentoDA = null;
        this.form.provinciaDA = null;
        this.form_direccion.ubigeo_id = null;
      }
    },
    "form.paisDNI" (val) {
      if (this.form.paisDNI != "PERU") {
        if(this.optionPais.length){
          var found = this.optionPais.find((element) => element.value == this.form.paisDNI);
          this.form_dni.ubigeo_id = found.id;
        }
      } else {
        this.form.departamentoDNI = null;
        this.form.provinciaDNI = null;
        this.form_dni.ubigeo_id = null;
      }
    },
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
    async loadPaises() {
      await axios
        .get(`api/ubigeos/paises`)
        .then(response => {
          this.optionPais = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
        async loadDepartamentos() {
      await axios
        .get(`api/ubigeos/departamentos`)
        .then(response => {
          this.optionDepartamentoN = response.data;
          this.optionDepartamentoDA = response.data;
          this.optionDepartamentoDNI = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadProvinciasN(departamento_id) {
      await axios
        .get(`api/ubigeos/${departamento_id}/provincias`)
        .then(response => {
          this.optionProvinciaN = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadProvinciasDA(departamento_id) {
      await axios
        .get(`api/ubigeos/${departamento_id}/provincias`)
        .then(response => {
          this.optionProvinciaDA = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadProvinciasDNI(departamento_id) {
      await axios
        .get(`api/ubigeos/${departamento_id}/provincias`)
        .then(response => {
          this.optionProvinciaDNI = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadDistritosN(provincia_id) {
      await axios
        .get(`api/ubigeos/${provincia_id}/distritos`)
        .then(response => {
          this.optionDistritoN = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadDistritosDA(provincia_id) {
      await axios
        .get(`api/ubigeos/${provincia_id}/distritos`)
        .then(response => {
          this.optionDistritoDA = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadDistritosDNI(provincia_id) {
      await axios
        .get(`api/ubigeos/${provincia_id}/distritos`)
        .then(response => {
          this.optionDistritoDNI = response.data;
        })
        .catch(error => {
          console.log(error);
        });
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
