<template>
  <div>
    <!-- el container 123 -->
    <b-alert show variant="secondary">
      <div v-if="this.is_loading == false" class="text-center d-flex justify-content-center">
        <b-spinner
          variant="danger"
          size="lg"
        ></b-spinner>
      </div>
      <b-card v-if="this.is_loading == true "
          style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
          border-variant="secondary"
          header="Información del Contacto de Emergencia (Al proporcionar un contacto de emergencia, aceptas que nos comuniquemos con esa persona en caso de necesidad)"
          header-bg-variant="secondary"
          header-text-variant="white"
      >
      <!-- <b-alert v-if="this.observaciones != null" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación: </b>{{ this.observaciones }} </b-alert> -->
      <h5 style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
         variant="secondary">Datos Personales</h5>
      <b-row>
        <b-col>
          <b-form-group id="input-group-7" label="Nombres:" label-for="input-7"
          :state="validar_nombre"
          class="label"
          invalid-feedback="Debe ingresar el nombre"
          >
              <b-form-input
              id="input-7"
              class="input"
              v-model="familiarForm.nombres"
              placeholder="Ingrese nombre"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              @keypress="isText($event)"
              :formatter="formatter"
              trim
              ></b-form-input>
          </b-form-group>
        </b-col>
        <b-col>
              <b-form-group id="input-group-8" label="Apellido Paterno:" label-for="input-8"
              :state="validar_apellidoP"
              class="label"
              invalid-feedback="Debe ingresar el apellido paterno"                
              >
                  <b-form-input
                  id="input-8"
                  class="input"
                  v-model="familiarForm.apellido_paterno"
                  placeholder="Ingrese apellido paterno"
                  :readonly="accion == 'Mostrar'"
                  @keypress="isText($event)"
                  :formatter="formatter"
                  autocomplete="off"
                  trim
                  ></b-form-input>
              </b-form-group>
        </b-col>
      </b-row>
      <b-row>
         <b-col>
            <b-form-group id="input-group-9" label="Apellido Materno:" label-for="input-9"
            :state="validar_apellidoM"
            class="label"
            invalid-feedback="Debe ingresar el apellido materno"        
            >
                <b-form-input
                id="input-9"
                v-model="familiarForm.apellido_materno"
                :formatter="formatter"
                class="input"
                placeholder="Ingrese apellido materno"
                :readonly="accion == 'Mostrar'"
                @keypress="isText($event)"
                autocomplete="off"
                trim
                ></b-form-input>
            </b-form-group>
          </b-col>
          <b-col>
            <b-form-group id="input-group-9" label="Que relación tiene con el trabajador(a)?:" label-for="input-9"
            class="label"
            >
                <b-form-input
                id="input-9"
                v-model="familiarForm.relacion_trabajador"
                :formatter="formatter"
                class="input"
                placeholder="Ingrese relación con el trabajador"
                :readonly="accion == 'Mostrar'"
                @keypress="isText($event)"
                autocomplete="off"
                trim
                ></b-form-input>
            </b-form-group>
          </b-col>
      </b-row>
      <hr>
        <h5 style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; margin-top: 1.75rem;"
      variant="secondary">Dirección Personal</h5>
      <b-row>
              <b-col>
                <b-form-group id="input-group-21" label="País:" label-for="input-21">
                  <v-select
                    v-model="form.paisN"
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
              <b-col v-if="form.paisN == 'PERU'">
                <b-form-group id="input-group-22" label="Departamento:" label-for="input-22"
                :state="validar_departamentoN"
                class="label"
                invalid-feedback="Indique departamento">
                    <b-form-select 
                      v-model="form.departamentoN" 
                      :options="optionDepartamentoN"
                      :disabled="accion == 'Mostrar'"
                      class="input mt-0"
                      aria-describedby="input-live-feedback"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione departamento</option>
                      </template>
                    </b-form-select>
                </b-form-group>
              </b-col>
              <b-col v-if="form.paisN == 'PERU'">
                <b-form-group id="input-group-23" label="Provincia:" label-for="input-23"
                :state="validar_provinciaN"
                class="label"
                invalid-feedback="Indique provincia">
                    <b-form-select 
                      v-model="form.provinciaN" 
                      :options="optionProvinciaN"
                      :disabled="accion == 'Mostrar'"
                      class="input mt-0"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione provincia</option>
                      </template>
                    </b-form-select>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col v-if="form.paisN == 'PERU'"  cols="4">
                <b-form-group id="input-group-24" label="Distrito:" label-for="input-24"
                :state="validar_distritoN"
                 class="label"
                invalid-feedback="Indique distrito">
                    <b-form-select 
                      v-model="form_nacimiento.ubigeo_id" 
                      :options="optionDistritoN"
                      :disabled="accion == 'Mostrar'"
                      class="input mt-0"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione distrito</option>
                      </template>
                    </b-form-select>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-25" label="Dirección:" label-for="input-25"
                class="label">
                    <b-form-input
                    id="input-25"
                    v-model="form_nacimiento.direccion"
                    :readonly="accion == 'Mostrar'"
                    placeholder="Ingrese observación y/o dirección"
                    autocomplete="off"
                    class="input"
                    :formatter="formatter"
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-26" label="Referencia:" label-for="input-26"
                :state="validar_referenciaN"
                class="label"  
                invalid-feedback="Indique referencia"
                >
                    <b-form-input
                    id="input-26"
                    class="input"
                    v-model="form_nacimiento.referencia"
                    :readonly="accion == 'Mostrar'"
                    placeholder="Ingrese referencia"
                    autocomplete="off"
                    :formatter="formatter"
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row>



            <div v-for="(input, i) in numeroForm" :key="i">
              <hr>
              <b-row>
                  <b-col class="text-left">
                    <label for="duration" style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; margin-top: 0.5rem;"
                     variant="secondary">Número de celular y/o teléfono</label>
                  </b-col>
                  <!-- <b-col class="text-right" v-if="info_numeros != undefined">
                    <b-button v-if="i >= info_numeros.length" style="background-color:white; border-color:white" @click="remove(i)" size="sm">
                      <b-icon icon="x-circle" size="lg" variant="danger"></b-icon>
                    </b-button>
                </b-col> -->
              </b-row>
              <b-row>
                <b-col cols="3">
                  <b-form-group label="Número:"
                  class="label"
                  :state="v_telefono(i)"
                  invalid-feedback="Debe ingresar un número de teléfono válido"
                  >
                      <b-form-input
                      v-model="input.numero"
                      class="input"
                      placeholder="Ingrese numero teléfono y/o celular"
                      :readonly="accion == 'Mostrar'"
                      :formatter="formatter"
                      type="text"
                      required
                      trim
                      ></b-form-input>
                  </b-form-group>
                </b-col>
                <b-col cols="6">
                  <b-form-group label="Descripción:" 
                  class="label"
                  :state="v_descricion(i)"
                  invalid-feedback="Debe ingresar descripcion del telefono"
                  >
                    <!-- <b-form-input
                    v-model="input.descripcion"
                    :formatter="formatter"
                    :readonly="accion == 'Mostrar'"
                    class="input"
                    placeholder="Ingrese descripción del telefóno y/o celular"
                    autocomplete="off"
                    trim
                    ></b-form-input> -->
                    <b-form-select
                      v-model="input.descripcion"
                      :disabled="accion == 'Mostrar'"
                      class="input mt-0"
                      :options="optionTelefono"
                      trim
                      v-b-tooltip.hover title="Seleccione"
                      >
                      <template v-slot:first> 
                        <option :value="null" disabled>Seleccione tipo de telefono</option>
                      </template>
                    </b-form-select>

                  </b-form-group>
                </b-col>
                <b-col cols="3">
                    <b-form-group label="Estado:" class="label"
                    :state="v_estado(i)"
                    invalid-feedback="Debe seleccionar un estado"
                    >
                      <b-form-select
                      v-model.trim="input.estado"
                      class="input mt-0"
                      :disabled="accion == 'Mostrar'"
                      :options="optionEstadoTelefono"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione estado del número</option>
                      </template>
                      </b-form-select>
                    </b-form-group>
                </b-col>
              </b-row>
            </div>
      <!-- <div v-if="accion != 'Mostrar'">
        <b-form-group
          :state="validar_declaracion_jurada"
          invalid-feedback="Debe Aceptar los Términos y Condiciones"
          class="text-center"               
          >
          <b-alert show variant="primary" class="text-left border rounded y m-3 p-3" size="sm">
            <b-form-checkbox  v-model="familiarForm.desclaracion_jurada" size="sm" style="font-size: 14px; font-family: 'Poppins',
            'Arial', 'Helvetica Neue', sans-serif; display: -webkit-box; -webkit-line-clamp: 2 !important;-webkit-box-orient: horizontal;
            "><b>Importante: </b>Todos los datos consignados en este formulario, serán considerados con carácter de Declaración Jurada. Los datos que no registren, serán obviados de su legajo personal.</b-form-checkbox>
          </b-alert>
        </b-form-group>
      </div> -->
        <b-row>
          <b-col class="text-center">
            <!-- <b-button squared v-if="accion == 'Crear' || accion == 'Editar'" variant="danger" @click="limpiar">Limpiar</b-button> -->
            <b-button squared v-if="accion == 'Crear'" @click="validar()" variant="success"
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
      </b-card>
    </b-alert>
  </div>
</template>
<script>

export default {
  name: "tabs-contacto-emergencia",
  props: {
     persona_id: Number,
     principal: Boolean,
     info_contacto: Object,
     rol: Number,
     info_contacto_obs:Object
  },
  data() {

    return {
      flag_update_label_contacto : false,
      accion: "",
      observaciones:false,
      familiarForm: {
        id:null,
        nombres: null,
        apellido_paterno: null,
        apellido_materno: null,
        nacionalidad: null,
        sexo: null,
        fecha_nacimiento: null,
        correo_principal: null,
        grupo_sanguineo: null,
        telefono: null,
        celular: null,
        estado_civil: "ND",
        es_unsa: null,
        desclaracion_jurada:null,
        relacion_trabajador:null,
      },
      optionTelefono:[
        { value: 'PROPIO', text: 'PROPIO' },
        { value: 'INSTITUCIONAL', text: 'INSTITUCIONAL' },
      ],
      form: {
        paisN: "PERU",
        departamentoN: null,
        provinciaN: null,
      },
      form_nacimiento: {
        ubigeo_id: null,
        direccion: null,
        referencia: null,
        tipo: 'U',
        persona_id: this.persona_id,
      },
      optionPais:[],
      optionDepartamentoN:[],
      optionProvinciaN:[],
      optionDistritoN: [],
      numeroForm: [
        {
          id: null,
          numero: null,
          descripcion: null,
          estado: null,
        },
      ],
      optionEstadoTelefono: [
          { value: true, text: 'ACTIVO' },
          { value: false, text: 'INACTIVO' },
      ],
      state_registro: false,
      familia_id: null,
      is_loading: false,
      state_check: null,
    }
  },
  beforeUpdate(){    
    if(this.familiarForm.desclaracion_jurada == undefined || this.familiarForm.desclaracion_jurada == false)
      this.state_check = false;
    if(this.familiarForm.desclaracion_jurada == true)
      this.state_check = true;    
    // console.log("this.legajoForm.desclaracion_jurada", this.state_check);
  },
  created() {
    if(this.info_contacto_obs != null) this.observaciones = this.info_contacto_obs.observacion;
    debugger;
    this.loadPaises();
    this.loadDepartamentos();
    // console.log("info_contacto", this.info_contacto);
    if(!this.info_contacto || !this.info_contacto.id){
      this.accion = "Crear";
    } else {
      this.familiarForm = {
        id: this.info_contacto.id,
        nombres: this.info_contacto.nombres,
        apellido_paterno: this.info_contacto.apellido_paterno,
        apellido_materno: this.info_contacto.apellido_materno,
        relacion_trabajador: this.info_contacto.relacion_trabajador,
      };
      this.form_nacimiento = {
        ubigeo_id: this.info_contacto.ubigeo_id,
        direccion: this.info_contacto.direccion,
        referencia: this.info_contacto.referencia,
        tipo: 'U',
        persona_id: this.persona_id,
      }
      if(this.info_contacto.id!=null){
        if(this.rol!=5){
          this.numeroForm[0] = {
            id: this.info_contacto.numero_id,  
            numero: this.info_contacto.numero,  
            persona_id: this.info_contacto.id,  
            descripcion: this.info_contacto.descripcion,  
            estado: this.info_contacto.estado,  
          };
        }else{
          this.numeroForm[0] = {
            id: this.info_contacto.numero_id,  
            numero: this.info_contacto.numero,  
            persona_id: this.info_contacto.id,  
            descripcion: this.info_contacto.descripcion,  
            estado: this.info_contacto.estado_numero,  
          };
        }      
      }
      this.form.paisN = this.info_contacto.pais;
      this.form.departamentoN = this.info_contacto.departamento;
      this.form.provinciaN = this.info_contacto.provincia;

      this.accion = "Mostrar";
    }
    this.is_loading = true;
  },
  computed: {
    validar_nombre() {
      if(this.state_registro)
        return (this.familiarForm.nombres == null) ? false : this.familiarForm.nombres.length > 0 && this.familiarForm.nombres.length <= 50;
      return (this.familiarForm.nombres == null) ? null : this.familiarForm.nombres.length > 0 && this.familiarForm.nombres.length <= 50;
    },
    validar_apellidoP() {
      if(this.state_registro)
        return (this.familiarForm.apellido_paterno == null) ? false : this.familiarForm.apellido_paterno.length > 0 && this.familiarForm.apellido_paterno.length <= 50;
      return (this.familiarForm.apellido_paterno == null) ? null : this.familiarForm.apellido_paterno.length > 0 && this.familiarForm.apellido_paterno.length <= 50;
    },
    validar_apellidoM() {
      if(this.state_registro)
        return (this.familiarForm.apellido_materno == null) ? false : this.familiarForm.apellido_materno.length > 0 && this.familiarForm.apellido_materno.length <= 50;
      return (this.familiarForm.apellido_materno == null) ? null : this.familiarForm.apellido_materno.length > 0 && this.familiarForm.apellido_materno.length <= 50;
    },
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
    validar_declaracion_jurada(){  
      return (this.state_check == false) ?  false : true;
    },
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
    "form.provinciaN" (val) {
      if (val != null) {
        this.loadDistritosN(val);
        if(this.accion == 'Crear' || this.accion == 'Editar'){
          this.form_nacimiento.ubigeo_id = null;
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
  },
  methods: {
    v_telefono(idx){
      if(this.state_registro)
        return (this.numeroForm[idx].numero == null) ? false : this.numeroForm[idx].numero.length >= 6 && this.numeroForm[idx].numero.length <= 15;
      return (this.numeroForm[idx].numero == null) ? null : this.numeroForm[idx].numero.length >= 6 && this.numeroForm[idx].numero.length <= 15;
    },

    v_descricion(idx){
      if(this.state_registro)
        return (this.numeroForm[idx].descripcion == null) ? false : this.numeroForm[idx].descripcion.length > 3 && this.numeroForm[idx].descripcion.length <= 50;
      return (this.numeroForm[idx].descripcion == null) ? null : this.numeroForm[idx].descripcion.length > 3 && this.numeroForm[idx].descripcion.length <= 50;
    },

    v_estado(idx){
      return (this.state_registro && this.numeroForm[idx].estado == null) ?  false : true;
    },

    validar(){
      this.state_registro = true;

    if( this.validar_nombre == null || this.validar_nombre == false ||
      this.validar_apellidoP == null || this.validar_apellidoP == false ||
      // this.validar_declaracion_jurada == false || this.validar_declaracion_jurada == null ||
      this.validar_apellidoM == null || this.validar_apellidoM == false )
      return;

    if(this.form.paisN == 'PERU'){
        if(this.validar_departamentoN == false || this.validar_provinciaN == false || this.validar_distritoN == false)
          return;
      }
    if(this.validar_direccionN == false || this.validar_referenciaN == false)
        return;

    // if(this.validar_declaracion_jurada == false || this.validar_declaracion_jurada == null)
    //     return;
    // this.familiarForm.desclaracion_jurada == null;
      
        
    for(let i=0; i<this.numeroForm.length; i++){
      if(
        this.v_telefono(i) == false || this.v_telefono(i) == null ||
        this.v_descricion(i) == false || this.v_descricion(i) == null ||
        this.v_estado(i) == false || this.v_estado(i) == null
        )
      return;
    }
    if(this.accion == "Crear")
        this.registrar();
    else if(this.accion == "Editar")
        this.actualizar();
    },
    isText (event) {
      if (!/^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$/g.test(event.key) || event.key === '.') return event.preventDefault();
    },
    formatter (value) {
      return String(value).substring(0,50).toUpperCase();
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
    registrar() {
      let formulario = {
        form_nacimiento: this.form_nacimiento,
        form_familiar: this.familiarForm,
        tipo_familiar: 4,
        numeroForm: this.numeroForm[0],
      };
      if(this.rol != 5){
          axios
          .post("escalafon/registrar-contacto-emergencia", formulario)
          .then(response => {
            if(response.data.status){
              this.familia_id = response.data.familia_id;
              this.accion = "Mostrar";
              this.show_mensaje(response.data.mensaje, response.data.status);
              this.$emit('registro-completado2');
            }
          })
          .catch((error) => {
            console.log("Error: " + error);
          });            
      }else {
          axios
          .post("trabajador/registrar-contacto-emergencia", formulario)
          .then(response => {
            if(response.data.status){
              this.familia_id = response.data.familia_id;
              this.accion = "Mostrar";
              this.flag_update_label_contacto = true;
              this.$emit('flag_update_label_contacto', this.flag_update_label_contacto)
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
      let id_familia =  this.familia_id == null ? this.info_contacto.id : this.familia_id;
      let formulario = {
        form_nacimiento: this.form_nacimiento,
        form_familiar: this.familiarForm,
        tipo_familiar: 4,
        numeroForm: this.numeroForm,
      };
    if(this.rol != 5){
      axios
        .post(route("escalafon.actualizar_contacto_emergencia", id_familia), formulario)
        .then(response => {
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
          this.$emit('registro-completado2');
        })
        .catch((error) => {
          console.log("Error: " + error);
        });
    }else{
      axios
        .post(route("trabajador.actualizar_contacto_emergencia", id_familia), formulario)
        .then(response => {
          this.accion = "Mostrar";
          this.flag_update_label_contacto = true;
          this.$emit('flag_update_label_contacto', this.flag_update_label_contacto)
          this.show_mensaje(response.data.mensaje, response.data.status);
          this.$emit('registro-completado2');
        })
        .catch((error) => {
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
    limpiar() {}
  }
}
</script>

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