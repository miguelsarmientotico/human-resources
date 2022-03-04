<template>
  <div>
    <b-container >
      <b-card>
        <h5 style="color: #64001D;">Dirección de nacimiento:</h5>
            <b-row>
              <b-col>
                <b-form-group id="input-group-21" label="País:" label-for="input-21">
                    <b-form-select 
                      v-model="form.paisN" 
                      :options="optionPais"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
                      class="mt-0"
                      :state="validar_paisN"
                      aria-describedby="input-live-feedback"
                      trim
                      >
                    </b-form-select>
                    <!-- <div v-if="$page.props.errors.paisN" class="text-danger">
                    {{ $page.props.errors.paisN }}
                    </div> -->
                </b-form-group>
              </b-col>
              <b-col v-if="form.paisN == 'PERU'">
                <b-form-group id="input-group-22" label="Departamento:" label-for="input-22">
                    <b-form-select 
                      v-model="form.departamentoN" 
                      :options="optionDepartamentoN"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
                      class="mt-0"
                      :state="validar_departamentoN"
                      aria-describedby="input-live-feedback"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione departamento</option>
                      </template>
                    </b-form-select>
                    <!-- <div v-if="$page.props.errors.departamentoN" class="text-danger">
                    {{ $page.props.errors.departamentoN }}
                    </div> -->
                </b-form-group>
              </b-col>
              <b-col v-if="form.paisN == 'PERU'">
                <b-form-group id="input-group-23" label="Provincia:" label-for="input-23">
                    <b-form-select 
                      v-model="form.provinciaN" 
                      :options="optionProvinciaN"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
                      class="mt-0"                      
                      :state="validar_provinciaN"
                      aria-describedby="input-live-feedback"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione provincia</option>
                      </template>
                    </b-form-select>
                    <div v-if="$page.props.errors.provinciaN" class="text-danger">
                    {{ $page.props.errors.provinciaN }}
                    </div>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col v-if="form.paisN == 'PERU'">
                <b-form-group id="input-group-24" label="Distrito:" label-for="input-24">
                    <b-form-select 
                      v-model="form_nacimiento.ubigeo_id" 
                      :options="optionDistritoN"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
                      class="mt-0"
                      :state="validar_distritoN"
                      aria-describedby="input-live-feedback"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione distrito</option>
                      </template>
                    </b-form-select>
                    <!-- <div v-if="$page.props.errors.distritoN" class="text-danger">
                    {{ $page.props.errors.distritoN }}
                    </div> -->
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-25" label="Dirección:" label-for="input-25">
                    <b-form-input
                    id="input-25"
                    v-model="form_nacimiento.direccion"
                    placeholder="Ingrese dirección"
                    autocomplete="off"
                    :formatter="formatter"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
                    :state="validar_direccionN"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                    <!--<div v-if="$page.props.errors.form_nacimiento.direccion" class="text-danger">
                    {{ $page.props.errors.form_nacimiento.direccion }}
                    </div>-->
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-26" label="Referencia:" label-for="input-26">
                    <b-form-input
                    id="input-26"
                    v-model="form_nacimiento.referencia"
                    placeholder="Ingrese referencia"
                    autocomplete="off"
                    :formatter="formatter"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
                    :state="validar_referenciaN"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                    <!--<div v-if="$page.props.errors.form_nacimiento.referencia" class="text-danger">
                    {{ $page.props.errors.form_nacimiento.referencia }}
                    </div>-->
                </b-form-group>
              </b-col>
            </b-row>
    </b-card>
    </b-container>
    <b-container fluid>
      <b-card>
      <h5 style="color: #64001D;">Dirección del domicilio actual:</h5>
      <b-row>
        <b-col>
          <b-form-group id="input-group-21" label="País:" label-for="input-21">
              <b-form-select 
                v-model="form.paisDA" 
                :options="optionPais"
                :disabled="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
                class="mt-0"
                :state="validar_paisDA"
                aria-describedby="input-live-feedback"
                trim
                >
              </b-form-select>
              <!-- <div v-if="$page.props.errors.paisDA" class="text-danger">
              {{ $page.props.errors.paisDA }}
              </div> -->
          </b-form-group>
        </b-col>
        <b-col v-if="form.paisDA == 'PERU'">
          <b-form-group id="input-group-22" label="Departamento:" label-for="input-22">
              <b-form-select 
                v-model="form.departamentoDA" 
                :options="optionDepartamentoDA"
                :disabled="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
                class="mt-0"
                :state="validar_departamentoDA"
                aria-describedby="input-live-feedback"
                trim
                >
                <template v-slot:first>
                  <option :value="null" disabled>Seleccione departamento</option>
                </template>
              </b-form-select>
              <!-- <div v-if="$page.props.errors.departamentoDA" class="text-danger">
              {{ $page.props.errors.departamentoDA }}
              </div> -->
          </b-form-group>
        </b-col>
        <b-col v-if="form.paisDA == 'PERU'">
          <b-form-group id="input-group-23" label="Provincia:" label-for="input-23">
              <b-form-select 
                v-model="form.provinciaDA" 
                :options="optionProvinciaDA"
                :disabled="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
                class="mt-0"
                :state="validar_provinciaDA"
                aria-describedby="input-live-feedback"
                trim
                >
                <template v-slot:first>
                  <option :value="null" disabled>Seleccione provincia</option>
                </template>
              </b-form-select>
              <div v-if="$page.props.errors.provinciaDA" class="text-danger">
              {{ $page.props.errors.provinciaDA }}
              </div>
          </b-form-group>
        </b-col>
      </b-row>
      <b-row>
        <b-col v-if="form.paisDA == 'PERU'">
          <b-form-group id="input-group-24" label="Distrito:" label-for="input-24">
              <b-form-select 
                v-model="form_direccion.ubigeo_id" 
                :options="optionDistritoDA"
                :disabled="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
                class="mt-0"
                :state="validar_distritoDA"
                aria-describedby="input-live-feedback"
                trim
                >
                <template v-slot:first>
                  <option :value="null" disabled>Seleccione distrito</option>
                </template>
              </b-form-select>
              <div v-if="$page.props.errors.distritoDA" class="text-danger">
              {{ $page.props.errors.distritoDA }}
              </div>
          </b-form-group>
        </b-col>
        <b-col>
          <b-form-group id="input-group-25" label="Dirección:" label-for="input-25">
              <b-form-input
              id="input-25"
              v-model="form_direccion.direccion"
              placeholder="Ingrese dirección"
              :formatter="formatter"
              :readonly="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
              autocomplete="off"
              :state="validar_direccionDA"
              aria-describedby="input-live-feedback"
              trim
              ></b-form-input>
              <!--<div v-if="$page.props.errors.form_direccion.direccion" class="text-danger">
              {{ $page.props.errors.form_direccion.direccion }}
              </div>-->
          </b-form-group>
        </b-col>
        <b-col>
          <b-form-group id="input-group-26" label="Referencia:" label-for="input-26">
              <b-form-input
              id="input-26"
              v-model="form_direccion.referencia"
              placeholder="Ingrese referencia"
              autocomplete="off"
              :formatter="formatter"
              :readonly="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
              :state="validar_referenciaDA"
              aria-describedby="input-live-feedback"
              trim
              ></b-form-input>
              <!--<div v-if="$page.props.errors.form_direccion.referencia" class="text-danger">
              {{ $page.props.errors.form_direccion.referencia }}
              </div>-->
          </b-form-group>
        </b-col>
      </b-row>
      </b-card>
    </b-container>
    <b-container fluid>
      <b-card>
      <h5 style="color: #64001D;">Dirección que registra en su DNI:</h5>
      <b-row>
        <b-col>
          <b-form-group id="input-group-21" label="País:" label-for="input-21">
              <b-form-select 
                v-model="form.paisDNI" 
                :options="optionPais"
                :disabled="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
                class="mt-0"
                :state="validar_paisDNI"
                aria-describedby="input-live-feedback"
                trim
                >
              </b-form-select>
              <!-- <div v-if="$page.props.errors.paisDNI" class="text-danger">
              {{ $page.props.errors.paisDNI }}
              </div> -->
          </b-form-group>
        </b-col>
        <b-col v-if="form.paisDNI == 'PERU'">
          <b-form-group id="input-group-22" label="Departamento:" label-for="input-22">
              <b-form-select 
                v-model="form.departamentoDNI" 
                :options="optionDepartamentoDNI"
                :disabled="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
                class="mt-0"
                :state="validar_departamentoDNI"
                aria-describedby="input-live-feedback"
                trim
                >
                <template v-slot:first>
                  <option :value="null" disabled>Seleccione departamento</option>
                </template>
              </b-form-select>
              <!-- <div v-if="$page.props.errors.departamentoDNI" class="text-danger">
              {{ $page.props.errors.departamentoDNI }}
              </div> -->
          </b-form-group>
        </b-col>
        <b-col v-if="form.paisDNI == 'PERU'">
          <b-form-group id="input-group-23" label="Provincia:" label-for="input-23">
              <b-form-select 
                v-model="form.provinciaDNI" 
                :options="optionProvinciaDNI"
                :disabled="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
                class="mt-0"
                :state="validar_provinciaDNI"
                aria-describedby="input-live-feedback"
                trim
                >
                <template v-slot:first>
                  <option :value="null" disabled>Seleccione provincia</option>
                </template>
              </b-form-select>
              <!-- <div v-if="$page.props.errors.provinciaDNI" class="text-danger">
              {{ $page.props.errors.provinciaDNI }}
              </div> -->
          </b-form-group>
        </b-col>
      </b-row>
      <b-row>
        <b-col v-if="form.paisDNI == 'PERU'">
          <b-form-group id="input-group-24" label="Distrito:" label-for="input-24">
              <b-form-select 
                v-model="form_dni.ubigeo_id" 
                :options="optionDistritoDNI"
                :disabled="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
                class="mt-0"
                :state="validar_distritoDNI"
                aria-describedby="input-live-feedback"
                trim
                >
                <template v-slot:first>
                  <option :value="null" disabled>Seleccione distrito</option>
                </template>
              </b-form-select>
              <!-- <div v-if="$page.props.errors.distritoDNI" class="text-danger">
              {{ $page.props.errors.distritoDNI }}
              </div> -->
          </b-form-group>
        </b-col>
        <b-col>
          <b-form-group id="input-group-25" label="Dirección:" label-for="input-25">
              <b-form-input
              id="input-25"
              v-model="form_dni.direccion"
              placeholder="Ingrese dirección"
              :readonly="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
              :formatter="formatter"
              autocomplete="off"
              :state="validar_direccionDNI"
              aria-describedby="input-live-feedback"
              trim
              ></b-form-input>
              <!--<div v-if="$page.props.errors.form_dni.direccion" class="text-danger">
              {{ $page.props.errors.form_dni.direccion }}
              </div>-->
          </b-form-group>
        </b-col>
        <b-col>
          <b-form-group id="input-group-26" label="Referencia:" label-for="input-26">
              <b-form-input
              id="input-26"
              v-model="form_dni.referencia"
              placeholder="Ingrese referencia"
              :readonly="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'" 
              autocomplete="off"
              :state="validar_referenciaDNI"
              aria-describedby="input-live-feedback"
              trim
              :formatter="formatter"
              ></b-form-input>
              <!--<div v-if="$page.props.errors.form_dni.referencia" class="text-danger">
              {{ $page.props.errors.form_dni.referencia }}
              </div>-->
          </b-form-group>
        </b-col>
      </b-row>
      </b-card>
    </b-container>
    <b-container>
      <!-- <b-card> -->
        <b-row>
          <b-col class="text-center">
            <b-button v-if="accion == 'Crear' || accion == 'Editar'" variant="danger" @click="limpiar">Limpiar</b-button>
            <b-button v-if="accion == 'Crear'" @click="registrar" variant="success"
            :disabled="validar_state"
            >
              Registrar
            </b-button>
            <b-button
              v-if="accion == 'Mostrar' || accion == 'Mostrar_ubicacion'"
              @click="accion = 'Editar'"
              variant="warning"
              >Editar</b-button
            >
            <b-button v-if="accion == 'Editar'" @click="actualizar" variant="success">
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
  },
  data() {
    return {
      accion: "",
      form_nacimiento: {
        ubigeo_id: null,
        direccion: null,
        referencia: null,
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
        distritoN: null,

        paisDA: "PERU",
        departamentoDA: null,
        provinciaDA: null,
        distritoDA: null,

        paisDNI: "PERU",
        departamentoDNI: null,
        provinciaDNI: null,
        distritoDNI: null,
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
    };
  },
  created() {
    this.loadPaises();
    this.loadDepartamentos();
    this.accion = "Crear";
  },
  watch: {
    "form.departamentoN" (val) {
      if (val != null) {
        this.loadProvinciasN(val);
        this.form.provinciaN = null;
        this.form_nacimiento.ubigeo_id = null;
      }
    },
    "form.departamentoDA" (val) {
      if (val != null) {
        this.loadProvinciasDA(val);
        this.form.provinciaDA = null;
        this.form_direccion.ubigeo_id = null;
      }
    },
    "form.departamentoDNI" (val) {
      if (val != null) {
        this.loadProvinciasDNI(val);
        this.form.provinciaDNI = null;
        this.form_dni.ubigeo_id = null;
      }
    },
    "form.provinciaN" (val) {
      if (val != null) {
        this.loadDistritosN(val);
        this.form.distritoN = null;
        this.form_nacimiento.ubigeo_id = null;
      }
    },
    "form.provinciaDA" (val) {
      if (val != null) {
        this.loadDistritosDA(val);
        this.form.distritoDA = null;
        this.form_direccion.ubigeo_id = null;
      }
    },
    "form.provinciaDNI" (val) {
      if (val != null) {
        this.loadDistritosDNI(val);
        this.form.distritoDNI = null;
        this.form_dni.ubigeo_id = null;
      }
    },
    "form.paisN" (val) {
      if (this.form.paisN != "PERU") {
        var found = this.optionPais.find((element) => element.value == this.form.paisN);
        this.form_nacimiento.ubigeo_id = found.id;
      } else {
        this.form.departamentoN = null;
        this.form.provinciaN = null;
        this.form_nacimiento.ubigeo_id = null;
      }
    },
    "form.paisDA" (val) {
      if (this.form.paisDA != "PERU") {
        var found = this.optionPais.find((element) => element.value == this.form.paisDA);
        this.form_direccion.ubigeo_id = found.id;
      } else {
        this.form.departamentoDA = null;
        this.form.provinciaDA = null;
        this.form_direccion.ubigeo_id = null;
      }
    },
    "form.paisDNI" (val) {
      if (this.form.paisDNI != "PERU") {
        var found = this.optionPais.find((element) => element.value == this.form.paisDNI);
        this.form_dni.ubigeo_id = found.id;
      } else {
        this.form.departamentoDNI = null;
        this.form.provinciaDNI = null;
        this.form_dni.ubigeo_id = null;
      }
    },
  },
  computed: {
    validar_state(){
      // DNI
      if(this.form.paisDNI == 'PERU'){
        if(
          this.validar_paisDNI == null || this.validar_paisDNI == false ||

          this.validar_departamentoDNI == null || this.validar_departamentoDNI == false ||
          this.validar_provinciaDNI == null || this.validar_provinciaDNI == false ||
          this.validar_distritoDNI == null || this.validar_distritoDNI == false ||

          this.validar_direccionDNI == null || this.validar_direccionDNI == false ||
          this.validar_referenciaDNI == null || this.validar_referenciaDNI == false
          ){
          return true;
          }
          else{
            return false;
          }
      }
      if(this.form.paisDNI != 'PERU'){
        if(
          this.validar_paisDNI == null || this.validar_paisDNI == false ||
          this.validar_direccionDNI == null || this.validar_direccionDNI == false ||
          this.validar_referenciaDNI == null || this.validar_referenciaDNI == false
          ){
          return true;
          }
          else{
            return false;
          }
      }
    },

    // NACIMIENTOS
    validar_paisN(){
      if(this.form.paisN == null) return null;
      if(this.form.paisN != null) return this.form.paisN > 0 ? false : true;
    },
    validar_departamentoN(){
      if(this.form.departamentoN == null) return null;
      if(this.form.departamentoN != null) return this.form.departamentoN > 0 ? true : false;
    },
    validar_provinciaN(){
      if(this.form.provinciaN == null) return null;
      if(this.form.provinciaN != null) return this.form.provinciaN > 0 ? true : false;
    },
    validar_distritoN(){
      if(this.form_nacimiento.ubigeo_id == null) return null;
      if(this.form_nacimiento.ubigeo_id != null) return this.form_nacimiento.ubigeo_id > 0 ? true : false;
    },
    validar_direccionN(){
      if(this.form_nacimiento.direccion == null) return null;
      if(this.form_nacimiento.direccion != null) return this.form_nacimiento.direccion.length > 0 ? true : false;
    },
    validar_referenciaN(){
      if(this.form_nacimiento.referencia == null) return null;
      if(this.form_nacimiento.referencia != null) return this.form_nacimiento.referencia.length > 0 ? true : false;
    },
    // DIRECCION ACTUAL
    validar_paisDA(){
      if(this.form.paisDA == null) return null;
      if(this.form.paisDA != null) return this.form.paisDA > 0 ? false : true;
    },
    validar_departamentoDA(){
      if(this.form.departamentoDA == null) return null;
      if(this.form.departamentoDA != null) return this.form.departamentoDA > 0 ? true : false;
    },
    validar_provinciaDA(){
      if(this.form.provinciaDA == null) return null;
      if(this.form.provinciaDA != null) return this.form.provinciaDA > 0 ? true : false;
    },
    validar_distritoDA(){
      if(this.form_direccion.ubigeo_id == null) return null;
      if(this.form_direccion.ubigeo_id != null) return this.form_direccion.ubigeo_id > 0 ? true : false;
    },
    validar_direccionDA(){
      if(this.form_direccion.direccion == null) return null;
      if(this.form_direccion.direccion != null) return this.form_direccion.direccion.length > 0 ? true : false;
    },
    validar_referenciaDA(){
      if(this.form_direccion.referencia == null) return null;
      if(this.form_direccion.referencia != null) return this.form_direccion.referencia.length > 0 ? true : false;
    },
    // DNI
    validar_paisDNI(){
      if(this.form.paisDNI == null) return null;
      if(this.form.paisDNI != null) return this.form.paisDNI > 0 ? false : true;
    },
    validar_departamentoDNI(){
      if(this.form.departamentoDNI == null) return null;
      if(this.form.departamentoDNI != null) return this.form.departamentoDNI > 0 ? true : false;
    },
    validar_provinciaDNI(){
      if(this.form.provinciaDNI == null) return null;
      if(this.form.provinciaDNI != null) return this.form.provinciaDNI > 0 ? true : false;
    },
    validar_distritoDNI(){
      if(this.form_dni.ubigeo_id == null) return null;
      if(this.form_dni.ubigeo_id != null) return this.form_dni.ubigeo_id > 0 ? true : false;
    },
    validar_direccionDNI(){
      if(this.form_dni.direccion == null) return null;
      if(this.form_dni.direccion != null) return this.form_dni.direccion.length > 0 ? true : false;
    },
    validar_referenciaDNI(){
      if(this.form_dni.referencia == null) return null;
      if(this.form_dni.referencia != null) return this.form_dni.referencia.length > 0 ? true : false;
    },
  },
  methods: {
    formatter (value) {
      return value.toUpperCase();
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
        //persona_id: this.persona_id,
      };
      console.log("formulario:", formulario);
      axios
        .post("escalafon/registrar-direcciones", formulario)
        .then(response => {
          this.accion = "Mostrar_ubicacion";
          this.show_mensaje(response.data.mensaje, response.data.status);
        })
        .catch((error) => {
          console.log("Error: " + error);
        });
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
    actualizar() {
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
      this.form.distritoN = null;
      this.form.departamentoDA = null;
      this.form.provinciaDA = null;
      this.form.distritoDA = null;
      this.form.departamentoDNI = null;
      this.form.provinciaDNI = null;
      this.form.distritoDNI = null;
    },
  },
};
</script>