<template>
  <div>
    <b-alert show variant="secondary">
    <b-card>
        <!-- id del personal principal: {{persona_id}}<br>
        id del tipo de familiar: {{familia.id}} -->
        <h5 style="color: #64001D;">Datos personales del {{familia.name}}</h5>
            <b-row>
              <b-col>
                <b-form-group id="input-group-7" label="Nombres:" label-for="input-7">
                    <b-form-input
                    id="input-7"
                    v-model="familiarForm.nombres"
                    placeholder="Ingrese nombre"
                    autocomplete="off"
                    :formatter="formatter"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                    :state="validar_nombre"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                    <div v-if="$page.props.errors.nombres" class="text-danger">
                    {{ $page.props.errors.nombres }}
                    </div>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-8" label="Apellido Paterno:" label-for="input-8">
                    <b-form-input
                    id="input-8"
                    v-model="familiarForm.apellido_paterno"
                    placeholder="Ingrese apellido paterno"
                    :formatter="formatter"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                    autocomplete="off"
                    :state="validar_apellidoP"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                    <div v-if="$page.props.errors.apellido_paterno" class="text-danger">
                    {{ $page.props.errors.apellido_paterno }}
                    </div>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-9" label="Apellido Materno:" label-for="input-9">
                    <b-form-input
                    id="input-9"
                    v-model="familiarForm.apellido_materno"
                    :formatter="formatter"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                    placeholder="Ingrese apellido materno"
                    autocomplete="off"
                    :state="validar_apellidoM"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                    <div v-if="$page.props.errors.apellido_materno" class="text-danger">
                    {{ $page.props.errors.apellido_materno }}
                    </div>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-10" label="Nacionalidad:" label-for="input-10">
                    <b-form-select 
                      v-model="familiarForm.nacionalidad" 
                      :options="optionPais"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                      class="mt-0"
                      :state="validar_nacionalidad"
                      aria-describedby="input-live-feedback"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione país</option>
                      </template>
                    </b-form-select>
                    <div v-if="$page.props.errors.nacionalidad" class="text-danger">
                    {{ $page.props.errors.nacionalidad }}
                    </div>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-11" label="Sexo:" label-for="input-11">
                    <b-form-radio
                      v-model="familiarForm.sexo"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                      value="M"
                      :state="validar_sexo"
                      aria-describedby="input-live-feedback"
                      trim
                      >Masculino
                    </b-form-radio>
                    <b-form-radio
                      v-model="familiarForm.sexo"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                      value="F"
                      :state="validar_sexo"
                      aria-describedby="input-live-feedback"
                      trim
                      >Femenino
                    </b-form-radio>
                    <div v-if="$page.props.errors.sexo" class="text-danger">
                    {{ $page.props.errors.sexo }}
                    </div>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-14" label="Fecha nacimiento:" label-for="input-2">
                  <b-form-datepicker
                    id="example-datepicker"
                    v-model="familiarForm.fecha_nacimiento"
                    :disabled="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                    locale="es-ES"
                    placeholder="Seleccione fecha"
                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                    :state="validar_fechaN"
                    aria-describedby="input-live-feedback"
                    trim
                  >
                  <template v-slot:first>
                        <option :value="null" disabled>Fije fecha de nacimiento</option>
                  </template>
                  </b-form-datepicker> 
                </b-form-group>  

              </b-col>
              
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-17" label="Estado Civil:" label-for="input-17">
                    <b-form-select 
                      v-model="familiarForm.estado_civil" 
                      :options="optionEstadoCivil"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                      class="mt-0"
                      :state="validar_EstadoC"
                      aria-describedby="input-live-feedback"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione estado civil</option>
                      </template>
                    </b-form-select>
                    <div v-if="$page.props.errors.estado_civil" class="text-danger">
                    {{ $page.props.errors.estado_civil }}
                    </div>
                </b-form-group>
                
              </b-col>
              <b-col>
                <b-form-group id="input-group-14" label="Correo Personal:" label-for="input-14">
                    <b-form-input
                    id="input-14"
                    v-model="familiarForm.correo_principal"
                    placeholder="Ingrese correo personal"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                    autocomplete="off"
                    :state="validar_correoP"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                    <div v-if="$page.props.errors.correo_principal" class="text-danger">
                    {{ $page.props.errors.correo_principal }}
                    </div>
                </b-form-group>
              </b-col>
            </b-row>
           
            <b-row>
              <b-col>
                <b-form-group id="input-group-16" label="Celular:" label-for="input-16">
                    <b-form-input
                    id="input-16"
                    v-model="familiarForm.celular"
                    placeholder="Ingrese numero celular"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                    type="text"
                    @keypress="isNumber($event)"
                    :state="validar_celular"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                    <div v-if="$page.props.errors.celular" class="text-danger">
                    {{ $page.props.errors.celular }}
                    </div>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-15" label="Teléfono:" label-for="input-15">
                    <b-form-input
                    id="input-15"
                    v-model="familiarForm.telefono"
                    placeholder="Ingrese numero de telefóno"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                    type="text"
                    @keypress="isNumber($event)"
                    :state="validar_telefono"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                    <div v-if="$page.props.errors.telefono" class="text-danger">
                    {{ $page.props.errors.telefono }}
                    </div>
                </b-form-group>                
              </b-col>
            </b-row>
            <!-- </b-alert> -->
            <br>
            <!-- <b-alert show variant="secondary"> -->
            <h5 style="color: #64001D;">Dirección de nacimiento del {{familia.name}}:</h5>
            <b-row>
              <b-col>
                <b-form-group id="input-group-21" label="País:" label-for="input-21">
                    <b-form-select 
                      v-model="form.paisN" 
                      :options="optionPais"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                      class="mt-0"
                      :state="validar_paisN"
                      aria-describedby="input-live-feedback"
                      trim
                      >
                    </b-form-select>
                    <div v-if="$page.props.errors.paisN" class="text-danger">
                    {{ $page.props.errors.paisN }}
                    </div>
                </b-form-group>
              </b-col>
              <b-col v-if="form.paisN == 'PERU'">
                <b-form-group id="input-group-22" label="Departamento:" label-for="input-22">
                    <b-form-select 
                      v-model="form.departamentoN" 
                      :options="optionDepartamentoN"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                      class="mt-0"
                      :state="validar_departamentoN"
                      aria-describedby="input-live-feedback"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione departamento</option>
                      </template>
                    </b-form-select>
                    <div v-if="$page.props.errors.departamentoN" class="text-danger">
                    {{ $page.props.errors.departamentoN }}
                    </div>
                </b-form-group>
              </b-col>
              <b-col v-if="form.paisN == 'PERU'">
                <b-form-group id="input-group-23" label="Provincia:" label-for="input-23">
                    <b-form-select 
                      v-model="form.provinciaN" 
                      :options="optionProvinciaN"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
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
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                      class="mt-0"
                      :state="validar_distritoN"
                      aria-describedby="input-live-feedback"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione distrito</option>
                      </template>
                    </b-form-select>
                    <div v-if="$page.props.errors.distritoN" class="text-danger">
                    {{ $page.props.errors.distritoN }}
                    </div>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-25" label="Dirección:" label-for="input-25">
                    <b-form-input
                    id="input-25"
                    v-model="form_nacimiento.direccion"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                    placeholder="Ingrese dirección"
                    autocomplete="off"
                    :formatter="formatter"
                    :state="validar_direccionN"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-26" label="Referencia:" label-for="input-26">
                    <b-form-input
                    id="input-26"
                    v-model="form_nacimiento.referencia"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                    placeholder="Ingrese referencia"
                    autocomplete="off"
                    :formatter="formatter"
                    :state="validar_referenciaN"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <!-- </b-alert> -->
            <b-row>
              <b-col class="text-center">
                <b-button v-if="accion == 'Crear' || accion == 'Editar'" variant="danger" @click="limpiar">Limpiar</b-button>
                <b-button v-if="accion == 'Crear'" @click="registrar" variant="success"
                :disabled="validar_state"
                >
                  Registrar
                </b-button>
                <b-button
                  v-if="accion == 'Mostrar' || accion == 'Mostrar_familiar'"
                  @click="accion = 'Editar'"
                  variant="warning"
                  >Editar</b-button
                >
                <b-button v-if="accion == 'Editar'" @click="actualizar" variant="success">
                  Actualizar
                </b-button>
              </b-col>
            </b-row>
        <template v-slot:tabs-end>
          <b-nav-item role="presentation" @click.prevent="newTab" href="#">
            <b>Añadir Hijo(a) +</b>
          </b-nav-item>
        </template>
    </b-card>
    </b-alert>
  </div>
</template>

<script>

export default {
  name: "tabs-familia",
  props: {
    persona_id: Number,
    familia: Object,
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
        familia_id: this.familia.id,
      },
      form: {
        paisN: "PERU",
        departamentoN: null,
        provinciaN: null,
        distritoN: null,
      },
      familiarForm: {
        nombres: null,
        apellido_paterno: null,
        apellido_materno: null,
        nacionalidad: null,
        sexo: null,
        fecha_nacimiento: null,
        correo_principal: null,
        telefono: null,
        celular: null,
        estado_civil: null,
        grupo_sanguineo: null,
      },
      tabs: [],
      familiares: [],
      tabCounter: 1,
      optionPais:[],
      optionDepartamentoN:[],
      optionProvinciaN:[],
      optionDistritoN: [],
      optionEstadoCivil: [
          { value: 'S', text: 'SOLTERO' },
          { value: 'C', text: 'CASADO' },
          { value: 'V', text: 'VIUDO' },
          { value: 'D', text: 'DIVORCIADO' },
      ],
      optionGrupoSanguineo: [
          { value: 'A', text: 'A' },
          { value: 'B', text: 'B' },
          { value: 'AB', text: 'AB' },
          { value: 'O', text: 'O' },
          { value: 'O-', text: 'O-' },
          { value: 'O+', text: 'O+' },
          { value: 'A-', text: 'A-' },
          { value: 'A+', text: 'A+' },
          { value: 'B-', text: 'B-' },
          { value: 'B+', text: 'B+' },  
          { value: 'AB-', text: 'AB-' },
          { value: 'AB+', text: 'AB+' },
      ],
    };
  },
  created() {
    this.loadPaises();
    this.loadDepartamentos();
    this.accion = "Crear";
  },
    computed: {
    validar_state(){

      if(this.form.paisN == 'PERU'){
        if(
          this.validar_paisN == null || this.validar_paisN == false ||

          this.validar_departamentoN == null || this.validar_departamentoN == false ||
          this.validar_provinciaN == null || this.validar_provinciaN == false ||
          this.validar_distritoN == null || this.validar_distritoN == false ||

          this.validar_direccionN == null || this.validar_direccionN == false ||
          this.validar_referenciaN == null || this.validar_referenciaN == false
          ){
          return true;
          }
          else{
            return false;
          }
      }
      if(this.form.paisN != 'PERU'){
        if(
          this.validar_paisN == null || this.validar_paisN == false ||
          this.validar_direccionN == null || this.validar_direccionN == false ||
          this.validar_referenciaN == null || this.validar_referenciaN == false
          ){
          return true;
          }
          else{
            return false;
          }
      }


    },
    validar_nombre() {
      if(this.familiarForm.nombres == null) return null;
      if(this.familiarForm.nombres != null) return this.familiarForm.nombres.length > 0 ? true : false;
    },
    validar_apellidoP() {
      if(this.familiarForm.apellido_paterno == null) return null;
      if(this.familiarForm.apellido_paterno != null) return this.familiarForm.apellido_paterno.length > 0 ? true : false;
    },
    validar_apellidoM() {
      if(this.familiarForm.apellido_materno == null) return null;
      if(this.familiarForm.apellido_materno != null) return this.familiarForm.apellido_materno.length > 0 ? true : false;
    },
    validar_correoP() {
      if(this.familiarForm.correo_principal == null) return null;
      if(this.familiarForm.correo_principal != null) return this.familiarForm.correo_principal.length > 0 ? true : false;
    },
    validar_celular() {
      if(this.familiarForm.celular == null) return null;
      if(this.familiarForm.celular != null) return this.familiarForm.celular.length > 0 ? true : false;
    },
    validar_telefono() {
      if(this.familiarForm.telefono == null) return null;
      if(this.familiarForm.telefono != null) return this.familiarForm.telefono.length > 0 ? true : false;
    },
    validar_sexo() {
      if(this.familiarForm.sexo == null) return null;
      if(this.familiarForm.sexo != null) return this.familiarForm.sexo.length > 0 ? true : false;
    },
    validar_nacionalidad() {
      if(this.familiarForm.nacionalidad == null) return null;
      if(this.familiarForm.nacionalidad != null) return this.familiarForm.nacionalidad.length > 0 ? true : false;
    },
    validar_fechaN(){
      if(this.familiarForm.fecha_nacimiento == null) return null;
      if(this.familiarForm.fecha_nacimiento != null) return this.familiarForm.fecha_nacimiento.length > 0 ? true : false;
    },
    validar_EstadoC(){
      if(this.familiarForm.estado_civil == null) return null;
      if(this.familiarForm.estado_civil != null) return this.familiarForm.estado_civil.length > 0 ? true : false;
    },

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
  },
  watch: {
    "form.departamentoN" (val) {
      if (val != null) {
        this.loadProvinciasN(val);
        this.form.provinciaN = null;
        this.form_nacimiento.ubigeo_id = null;
      }
    },
    "form.provinciaN" (val) {
      if (val != null) {
        this.loadDistritosN(val);
        this.form.distritoN = null;
        this.form_nacimiento.ubigeo_id = null;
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
  },
  methods: {
    isNumber (event) {
      if (!/^[0-9]+$/.test(event.key) || event.key === '.') return event.preventDefault();    
    },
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
        persona_id: this.persona_id,
        familia_id: this.familia.id,
      };
      axios
        .post("escalafon/registrar-familiares", formulario)
        .then(response => {
          this.accion = "Mostrar_familiar";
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
      this.familiarForm.nombres = null;
      this.familiarForm.apellido_paterno = null;
      this.familiarForm.apellido_materno = null;
      this.familiarForm.nacionalidad = null;
      this.familiarForm.sexo = null;
      this.familiarForm.fecha_nacimiento = null;
      this.familiarForm.correo_principal = null;
      this.familiarForm.telefono = null;
      this.familiarForm.celular = null;
      this.familiarForm.estado_civil = null;
      this.familiarForm.grupo_sanguineo = null;

      this.form_nacimiento.ubigeo_id = null;
      this.form_nacimiento.direccion = null;
      this.form_nacimiento.referencia = null;

      this.form.paisN = "PERU";
      this.form.departamentoN = null;
      this.form.provinciaN = null;
      this.form.distritoN = null;
    },
    closeTab(x) {
      this.tabs.splice(x - 1, 1);
      this.tabCounter--;
    },
    newTab() {
      this.tabs.push(this.tabCounter++);
    },

  },
};
</script>