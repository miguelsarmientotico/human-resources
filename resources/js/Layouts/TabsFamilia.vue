<template>
  <div>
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
        header="Información del Familiar"
        header-bg-variant="secondary"
        header-text-variant="white"
    >   
    <b-row>
      <b-col cols="8">
        <h5 style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
         variant="secondary">Datos Personales del familiar</h5>
      
      </b-col>
      <!-- <b-col v-if="this.tipo_familiar == 1" class="text-right" cols="3">
        <h5 style="margin-top:0.2rem; font-size: 12px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
         variant="secondary">Es Cónyuge?:</h5>
      </b-col > -->
      <!-- <b-col v-if="this.tipo_familiar == 1" class="text-right" cols="1">
         <b-form-checkbox switch size="sm"
          :disabled="this.tipo_familiar != 1 || accion == 'Mostrar'"
          v-model="switch_conyuge"
          style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
          variant="secondary"></b-form-checkbox>
      </b-col> -->
    </b-row>
            <b-row v-if="this.flag_buscar_dni == true">
              <b-col>
                <b-alert show variant="dark">
                  <b-container fluid style="margin-bottom: -1rem">
                    <b-row>
                      <b-col cols="11">
                        <b-form-group
                        class="label"
                        >
                          <b-form-input
                            required
                            v-model="num_dni"
                            placeholder="Ingrese número de documento nacional de identidad (D.N.I)"
                            @keypress="isNumber"
                            maxlength="8"
                            autocomplete="off"
                            size="sm"
                          ></b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col cols="1" class="text-right">
                          <b-button size="sm" style="background-color:#64001D !important;" @click="getNameFromApisPeru(num_dni)" 
                            ><b-icon icon="search"
                          ><span>BUSCAR</span></b-icon>
                          </b-button>
                      </b-col>
                    </b-row>
                  </b-container>
                </b-alert>
              </b-col>
           
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-24" label="Tipo Familiar" label-for="input-24"
                 class="label"
                invalid-feedback="Indique Tipo Familiar">
                    <b-form-select 
                      v-model="familiarForm.tipoFamilia"
                      :options="optionTipoFamilia"
                      :disabled="accion == 'Mostrar'"
                      class="input mt-0"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione Tipo de Familia</option>
                      </template>
                    </b-form-select>
            </b-form-group>
              </b-col>
            </b-row>
            <hr v-if="this.flag_buscar_dni == true">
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
                <b-form-group id="input-group-10" label="Nacionalidad:" label-for="input-10"
                :state="validar_nacionalidad"
                style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
                invalid-feedback="Debe seleccionar el pais"        
                >
                  <v-select 
                  v-model="familiarForm.nacionalidad"
                  :options="optionPais"
                  label="text"
                  value="value"
                  style="border-radius:8px;"
                  :reduce="(pais) => pais.value"
                  placeholder="Búsqueda por nombre de país"
                  :disabled="accion == 'Mostrar'"
                  class="mt-0 input"
                  trim
                />
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-11" label="Sexo:" label-for="input-11"
                :state="validar_sexo"
                class="label"
                invalid-feedback="Debe seleccionar el sexo"        
                >
                    <b-form-radio
                      v-model="familiarForm.sexo"
                      :disabled="accion == 'Mostrar'"
                      value="Masculino"
                      trim
                      style="color: #3b3342;"
                      ><span style="font-weight: 100 !important;
                       font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                      ">Masculino</span>
                    </b-form-radio>
                    <b-form-radio
                      v-model="familiarForm.sexo"
                      :disabled="accion == 'Mostrar'"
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
                invalid-feedback="Debe seleccionar la fecha de nacimiento">
                  <!-- <b-form-datepicker
                    id="example-datepicker"
                    v-model="familiarForm.fecha_nacimiento"
                    :disabled="accion == 'Mostrar'"
                    locale="es-ES"
                    autocomplete="off"
                    class="input"
                    placeholder="Seleccione fecha"
                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                    trim
                  >
                  </b-form-datepicker>  -->
                  <b-form-input
                      :id="`type-${type}`"
                      type="date"
                      v-model="familiarForm.fecha_nacimiento"
                      :disabled="accion == 'Mostrar'"
                      placeholder="Fijar fecha"
                      locale="es-ES"
                      trim
                    ></b-form-input>
                </b-form-group>  
              </b-col>
            </b-row>
            <b-row>
              <!-- <b-col>
                <b-form-group id="input-group-17" label="Estado Civil:" label-for="input-17"
                  :state="validar_EstadoC"
                  class="label"
                  invalid-feedback="Debe seleccionar el estado civil"  
                >
                    <b-form-select 
                      v-model="familiarForm.estado_civil" 
                      :disabled="accion == 'Mostrar'"
                      :options="optionEstadoCivil"
                      class="input mt-0"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione estado civil</option>
                      </template>
                    </b-form-select>
                </b-form-group>
                
              </b-col> -->
              
            </b-row>
           
            <!--<b-row>
               <b-col>
                <b-form-group id="input-group-16" label="Celular:" label-for="input-16"
                :state="validar_celular"
                class="label"
                invalid-feedback="Debe ingresar el número celular"  
                >
                    <b-form-input
                    id="input-16"
                    v-model="familiarForm.celular"
                    placeholder="Ingrese numero celular"
                    :readonly="accion == 'Mostrar'"
                    autocomplete="off"
                    type="text"
                    @keypress="isNumber($event)"
                    trim
                    class="input"
                    ></b-form-input>
                </b-form-group>
              </b-col> -->
              <!-- <b-col>
                <b-form-group id="input-group-15" label="Teléfono:" label-for="input-15"
                :state="validar_telefono"
                class="label"
                invalid-feedback="Debe ingresar el número teléfono"  
                >
                    <b-form-input
                    id="input-15"
                    v-model="familiarForm.telefono"
                    placeholder="Ingrese numero de telefóno"
                    :readonly="accion == 'Mostrar'"
                    autocomplete="off"
                    class="input"
                    type="text"
                    @keypress="isNumber($event)"
                    trim
                    ></b-form-input>
                    <div v-if="$page.props.errors.telefono" class="text-danger">
                    {{ $page.props.errors.telefono }}
                    </div>
                </b-form-group>                
              </b-col> 
            </b-row>-->
            <b-row>
              <b-col>
                <b-form-group id="input-group-18" label="Grupo Sanguineo:" label-for="input-18"
                class="label"
                invalid-feedback="Debe seleccionar el grupo sanguineo del trabajador"  
                >
                    <b-form-select
                      v-model="familiarForm.grupo_sanguineo"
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
              <b-col>
                <b-form-group id="input-group-14" label="Correo Personal: (Opcional)" label-for="input-14"
                class="label"
                invalid-feedback="Debe ingresar un correo personal válido"  
                >
                    <b-form-input
                    id="input-14"
                    v-model="familiarForm.correo_principal"
                    :readonly="accion == 'Mostrar'"
                    placeholder="Ingrese correo personal"
                    autocomplete="off"
                    :formatter="formatter_minus"
                    trim
                    class="input"
                    ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group label="Labora en la UNSA?" label-for="input-11"
                  :state="validar_es_unsa"
                  class="label"
                  invalid-feedback="Debe confirmar la pregunta"        
                >
                    <b-form-radio
                      v-model="familiarForm.es_unsa"
                      :disabled="accion == 'Mostrar'"
                      value="true"
                      trim
                      style="color: #3b3342;"
                      ><span style="font-weight: 100 !important;
                       font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                      ">Si</span>
                    </b-form-radio>
                    <b-form-radio
                      v-model="familiarForm.es_unsa"
                      :disabled="accion == 'Mostrar'"
                      value="false"
                      style="color: #3b3342;
                       font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                      "
                      trim
                      ><span style="font-weight: 100 !important">No</span>
                    </b-form-radio>
                </b-form-group>
              </b-col>
              <b-col>
                  <b-form-group id="input-group-14" label="D.N.I.:" label-for="input-14"
                    class="label"
                  >
                      <b-form-input
                        v-model="familiarForm.number_dni"
                        :readonly="accion == 'Mostrar' || accion == 'Crear'"
                        placeholder="Ingrese número D.N.I."
                        autocomplete="off"
                        :formatter="formatter_minus"
                        trim
                        class="input"
                      ></b-form-input>
                  </b-form-group>
              </b-col>
            </b-row>
            <hr>
            <h5 style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; margin-top: 1.75rem;"
         variant="secondary">Lugar de Nacimiento del {{ tipo }}</h5>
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
            </b-row>
            <b-row>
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
              <b-col v-if="form.paisN == 'PERU'">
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
              <!-- <b-col>
                <b-form-group id="input-group-25" label="Dirección:" label-for="input-25"
                :state="validar_direccionN"
                invalid-feedback="Indique dirección"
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
              </b-col> -->
            </b-row>

            <!-- AQUI VA EL FORMULARIO DE LOS TELEFONOS -->
            <div v-for="(input, i) in numeroForm" :key="i">
              <hr>
              <b-row>
                  <b-col class="text-left">
                    <label for="duration" style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; margin-top: 0.5rem;"
                     variant="secondary">Número de celular y/o teléfono del {{ tipo }}</label>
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
                  </b-form-group>
                </b-col>
                <b-col cols="3">
                    <b-form-group label="Estado:" class="label"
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
            <div v-if="this.tipo_familiar == 1 && this.switch_conyuge == true">
              <b-row v-if="accion == 'Crear' || accion == 'Editar' || has_file">
              <b-col cols="12" class="text-center"  style=" background-color: #74788D;">
                <div show variant="dark"><label for="duration" style="color: white;font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; margin-top: 0.5rem; !important"
                  >Partida de Matrimonio</label></div>
              </b-col>
              <b-col cols="12">
                <b-card-body class="text-center tw-justify-items-center mt-0 mb-0 ml3 mr3 pt-0 pb-0 pl3 pr3">
                <div
                    class="border border-secondary rounded text-secondary m-3 p-3"
                    style="border-width: 3px !important"
                  >
                  <div v-if="has_file"
                    class="m-0 text-light rounded container" style="text-align: center !important;">
                    <b-button
                      style="background-color:#311b92; width: 300px;"
                      size="sm"
                      @click="showDocument()"
                      title="Ver documento"
                    >
                      <span style="font-size:14px;">Ver Documento</span>
                      <i class="fa fa-eye" style="color:white !important;"></i>
                    </b-button>
                  </div>
                    <div class="w-8 border-r px-1">
                      <div class="container">
                        <div class="m-2" v-if="files.status_doc == null || files.status_doc == false">
                          Ningún archivo seleccionado
                        </div>
                        <div v-else class="m-2">
                          <b>Archivo cargado:</b> {{ files.file_doc.name }}
                        </div>
                        <div
                            class="text-center text-light rounded container"
                            :style="accion == 'Crear' || accion == 'Editar' ? 
                            'background-color: #113b66; width: 300px' : 'background-color: #c4c0c1; width: 300px'"
                          >
                            <label>
                              <span
                                v-if="files.status_doc == null || files.status_doc == false"
                                >Click para subir archivo
                              </span>
                              <span v-else>Click para cambiar archivo</span>
                              <input
                                @change="verNombreArchivo($event)"
                                type="file"
                                class="sr-only"
                                :disabled="accion == 'Mostrar'"
                              />
                            </label>
                          </div>
                      </div>
                    </div>
                  </div>  
                  </b-card-body>
              </b-col>
            </b-row>
            </div>
            <div v-if="this.es_pdf == false">
              <b-alert show variant="danger">(*) El archivo debe estar en formato PDF</b-alert>
            </div>              
            <div v-if="this.tamaño_maximo_archivo == false">
              <b-alert show variant="danger">(*) El archivo no debe superar los 10 MB.</b-alert>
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
  name: "tabs-familia",
  props: {
    persona_id: Number,
    tipo_familiar: Number,
    info_familiar: Object,
    rol: Number,
  },
  data() {
    return {
      type:'date',
      has_file: false,
      files: {
        status_doc: null,
        file_doc: null,
      },
      tamaño_maximo_archivo:null,
      es_pdf:null,
      switch_conyuge: false,
      flag_buscar_dni: false,
      status_encontrado: false,
      num_dni:null,
      flag_update_label_familiar:false,
      familia_id: null,
      accion: "",
      familiarForm: {
        tipoFamilia:null,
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
        number_dni:null,
      },
      form_nacimiento: {
        ubigeo_id: null,
        // direccion: null,
        // referencia: null,
        tipo: 'N',
        persona_id: this.persona_id,
      },
      numeroForm: [
        {
          id: null,
          numero: null,
          descripcion: null,
          estado: null,
        },
      ],
      form: {
        paisN: "PERU",
        departamentoN: null,
        provinciaN: null,
      },
      optionPais:[],
      optionDepartamentoN:[],
      optionProvinciaN:[],
      optionDistritoN: [],
      optionTipoFamilia:[],
      optionEstadoCivil: [
          { value: 'Soltero', text: 'SOLTERO' },
          { value: 'Casado', text: 'CASADO' },
          { value: 'Viudo', text: 'VIUDO' },
          { value: 'Divorciado', text: 'DIVORCIADO' },
          { value: 'ND', text: 'ND'},
      ],
      tipo: null,
      state_registro: false,
      optionGrupoSanguineo: [
          // { value: 'A', text: 'A' },
          // { value: 'B', text: 'B' },
          // { value: 'AB', text: 'AB' },
          // { value: 'O', text: 'O' },
          { value: 'O-', text: 'O-' },
          { value: 'O+', text: 'O+' },
          { value: 'A-', text: 'A-' },
          { value: 'A+', text: 'A+' },
          { value: 'B-', text: 'B-' },
          { value: 'B+', text: 'B+' },
          { value: 'AB-', text: 'AB-' },
          { value: 'AB+', text: 'AB+' },
      ],
      optionEstadoTelefono: [
          { value: true, text: 'ACTIVO' },
          { value: false, text: 'INACTIVO' },
      ],
      is_loading: false,
      state_check: null,
    };
  },
  beforeUpdate(){    
    if(this.familiarForm.desclaracion_jurada == undefined || this.familiarForm.desclaracion_jurada == false)
      this.state_check = false;
    if(this.familiarForm.desclaracion_jurada == true)
      this.state_check = true;    
    // console.log("this.legajoForm.desclaracion_jurada", this.state_check);
  },
  created() {
    //console.log("El tipo familiar", loadTipoFamiliar());
    this.loadTipoFamiliar();
    //console.log("info_familiar", this.info_familiar);
    this.loadPaises();
    this.loadDepartamentos();
    //console.log("info_familiar:", this.info_familiar);
    if(!this.info_familiar || !this.info_familiar.id){
      this.accion = "Crear";
      this.flag_buscar_dni = true;
    } else {
      console.log("El familiar es : ", this.info_familiar);
      this.familiarForm = {
        nombres: this.info_familiar.nombres,
        apellido_paterno: this.info_familiar.apellido_paterno,
        apellido_materno: this.info_familiar.apellido_materno,
        nacionalidad: this.info_familiar.nacionalidad,
        sexo: this.info_familiar.sexo,
        fecha_nacimiento: this.info_familiar.fecha_nacimiento,
        correo_principal: this.info_familiar.correo_principal,
        tipoFamilia :this.info_familiar.tipo_familiar_id,
        // telefono: this.info_familiar.telefono,
        // celular: this.info_familiar.celular,
        estado_civil: this.info_familiar.estado_civil,
        grupo_sanguineo: this.info_familiar.grupo_sanguineo,
        es_unsa: this.info_familiar.trabajador_unsa,
        number_dni: this.info_familiar.numero_documento,
      };
      this.form_nacimiento = {
        ubigeo_id: this.info_familiar.ubigeo_id,
        // direccion: this.info_familiar.direccion,
        // referencia: this.info_familiar.referencia,
        tipo: 'N',
        persona_id: this.persona_id,
      }
      if(this.info_familiar.id!=null){
        if(this.rol!=5){
          this.numeroForm[0] = {
            id: this.info_familiar.numero_id,  
            numero: this.info_familiar.numero,  
            persona_id: this.info_familiar.id,  
            descripcion: this.info_familiar.descripcion,  
            estado: this.info_familiar.estado,  
          };
        }else{
          this.numeroForm[0] = {
            id: this.info_familiar.numero_id,  
            numero: this.info_familiar.numero,  
            persona_id: this.info_familiar.id,  
            descripcion: this.info_familiar.descripcion,  
            estado: this.info_familiar.estado_numero,  
          };
        }      
      }
      this.form.paisN = this.info_familiar.pais;
      this.form.departamentoN = this.info_familiar.departamento;
      this.form.provinciaN = this.info_familiar.provincia;
      this.flag_buscar_dni = false;
      this.accion = "Mostrar";
    }
    // console.log("this.files.file_doc", process.env.MIX_APP_URL + `api/pm/show/${this.persona_id}`);
    // if(process.env.MIX_APP_URL + `api/pm_trabajador/show/${this.persona_id}` ||
    //    process.env.MIX_APP_URL + `api/pm/show/${this.persona_id}` != '') 
    //   this.switch_conyuge = true;
    // else this.switch_conyuge = false;
    // this.tipo = this.tipo_familiar == 1 ? "Cónyuge" : "Hijo/Hija";
    // this.tipo = this.tipo_familiar == 1 ? "CÓNYUGE" : "Hijo/Hija";
    this.is_loading = true;

   switch(this.tipo_familiar){
    case 1 : this.tipo = "CÓNYUGE"; break;
    case 2 : this.tipo = "HIJO/HIJA"; break;
    case 3 : this.tipo = "DESCENDIENTE"; break;
   }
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
    validar_correoP() {
      const email_pattern = /^[a-z0-9!#$%&'*+/=?^_`{|}~-]+(?:\.[a-z0-9!#$%&'*+/=?^_`{|}~-]+)*@(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/;
      if(this.state_registro)
        return (this.familiarForm.correo_principal == null) ? false : email_pattern.test(this.familiarForm.correo_principal) && this.familiarForm.correo_principal.length > 0 && this.familiarForm.correo_principal.length < 251;
      return (this.familiarForm.correo_principal == null) ? null : email_pattern.test(this.familiarForm.correo_principal) && this.familiarForm.correo_principal.length > 0 && this.familiarForm.correo_principal.length < 251;
    },
    // validar_celular() {
    //   const celular_pattern = /[0123456789]{8,}/;
    //   if(this.state_registro)
    //     return (this.familiarForm.celular == null) ? false : celular_pattern.test(this.familiarForm.celular) && this.familiarForm.celular.length >= 8;
    //   return (this.familiarForm.celular == null) ? null : celular_pattern.test(this.familiarForm.celular) && this.familiarForm.celular.length >= 8;
    // },
    // validar_telefono() {
    //   const telefono_pattern = /[0123456789]{6,9}/;
    //   if(this.state_registro)
    //     return (this.familiarForm.telefono == null) ? false : telefono_pattern.test(this.familiarForm.telefono) && this.familiarForm.telefono.length > 0 && this.familiarForm.telefono.length <= 9;
    //   return (this.familiarForm.telefono == null) ? null : telefono_pattern.test(this.familiarForm.telefono) && this.familiarForm.telefono.length > 0 && this.familiarForm.telefono.length <= 9;
    // },
    validar_sexo() {
      if(this.state_registro)
        return (this.familiarForm.sexo == null) ? false : this.familiarForm.sexo.length > 0 && this.familiarForm.sexo.length < 251;
      return (this.familiarForm.sexo == null) ? null : this.familiarForm.sexo.length > 0 && this.familiarForm.sexo.length < 251;
    },
    validar_es_unsa() {
      // if(this.state_registro)
      //   return (this.familiarForm.es_unsa == null) ? false : this.familiarForm.es_unsa.length > 0 && this.familiarForm.es_unsa.length < 251;
      // return (this.familiarForm.es_unsa == null) ? null : this.familiarForm.es_unsa.length > 0 && this.familiarForm.es_unsa.length < 251;
  
      return (this.state_registro && this.familiarForm.es_unsa == null) ?  false : true;
    },
    validar_nacionalidad() {
      return (this.state_registro && this.familiarForm.nacionalidad == null) ?  false : true;
    },
    validar_fechaN(){
      if(this.state_registro)
        return (this.familiarForm.fecha_nacimiento == null) ? false : this.familiarForm.fecha_nacimiento.length > 0 && this.familiarForm.fecha_nacimiento.length < 251;
      return (this.familiarForm.fecha_nacimiento == null) ? null : this.familiarForm.fecha_nacimiento.length > 0 && this.familiarForm.fecha_nacimiento.length < 251;
    },
    validar_declaracion_jurada(){  
      return (this.state_check == false) ?  false : true;
    },
    // validar_EstadoC(){
    //   if(this.state_registro)
    //     return (this.familiarForm.estado_civil == null) ? false : this.familiarForm.estado_civil.length > 0 && this.familiarForm.estado_civil.length < 251;
    //   return (this.familiarForm.estado_civil == null) ? null : this.familiarForm.estado_civil.length > 0 && this.familiarForm.estado_civil.length < 251;
    // },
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
    // validar_grupoS(){
    //   return (this.state_registro && this.familiarForm.grupo_sanguineo == null) ?  false : true;
    // },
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
    verNombreArchivo(event) {
      this.es_pdf = (event.target.files[0].type == "application/pdf") ? true : false
      this.tamaño_maximo_archivo = (event.target.files[0].size < 2000000) ? true : false; 
      if(this.es_pdf && this.tamaño_maximo_archivo){
        this.$forceUpdate();
        this.files.file_doc = event.target.files[0];
        this.files.status_doc =  true;
      }
    },
    showDocument() {
      if(this.rol!=5){
        window.open(process.env.MIX_APP_URL + `api/pm/show/${this.info_familiar.id}`,
          "_blanck");
      }else{
        window.open(process.env.MIX_APP_URL + `api/pm_trabajador/show/${this.info_familiar.id}`,
          "_blanck");
      }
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

    v_estado(idx){
      return (this.state_registro && this.numeroForm[idx].estado == null) ?  false : true;
    },
    validar(){
      this.state_registro = true;

      if(this.validar_nombre == null || this.validar_nombre == false ||
        this.validar_apellidoP == null || this.validar_apellidoP == false ||
        this.validar_apellidoM == null || this.validar_apellidoM == false ||
        // this.validar_correoP == null || this.validar_correoP == false ||
       
        this.validar_sexo == null || this.validar_sexo == false ||
        this.validar_es_unsa == null || this.validar_es_unsa == false ||
        this.validar_nacionalidad == false ||
        // this.validar_grupoS == false || this.validar_grupoS == null ||
        this.validar_fechaN == null || this.validar_fechaN == false 
        // this.validar_EstadoC == null || this.validar_EstadoC == false
        )
          return;
      // this.familiarForm.desclaracion_jurada == null;

      if(this.form.paisN == 'PERU'){
        if(this.validar_departamentoN == false || this.validar_provinciaN == false || this.validar_distritoN == false)
          return;
      }
  


      // if(this.validar_direccionN == false || this.validar_referenciaN == false)
      //     return;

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
    //  return String(e).substring(0,6);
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
    formatter_minus (value, event) {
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

      return value.replace(/\s+/g, '_').toLowerCase();
    },

    async getNameFromApisPeru(dni) {
      await axios
        .get(
          `https://apiperu.dev/api/dni/${dni}?api_token=cead8aaca89d237f5f2c0dc3c844b0df13146051e15fbb2fc883fcc79069290f`
        )
        .then((response) => {
          //console.log("response: ");
          //console.log(response);
          if (response.data) {
            if (!response.data.success) {
              this.status_encontrado = false;
            } else {
              this.status_encontrado = true;
              // console.log("ENCONTRADO:", response.data);
              this.$nextTick(() => {
                this.familiarForm.nombres = response.data.data.nombres;              
                this.familiarForm.apellido_paterno = response.data.data.apellido_paterno;
                this.familiarForm.apellido_materno = response.data.data.apellido_materno;
                this.familiarForm.nacionalidad = "PERU";
                this.familiarForm.number_dni = dni;
                // if(response.data.data.sexo == "MASCULINO") this.legajoForm.sexo = "Masculino";
                response.data.data.sexo == "MASCULINO" ? this.familiarForm.sexo = "Masculino" : this.familiarForm.sexo = "Femenino"
                this.familiarForm.fecha_nacimiento = `${response.data.data.fecha_nacimiento}`;
              });
            }
            /*console.log("getNameFromApisPeru");
            console.log("this.status_encontrado: ");
            console.log(this.status_encontrado);*/
            
          }
        })
        .catch((error) => {
          this.status_encontrado = false;
          /*console.log(error);
          console.log("getNameFromApisPeru");
          console.log("this.status_encontrado: ");
          console.log(this.status_encontrado);*/
        });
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
    // Registro de 
    async loadTipoFamiliar() {
      await axios
        .get(`api/familiar/tipo-familia`)
        .then(response => {
          this.optionTipoFamilia = response.data;
          //console.log("Tipo Familiar",response.data);
        })
        .catch(error => {
          console.log(error);
        });
    },
    registrar() {
      let formulario = {
        form_nacimiento: this.form_nacimiento,
        form_familiar: this.familiarForm,
        tipo_familiar: this.tipo_familiar,
        numeroForm: this.numeroForm[0],
      };
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      let formData = new FormData();
      formData.append("documento", this.files.file_doc);

      console.log("info_familiar", formulario.tipo_familiar);
      const json1 = JSON.stringify(this.form_nacimiento);
      formData.append("form_nacimiento", json1);
      const json2 = JSON.stringify(this.familiarForm);
      formData.append("familiarForm", json2);
      const json3 = JSON.stringify(this.tipo_familiar);
      formData.append("tipo_familiar", json3);
      const json4 = JSON.stringify(this.numeroForm[0]);
      formData.append("numeroForm", json4);
      

      if(this.rol != 5){
          axios
          .post("escalafon/registrar-familiar", formData, config)
          .then(response => {
            if(response.data.status){
              this.familia_id = response.data.familia_id;
              this.accion = "Mostrar";
              this.show_mensaje(response.data.mensaje, response.data.status);
            }
          })
          .catch((error) => {
            console.log("Error: " + error);
          });            
      }else {
          axios
          .post("trabajador/registrar-familiar", formData)
          .then(response => {
            if(response.data.status){
              this.familia_id = response.data.familia_id;
              this.accion = "Mostrar";
              this.flag_update_label_familiar = true;
              this.$emit('flag_update_label_familiar',this.flag_update_label_familiar);
              this.show_mensaje(response.data.mensaje, response.data.status);
            }
          })
          .catch((error) => {
            console.log("Error: " + error);
          }); 
      }

    },
    actualizar() {
      let id_familia =  this.familia_id == null ? this.info_familiar.id : this.familia_id;
      let formulario = {
        form_nacimiento: this.form_nacimiento,
        form_familiar: this.familiarForm,
        tipo_familiar: this.tipo_familiar,
        numeroForm: this.numeroForm[0],
      };
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      let formData = new FormData();
      formData.append("documento", this.files.file_doc);

      console.log("info_familiar", formulario.tipo_familiar);
      const json1 = JSON.stringify(this.form_nacimiento);
      formData.append("form_nacimiento", json1);
      const json2 = JSON.stringify(this.familiarForm);
      formData.append("familiarForm", json2);
      const json3 = JSON.stringify(this.tipo_familiar);
      formData.append("tipo_familiar", json3);
      const json4 = JSON.stringify(this.numeroForm[0]);
      formData.append("numeroForm", json4);

    if(this.rol != 5){
      axios
        .post(route("escalafon.actualizar_familiar", id_familia), formData)
        .then(response => {
          this.accion = "Mostrar";
          this.show_mensaje(response.data.mensaje, response.data.status);
        })
        .catch((error) => {
          console.log("Error: " + error);
        });
    }else{
      axios
        .post(route("trabajador.actualizar_familiar", id_familia), formData)
        .then(response => {
          this.accion = "Mostrar";
          this.flag_update_label_familiar = true;
          this.$emit('flag_update_label_familiar',this.flag_update_label_familiar);
          // console.log("actualice " +this.flag_update_label_familiar);
          this.show_mensaje(response.data.mensaje, response.data.status);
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
    limpiar() {
      this.familiarForm.nombres = null;
      this.familiarForm.apellido_paterno = null;
      this.familiarForm.apellido_materno = null;
      this.familiarForm.nacionalidad = null;
      this.familiarForm.sexo = null;
      this.familiarForm.fecha_nacimiento = null;
      this.familiarForm.correo_principal = null;
      // this.familiarForm.telefono = null;
      // this.familiarForm.celular = null;
      this.familiarForm.estado_civil = null;
      this.familiarForm.grupo_sanguineo = null;

      this.form_nacimiento.ubigeo_id = null;
      this.form_nacimiento.direccion = null;
      this.form_nacimiento.referencia = null;

      this.form.paisN = "PERU";
      this.form.departamentoN = null;
      this.form.provinciaN = null;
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