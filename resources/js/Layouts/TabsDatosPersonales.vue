<template>
  <div>
  <b-container >
    <b-card>
        <h5 style="color: #64001D;">Datos Personales del Trabajador</h5>
            <b-row>
              <b-col>
                <b-form-group id="input-group-7" label="Nombres:" label-for="input-7">
                    <b-form-input
                    id="input-7"
                    v-model="legajoForm.nombres"
                    placeholder="Ingrese nombre"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                    :formatter="formatter"
                    required
                    :state="validar_nombre"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                    <b-form-invalid-feedback id="input-live-feedback">
                      Debe ingresar el nombre del trabajador
                    </b-form-invalid-feedback>
                    <!-- <div v-if="$page.props.errors.nombres" class="text-danger">
                    {{ $page.props.errors.nombres }}
                    </div> -->
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-8" label="Apellido Paterno:" label-for="input-8">
                    <b-form-input
                    id="input-8"
                    v-model="legajoForm.apellido_paterno"
                    placeholder="Ingrese apellido paterno"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                    :formatter="formatter"
                    autocomplete="off"
                    :state="validar_apellidoP"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                    <b-form-invalid-feedback id="input-live-feedback">
                      Debe ingresar el apellido paterno del trabajador
                    </b-form-invalid-feedback>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-9" label="Apellido Materno:" label-for="input-9">
                    <b-form-input
                    id="input-9"
                    v-model="legajoForm.apellido_materno"
                    :formatter="formatter"
                    placeholder="Ingrese apellido materno"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                    autocomplete="off"
                    :state="validar_apellidoM"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                    <b-form-invalid-feedback id="input-live-feedback">
                      Debe ingresar el apellido materno del trabajador
                    </b-form-invalid-feedback>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-10" label="Nacionalidad:" label-for="input-10">
                    <b-form-select
                      v-model="legajoForm.nacionalidad"
                      :options="optionPais"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                      class="mt-0"
                      :state="validar_nacionalidad"
                      aria-describedby="input-live-feedback"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione país</option>
                      </template>
                    </b-form-select>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-11" label="Sexo:" label-for="input-11">
                    <b-form-radio
                      v-model="legajoForm.sexo"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                      value="M"
                      :state="validar_sexo"
                      aria-describedby="input-live-feedback"
                      trim
                      >Masculino
                    </b-form-radio>
                    <b-form-radio
                      v-model="legajoForm.sexo"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                      value="F"
                      :state="validar_sexo"
                      aria-describedby="input-live-feedback"
                      trim
                      >Femenino
                    </b-form-radio>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-14" label="Fecha nacimiento:" label-for="input-2">
                  <b-form-datepicker
                    id="example-datepicker"
                    v-model="legajoForm.fecha_nacimiento"
                    :disabled="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                    locale="es-ES"
                    placeholder="Seleccione fecha"
                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                    :state="validar_fechaN"
                    aria-describedby="input-live-feedback"
                    trim
                  >
                  <!-- <div v-if="$page.props.errors.fecha_nacimiento" class="text-danger">
                    {{ $page.props.errors.fecha_nacimiento }}
                  </div> -->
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
                      v-model="legajoForm.estado_civil"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                      :options="optionEstadoCivil"
                      class="mt-0"
                      :state="validar_EstadoC"
                      aria-describedby="input-live-feedback"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione estado civil</option>
                      </template>
                    </b-form-select>
                    <!-- <div v-if="$page.props.errors.estado_civil" class="text-danger">
                    {{ $page.props.errors.estado_civil }}
                    </div> -->
                </b-form-group>

              </b-col>
              <b-col>
                <b-form-group id="input-group-18" label="Grupo Sanguineo:" label-for="input-18">
                    <b-form-select
                      v-model="legajoForm.grupo_sanguineo"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                      :options="optionGrupoSanguineo"
                      class="mt-0"
                      :state="validar_grupoS"
                      aria-describedby="input-live-feedback"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione grupo sanguineo</option>
                      </template>
                    </b-form-select>
                    <!-- <div v-if="$page.props.errors.grupo_sanguineo" class="text-danger">
                    {{ $page.props.errors.grupo_sanguineo }}
                    </div> -->
                </b-form-group>
              </b-col>

            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-13" label="Correo Institucional:" label-for="input-13">
                    <b-form-input
                    id="input-13"
                    v-model="legajoForm.correo_institucional"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                    placeholder="Ingrese correo insitucional"
                    autocomplete="off"
                    required
                    :state="validar_correoI"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                    <!-- <div v-if="$page.props.errors.correo_institucional" class="text-danger">
                    {{ $page.props.errors.correo_institucional }}
                    </div> -->
                    <b-form-invalid-feedback id="input-live-feedback">
                      Debe ingresar el correo institucional del trabajador
                    </b-form-invalid-feedback>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-14" label="Correo Personal:" label-for="input-14">
                    <b-form-input
                    id="input-14"
                    v-model="legajoForm.correo_principal"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                    placeholder="Ingrese correo personal"
                    autocomplete="off"
                    required
                    :state="validar_correoP"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                    <!-- <div v-if="$page.props.errors.correo_principal" class="text-danger">
                    {{ $page.props.errors.correo_principal }}
                    </div> -->
                    <b-form-invalid-feedback id="input-live-feedback">
                      Debe ingresar el correo personal del trabajador
                    </b-form-invalid-feedback>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-16" label="Celular:" label-for="input-16">
                    <b-form-input
                    id="input-16"
                    v-model="legajoForm.celular"
                    placeholder="Ingrese numero celular"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                    autocomplete="off"
                    type="text"
                    @keypress="isNumber($event)"
                    required
                    :state="validar_celular"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                    <!-- <div v-if="$page.props.errors.celular" class="text-danger">
                    {{ $page.props.errors.celular }}
                    </div> -->
                    <b-form-invalid-feedback id="input-live-feedback">
                      Debe ingresar el número celular del trabajador
                    </b-form-invalid-feedback>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-15" label="Teléfono:" label-for="input-15">
                    <b-form-input
                    id="input-15"
                    v-model="legajoForm.telefono"
                    placeholder="Ingrese numero de telefóno"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                    autocomplete="off"
                    type="text"
                    @keypress="isNumber($event)"
                    required
                    :state="validar_telefono"
                    aria-describedby="input-live-feedback"
                    trim
                    ></b-form-input>
                    <!-- <div v-if="$page.props.errors.telefono" class="text-danger">
                    {{ $page.props.errors.telefono }}
                    </div> -->
                    <b-form-invalid-feedback id="input-live-feedback">
                      Debe ingresar el número teléfono del trabajador
                    </b-form-invalid-feedback>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row class="text-center">
              <b-col>
                <b-button v-if="accion == 'Crear' || accion == 'Editar'" variant="danger" @click="limpiar">Limpiar</b-button>
                <b-button v-if="accion == 'Crear'" @click="registrar" variant="success"
                :disabled="validar_state"
                >
                  Registrar
                </b-button>
                <b-button
                  v-if="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                  @click="accion = 'Editar'"
                  variant="warning"
                  >Editar</b-button
                >
                <b-button v-if="accion == 'Editar'" @click="actualizar" variant="success"
                >
                  Actualizar
                </b-button>
              </b-col>
            </b-row>
    </b-card>
    </b-container>
  </div>
</template>

<script>

export default {
  name: "tabs-datos-personales",
  data() {
    return {
      // validacion:null,
      persona_id: 1,
      accion: "",
      sgte: false,
      legajoForm: {
        nombres: null,
        apellido_paterno: null,
        apellido_materno: null,
        nacionalidad: null,
        sexo: null,
        fecha_nacimiento: null,
        correo_institucional: null,
        correo_principal: null,
        telefono: null,
        celular: null,
        estado_civil: null,
        grupo_sanguineo: null,
      },
      optionPais: [],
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
    if (!this.legajo || !this.legajo.id) {
      this.accion = "Crear";
      this.loadPaises();
    } else {
      this.legajoForm = {
        nombres: this.legajo.nombres,
        apellido_paterno: this.legajo.apellido_paterno,
        apellido_materno: this.legajo.apellido_materno,
        nacionalidad: this.legajo.nacionalidad,
        sexo: this.legajo.sexo,
        fecha_nacimiento: this.legajo.fecha_nacimiento,
        correo_institucional: this.legajo.correo_institucional,
        correo_principal: this.legajo.correo_principal,
        telefono: this.legajo.telefono,
        celular: this.legajo.celular,
        estado_civil: this.legajo.estado_civil,
        grupo_sanguineo: this.legajo.grupo_sanguineo,
      };
      this.accion = "Mostrar";
    }
  },
  computed: {
    validar_state(){
      if(
        this.validar_nombre == null || this.validar_nombre == false ||
        this.validar_apellidoP == null || this.validar_apellidoP == false ||
        this.validar_apellidoM == null || this.validar_apellidoM == false ||
        this.validar_correoI == null || this.validar_correoI == false ||
        this.validar_correoP == null || this.validar_correoP == false ||
        this.validar_celular == null || this.validar_celular == false ||
        this.validar_telefono == null || this.validar_telefono == false ||
        this.validar_sexo == null || this.validar_sexo == false ||
        this.validar_nacionalidad == null || this.validar_nacionalidad == false ||
        this.validar_fechaN == null || this.validar_fechaN == false ||
        this.validar_EstadoC == null || this.validar_EstadoC == false ||
        this.validar_grupoS == null || this.validar_grupoS == false 
        ){
        return true;
      }
      else{
        return false;
      }
    },
    validar_nombre() {
      if(this.legajoForm.nombres == null) return null;
      if(this.legajoForm.nombres != null) return this.legajoForm.nombres.length > 0 ? true : false;
    },
    validar_apellidoP() {
      if(this.legajoForm.apellido_paterno == null) return null;
      if(this.legajoForm.apellido_paterno != null) return this.legajoForm.apellido_paterno.length > 0 ? true : false;
    },
    validar_apellidoM() {
      if(this.legajoForm.apellido_materno == null) return null;
      if(this.legajoForm.apellido_materno != null) return this.legajoForm.apellido_materno.length > 0 ? true : false;
    },
    validar_correoI() {
      if(this.legajoForm.correo_institucional == null) return null;
      if(this.legajoForm.correo_institucional != null) return this.legajoForm.correo_institucional.length > 0 ? true : false;
    },
    validar_correoP() {
      if(this.legajoForm.correo_principal == null) return null;
      if(this.legajoForm.correo_principal != null) return this.legajoForm.correo_principal.length > 0 ? true : false;
    },
    validar_celular() {
      if(this.legajoForm.celular == null) return null;
      if(this.legajoForm.celular != null) return this.legajoForm.celular.length > 0 ? true : false;
    },
    validar_telefono() {
      if(this.legajoForm.telefono == null) return null;
      if(this.legajoForm.telefono != null) return this.legajoForm.telefono.length > 0 ? true : false;
    },
    validar_sexo() {
      if(this.legajoForm.sexo == null) return null;
      if(this.legajoForm.sexo != null) return this.legajoForm.sexo.length > 0 ? true : false;
    },
    validar_nacionalidad() {
      if(this.legajoForm.nacionalidad == null) return null;
      if(this.legajoForm.nacionalidad != null) return this.legajoForm.nacionalidad.length > 0 ? true : false;
    },
    validar_fechaN(){
      if(this.legajoForm.fecha_nacimiento == null) return null;
      if(this.legajoForm.fecha_nacimiento != null) return this.legajoForm.fecha_nacimiento.length > 0 ? true : false;
    },
    validar_EstadoC(){
      if(this.legajoForm.estado_civil == null) return null;
      if(this.legajoForm.estado_civil != null) return this.legajoForm.estado_civil.length > 0 ? true : false;
    },
    validar_grupoS(){
      if(this.legajoForm.grupo_sanguineo == null) return null;
      if(this.legajoForm.grupo_sanguineo != null) return this.legajoForm.grupo_sanguineo.length > 0 ? true : false;
    },
  },
  mounted(){
    this.$emit('persona_id', this.persona_id);
    this.$emit('sgte', this.sgte);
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
    verNombreArchivo(event) {
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.discapacidadForm.status_doc =  true;
    },
    registrar() {
      // if(this.legajoForm.nombres != null && this.legajoForm.nombres.length > 0 ){
      //   this.validacion = true;
      // }
      // else{
      //   this.validacion = false;
      // }
      axios
        .post(route("escalafon.legajos.store"), this.legajoForm)
        .then(response => {
          this.persona_id = response.data.persona_id;
          this.sgte = true;
          this.accion = "Mostrar_persona";
          this.show_mensaje(response.data.mensaje, response.data.status);
        })
        .catch((error) => {
          this.$forceUpdate();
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
      this.$inertia.put(route("escalafon.legajos.update", [this.legajo.id]), this.legajoForm);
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
      this.legajoForm.telefono = null;
      this.legajoForm.celular = null;
      this.legajoForm.estado_civil = null;
      this.legajoForm.grupo_sanguineo = null;
    },
  },
};
</script>