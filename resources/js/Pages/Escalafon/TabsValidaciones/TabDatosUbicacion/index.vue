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
                <b-col v-if="form.paisN == 'PERU'">
                  <b-form-group id="input-group-22" label="Departamento:" label-for="input-22"
                  :state="validar_departamentoN"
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
                <b-col v-if="form.paisN == 'PERU'">
                  <b-form-group id="input-group-23" label="Provincia:" label-for="input-23"
                  :state="validar_provinciaN"
                  class="label"
                  invalid-feedback="Indique provincia">
                      <v-select
                        v-model="form.provinciaN"
                        :options="optionProvinciaN"
                        label="text"
                        value="value"
                        :reduce="(provincia) => provincia.value"
                        placeholder="Búsqueda por nombre de provincia"
                        :disabled="accion == 'Mostrar'"
                        class="mt-0 input"
                        size="lg"
                        style="border-radius:8px; $text-field-padding: 8px 0 8px !default;"
                        trim
                      />
                  </b-form-group>
              </b-col>
                 <b-col v-if="form.paisN == 'PERU'">
                  <b-form-group id="input-group-24" label="Distrito:" label-for="input-24"
                  :state="validar_distritoN"
                  class="label"
                  invalid-feedback="Indique distrito">
                      <v-select
                        v-model="form_nacimiento.ubigeo_id"
                        :options="optionDistritoN"
                        label= "text"
                        value="value"
                        :reduce="(distrito) => distrito.value"
                        placeholder="Búsqueda por nombre de distrito"
                        :disabled="accion == 'Mostrar'"
                        class="mt-0 input"
                        size="lg"
                        style="border-radius:8px;"
                        trim
                      />
                  </b-form-group>
              </b-col>                                           
              </b-row>
              <!-- <b-row>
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
              </b-row>                                                                                  -->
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
                  <b-form-group id="input-group-21" label="País:" label-for="input-21"
                    style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
                    >
                      <v-select
                        v-model="form.paisDA"
                        :options="optionPais"
                        label="text"
                        value="value"
                        :reduce="(pais) => pais.value"
                        placeholder="Búsqueda por nombre de país"
                        :disabled="accion == 'Mostrar'"
                        class="mt-0 input"
                        style="border-radius:8px;"
                        trim
                      />
                  </b-form-group>              
                </b-col>
                <b-col v-if="form.paisDA == 'PERU'" >
                   <b-form-group id="input-group-22" label="Departamento:" label-for="input-22"
                    :state="validar_departamentoDA"
                    class="label"
                    invalid-feedback="Indique departamento">
                      <v-select
                        v-model="form.departamentoDA"
                        :options="optionDepartamentoDA"
                        label="text"
                        value="value"
                        :reduce="(departamento) => departamento.value"
                        placeholder="Búsqueda por nombre de departamento"
                        :disabled="accion == 'Mostrar'"
                        class="mt-0 input"
                        size="sm"
                        style="border-radius:8px;"
                        trim
                      />
                  </b-form-group>
                </b-col>                                             
              </b-row>
             <b-row>
              <b-col v-if="form.paisDA == 'PERU'">
                <b-form-group id="input-group-23" label="Provincia:" label-for="input-23"
                  :state="validar_provinciaDA"
                  class="label"
                  invalid-feedback="Indique provincia">
                    <v-select
                      v-model="form.provinciaDA"
                      :options="optionProvinciaDA"
                      label="text"
                      value="value"
                      :reduce="(provincia) => provincia.value"
                      placeholder="Búsqueda por nombre de provincia"
                      :disabled="accion == 'Mostrar'"
                      class="mt-0 input"
                      size="sm"
                      style="border-radius:8px;"
                      trim
                    />
                </b-form-group>
              </b-col>
              <b-col v-if="form.paisDA == 'PERU'">
                <b-form-group id="input-group-24" label="Distrito:" label-for="input-24"
                  :state="validar_distritoDA"
                  class="label"
                  invalid-feedback="Indique distrito">
                    <v-select
                      v-model="form_direccion.ubigeo_id"
                      :options="optionDistritoDA"
                      label="text"
                      value="value"
                      :reduce="(distrito) => distrito.value"
                      placeholder="Búsqueda por nombre de distrito"
                      :disabled="accion == 'Mostrar'"
                      class="mt-0 input"
                      size="sm"
                      style="border-radius:8px;"
                      trim
                    />
                </b-form-group>
              </b-col>
            1</b-row>
              <b-row>
                <b-col>
                 <b-form-group id="input-group-25" label="Dirección:" label-for="input-25"
                  :state="validar_direccionDA"
                  class="label"
                  invalid-feedback="Indique dirección">
                    <b-form-input
                    id="input-25"
                    v-model="form_direccion.direccion"
                    placeholder="Ingrese dirección"
                    :formatter="formatter"
                    :readonly="accion == 'Mostrar'" 
                    autocomplete="off"
                    class="input"
                    trim
                    ></b-form-input>
                </b-form-group>               
                </b-col>
                <b-col>
                    <b-form-group id="input-group-26" label="Referencia:" label-for="input-26"
                      :state="validar_referenciaDA"
                      class="label"
                      invalid-feedback="Indique referencia">
                        <b-form-input
                        id="input-26"
                        v-model="form_direccion.referencia"
                        placeholder="Ingrese referencia"
                        autocomplete="off"
                        :formatter="formatter"
                        :readonly="accion == 'Mostrar'"
                        class="input"
                        trim
                        ></b-form-input>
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
              <b-form-group id="input-group-21" label="País:" label-for="input-21"
                  style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
                  >
                  <v-select
                    v-model="form.paisDNI"
                    :options="optionPais"
                    label="text"
                    value="value"
                    :reduce="(pais) => pais.value"
                    placeholder="Búsqueda por nombre de país"
                    :disabled="accion == 'Mostrar'"
                    class="mt-0 input"
                    style="border-radius:8px;"
                    trim
                  />
          </b-form-group>             
                </b-col>
                <b-col v-if="form.paisDNI == 'PERU'">
                   <b-form-group id="input-group-22" label="Departamento:" label-for="input-22"
                      :state="validar_departamentoDNI"
                      class="label"
                      invalid-feedback="Indique departamento">
                        <!-- <b-form-select 
                          v-model="form.departamentoDNI" 
                          :options="optionDepartamentoDNI"
                          :disabled="accion == 'Mostrar'" 
                          class="mt-0 input"
                          trim
                          >
                          <template v-slot:first>
                            <option :value="null" disabled>Seleccione departamento</option>
                          </template>
                        </b-form-select> -->
                        <v-select
                          v-model="form.departamentoDNI"
                          :options="optionDepartamentoDNI"
                          label="text"
                          value="value"
                          :reduce="(departamento) => departamento.value"
                          placeholder="Búsqueda por nombre de departamento"
                          :disabled="accion == 'Mostrar'"
                          class="mt-0 input"
                          size="sm"
                          style="border-radius:8px;"
                          trim
                        />
                    </b-form-group>
                </b-col>                                             
              </b-row>
              <b-row>
                 <b-col v-if="form.paisDNI == 'PERU'">
                  <b-form-group id="input-group-23" label="Provincia:" label-for="input-23"
                    :state="validar_provinciaDNI"
                    class="label"
                    invalid-feedback="Indique provincia">
                      <!-- <b-form-select 
                        v-model="form.provinciaDNI" 
                        :options="optionProvinciaDNI"
                        :disabled="accion == 'Mostrar'" 
                        class="mt-0 input"
                        trim
                        >
                        <template v-slot:first>
                          <option :value="null" disabled>Seleccione provincia</option>
                        </template>
                      </b-form-select> -->
                      <v-select
                        v-model="form.provinciaDNI"
                        :options="optionProvinciaDNI"
                        label="text"
                        value="value"
                        :reduce="(provincia) => provincia.value"
                        placeholder="Búsqueda por nombre de provincia"
                        :disabled="accion == 'Mostrar'"
                        class="mt-0 input"
                        size="sm"
                        style="border-radius:8px;"
                        trim
                      />
                  </b-form-group>
                </b-col>
                      <b-col v-if="form.paisDNI == 'PERU'">
                        <b-form-group id="input-group-24" label="Distrito:" label-for="input-24"
                          :state="validar_distritoDNI"
                          class="label"
                          invalid-feedback="Indique distrito">
                            <!-- <b-form-select 
                              v-model="form_dni.ubigeo_id" 
                              :options="optionDistritoDNI"
                              :disabled="accion == 'Mostrar'" 
                              class="mt-0 input"
                              trim
                              >
                              <template v-slot:first>
                                <option :value="null" disabled>Seleccione distrito</option>
                              </template>
                            </b-form-select> -->
                            <v-select
                              v-model="form_dni.ubigeo_id"
                              :options="optionDistritoDNI"
                              label="text"
                              value="value"
                              :reduce="(distrito) => distrito.value"
                              placeholder="Búsqueda por nombre de distrito"
                              :disabled="accion == 'Mostrar'"
                              class="mt-0 input"
                              size="sm"
                              style="border-radius:8px;"
                              trim
                            />
                        </b-form-group>
                    </b-col>                                            
              </b-row>
              <b-row>
                  <b-col>
                    <b-form-group id="input-group-25" label="Dirección:" label-for="input-25"
                      :state="validar_direccionDNI"
                      class="label"
                      invalid-feedback="Indique dirección">
                        <b-form-input
                        id="input-25"
                        v-model="form_dni.direccion"
                        placeholder="Ingrese dirección"
                        :readonly="accion == 'Mostrar'" 
                        :formatter="formatter"
                        class="input"
                        autocomplete="off"
                        trim
                        ></b-form-input>
                    </b-form-group>
                  </b-col>
               <b-col>
                  <b-form-group id="input-group-26" label="Referencia:" label-for="input-26"
                    :state="validar_referenciaDNI"
                    class="label"
                    invalid-feedback="Indique referencia">
                      <b-form-input
                      id="input-26"
                      v-model="form_dni.referencia"
                      placeholder="Ingrese referencia"
                      class="input"
                      :readonly="accion == 'Mostrar'" 
                      autocomplete="off"
                      trim
                      :formatter="formatter"
                      ></b-form-input>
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
                <b-button variant="success" @click="completo">Completo</b-button>
              </b-col>
              <b-col>
                <b-button variant="danger" @click="incompleto">Incompleto</b-button>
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
  props: ["validacion", "info_validacion", "info_validaciones","temp_direccion_N","temp_direccion_U","temp_direccion_D","ubicaciones"],
  components: {
    ValidacionLayout,
    TableCargoLaboral,
    FormCargoLaboral,
  },
  data() {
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
    this.tempObservacion.observacion = this.info_validacion.observacion;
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
  computed: {
    // NACIMIENTOS
    validar_departamentoN(){
      return (this.state_registro && this.form.departamentoN == null) ?  false : true;
    },
    validar_provinciaN(){
      return (this.state_registro && this.form.provinciaN == null) ?  false : true;
    },
    validar_distritoN(){
      return (this.state_registro && this.form_nacimiento.ubigeo_id == null) ?  false : true;
    },
    validar_direccionN(){
      if(this.state_registro)
        return (this.form_nacimiento.direccion == null) ? false : this.form_nacimiento.direccion.length > 0 && this.form_nacimiento.direccion.length < 251;
      return (this.form_nacimiento.direccion == null) ? null : this.form_nacimiento.direccion.length > 0 && this.form_nacimiento.direccion.length < 251;
    },
    validar_referenciaN(){
      if(this.state_registro)
        return (this.form_nacimiento.referencia == null) ? false : this.form_nacimiento.referencia.length > 0 && this.form_nacimiento.referencia.length < 251;
      return (this.form_nacimiento.referencia == null) ? null : this.form_nacimiento.referencia.length > 0 && this.form_nacimiento.referencia.length < 251;
    },

    // DIRECCION ACTUAL
    validar_departamentoDA(){
      return (this.state_registro && this.form.departamentoDA == null) ?  false : true;
    },
    validar_provinciaDA(){
      return (this.state_registro && this.form.provinciaDA == null) ?  false : true;
    },
    validar_distritoDA(){
      return (this.state_registro && this.form_direccion.ubigeo_id == null) ?  false : true;
    },
    validar_direccionDA(){
      if(this.state_registro)
        return (this.form_direccion.direccion == null) ? false : this.form_direccion.direccion.length > 0 && this.form_direccion.direccion.length < 251;
      return (this.form_direccion.direccion == null) ? null : this.form_direccion.direccion.length > 0 && this.form_direccion.direccion.length < 251;
    },
    validar_referenciaDA(){
      if(this.state_registro)
        return (this.form_direccion.referencia == null) ? false : this.form_direccion.referencia.length > 0 && this.form_direccion.referencia.length < 251;
      return (this.form_direccion.referencia == null) ? null : this.form_direccion.referencia.length > 0 && this.form_direccion.referencia.length < 251;
    },

    // DNI
    validar_departamentoDNI(){
      return (this.state_registro && this.form.departamentoDNI == null) ?  false : true;
    },
    validar_provinciaDNI(){
      return (this.state_registro && this.form.provinciaDNI == null) ?  false : true;
    },
    validar_distritoDNI(){
      return (this.state_registro && this.form_dni.ubigeo_id == null) ?  false : true;
    },
    validar_direccionDNI(){
      if(this.state_registro)
        return (this.form_dni.direccion == null) ? false : this.form_dni.direccion.length > 0 && this.form_dni.direccion.length < 251;
      return (this.form_dni.direccion == null) ? null : this.form_dni.direccion.length > 0 && this.form_dni.direccion.length < 251;
    },
    validar_referenciaDNI(){
      if(this.state_registro)
        return (this.form_dni.referencia == null) ? false : this.form_dni.referencia.length > 0 && this.form_dni.referencia.length < 251;
      return (this.form_dni.referencia == null) ? null : this.form_dni.referencia.length > 0 && this.form_dni.referencia.length < 251;
    },
  },
  methods: {

    validar(){
      this.state_registro = true;

      if(this.form.paisN == 'PERU'){
        if(this.validar_departamentoN == false || this.validar_provinciaN == false || this.validar_distritoN == false)
          return;
      }

      if(this.form.paisDA == 'PERU'){
        if(this.validar_departamentoDA == false || this.validar_provinciaDA == false || this.validar_distritoDA == false)
          return;
      }

      if(this.form.paisDNI == 'PERU'){
        if(this.validar_departamentoDNI == false || this.validar_provinciaDNI == false || this.validar_distritoDNI == false)
          return;
      }

      if(this.validar_direccionN == false || this.validar_referenciaN == false ||
        this.validar_direccionDA == false || this.validar_referenciaDA == false ||
        this.validar_direccionDNI == false || this.validar_referenciaDNI == false)
          return;

      if(this.accion == "Crear")
        this.registrar();
      else if(this.accion == "Editar")
        this.actualizar();
    },
    formatter (value) {
      return String(value).substring(0,250).toUpperCase();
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
