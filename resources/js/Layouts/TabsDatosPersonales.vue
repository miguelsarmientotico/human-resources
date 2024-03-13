<template>
  <div>
  <b-container>
    <div v-if="this.is_loading == false" class="text-center d-flex justify-content-center">
      <b-spinner
        variant="danger"
        size="lg"
      ></b-spinner>
    </div>
    <b-alert v-if="this.rol == 'S/O'" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación: </b>{{ this.observaciones }} </b-alert>
    <b-card v-if="this.is_loading == true "
        style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
        border-variant="secondary"
        header="Datos Personales del Trabajador"
        header-bg-variant="secondary"
        header-text-variant="white"
    >
        <!-- <h5 style="color: #64001D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;">Datos Personales del Trabajador</h5> -->
          <button v-if="this.flag_buscar_dni != true" 
            class="btn btn-primary"
            @click="getNameFromApisPeru(documentoConDNI)"
          >
            <i class="fas fa-user"></i> Validar Datos
          </button>
          <br><br>
            <b-row v-if="this.flag_buscar_dni == true">
              <b-col>
               
                <b-alert show variant="dark">
                  <b-container fluid>
                    <b-row>
                      <b-col class="text-left">
                        <h3 class="text-left" style="color: #64001D; font-size: 16px;"><b>Búsqueda de Personal UNSA</b></h3>
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col cols="11">
                        <b-form-group
                        class="label"
                        >
                          <b-form-input
                            required
                            v-model="legajoForm.num_dni"
                            placeholder="Ingrese número de documento nacional de identidad (D.N.I)"
                            @keypress="isNumber"
                            maxlength="8"
                            autocomplete="off"
                            size="sm"
                          ></b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col cols="1" class="text-right">
                          <b-button size="sm" style="background-color:#64001D !important;" @click="getNameFromApisPeru(legajoForm.num_dni)" 
                            ><b-icon icon="search"
                          ><span>BUSCAR</span></b-icon>
                          </b-button>
                      </b-col>
                    </b-row>
                    <span v-if="this.encontradnibool" style="color: red;">{{messageload}}</span>
                  </b-container>
                </b-alert>
              </b-col>
            </b-row>
            <hr v-if="this.flag_buscar_dni == true">
            <b-col  cols="12" class="d-flex justify-content-center">
              <!-- AQUI UN PROGRESS BAR INFINITO -->
              <b-spinner  v-if="this.load" variant="primary" ></b-spinner>
            </b-col>
            
            <b-row>
              <b-col>
                <b-form-group id="input-group-7" 
                  label="Nombres:"
                  class="label"
                  label-for="input-7"
                  :state="validar_nombre"
                  invalid-feedback="Debe ingresar un nombre válido"
                  >
                    <b-form-input
                    id="input-7"
                    class="input"
                    v-model="legajoForm.nombres"
                    placeholder="Ingrese nombre"
                    autocomplete="off"
                    @keypress="isText($event)"
                    :readonly="this.rol == 5 || accion == 'Mostrar' || this.status_encontrado == false"
                    :formatter="formatter"
                    required
                    trim
                    v-b-tooltip.hover title="Este campo se llenara automaticamente con los datos de la reniec"
                    ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-8" label="Apellido Paterno:" label-for="input-8"
                  :state="validar_apellidoP"
                  class="label"
                  invalid-feedback="Debe ingresar el apellido paterno del trabajador"                
                >
                    <b-form-input
                    id="input-8"
                    class="input"
                    v-model="legajoForm.apellido_paterno"
                    placeholder="Ingrese apellido paterno"
                    :readonly="this.rol == 5 || accion == 'Mostrar' || this.status_encontrado == false"
                    @keypress="isText($event)"
                    :formatter="formatter"
                    required
                    autocomplete="off"
                    trim
                    v-b-tooltip.hover title="Este campo se llenara automaticamente con los datos de la reniec"
                    ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-9" label="Apellido Materno:" label-for="input-9"
                :state="validar_apellidoM"
                class="label"
                invalid-feedback="Debe ingresar el apellido materno del trabajador"        
                >
                    <b-form-input
                    id="input-9"
                    v-model="legajoForm.apellido_materno"
                    :formatter="formatter"
                    class="input"
                    placeholder="Ingrese apellido materno"
                    :readonly="this.rol == 5 || accion == 'Mostrar' || this.status_encontrado == false"
                    @keypress="isText($event)"
                    autocomplete="off"
                    trim
                    v-b-tooltip.hover title="Este campo se llenara automaticamente con los datos de la reniec"
                    ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-10" label="Nacionalidad:" label-for="input-10"
                :state="validar_nacionalidad"
                style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
                invalid-feedback="Debe seleccionar el pais del trabajador"        
                >
                  <v-select
                    size="lg"
                    v-model="legajoForm.nacionalidad"
                    :options="optionPais"
                    class="input"
                    style="border-radius:8px;"
                    label="text"
                    value="value"
                    :reduce="(cargo) => cargo.value"
                    placeholder="Búsqueda por nombre de país"
                    :disabled="this.rol == 5 || accion == 'Mostrar' || this.status_encontrado == false"
                    trim
                    v-b-tooltip.hover title="Este campo se llenara automaticamente con los datos de la reniec"
                  />
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-11" label="Sexo:" label-for="input-11"
                :state="validar_sexo"
                class="label"
                invalid-feedback="Debe seleccionar el sexo del trabajador"        
                v-b-tooltip.hover title="Este campo se llenara automaticamente con los datos de la reniec"
                >
                    <b-form-radio
                      v-model="legajoForm.sexo"
                      :disabled="this.rol == 5 ||accion == 'Mostrar' || this.status_encontrado == false"
                      value="Masculino"
                      trim
                      style="color: #3b3342;"
                      ><span style="font-weight: 100 !important;
                       font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                      ">Masculino</span>
                    </b-form-radio>
                    <b-form-radio
                      v-model="legajoForm.sexo"
                      :disabled="this.rol == 5 || accion == 'Mostrar' || this.status_encontrado == false"
                      value="Femenino"
                      style="color: #3b3342;
                       font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                      "
                      trim
                      ><span style="font-weight: 100 !important">Femenino</span>
                    </b-form-radio>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-14" label="Fecha nacimiento:" label-for="input-2"
                :state="validar_fechaN"
                class="label"
                invalid-feedback="Debe seleccionar la fecha de nacimiento"  
                v-b-tooltip.hover title="Este campo se llenara automaticamente con los datos de la reniec"
                >
                  <!-- <b-form-datepicker
                    v-model="legajoForm.fecha_nacimiento"
                    class="input"
                    :disabled="this.rol == 5 || accion == 'Mostrar' || this.status_encontrado == false"
                    placeholder="Ingrese ó seleccione fecha de nacimiento"
                    autocomplete="off"
                    id="datepicker-dateformat2"
                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                    locale="es-ES"
                    trim
                  >
                  </b-form-datepicker> -->
                  <b-form-input
                    :id="`type-${type}`"
                    type="date"
                    v-model="legajoForm.fecha_nacimiento"
                    :disabled="accion == 'Mostrar' || this.status_encontrado == false"
                    placeholder="Ingrese ó seleccione fecha de nacimiento"
                    locale="es-ES"
                    trim
                ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-17" label="Estado Civil:" label-for="input-17"
                  :state="validar_EstadoC"
                  class="label"
                  invalid-feedback="Debe seleccionar el estado civil del trabajador"  
                  v-b-tooltip.hover title="Seleccione su actual Estado Civil"
                >
                    <b-form-select
                      v-model="legajoForm.estado_civil"
                      :disabled="accion == 'Mostrar'"
                      class="input mt-0"
                      :options="optionEstadoCivil"
                      trim
                      >
                      <template v-slot:first> 
                        <option :value="null" disabled>Seleccione estado civil</option>
                      </template>
                    </b-form-select>
                </b-form-group>

              </b-col>
              <b-col>
                <b-form-group id="input-group-18" label="Grupo Sanguineo:" label-for="input-18"
                :state="validar_grupoS"
                class="label"
                invalid-feedback="Debe seleccionar el grupo sanguineo del trabajador"  
                v-b-tooltip.hover title="Seleccione su Grupo Sanguineo"
                >
                    <b-form-select
                      v-model="legajoForm.grupo_sanguineo"
                      :disabled="accion == 'Mostrar'"
                      :options="optionGrupoSanguineo"
                      class="input mt-0"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione grupo sanguineo</option>
                      </template>
                    </b-form-select>
                </b-form-group>
              </b-col>

            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-13" label="Correo Institucional:" label-for="input-13"
                :state="validar_correoI"
                class="label"
                invalid-feedback="Debe ingresar un correo institucional válido"  
                v-b-tooltip.hover title="Este campo se llenara automaticamente"
                >
                    <b-form-input
                    id="input-13"
                    class="input"
                    v-model="legajoForm.correo_institucional"
                    :readonly="this.rol == 5 || accion == 'Mostrar'"
                    placeholder="Ingrese correo insitucional"
                    autocomplete="off"
                    :formatter="formatter_minus"
                    required
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-14" label="Correo Personal:" label-for="input-14"
                :state="validar_correoP"
                class="label"
                invalid-feedback="Debe ingresar un correo personal válido"  
                v-b-tooltip.hover title="Complete su Correo Personal"
                >
                    <b-form-input
                    id="input-14"
                    class="input"
                    v-model="legajoForm.correo_principal"
                    :readonly="accion == 'Mostrar'"
                    placeholder="Ingrese correo personal"
                    :formatter="formatter_minus"
                    autocomplete="off"
                    required
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row>

            <b-row>
              <b-col>
                <div>
                  <b-form-group id="input-group-14" label="Resumen ejecutivo no mayor a 200 palabras" label-for="input-14"
                  class="label"
                  invalid-feedback="Resumen ejecutivo no mayor a 200 palabras"  
                  v-b-tooltip.hover title="El Resumen Profesional expone brevemente las aptitudes, la formacion, los intereses y la experiencia laboral relevante."
                  >
                    <b-form-textarea
                      id="textarea"
                      :readonly="accion == 'Mostrar'"
                      v-model="legajoForm.resumen_ejecutivo"
                      placeholder="Escribe aquí..."
                      rows="3"
                      max-rows="6"
                      :state="validar_input(legajoForm.resumen_ejecutivo)"
                    ></b-form-textarea>
                  </b-form-group>
                </div>
              </b-col>
            </b-row>
            <!-- <b-row>
              <b-col>
                <b-form-group id="input-group-16" label="Celular:" label-for="input-16"
                :state="validar_celular"
                class="label"
                invalid-feedback="Debe ingresar un número celular válido"  
                >
                    <b-form-input
                    id="input-16"
                    class="input"
                    v-model="legajoForm.celular"
                    placeholder="Ingrese numero celular"
                    :readonly="accion == 'Mostrar'"
                    autocomplete="off"
                    type="text"
                    @keypress="isNumber($event)"
                    required
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-15" label="Teléfono:" label-for="input-15"
                :state="validar_telefono"
                class="label"
                invalid-feedback="Debe ingresar un número de teléfono válido"
                >
                    <b-form-input
                    id="input-15"
                    class="input"
                    v-model="legajoForm.telefono"
                    placeholder="Ingrese numero de telefóno"
                    :readonly="accion == 'Mostrar'"
                    autocomplete="off"
                    type="text"
                    @keypress="isNumber($event)"
                    required
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row> -->


            <!-- INCREMENTABLE TELEFONO -->
            <div v-for="(input, i) in numeroForm" :key="i">
              <hr>
              <b-row>
                  <b-col class="text-left">
                    <label for="duration" style="font-size: 13px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
                    variant="secondary"><b>Número de celular y/o teléfono de contacto #{{i+1}}</b></label>
                  </b-col>
                  <!-- <div v-if="accion == 'Crear'">
                    <b-col class="text-right" v-if="info_numeros != undefined">
                      <b-button v-if="i >= info_numeros.length" style="background-color:white; border-color:white" @click="remove(i)" size="sm">
                        <b-icon icon="x-circle" size="lg" variant="danger"></b-icon>
                      </b-button>
                    </b-col> 
                  </div>
                  <div v-else> -->
                    <b-col
                     class="text-right">
                      <!-- <b-button 
                      v-if="accion == 'Mostrar' || accion == 'Editar' "
                      :disabled="accion == 'Mostrar'"
                      @click="remove_number(i)" style="background-color:white; border-color:white;" size="sm"> 
                      <b-icon icon="x-circle" size="lg" variant="danger"></b-icon>
                      </b-button> -->
                      <b-button 
                      v-if=" i < length_info_numero"
                      :disabled="accion == 'Mostrar'"
                      @click="remove_number(i)" style="background-color:white; border-color:white;" size="sm"> 
                      <b-icon icon="x-circle" size="lg" variant="danger"></b-icon>
                      </b-button>

                      <!-- <b-button 
                      v-if="accion == 'Crear'" 
                      style="background-color:white; border-color:white" @click="remove(i)" size="sm">
                        <b-icon icon="x-circle" size="lg" variant="danger"></b-icon>
                      </b-button> -->
                      <b-button 
                      v-if=" i >= length_info_numero"
                      style="background-color:white; border-color:white" @click="remove(i)" size="sm">
                        <b-icon icon="x-circle" size="lg" variant="danger"></b-icon>
                      </b-button>
                    </b-col>
                  <!-- </div>                          -->
                  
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
                      autocomplete="off"
                      trim
                      v-b-tooltip.hover title="Ingrese su numero telefonico"
                      ></b-form-input>
                  </b-form-group>
                </b-col>
                <b-col cols="6">
                  <!-- <b-form-group label="Descripción:" 
                  class="label"
                  :state="v_descricion(i)"
                  invalid-feedback="Debe ingresar descripcion del telefono"
                  >
                    <b-form-input
                    v-model="input.descripcion"
                    :formatter="formatter"
                    :readonly="accion == 'Mostrar'"
                    class="input"
                    placeholder="Ingrese descripción del telefóno y/o celular"
                    autocomplete="off"
                    trim
                    ></b-form-input>
                  </b-form-group> -->
                  <b-form-group id="input-group-17" label="Descripción" label-for="input-17"
                  :state="v_descricion(i)"
                  class="label"
                  invalid-feedback="Debe ingresar descripción del telefono"  
                >
                    <b-form-select
                      v-model="input.descripcion"
                      :disabled="accion == 'Mostrar'"
                      class="input mt-0"
                      :options="optionTelefono"
                      trim
                      v-b-tooltip.hover title="Seleccione la caracteristica de su numero"
                      >
                      <template v-slot:first> 
                        <option :value="null" disabled>Seleccione tipo de telefono</option>
                      </template>
                    </b-form-select>
                </b-form-group>
                </b-col>
                <b-col cols="3">
                    <b-form-group label="Estado:" class="label"
                    >
                      <b-form-select
                      v-model.trim="input.estado"
                      class="input mt-0"
                      :disabled="flag_false == 'false'"
                      :options="optionEstadoTelefono"
                      trim
                      v-b-tooltip.hover title="Seleccione el estado de su numero"
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione estado del número</option>
                      </template>
                      </b-form-select>
                    </b-form-group>
                </b-col>
              </b-row>
            </div> 

            <div class="pb-3">
                <b-button 
                  pill
                  :disabled="accion == 'Mostrar'" 
                  size="sm" 
                  variant="success" 
                  @click="add" 
                  class="text-center"
                  >
                  <b-icon icon="plus-circle-fill" size="sm" variant="light"></b-icon>
                   Añadir Número&nbsp;&nbsp;&nbsp;
                </b-button>
            </div>
                        <!--Spinner-->
            <b-row class="text-center">
              <b-col>
                <b-spinner v-if="loadCarga"  variant="primary" ></b-spinner>  
              </b-col>
            </b-row>
            <!-- <div v-if="accion != 'Mostrar'">
            <b-form-group
              :state="validar_declaracion_jurada"
                invalid-feedback="Debe Aceptar los Términos y Condiciones"
              class="text-center"               
              >
              <b-alert
               show variant="primary" class="text-left border rounded y m-3 p-3" size="sm">
                <b-form-checkbox  v-model="legajoForm.desclaracion_jurada" size="sm" style="font-size: 14px; font-family: 'Poppins',
                'Arial', 'Helvetica Neue', sans-serif; display: -webkit-box; -webkit-line-clamp: 2 !important;-webkit-box-orient: horizontal;
                "><b>Importante: </b>Todos los datos consignados en este formulario, serán considerados con carácter de Declaración Jurada. Los datos que no registren, serán obviados de su legajo personal.</b-form-checkbox>
              </b-alert>
            </b-form-group>
            </div> -->
            <b-row class="text-center">
              <b-col>
                <!-- <b-button v-if="accion == 'Crear' || accion == 'Editar'" variant="danger" @click="limpiar" squared>Limpiar</b-button> -->
                <b-button v-if="accion == 'Crear'" @click="validar()" variant="success" squared  
                >
                  Registrar
                </b-button>
                <b-button
                  v-if="accion == 'Mostrar'"
                  @click="accion = 'Editar'"
                  variant="warning"
                  squared
                  >Editar</b-button
                >
                <b-button v-if="accion == 'Editar'" @click="validar()" variant="success" squared
                >Actualizar</b-button>
              </b-col>
            </b-row>
    </b-card>
    </b-container>
  </div>
</template>

<script>

export default {
  name: "tabs-datos-personales",
  props: {
    personal: Object,
    info_numeros: Array,
    rol: Number,
    personal_obs: Object,
    documentoConDNI:String
  },
  data() {
    return { 
      flag_false: "false",
      flag_buscar_dni: false,
      // num_dni:null,
      status_encontrado: true,
      persona_id: null,
      accion: "",
      load:false,
      loadCarga:false,
      messageload:null,
      encontradnibool:false,
      type:null,
      legajoForm: {
        nombres: null,
        apellido_paterno: null,
        apellido_materno: null,
        nacionalidad: null,
        sexo: null,
        fecha_nacimiento: null,
        correo_institucional: null,
        correo_principal: null,
        estado_civil: null,
        grupo_sanguineo: null,
        desclaracion_jurada:null,
        num_dni:null,
        resumen_ejecutivo:null,
      },
      numeroForm: [
        {
          id: null,
          numero: null,
          descripcion: null,
          // persona_id: this.personal.id == null ? null : this.personal.id,
          persona_id: null,
          estado: true,
        },
      ],
      optionPais: [],
      optionTelefono:[
        { value: 'PROPIO', text: 'PROPIO' },
        { value: 'INSTITUCIONAL', text: 'INSTITUCIONAL' },
      ],
      optionEstadoCivil: [
          { value: 'Soltero', text: 'SOLTERO' },
          { value: 'Casado', text: 'CASADO' },
          { value: 'Viudo', text: 'VIUDO' },
          { value: 'Divorciado', text: 'DIVORCIADO' },
          { value: 'Conviviente', text: 'CONVIVIENTE' },
          { value: 'ND', text: 'ND'},
      ],
      optionEstadoTelefono: [
          { value: true, text: 'ACTIVO' },
          { value: false, text: 'INACTIVO' },
      ],
      optionGrupoSanguineo: [
          // { value: 'A', text: 'A' },
          // { value: 'B', text: 'B' },
          // { value: 'AB', text: 'AB' },
          // { value: 'O', text: 'O' },
          { value: 'O-', text: 'O-'},
          { value: 'O+', text: 'O+'},
          { value: 'A-', text: 'A-'},
          { value: 'A+', text: 'A+'},
          { value: 'B-', text: 'B-'},
          { value: 'B+', text: 'B+'},
          { value: 'AB-', text: 'AB-'},
          { value: 'AB+', text: 'AB+'},
          { value: 'ND', text: 'ND'}
      ],
      state_registro: false,
      idx: 0,
      is_loading: false,
      length_info_numero: 0,
      state_check: null,   
      observaciones: 'S/O',
    };
  },
  beforeUpdate(){    
    if(this.legajoForm.desclaracion_jurada == undefined || this.legajoForm.desclaracion_jurada == false)
      this.state_check = false;
    if(this.legajoForm.desclaracion_jurada == true)
      this.state_check = true;    
    // console.log("this.legajoForm.desclaracion_jurada", this.state_check);
  },
  created() {
  console.log("Mi DNI ES", this.documentoConDNI);
    if(this.personal_obs != null) this.observaciones = this.personal_obs.observacion;
    this.loadPaises();
    if(this.info_numeros != undefined) this.length_info_numero = this.info_numeros.length   
    // console.log("length_info_numero" , this.length_info_numero);
    if (!this.personal || !this.personal.id) {
      this.accion = "Crear";
      // this.accion = "Mostrar";
      this.flag_buscar_dni = true;
    } else {
      
      this.legajoForm = {
        nombres: this.personal.nombres,
        apellido_paterno: this.personal.apellido_paterno,
        apellido_materno: this.personal.apellido_materno,
        nacionalidad: this.personal.nacionalidad,
        sexo: this.personal.sexo,
        fecha_nacimiento: this.personal.fecha_nacimiento,
        correo_institucional: this.personal.correo_institucional,
        correo_principal: this.personal.correo_principal,
        // telefono: this.personal.telefono,
        // celular: this.personal.celular,
        num_dni:this.num_dni,
        estado_civil: this.personal.estado_civil,
        grupo_sanguineo: this.personal.grupo_sanguineo,
        resumen_ejecutivo:this.personal.resumen_ejecutivo,
      };
      console.log("Los Datos Personales",this.legajoForm);
      // console.log("numeros", this.personal);
      if(this.info_numeros.length >= 1){
        for(let i=0; i<this.info_numeros.length; i++){
          if(this.rol!=5){
            if(i == 0){
              this.numeroForm[0] = {
                id: this.info_numeros[i].id,  
                numero: this.info_numeros[i].numero,  
                persona_id: this.personal.id,  
                descripcion: this.info_numeros[i].descripcion,  
                estado: this.info_numeros[i].estado,  
              };
            }
            else{
              this.numeroForm.push({
                id: this.info_numeros[i].id,  
                numero: this.info_numeros[i].numero,  
                persona_id: this.personal.id,  
                descripcion: this.info_numeros[i].descripcion,  
                estado: this.info_numeros[i].estado,  
              });
            }
          }else{
            if(i == 0){
              this.numeroForm[0] = {
                id: this.info_numeros[i].id,  
                numero: this.info_numeros[i].numero,  
                persona_id: this.personal.id,  
                descripcion: this.info_numeros[i].descripcion,  
                estado: this.info_numeros[i].estado_numero,  
              };
            }
            else{
              this.numeroForm.push({
                id: this.info_numeros[i].id,  
                numero: this.info_numeros[i].numero,  
                persona_id: this.personal.id,  
                descripcion: this.info_numeros[i].descripcion,  
                estado: this.info_numeros[i].estado_numero,  
              });
            }
          }
        }
      }
      this.flag_buscar_dni = false;
      this.accion = "Mostrar";
    }
    this.is_loading = true;
  },
  computed: {
     validar_nombre() {
    //   if(this.state_registro)
    //     return (this.legajoForm.nombres == null) ? false : this.legajoForm.nombres.length > 1 && this.legajoForm.nombres.length <= 50;
    //   return (this.legajoForm.nombres == null) ? null : this.legajoForm.nombres.length > 1 && this.legajoForm.nombres.length <= 50;
     },
     validar_apellidoP() {
    //   if(this.state_registro)
    //     return (this.legajoForm.apellido_paterno == null) ? false : this.legajoForm.apellido_paterno.length > 1 && this.legajoForm.apellido_paterno.length <= 50;
    //   return (this.legajoForm.apellido_paterno == null) ? null : this.legajoForm.apellido_paterno.length > 1 && this.legajoForm.apellido_paterno.length <= 50;      
     },
     validar_apellidoM() {
    //   if(this.state_registro)
    //     return (this.legajoForm.apellido_materno == null) ? false : this.legajoForm.apellido_materno.length > 1 && this.legajoForm.apellido_materno.length <= 50;
    //   return (this.legajoForm.apellido_materno == null) ? null : this.legajoForm.apellido_materno.length > 1 && this.legajoForm.apellido_materno.length <= 50;
     },
     validar_correoI() {
    //   const email_pattern = /^[a-z0-9!#$%&'*+/=?^_`{|}~-]+(?:\.[a-z0-9!#$%&'*+/=?^_`{|}~-]+)*@(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)?(unsa.edu.pe)$/;
    //   if(this.state_registro)
    //     return (this.legajoForm.correo_institucional == null) ? false : email_pattern.test(this.legajoForm.correo_institucional) && this.legajoForm.correo_institucional.length > 0 && this.legajoForm.correo_institucional.length <= 50;
    //   return (this.legajoForm.correo_institucional == null) ? null : email_pattern.test(this.legajoForm.correo_institucional) && this.legajoForm.correo_institucional.length > 0 && this.legajoForm.correo_institucional.length <= 50;
     },
     validar_correoP() {
    //   const email_pattern = /^[a-z0-9!#$%&'*+/=?^_`{|}~-]+(?:\.[a-z0-9!#$%&'*+/=?^_`{|}~-]+)*@(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/;
    //   if(this.state_registro)
    //     return (this.legajoForm.correo_principal == null) ? false : email_pattern.test(this.legajoForm.correo_principal) && this.legajoForm.correo_principal.length > 0 && this.legajoForm.correo_principal.length <= 50;
    //   return (this.legajoForm.correo_principal == null) ? null : email_pattern.test(this.legajoForm.correo_principal) && this.legajoForm.correo_principal.length > 0 && this.legajoForm.correo_principal.length <= 50;
     },
    // validar_celular() {
    //   const celular_pattern = /[0123456789]{8,}/;
    //   if(this.state_registro)
    //     return (this.legajoForm.celular == null) ? false :  celular_pattern.test(this.legajoForm.celular) && this.legajoForm.celular.length >= 8;
    //   return (this.legajoForm.celular == null) ? null : celular_pattern.test(this.legajoForm.celular) && this.legajoForm.celular.length >= 8;
    // },
    // validar_telefono() {
    //   const telefono_pattern = /[0123456789]{6,}/;
    //   if(this.state_registro)
    //     return (this.numeroForm[idx].numero == null) ? false : telefono_pattern.test(this.numeroForm[idx].numero) && this.numeroForm[idx].numero.length <= 9;
    //   return (this.numeroForm[idx].numero == null) ? null : telefono_pattern.test(this.numeroForm[idx].numero) && this.numeroForm[idx].numero.length <= 9;
    // },
     validar_sexo() {
    //   return (this.state_registro && this.legajoForm.sexo == null) ?  false : true;
     },
     validar_nacionalidad() {
    //   return (this.state_registro && this.legajoForm.nacionalidad == null) ?  false : true;
     },
     validar_fechaN(){
    //   return (this.state_registro && this.legajoForm.fecha_nacimiento == null) ?  false : true;
     },
     validar_EstadoC(){
    //   return (this.state_registro && this.legajoForm.estado_civil == null) ?  false : true;
     },
     validar_grupoS(){
    //   return (this.state_registro && this.legajoForm.grupo_sanguineo == null) ?  false : true;
     },
    validar_declaracion_jurada(){  
      return (this.state_check == false) ?  false : true;
    },
  },
  methods: {
    validar_input(param){
      if (this.state_registro)
        return (param == null) ? false : param.length > 0 && param.length <= 200;
      return (param == null) ? null : param.length > 0 && param.length <= 200;
    },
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

    // v_estado(idx){
    //   return (this.state_registro && this.numeroForm[idx].estado == null) ?  false : true;
    // },

    add() {
      this.idx++;
      this.numeroForm.push({
        id: null,
        numero: null,
        // persona_id: this.personal.id != null ? this.personal.id : null,
        persona_id: null,
        descripcion: null,
        estado: true,
      });
    },

    remove(index){
      this.idx--;
      this.numeroForm.splice(index, 1)
    },
    remove_number(index){
      // this.idx--;
      // this.numeroForm.splice(index, 1)
      this.$bvModal.msgBoxConfirm('¿Está seguro que desea eliminar este número de contacto?', {
          title: 'Confirmación',
          size: 'sm',
          buttonSize: 'sm',
          headerBgVariant: 'primary',
          okVariant: 'primary',
          okTitle: 'SI',
          cancelTitle: 'NO',
          footerClass: 'p-2',
          hideHeaderClose: false,
          centered: true
        })
        .then(value => {
          // console.log("datos a eliminar", index);
          // console.log("datos a eliminar", value);
          // console.log("datos a eliminar", this.numeroForm[index]);

          if(value == true){
            let formData = new FormData();
            const json = JSON.stringify(this.numeroForm[index]);
            formData.append("numeroForm", json);
            // console.log("datos a eliminar", this.numeroForm[index]);
            if(this.rol!=5){
              // PARA ROL ESCALAFON
              axios
              .post(route("escalafon.eliminar_numero"), formData)
              .then((response) => {
                this.show_mensaje(response.data.mensaje, response.data.status);
                location.reload();
              })
              .catch((error) => {
                this.$forceUpdate();
                console.log("Error: " + error);
              });
            }else{
              // PARA ROL TRABAJADOR
              axios
              .post(route("trabajador.eliminar_numero"), formData)
              .then((response) => {
                this.show_mensaje(response.data.mensaje, response.data.status);
                location.reload();
              })
              .catch((error) => {
                this.$forceUpdate();
                console.log("Error: " + error);
              });
            }

          }
          })
          .catch(err => {
            // An error occurred
          })

    },

    validar(){
      this.state_registro = true;
      // if(this.validar_nombre == false || this.validar_nombre == null ||
      //    this.validar_apellidoP == false || this.validar_apellidoP == null ||
      //    this.validar_apellidoM == false || this.validar_apellidoM == null || 
      //    this.validar_correoI == false || this.validar_correoI == null ||
      //    this.validar_correoP == false || this.validar_correoP == null || 
      //    this.validar_sexo == false || this.validar_sexo == null ||
      //    this.validar_nacionalidad == false || this.validar_nacionalidad == null || 
      //    this.validar_fechaN == false || this.validar_fechaN == null ||
      //    this.validar_EstadoC == false || this.validar_EstadoC == null || 
      //    this.validar_grupoS == false || this.validar_grupoS == null)
      //     return;
      // if(this.validar_declaracion_jurada == false || this.validar_declaracion_jurada == null)
      //   return;
      this.legajoForm.desclaracion_jurada == null;
      
      for(let i=0; i<this.numeroForm.length; i++){
        if(
          this.v_telefono(i) == false || this.v_telefono(i) == null ||
          this.v_descricion(i) == false || this.v_descricion(i) == null 
          )
        return;
      }
      if(this.accion == "Crear")
        this.registrar();
      else if(this.accion == "Editar")
        this.actualizar();
    },
    isNumber (event) {
      if (!/^[0-9]+$/.test(event.key) || event.key === '.') return event.preventDefault();
    },
    isText (event) {
      if (!/^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$/g.test(event.key) || event.key === '.') return event.preventDefault();
    },
    // formatCelular(e){
    //  return String(e).substring(0,9);
    // },    
    // formatTelefono(e){
    //  return String(e).substring(0,9);
    // },
    formatter (value, event) {
      // return String(value).substring(0,50).toUpperCase();
      const {
        target: {
          selectionEnd,
          selectionStart
        }
      } = event

      setTimeout(() => {
        event.target.selectionStart = selectionStart;
        event.target.selectionEnd = selectionEnd;
      })

      return value.replace(/\s+/g, ' ').toUpperCase();
    },
    formatter_minus (value) {
      // return String(value).substring(0,50).toLowerCase();
      const {
        target: {
          selectionEnd,
          selectionStart
        }
      } = event

      setTimeout(() => {
        event.target.selectionStart = selectionStart;
        event.target.selectionEnd = selectionEnd;
      })

      return value.replace(/\s+/g, ' ').toLowerCase();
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
    async getNameFromApisPeru(dni) {
      console.log("Mi dni",dni);
      this.encontradnibool=false;
      this.load = true;
      await axios
        .get(
          `https://my.apidev.pro/api/dni/${dni}?api_token=cead8aaca89d237f5f2c0dc3c844b0df13182451e15fbb2f1183fcc79069290f`
        )
        .then((response) => {
          //console.log("response: ");
          //console.log(response);
          
          if (response.data) {
            console.log("response", response);            
            if (!response.data.success) {
              this.$nextTick(() => {
                // this.status_encontrado = true;
              });
            } else {
              // console.log("ENCONTRADO:", response.data);
              this.$nextTick(() => {
                // this.status_encontrado = false;
                this.legajoForm.nombres = response.data.data.nombres;              
                this.legajoForm.apellido_paterno = response.data.data.apellido_paterno;
                this.legajoForm.apellido_materno = response.data.data.apellido_materno;
                this.legajoForm.nacionalidad = "PERU";
                // if(response.data.data.sexo == "MASCULINO") this.legajoForm.sexo = "Masculino";
                response.data.data.sexo == "MASCULINO" ? this.legajoForm.sexo = "Masculino" : this.legajoForm.sexo = "Femenino"

                this.legajoForm.fecha_nacimiento = response.data.data.fecha_nacimiento;
                this.load = false;
              });
            }
            /*console.log("getNameFromApisPeru");
            console.log("this.status_encontrado: ");
            console.log(this.status_encontrado);*/
          }
        })
        .catch((error) => {
          // this.status_encontrado = false;
          console.log(error);
          console.log("No encontrado error2");
          this.messageload="documento no válido";
          this.encontradnibool = true;
          this.load = false;
          // console.log("getNameFromApisPeru");
          // console.log("this.status_encontrado: ");
          // console.log(this.status_encontrado);
        });
    },
    registrar() {
      let formData = new FormData();
      const json1 = JSON.stringify(this.legajoForm);
      const json2 = JSON.stringify(this.numeroForm);
      
      formData.append("legajoForm", json1);
      formData.append("numeroForm", json2);
      
      if(this.rol!=5){
        this.loadCarga=true;
      axios
        .post(route("escalafon.personales.store"), formData)
        .then(response => {
          if(response.data.status){
            this.persona_id = response.data.persona_id;
            this.accion = "Mostrar";
            this.$emit('persona_id', this.persona_id);
            this.$emit('sgte', true);
            this.show_mensaje(response.data.mensaje, response.data.status);
            this.loadCarga =false;
          }
        })
        .catch((error) => {
          console.log("Error: " + error);
        });
      }else{
        this.loadCarga = true;
      axios
        .post(route("trabajador.personales.store"), formData)
        .then(response => {
          if(response.data.status){
            this.persona_id = response.data.persona_id;
            this.accion = "Mostrar";
            this.$emit('persona_id', this.persona_id);
            this.$emit('sgte', true);
            this.loadCarga =false;
            this.show_mensaje(response.data.mensaje, response.data.status);
          }
        })
        .catch((error) => {
          console.log("Error: " + error);
        });
      }
    },
    actualizar() {
      let id_persona =  this.persona_id == null ? this.personal.id : this.persona_id;
      if(this.rol!=5){
         axios
        .put(route("escalafon.personales.update", id_persona), this.legajoForm)
        .then(response => {
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
          this.actualizar_numero();
        })
        .catch((error) => {
          console.log("Error: " + error);
        });
      }else{
        this.loadCarga =true;
        if(this.legajoForm.resumen_ejecutivo=="") 
              this.legajoForm.resumen_ejecutivo = this.legajoForm.resumen_ejecutivo==""?null:this.legajoForm.resumen_ejecutivo;
        axios
        .put(route("trabajador.personales.update", id_persona), this.legajoForm)
        .then(response => {
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
          this.actualizar_numero();
          this.loadCarga=false;
        })
        .catch((error) => {
          console.log("Error: " + error);
        });
      }
     
    },
    actualizar_numero(){
      let formData = new FormData();
      const json = JSON.stringify(this.numeroForm);
      const json1 = JSON.stringify(this.personal);
      
      formData.append("numeroForm", json);
      formData.append("personal", json1);
      
      if(this.rol!=5){
        this.loadCarga=true;
      axios
        .post(route("escalafon.actualizar_numero"), formData)
        .then((response) => {
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
          this.loadCarga =false;
          // location.reload();
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
      }else{
         axios
        .post(route("trabajador.actualizar_numero"), formData)
        .then((response) => {
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
          // location.reload();
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });
      }

// sasda
    },
    limpiar() {
      this.legajoForm.nombres = null;
      this.legajoForm.apellido_paterno = null;
      this.legajoForm.apellido_materno = null;
      this.legajoForm.nacionalidad = null;
      this.legajoForm.sexo = null;
      this.legajoForm.fecha_nacimiento = null;
      this.legajoForm.correo_institucional = null;
      this.legajoForm.correo_principal = null;
      // this.legajoForm.telefono = null;
      // this.legajoForm.celular = null;
      this.legajoForm.estado_civil = null;
      this.legajoForm.grupo_sanguineo = null;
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