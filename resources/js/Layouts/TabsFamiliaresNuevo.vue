<template>
    <div>
      <b-card no-body
        style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
          border-variant="secondary"
          header="Datos del Estudio / Especializaciones"
          header-bg-variant="secondary"
          header-text-variant="white"
      >
      <b-alert v-if="this.observaciones != null" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación: </b>{{ this.observaciones }} </b-alert>
        <b-tabs card v-model="tabSeleccionado">
          <!-- <b-button id="tooltip-button-show-event" variant="primary">¿Necesitas ayuda?</b-button>
          <b-tooltip ref="tooltip" target="tooltip-button-show-event">Hello <strong>World!</strong></b-tooltip> -->
          <b-tab v-for="(item, index) in tabs" :key="'dyn-tab-' + index"
            :title="item.label_familiar ? item.label_familiar : 'Nuevo Familiar'" active title-item-class="mytab">
            <b-row>
              <!-- Columna para el formulario -->
              <!--UN MENSAJE INDICANDO QUE ES NECESARIO QUE AGREGAR DNI EN CASO QUE NO APARESCA EL DNI HAGA CLIC EN EL CHECK-->
              <!--AQUI MOSTRAR UN CHECK , EN LA MISMA HORIZONTAL QUE EL MENSAJE-->
              <b-row  v-if="!item.id" class="align-items-center message-checkbox-container">
                <!-- Mensaje indicando que es necesario agregar el DNI -->
                <b-col cols="auto">
                  <span>Busca a tu familiar ingresando su número de DNI.</span>
                </b-col>
                <!-- Checkbox para indicar que el DNI no está presente -->
                <b-col cols="auto">
                  <b-form-checkbox v-if="!dniEncontrado" v-model="item.dniNoPresente" switch class="checkbox-switch"  @change="handleCheckboxChange">
                    <span class="checkbox-label">Si su familiar no esta presente darle check</span>
                  </b-form-checkbox>
                </b-col >  
              </b-row>
              <b-button variant="link" class="ml-auto" @click="showMsgBoxDelete(item)">
                <span class="d-flex align-items-center">
                  <i class="fas fa-trash fa-2x text-danger ml-1"></i><!-- Cambié el color del icono a rojo -->
                </span>
              </b-button> 
          
              <b-col v-if="!item.id" cols="12">
                <b-alert show variant="primary" class="search-alert">
                  <b-container fluid>
                    <b-row>
                      <b-col cols="10">
                        <b-form-group class="search-input">
                          <b-form-input
                            required
                            v-model="item.buscar_numero_dni"
                            placeholder="Ingrese número de DNI............"
                            @keypress="isNumber"
                            maxlength="8"
                            autocomplete="off"
                          ></b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col cols="2" class="text-right">
                        <b-button variant="dark" @click="obtenerInformacionPersona(item.buscar_numero_dni,index)">
                          <b-icon icon="search"></b-icon>
                        </b-button>
                      </b-col>
                    </b-row>
                    <b-row class="mt-2">
                      <b-col>
                        <b-alert variant="info" v-if="dniEncontrado"  show>
                          ¡El usuario ya esta registrado en nuestra base de datos! 
                        </b-alert>
                      </b-col>
                    </b-row>
                  </b-container>
                </b-alert>
              </b-col>
            </b-row>
            <b-row class="text-center">
              <b-col>
                <b-spinner v-if="loadCarga"  variant="primary" ></b-spinner>
              </b-col>
            </b-row>

            <b-row>
              <b-col cols="12">
                <b-form-group  id="input-group-19" label-size="sm" label="Tipo Familiar" label-for="input-2"
                  :class="{ 'required': !item.tipo_familiar_id }"
                  invalid-feedback="Debe seleccionar el tipo familiar" required>
                  <b-form-select 
                    v-model="item.tipo_familiar_id"  
                    :options="optionTipoFamilia" 
                    :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'"
                    @change="buscarTipoFamiliar(item.tipo_familiar_id, index)"
                    :state="validar_select(item.tipo_familiar_id, item)"
                    class="mt-0 input" trim
                    >
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione tipo familiar</option>
                    </template>
                  </b-form-select>
                </b-form-group>
              </b-col>  
            </b-row>
            <b-row>
                <b-col cols="6" >
                    <b-form-group id="input-group-20" label-size="sm" label="Nombre"
                            label-for="input-2" class="label" invalid-feedback="Debe ingresar nombres completos">
                            <b-form-input v-model="item.nombres" id="input-2" class="input"
                                placeholder="Ingrese nombres completos" autocomplete="off" trim
                                :disabled="!familiabool || dniEncontrado" :state="validar_input(item.nombres, item)"></b-form-input>
                    </b-form-group>
                </b-col>
                <b-col >
                    <b-form-group id="input-group-20" label-size="sm" label="Apellido Paterno"
                            label-for="input-2" class="label" invalid-feedback="Debe ingresar apellido paterno">
                            <b-form-input v-model="item.apellido_paterno" id="input-2" class="input"
                                placeholder="Ingrese nombres apellido paterno" autocomplete="off" trim
                                :disabled="!familiabool" :state="validar_input(item.apellido_paterno, item)"></b-form-input>
                    </b-form-group>
                </b-col>
              </b-row>
              <b-row>
                <b-col cols="6" >
                    <b-form-group id="input-group-20" label-size="sm" label="Apellido Materno"
                            label-for="input-2" class="label" invalid-feedback="Debe ingresar apellido Materno">
                            <b-form-input v-model="item.apellido_materno" id="input-2" class="input"
                                placeholder="Ingrese apellido materno" autocomplete="off" trim
                                :disabled="!familiabool" :state="validar_input(item.apellido_materno, item)"></b-form-input>
                    </b-form-group>
                </b-col>
                <b-col >
                    <b-form-group id="input-group-20" label-size="sm" label="DNI"
                            label-for="input-2" class="label" invalid-feedback="Debe ingresar dni">
                            <b-form-input v-model="item.numero_documento" id="input-2" class="input"
                                placeholder="Ingrese número de documento de identidad" autocomplete="off" trim
                                :disabled="!familiabool" :state="validar_input(item.numero_documento, item)"></b-form-input>
                    </b-form-group>
                </b-col>
              </b-row>
              <b-row>
                <b-col cols="6" >
                    <b-form-group id="input-group-11" label-size="sm" label="Sexo:" label-for="input-11"
                    :state="validar_select(item.sexo, item)"
                    class="label"
                    invalid-feedback="Debe seleccionar el sexo"        
                    >
                        <b-form-radio
                          v-model="item.sexo"
                          :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar' || dniEncontrado"
                          value="Masculino"
                          trim
                          style="color: #3b3342;"
                          ><span style="font-weight: 100 !important;
                           font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                          ">Masculino</span>
                        </b-form-radio>
                        <b-form-radio
                          v-model="item.sexo"
                          :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar' || dniEncontrado"
                          value="Femenino"
                          style="color: #3b3342;
                           font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                          "
                          trim
                          ><span style="font-weight: 100 !important">Femenino</span>
                        </b-form-radio>
                    </b-form-group>

                </b-col>
                <b-col >
                    <b-form-group label-size="sm" id="input-group-20" label="Fecha de Nacimiento:"
                        label-for="input-2" class="label" invalid-feedback="Debe ingresar fecha de nacimiento">
                        <b-form-input v-model="item.fecha_nacimiento" type="date" placeholder="Fijar fecha" locale="es-ES" trim
                        :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar' || dniEncontrado" :state="validar_select(item.fecha_nacimiento, item)"></b-form-input>
                    </b-form-group>
                </b-col>
              </b-row>
              <b-row>
                <b-col cols="6" >
                    <b-form-group  label-size="sm" id="input-group-19" label="Grupo Sanguineo" label-for="input-2"
                        class="label"
                       >
                        <b-form-select v-model="item.grupo_sanguineo"  :options="optionGrupoSanguineo" class="mt-0 input" trim
                        :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar' || dniEncontrado"
                        :state="validar_select(item.grupo_sanguineo, item)">
                        <template v-slot:first>
                        <option :value="null" disabled>Seleccione grupo sanguineo</option>
                        </template>
                    </b-form-select>
                    </b-form-group>
                </b-col>
                <b-col >
                    <b-form-group label-size="sm" label="Correo personal"
                            label-for="input-2" class="label" >
                            <b-form-input v-model="item.correo_principal" id="input-2" class="input"
                                placeholder="Ingrese correo personal" autocomplete="off" trim
                                :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar' || dniEncontrado" :state="validar_input(item.correo_principal, item)"></b-form-input>
                    </b-form-group>
                </b-col>
              </b-row>
              <b-row>
                <b-col cols="6" >
                    <b-form-group label-size="sm" label="Labora en la UNSA?" label-for="input-11"
                    :state="validar_select(item.trabajador_unsa, item)"
                    class="label"
                    invalid-feedback="Debe confirmar la pregunta"        
                  >
                      <b-form-radio
                        v-model="item.trabajador_unsa
                        "
                        :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'"
                        value="true"
                        trim
                        style="color: #3b3342;"
                        ><span style="font-weight: 100 !important;
                         font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                        ">Si</span>
                      </b-form-radio>
                      <b-form-radio
                        v-model="item.trabajador_unsa
                        "
                        :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'"
                        value="false"
                        style="color: #3b3342;
                         font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                        "
                        trim
                        ><span style="font-weight: 100 !important">No</span>
                      </b-form-radio>
                  </b-form-group>
                </b-col>
                <b-col >
                  <b-col cols="12">
                    <b-form-group  id="input-group-19" label-size="sm" label="Nacionalidad" label-for="input-2"
                     class="label"
                    invalid-feedback="Debe seleccionar nacionalidad" required>
                    <b-form-select v-model="item.nacionalidad"  :options="optionPais" class="mt-0 input" trim
                      :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'"
                      :state="validar_select(item.nacionalidad, item)">
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione nacionalidad</option>
                      </template>
                    </b-form-select>
                  </b-form-group>
                  </b-col>
                </b-col>
              </b-row>

              <hr>
              <h5 style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; margin-top: 1.75rem;"
              variant="secondary">Lugar de Residencia</h5>
              <b-row >
                <b-col cols="12">
                  <b-form-group  id="input-group-19" label-size="sm" label="Pais" label-for="input-2"
                   class="label"
                  invalid-feedback="Debe seleccionar pais" required>
                  <b-form-select v-model="item.ubigeo.pais"  :options="optionPais" class="mt-0 input" trim
                    :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'"
                    @change="buscarTipoPais(item.ubigeo.pais, index)"
                    :state="validar_select(item.ubigeo.pais, item)">
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione pais</option>
                    </template>
                  </b-form-select>
                </b-form-group>
                </b-col>
              
                <b-col  v-if="item.ubigeo.pais=='PERU'">
                  <b-form-group label="Departamento:" label-size="sm" class="label">
                    <b-form-select v-model="item.ubigeo.departamento" :options="departamentos"
                      @change="loadProvinciasN(item.ubigeo.departamento, index)" class="input mt-0" trim
                      :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'" :state="validar_select(item.ubigeo.departamento, item)">
                    </b-form-select>
                  </b-form-group>
                </b-col>
                <b-col v-if="item.ubigeo.pais=='PERU'">
                  <b-form-group label="Provincia:" label-size="sm" class="label">
                    <b-form-select v-model="item.ubigeo.provincia" :options="provincias[index]"
                      @change="loadDistritosN(item.ubigeo.provincia, index)" class="input mt-0" trim
                      :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'" :state="validar_select(item.ubigeo.provincia, item)">
                    </b-form-select>
                  </b-form-group>
                </b-col>
                <b-col   v-if="item.ubigeo.pais=='PERU'">
                  <b-form-group label="Distrito:" label-size="sm" class="label">
                    <b-form-select v-model="item.ubigeo.distrito" :options="distritos[index]"
                      @change="buscarInstTipoId(item.ubigeo.distrito, item.grado_id, index)" class="input mt-0" trim
                      :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'" :state="validar_select(item.ubigeo.distrito, item)">
                    </b-form-select>
                  </b-form-group>
                </b-col>
              </b-row>
              <template>
                <b-row>
                  <b-col >
                      <b-form-group  label="Número"
                              label-for="input-2" class="label" label-size="sm" invalid-feedback="Debe ingresar número ">
                              <b-form-input v-model="item.numero_personal.numero" id="input-2" class="input"
                                  placeholder="Ingrese número" autocomplete="off" trim
                                  :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'" :state="validar_input(item.numero_personal.numero, item)"></b-form-input>
                      </b-form-group>
                  </b-col>
                  <b-col  >
                      <b-form-group  id="input-group-19" label="Descripción" label-size="sm" label-for="input-2"
                          class="label"
                          invalid-feedback="Debe ingresar descripción" required>
                          <b-form-select v-model="item.numero_personal.descripcion"  :options="optionTelefono" class="mt-0 input" trim
                          :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'"
                          :state="validar_select(item.numero_personal.descripcion, item)">
                          <template v-slot:first>
                          <option :value="null" disabled>Seleccione descripción</option>
                          </template>
                      </b-form-select>
                      </b-form-group>
                  </b-col>
                  <b-col >
                    <b-form-group  id="input-group-19" label="Estado" label-size="sm" label-for="input-2"
                          class="label"
                          invalid-feedback="Debe ingresar estado" required>
                          <b-form-select v-model="item.numero_personal.estado_numero"  :options="optionEstadoTelefono" class="mt-0 input" trim
                          :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'"
                          :state="validar_select(item.numero_personal.estado_numero, item)">
                          <template v-slot:first>
                          <option :value="null" disabled>Seleccione descripción</option>
                          </template>
                      </b-form-select>
                    </b-form-group>
                  </b-col>
                </b-row>
              </template>
      
            <template>
          
              <b-row>
                <b-card-body class="text-center tw-justify-items-center">
                  <div class="border border-secondary rounded text-secondary m-3 p-3" style="border-width: 3px !important">
                    <div v-if="item.hasFile" class="m-0 text-light rounded container"
                      style="text-align: center !important;">
                      <b-button style="background-color:#311b92; width: 300px;" size="sm" @click="showDocument(item)"
                        title="Ver documento">
                        <span style="font-size:14px;">Ver Documento</span>
                        <i class="fa fa-eye" style="color:white !important;"></i>
                      </b-button>
                    </div>
                    <div class="w-8 border-r px-1">
                      <div class="container">
                        <div class="m-2" v-if="item.hasFile == null">
                          Ningún archivo seleccionado
                        </div>
                        <div v-else class="m-2">
                          <b>DNI del Familiar </b> {{ item.file?.name }}
                        </div>
                        <div class="text-center text-light rounded container" :style="item.accion == 'Crear' || item.accion == 'Editar' ?
                          'background-color: #113b66; width: 300px' : 'background-color: #c4c0c1; width: 300px'">
                          <label>
                            <span v-if="item.hasFile">Click para subir archivo Documento
                            </span>
                            <span v-else>Click para cambiar archivo</span>
                            <input @change="uploadFile($event, index)" type="file" class="sr-only"
                              :disabled="item.accion == 'Mostrar'" />
                          </label>
                        </div>
                      </div>
                    </div>
                    <!-- <div v-if="this.es_pdf == false">
                      <b-alert show variant="danger">(*) El archivo debe estar en formato PDF</b-alert>
                    </div>               -->
                    <!-- <div v-if="this.tamaño_maximo_archivo == false">
                      <b-alert show variant="danger">(*) El archivo no debe superar los 2 MB.</b-alert>
                    </div> -->
                    <div v-if="item.hasFile == false">
                      <b-alert show variant="danger">(*)asegúrese de cargar una versión en formato PDF del documento familiar .</b-alert>
                    </div>

                  </div>
                </b-card-body>
              </b-row>
            </template>
      
            <b-row>
              <b-col class="text-center">
                <b-button squared v-if="tabs[index].id == null" @click="validar(index, item)" variant="success">
                  Registrar
                </b-button>
                <b-button squared v-if="tabs[index].id != null && tabs[index].accion == 'Mostrar'"
                  @click="cambiarAccion(index, 'Editar')" variant="warning">
                  Editar
                </b-button>
                <b-button squared v-if="tabs[index].id != null && tabs[index].accion == 'Editar'"
                  @click="validar(index, item)" variant="success">
                  Actualizar
                </b-button>
              </b-col>
            </b-row>
  
          </b-tab>
          <!-- New Tab Button (Using tabs-end slot) -->
          <template #tabs-end>
            <b-nav-item role="presentation" @click.prevent="newTab" href="#" class="bg-light">
              <span style="color: #113b66;"><strong>Agregar</strong></span>
            <b-icon icon="plus-square" animation="throb" font-scale="1" style="color: #113b66 !important;"></b-icon>
            </b-nav-item>
          </template>
  
          <!-- Render this if no tabs -->
          <template #empty>
            <div class="text-center text-muted">
  
              There are no open tabs<br>
              Open a new tab using the <b>+</b> button above.
            </div>
          </template>
        </b-tabs>
      </b-card>
    </div>
  </template>
  
  <script>
  export default {
    props: {
      info_familiares: Array,
      persona_id: Number,
      institucion_ubigeos: Array,
      rol: Number,
      info_familiares_obs: Object,
    },
    data() {
      return {
        tabSeleccionado: 0,
        dniEncontrado:false,
        grados: [],
        departamentos: [],
        provincias: [],
        distritos: [],
        instituciones: [],
        tabs: [],
        optionTipoFamilia:[],
        optionPais:[],
        optionPaisP:[],
        familiabool:false,
        buscarNumero:null,
        observaciones: null,
        loadCarga:false,
        optionGrupoSanguineo: [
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
      optionTelefono:[
        { value: 'PROPIO', text: 'PROPIO' },
        { value: 'INSTITUCIONAL', text: 'INSTITUCIONAL' },
      ],
        state_registro: false,
  
        isRequisito:"",
      }
    },
    computed: {},
    created() {
      this.loadPaises();
      this.loadDepartamentos();
      this.loadTipoFamiliar();

      if(this.info_familiares_obs != null) this.observaciones = this.info_familiares_obs.observacion;
      if (this.info_familiares.length) {
        this.info_familiares.forEach((element) => {

          this.tabs.push(element);
        });
      
        this.tabs = this.tabs.map((x, index) => (
          {
            ...x,
            accion: 'Mostrar',
            state_registro: false,
            tipo_documento_legajo_id: 14,
            ubigeo:{
              pais:x.miPais,
              departamento: x.departamento,
              provincia: x.provincia,
              distrito: x.distrito,
            },
            has_file:false,
            actualizar_archivo:false,
            numero_personal:{
              id:null,
              numero:x.numero,
              descripcion:x.descripcion,
              estado_numero:x.estado_numero
          },
            nacimiento:{
              tipo:'N'
            },
            // ubigeo: this.institucion_ubigeos[index],
            hasFile: x.documento_legajo_id != null ? true : false,
            tipo_documento_legajo_id: x.documento_legajo_id != null ? 15 : null,
            documento_legajo_id : x.documento_legajo_id,
            file: null
          }))
      
        this.tabs.forEach((tab, index) => {
          this.loadProvinciasN(tab.ubigeo.departamento, index);
          this.loadDistritosN(tab.ubigeo.provincia, index);
        });

        console.log("Lista de Familiares",this.tabs);
      }
    },
    watch:{
        'item.ubigeo.pais':function(newVal,oldVal) {
        // Aquí puedes ejecutar tu lógica en respuesta al cambio
          console.log("cambio");
      }

    },
    methods: {
      handleCheckboxChange(newValue) {
      // Aquí puedes ejecutar cualquier lógica que necesites cuando el checkbox cambie de estado
      if (newValue) {
        console.log('Checkbox marcado');
        // Emitir un evento, si es necesario
        this.familiabool = true;
        this.dniEncontrado=false;
        this.$emit('checkbox-marked');
      } else {
        console.log('Checkbox desmarcado');
        this.familiabool = false;
        this.dniEncontrado=false;
        // Emitir un evento, si es necesario
        this.$emit('checkbox-unmarked');
      }
    },
      formatUbigeoId(ubigeo_id) {
        console.log("JAJAJA");
      // Convertir ubigeo_id a cadena
      let ubigeoStr = String(ubigeo_id);
      // Calcular la cantidad de ceros a agregar
      let cerosToAdd = 6 - ubigeoStr.length;
      // Agregar ceros al principio
      let ubigeoFormatted = '0'.repeat(cerosToAdd) + ubigeoStr;
      // Devolver el resultado
      return ubigeoFormatted;
    },
    isNumber (event) {
      if (!/^[0-9]+$/.test(event.key) || event.key === '.') return event.preventDefault();    
    },
    isText (event) {
      if (!/^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$/g.test(event.key) || event.key === '.') return event.preventDefault();
    },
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
      closeTab(x) {
        for (let i = 0; i < this.tabs.length; i++) {
          if (this.tabs[i] === x) {
            this.tabs.splice(i, 1)
          }
        }
        if(x.id) this.eliminar(x)
      },
      newTab() {
        this.tabs.push({
          id: null,
          tipo_familiar_id:null,
          label_familiar:null,
          nombres: null,
          valorDNI:null,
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
          trabajador_unsa: null,
          desclaracion_jurada:null,
          numero_documento:null,
          buscar_numero_dni:null,
          actualizar_archivo:false,
          id_persona_unsa:null,
          correo_persona_unsa:null,
          has_file:false,
          numero_personal:{
              id:null,
              numero:null,
              descripcion:null,
              estado_numero:null
          },
          documento_legajo_id: null,
          tipo_documento_legajo_id: 15,
          persona_id: this.persona_id,
          validado_sunedu: true,
          ubigeo: {
            pais:null,
            departamento: null,
            provincia: null,
            distrito: null,
          },
          nacimiento:{
            ubigeo_id:null,
            tipo:'N'
          },
          hasFile: false,
          file: null,
          accion: "Crear"
        });
        setTimeout(() => {
          this.tabSeleccionado = this.tabs.length - 1;
        }, 50);
  
      },
  
      cambiarAccion(index, nuevaAccion) {
        this.tabs[index].accion = nuevaAccion;
      },
      showMsgBoxTwo(nombre) {
          this.boxTwo = ''
          this.$bvModal.msgBoxConfirm('Falta requisito de grado academico anterior'+ nombre, {
            title: '',
            size: 'sm',
            buttonSize: 'sm',
            okVariant: 'danger',
            okTitle: 'OK',
            cancelTitle: 'CANCELAR',
            footerClass: 'p-2',
            hideHeaderClose: true,
            centered: true
          })
            .then(value => {
              this.boxTwo = value
            })
            .catch(err => {
              // An error occurred
            })
        },
      async validar(index, item) {
        //console.log("validar", item)
        item.state_registro = true;
        const accion = item.accion;
  
        const config = {
          headers: {
            "content-type": "multipart/form-data",
          },
        };
        let mensaje="";
        //let formData = new FormData();
        // const json = JSON.stringify(item);
        // formData.append("familiarForm", json);
        // console.log(item);
        if(item.accion == "Crear" && item.hasFile == true){
          this.guardar(item, index);
        }
        if(item.accion == "Editar" && item.hasFile == true){
          this.actualizar(item, index);
        }
            
        this.$forceUpdate();
      },
      async uploadFile(event, index) {
        const es_pdf = (event.target.files[0].type == "application/pdf") ? true : false
        this.tamaño_maximo_archivo = (event.target.files[0].size < 20000000) ? true : false;
        if (es_pdf && this.tamaño_maximo_archivo) {
          this.tabs[index].file = event.target.files[0];
          this.tabs[index].hasFile = true
          this.tabs[index].actualizar_archivo = true;
          
        }
      },
      async showDocument(item) {
        if (item.id != null && item.documento_legajo_id != null && item.file == null) {
          if (this.rol != 5) {
            window.open(process.env.MIX_APP_URL + `api/familiar_trabajador/show/${item.id}`,
              "_blanck");
          } else {
            
            window.open(process.env.MIX_APP_URL + `api/familiar_trabajador/show/${item.id}`,
              "_blanck");
          }
        } else {
          const url = URL.createObjectURL(item.file);
          window.open(url, '_blank');
        }
  
      },
      async guardar(item, index) {
        const config = {
          headers: {
            "content-type": "multipart/form-data",
          },
        };
  
        let formData = new FormData();
        formData.append("documento", item.file)
        const json = JSON.stringify(item);
        formData.append("farmiliarForm", json);
        console.log("registro", item);
        if (this.rol != 5) {
          axios
            .post("escalafon/registrar-familiar", formData, config)
            .then((response) => {
              if (response.data.status) {
                this.familiar_id = response.data.familiar_id;
                this.tabs[index].id = this.familiar_id;
                this.tabs[index].accion = "Mostrar";
                this.show_mensaje(response.data.mensaje, response.data.status);
              }
            })
            .catch((error) => {
              console.log("Error: " + error);
            });
        } else {
          axios
            .post("trabajador/registrar-familiar", formData, config)
            .then((response) => {
              if (response.data.status) {
                this.familiar_id = response.data.familiar_id;
                this.tabs[index].id = this.familiar_id;
                this.tabs[index].accion = "Mostrar";
                this.show_mensaje(response.data.mensaje, response.data.status);
                this.$emit('registro-completado',{numero:8,arreglo:this.tabs});
  
              }
            })
            .catch((error) => {
              console.log("Error: " + error);
            });
        }
      },
      async actualizar(item, index) {
        const config = {
          headers: {
            "content-type": "multipart/form-data",
          },
        };
  
        let formData = new FormData();
        formData.append("documento", item.file)
        const json = JSON.stringify(item);
        formData.append("farmiliarForm", json);
        
        if (this.rol != 5) {
          await axios
            .post(route("escalafon.actualizar-familiar", item.id), formData, config)
            .then((response) => {
              if (response.data.status) {
                this.tabs[index].accion = "Mostrar";
                this.show_mensaje(response.data.mensaje, response.data.status);
                this.$emit('registro-completado',{numero:8,arreglo:this.tabs})
              }
            })
            .catch((error) => {
              console.log("Error: " + error);
            });
        } else {
          await axios
            .post(route("trabajador.actualizar_familiar", item.id), formData, config)
            .then((response) => {
              if (response.data.status) {
               
                this.tabs[index].accion = "Mostrar";
                this.show_mensaje(response.data.mensaje, response.data.status);
                this.$emit('registro-completado',{numero:8,arreglo:this.tabs});
  
              }
            })
            .catch((error) => {
              console.log("Error: " + error);
            });
        }
      },
      async eliminar(item) {
          await axios
            .post(route("trabajador.eliminar_familiar_nuevo", item))
            .then((response) => {
              if (response.data.status) {
                this.show_mensaje(response.data.mensaje, response.data.status);
                this.$emit('registro-completado',{numero:8,arreglo:this.tabs})
              }
            })
            .catch((error) => {
              console.log("Error: " + error);
            });
        
      },
      async buscarInstTipoId(distrito, grado_id, index) {
        const ubigeo = distrito ? distrito : 'N/D';
        if (ubigeo != 'N/D') {
          const response = await axios.get(`api/inst_tipos/${grado_id}/${ubigeo}/tipo-instituciones`);
          if (response && response.data) {
            this.instituciones.splice(index, 1, response.data);
          }
        } else {
          this.instituciones[index] = [];
          const response = await axios.get(`api/inst_tipos/${grado_id}/${null}/tipo-instituciones`);
          if (response && response.data) {
            this.instituciones.splice(index, 1, response.data);
          }
        }
  
      },
      async buscarInstTipo() {
        let me = this;
        me.optionsInstitucion = [];
        await axios
          .get(`api/inst_tipos/tipo-instituciones`)
          .then(function (response) {
            me.optionsInstitucion = response.data;
            me.is_loading = true;
          })
          .catch(function (error) {
            console.log(error);
          });
      },
      async loadDepartamentos() {
        await axios
          .get(`api/ubigeos/departamentos`)
          .then(response => {
            this.departamentos = response.data;
          })
          .catch(error => {
            console.log(error);
          });
      },
      async loadProvinciasN(departamento_id, index) {
        if (departamento_id != 'N/D') {
          await axios
            .get(`api/ubigeos/${departamento_id}/provincias`)
            .then(response => {
              this.provincias.splice(index, 1, response.data);
            })
            .catch(error => {
              console.log(error);
            });
        } else {
          this.provincias[index] = [];
        }
      },
      async loadDistritosN(provincia_id, index) {
        if (provincia_id != 'N/D') {
          await axios
            .get(`api/ubigeos/${provincia_id}/distritos`)
            .then(response => {
              this.distritos.splice(index, 1, response.data);
            })
            .catch(error => {
              console.log(error);
            });
        } else {
          this.distritos[index] = [];
        }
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
    async loadPaisesP() {
      await axios
        .get(`api/ubigeos/paisesp`)
        .then(response => {
          this.optionPaisP = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadPaisesP() {
      await axios
        .get(`api/ubigeos/paisesp`)
        .then(response => {
          this.optionPaisP = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    // async busquedaDocumentoIdentidad(numero_dni) {
    //   await axios
    //     .get(`api/busqueda_documentos/numero_documento/${numero_dni}`)
    //     .then(response => {
    //       this.valorDNI = response.data;
    //       return this.valorDNI;
    //     })
    //     .catch(error => {
    //       console.log(error);
    //     });
    //     return this.valorDNI ;
    // },
  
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
  
      showMsgBoxDelete(item) {
          this.boxTwo = ''
          if(item.id){
            this.boxTwo = ''
            this.$bvModal.msgBoxConfirm('Estas seguro de querer eliminar?.', {
            title: 'Eliminar/Cerrar-Familiar',
            size: 'sm',
            buttonSize: 'sm',
            okVariant: 'danger',
            okTitle: 'YES',
            cancelTitle: 'NO',
            footerClass: 'p-2',
            hideHeaderClose: false,
            centered: true
        })
          .then(value => {
            this.boxTwo = value;
            if(this.boxTwo){
              this.closeTab(item);
            }
            //console.log("Opciovalue",this.boxTwo);
            // 
          })
          .catch(err => {
            // An error occurred
          })
      
          }else{
            this.closeTab(item);
          }
          
        },
  
      validar_select(param, item) {
        if (item.state_registro) {
          return param != null;
        }
        return param == null ? null : true;
      },
      validar_escuela(param, item) {
        if (item.state_registro)
          return (param == null) ? false : param.length > 0 && param.length <= 100;
        return (param == null) ? null : param.length > 0 && param.length <= 100;
      },
      validar_input(param, item) {
        if (item.state_registro)
          return (param == null) ? false : param.length > 0 && param.length <= 100;
        return (param == null) ? null : param.length > 0 && param.length <= 100;
      },
    async buscarTipoFamiliar(tipo_familiar, index) {
        const familiar_encontrado = this.optionTipoFamilia.find(item=>item.value === tipo_familiar);
        this.tabs[index].label_familiar = familiar_encontrado.text;
        console.log(familiar_encontrado);
    },
    async buscarTipoPais(tipo_pais,index){

      if(tipo_pais == "PERU"){
        if(this.optionPais.length){
          var found = this.optionPais.find((element) => element.value == tipo_pais);
          this.tabs[index].nacimiento.ubigeo_id = found.id;
        }
        else {
          this.tabs[index].ubigeo.departamento = null;
          this.tabs[index].ubigeo.distrito = null;
          this.tabs[index].ubigeo.provincia = null;
          this.tabs[index].nacimiento.ubigeo_id = null;
        }
      }

    },
    async obtenerInformacionPersona(midni,index) {
      this.dniEncontrado = false;
      this.loadCarga = true;
      // console.log("Encontrado::::",this.busquedaDocumentoIdentidad(midni));
      this.busquedaDNI(midni,index);
      // await axios
      //   .get(`api/busqueda_documentos/numero_documento/${midni}`)
      //   .then(response => {
      //     this.valorDNI = response.data.dniEncontrado;
      //     if(this.valorDNI=="false"){
      //       this.dniEncontrado = false;
      //       this.tabs[index].id_persona_unsa = null;
      //       this.tabs[index].correo_persona_unsa = null;
       
      //     }else{
      //       this.loadCarga=false;
      //       this.dniEncontrado = true;
      //      /*this.tabs[index].nombres = response.data.persona.nombres;
      //       this.tabs[index].apellido_paterno = response.data.persona.apellido_paterno;
      //       this.tabs[index].apellido_materno = response.data.persona.apellido_materno;
      //       this.tabs[index].numero_documento = response.data.persona.numero_documento;
      //       this.tabs[index].sexo = response.data.persona.sexo;
      //       this.tabs[index].fecha_nacimiento = response.data.persona.fecha_nacimiento;
      //       this.tabs[index].grupo_sanguineo = response.data.persona.grupo_sanguineo;
      //       this.tabs[index].correo_principal = response.data.persona.correo_principal; 
      //       this.tabs[index].id_persona_unsa = response.data.persona.id;
      //       this.tabs[index].correo_persona_unsa = response.data.persona.correo_institucional;*/
      //     }

      //   })
      //   .catch(error => {
      //     console.log(error);
      //   });

  
    
    },
    async busquedaDNI(midni,index){
      console.log("Enree rrr");
      try {
            const response = await axios.get('https://ouis.unsa.edu.pe/tramited/api/find-reniec-person', {
              params: {
                dni: midni
              },
              headers: {
                'Authorization': 'Bearer 75485|Af4pWZhgYo22hlBlJw0XuabYN7jrwwMl6HZvYVX0'
              }
            });
            this.status_encontrado = true;
            // Asignar los datos de la persona a la variable persona
            console.log("La persona encontra es ",response.data);
            this.tabs[index].nombres = response.data.prenombres;
            this.tabs[index].apellido_paterno = response.data.apPrimer;
            this.tabs[index].apellido_materno = response.data.apSegundo;
            this.tabs[index].numero_documento = midni;
            this.loadCarga=false;

          } catch (error) {
            this.loadCarga=false;
          }
          
    } 
  
    }
  }
  </script>
  <style scoped>
  ::v-deep .mytab .nav-link:not(.active) {
    background-color: #ffffff !important;
    color: #64001D;
  }
  
  ::v-deep .mytab .nav-link {
    background-color: #6e0000 !important;
    color: #fdfdfd;
  }

  .label {
    color: #74788D;
    font-size: 20px;
    font-family: "Poppins", "Arial", "Helvetica Neue", sans-serif;
  }
  .message-checkbox-container {
    background-color: #f0f0f0; /* Color de fondo */
    border-radius: 5px; /* Bordes redondeados */
    padding: 10px; /* Espaciado interno */
    margin-bottom: 15px; /* Espacio inferior */
  }

  /* Estilos para el mensaje */
  .message {
    font-size: 16px; /* Tamaño de fuente */
    color: #333; /* Color del texto */
    margin-right: 10px; /* Espacio a la derecha */
  }

  /* Estilos para el checkbox */
  .checkbox-label {
    font-size: 16px; /* Tamaño de fuente */
    color: #333; /* Color del texto */
    font-weight: bold; /* Texto en negrita */
  }

  .checkbox-switch {
    margin-left: 10px; /* Espacio a la izquierda */
  }
  .input{
    border: #74788D solid 1px;
  }
  .search-alert {
    background-color: #f8f9fa;
    color: #495057;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
  }
  
  .search-input {
    margin-bottom: 0;
  }
  
  .search-input .form-control {
    border-color: #ced4da;
    border-radius: 0.25rem;
  }
  
  .search-input .form-control::placeholder {
    color: #6c757d;
  }
  
  .text-right {
    text-align: right;
  }
  
  </style>