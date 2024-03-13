<template>
  <div>
    <b-container >
      <div v-if="this.is_loading == false" class="text-center d-flex justify-content-center">
        <b-spinner
          variant="danger"
          size="lg"
        ></b-spinner>
      </div>
      <!-- <b-alert v-if="this.observaciones != 'S/O'" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación: </b>{{ this.observaciones }} </b-alert> -->
      <b-card v-if="this.is_loading == true"
        style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
        border-variant="secondary"
        header="Dirección que registra en su Documento de Identidad"
        header-bg-variant="secondary"
        header-text-variant="white"
      >
      <!-- <h5 style="color: #64001D;">Dirección que registra en su DNI:</h5> -->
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
              v-b-tooltip.hover title="Especifique la direccion registrada en su Documento de Identidad"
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
              v-b-tooltip.hover title="Especifique una referencia de su direccion"
              ></b-form-input>
          </b-form-group>
        </b-col>
      </b-row>
      </b-card>
    </b-container>
    <b-container fluid>
      <b-card
        style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
        border-variant="secondary"
        header="Dirección del domicilio actual"
        header-bg-variant="secondary"
        header-text-variant="white"
      >
      <!-- <h5 style="color: #64001D;">Dirección del domicilio actual:</h5> -->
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
        <b-col v-if="form.paisDA == 'PERU'">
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
      </b-row>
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
              v-b-tooltip.hover title="Especifique la direccion de su domicilio actual"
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
              v-b-tooltip.hover title="Especifique la una referencia a su direccion"
              ></b-form-input>
          </b-form-group>
        </b-col>
      </b-row>
      </b-card>
    </b-container>
    <b-container fluid>
      <b-card 
        style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
        border-variant="secondary"
        header="Lugar de nacimiento"
        header-bg-variant="secondary"
        header-text-variant="white"
      >
        <!-- <h5 style="color: #64001D;">Dirección de nacimiento:</h5> -->
            <b-row>
              <b-col>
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
                <b-form-group id="input-group-25" label="Dirección:" label-for="input-25"
                  :state="validar_direccionN"
                  class="label"                                  
                  invalid-feedback="Indique dirección">
                    <b-form-input
                    id="input-25"
                    v-model="form_nacimiento.direccion"
                    placeholder="Ingrese dirección"
                    autocomplete="off"
                    :formatter="formatter"
                    :readonly="accion == 'Mostrar'"
                    class="input"
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-26" label="Referencia:" label-for="input-26"
                  :state="validar_referenciaN"
                  class="label"                                  
                  invalid-feedback="Indique referencia">
                    <b-form-input
                    id="input-26"
                    v-model="form_nacimiento.referencia"
                    placeholder="Ingrese referencia"
                    autocomplete="off"
                    :formatter="formatter"
                    :readonly="accion == 'Mostrar'" 
                    class="input"
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row> -->
    </b-card>
    </b-container>
    <b-container>
      <!-- <b-card> -->
        <!-- <div v-if="accion != 'Mostrar'">
          <b-form-group
            :state="validar_declaracion_jurada"
            invalid-feedback="Debe Aceptar los Términos y Condiciones"
            class="text-center"               
            >
            <b-alert show variant="primary" class="text-left border rounded y m-3 p-3" size="sm">
              <b-form-checkbox  v-model="form.desclaracion_jurada" size="sm" style="font-size: 14px; font-family: 'Poppins',
              'Arial', 'Helvetica Neue', sans-serif; display: -webkit-box; -webkit-line-clamp: 2 !important;-webkit-box-orient: horizontal;
              "><b>Importante: </b>Todos los datos consignados en este formulario, serán considerados con carácter de Declaración Jurada. Los datos que no registren, serán obviados de su legajo personal.</b-form-checkbox>
            </b-alert>
          </b-form-group>
        </div> -->
        <b-row>
          <b-col class="text-center">
            <!-- <b-button v-if="accion == 'Crear' || accion == 'Editar'" variant="danger" @click="limpiar" squared>Limpiar</b-button> -->
            <b-button v-if="accion == 'Crear'" @click="validar()" variant="success" squared
            >
              Registrar
            </b-button>
            <b-button squared
              v-if="accion == 'Mostrar'"
              @click="accion = 'Editar'"
              variant="warning"
              >Editar</b-button
            >
            <b-button v-if="accion == 'Editar'" @click="validar()" variant="success" squared>
              Actualizar
            </b-button>
          </b-col>
        </b-row>
      <!-- </b-card> -->
    </b-container>
  </div>
</template>

<script>

export default {
  name: "tabs-ubicaciones",
  props: {
     persona_id: Number,
     ubicaciones: Array,
     rol: Number,
     ubicaciones_obs: Object,
  },
  data() {
    return {
      //direcciones_id: [],
      accion: "",
      form_nacimiento: {
        ubigeo_id: null,
        direccion: "ND",
        referencia: "ND",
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

        desclaracion_jurada:null,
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
      is_loading: false,
      state_check: null,
      observaciones: "S/O",
    };
  },
  beforeUpdate(){    
    if(this.form.desclaracion_jurada == undefined || this.form.desclaracion_jurada == false)
      this.state_check = false;
    if(this.form.desclaracion_jurada == true)
      this.state_check = true;    
    // console.log("this.legajoForm.desclaracion_jurada", this.state_check);
  },
  created() {
    if(this.ubicaciones_obs != null) this.observaciones = this.ubicaciones_obs.observacion;
    this.loadPaises();
    this.loadDepartamentos();
    if(!this.ubicaciones.length){
      this.accion = "Crear";
    } else {
      // console.log("kakak "+this.ubicaciones);
      for (let u of this.ubicaciones) {
        console.log(u);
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
      this.accion = "Mostrar";
    }
    this.is_loading = true;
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
    validar_declaracion_jurada(){  
      return (this.state_check == false) ?  false : true;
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
      // if(this.validar_declaracion_jurada == false || this.validar_declaracion_jurada == null)
      //   return;
      this.form.desclaracion_jurada == null;    

      if(this.accion == "Crear")
        this.registrar();
      else if(this.accion == "Editar")
        this.actualizar();
    },
    formatter (value) {
      return String(value).substring(0,250).toUpperCase();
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
    registrar(){
      let formulario = {
        form_nacimiento: this.form_nacimiento,
        form_direccion: this.form_direccion,
        form_dni: this.form_dni,
      };

      if(this.rol!=5){
           axios
        .post("escalafon/registrar-direcciones", formulario)
        .then(response => {
          if(response.data.status){
            //this.direcciones_id = response.data.direcciones_id;
            this.accion = "Mostrar";
            this.show_mensaje(response.data.mensaje, response.data.status);
          }
        })
        .catch((error) => {
          console.log("Error: " + error);
        });
      }else{
    axios
        .post("trabajador/registrar-direcciones", formulario)
        .then(response => {
          if(response.data.status){
            //this.direcciones_id = response.data.direcciones_id;
            this.accion = "Mostrar";
            this.show_mensaje(response.data.mensaje, response.data.status);
            this.$emit('registro-completado2');
          }
        })
        .catch((error) => {
          console.log("Error: " + error);
        });

      }
   

    },
    actualizar() {
      const formulario = {
        form_nacimiento: this.form_nacimiento,
        form_direccion: this.form_direccion,
        form_dni: this.form_dni,
        //id_nacimiento: this.direcciones_id[0],
        //id_ubicacion: this.direcciones_id[1],
        //id_dni: this.direcciones_id[2],
      };
      //asdas
    if(this.rol!=5){
        axios
        .post(route("escalafon.actualizar_direccion", this.persona_id), formulario)
        .then((response) => {
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
      });
    }else{
   axios
        .post(route("trabajador.actualizar_direccion", this.persona_id), formulario)
        .then((response) => {
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
      });

    }
    


    },
    show_mensaje(mensaje, status) {
      const h = this.$createElement;
      const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [mensaje]);
      const vNodesTitle = h(
        "div",
        { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
        [h("strong", { class: "mr-2" }, "Mensaje:")]
      );
      this.$bvToast.toast([vNodesMsg], {
        title: [vNodesTitle],
        solid: true,
        variant: status ? "success" : "danger",
      });
    },
    limpiar() {
      this.form_nacimiento.ubigeo_id = null;
      this.form_nacimiento.direccion = null;
      this.form_nacimiento.referencia = null;
      this.form_direccion.ubigeo_id = null;
      this.form_direccion.direccion = null;
      this.form_direccion.referencia = null;
      this.form_dni.ubigeo_id = null;
      this.form_dni.direccion = null;
      this.form_dni.referencia = null;

      this.form.paisN = "PERU";
      this.form.paisDA = "PERU";
      this.form.paisDNI = "PERU";
      this.form.departamentoN = null;
      this.form.provinciaN = null;
      this.form.departamentoDA = null;
      this.form.provinciaDA = null;
      this.form.departamentoDNI = null;
      this.form.provinciaDNI = null;
    },
  },
};
</script>
<style scoped>
/* estilo label */
  .label {
    color: #74788D;
    font-size: 14px;
    font-family: "Poppins", "Arial", "Helvetica Neue", sans-serif;
  }
  .input{
    border: #74788D solid 1px;
  }
</style>