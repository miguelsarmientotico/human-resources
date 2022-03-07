<template>
  <div>
  <b-container >
    <b-card>
        <h5 style="color: #64001D;">Datos Personales del Trabajador</h5>
            <b-row>
              <b-col>
                <b-form-group id="input-group-7" 
                  label="Nombres:"
                  label-for="input-7"
                  :state="validar_nombre"
                  invalid-feedback="Debe ingresar el nombre del trabajador"
                  >
                    <b-form-input
                    id="input-7"
                    v-model="legajoForm.nombres"
                    placeholder="Ingrese nombre"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                    :formatter="formatter"
                    required
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-8" label="Apellido Paterno:" label-for="input-8"
                  :state="validar_apellidoP"
                  invalid-feedback="Debe ingresar el apellido paterno del trabajador"                
                >
                    <b-form-input
                    id="input-8"
                    v-model="legajoForm.apellido_paterno"
                    placeholder="Ingrese apellido paterno"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                    :formatter="formatter"
                    required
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
                invalid-feedback="Debe ingresar el apellido materno del trabajador"        
                >
                    <b-form-input
                    id="input-9"
                    v-model="legajoForm.apellido_materno"
                    :formatter="formatter"
                    placeholder="Ingrese apellido materno"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                    autocomplete="off"
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-10" label="Nacionalidad:" label-for="input-10"
                :state="validar_nacionalidad"
                invalid-feedback="Debe seleccionar el pais del trabajador"        
                >
                    <b-form-select
                      v-model="legajoForm.nacionalidad"
                      :options="optionPais"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                      class="mt-0"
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
                <b-form-group id="input-group-11" label="Sexo:" label-for="input-11"
                :state="validar_sexo"
                invalid-feedback="Debe seleccionar el sexo del trabajador"        
                >
                    <b-form-radio
                      v-model="legajoForm.sexo"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                      value="M"
                      trim
                      >Masculino
                    </b-form-radio>
                    <b-form-radio
                      v-model="legajoForm.sexo"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                      value="F"
                      trim
                      >Femenino
                    </b-form-radio>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-14" label="Fecha nacimiento:" label-for="input-2"
                :state="validar_fechaN"
                invalid-feedback="Debe seleccionar la fecha de nacimiento"  
                >
                  <b-form-datepicker
                    id="example-datepicker"
                    v-model="legajoForm.fecha_nacimiento"
                    :disabled="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                    locale="es-ES"
                    placeholder="Seleccione fecha"
                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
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
                <b-form-group id="input-group-17" label="Estado Civil:" label-for="input-17"
                  :state="validar_EstadoC"
                  invalid-feedback="Debe seleccionar el estado civil del trabajador"  
                >
                    <b-form-select
                      v-model="legajoForm.estado_civil"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                      :options="optionEstadoCivil"
                      class="mt-0"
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
                invalid-feedback="Debe seleccionar el grupo sanguineo del trabajador"  
                >
                    <b-form-select
                      v-model="legajoForm.grupo_sanguineo"
                      :disabled="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                      :options="optionGrupoSanguineo"
                      class="mt-0"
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
                invalid-feedback="Debe ingresar el correo institucional del trabajador"  
                >
                    <b-form-input
                    id="input-13"
                    v-model="legajoForm.correo_institucional"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                    placeholder="Ingrese correo insitucional"
                    autocomplete="off"
                    required
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-14" label="Correo Personal:" label-for="input-14"
                :state="validar_correoP"
                invalid-feedback="Debe ingresar el correo personal del trabajador"  
                >
                    <b-form-input
                    id="input-14"
                    v-model="legajoForm.correo_principal"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                    placeholder="Ingrese correo personal"
                    autocomplete="off"
                    required
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-16" label="Celular:" label-for="input-16"
                :state="validar_celular"
                invalid-feedback="Debe ingresar el número celular del trabajador"  
                >
                    <b-form-input
                    id="input-16"
                    v-model="legajoForm.celular"
                    placeholder="Ingrese numero celular"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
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
                invalid-feedback="Debe ingresar el número teléfono del trabajador"  

                >
                    <b-form-input
                    id="input-15"
                    v-model="legajoForm.telefono"
                    placeholder="Ingrese numero de telefóno"
                    :readonly="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                    autocomplete="off"
                    type="text"
                    @keypress="isNumber($event)"
                    required
                    trim
                    ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row class="text-center">
              <b-col>
                <b-button v-if="accion == 'Crear' || accion == 'Editar'" variant="danger" @click="limpiar">Limpiar</b-button>
                <b-button v-if="accion == 'Crear'" @click="validar_state()" variant="success"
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
      state_registro: false,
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
    // validar_state(){
    //   if(
    //     this.validar_nombre == null || this.validar_nombre == false ||
    //     this.validar_apellidoP == null || this.validar_apellidoP == false ||
    //     this.validar_apellidoM == null || this.validar_apellidoM == false ||
    //     this.validar_correoI == null || this.validar_correoI == false ||
    //     this.validar_correoP == null || this.validar_correoP == false ||
    //     this.validar_celular == null || this.validar_celular == false ||
    //     this.validar_telefono == null || this.validar_telefono == false ||
    //     this.validar_sexo == null || this.validar_sexo == false ||
    //     this.validar_nacionalidad == null || this.validar_nacionalidad == false ||
    //     this.validar_fechaN == null || this.validar_fechaN == false ||
    //     this.validar_EstadoC == null || this.validar_EstadoC == false ||
    //     this.validar_grupoS == null || this.validar_grupoS == false 
    //     ){
    //     return true;
    //   } else {
    //     return false;
    //   }
    // },
    validar_nombre() {
      // if(this.legajoForm.nombres == null) return null;
      // if(this.legajoForm.nombres != null) return this.legajoForm.nombres.length > 0 ? true : false;
      if(this.state_registro)
        return (this.legajoForm.nombres == null) ? false : this.legajoForm.nombres.length > 0 && this.legajoForm.nombres.length < 251;
      return (this.legajoForm.nombres == null) ? null : this.legajoForm.nombres.length > 0 && this.legajoForm.nombres.length < 251;
    },
    validar_apellidoP() {
      // if(this.legajoForm.apellido_paterno == null) return null;
      // if(this.legajoForm.apellido_paterno != null) return this.legajoForm.apellido_paterno.length > 0 ? true : false;
      if(this.state_registro)
        return (this.legajoForm.apellido_paterno == null) ? false : this.legajoForm.apellido_paterno.length > 0 && this.legajoForm.apellido_paterno.length < 251;
      return (this.legajoForm.apellido_paterno == null) ? null : this.legajoForm.apellido_paterno.length > 0 && this.legajoForm.apellido_paterno.length < 251;      
    },
    validar_apellidoM() {
      // if(this.legajoForm.apellido_materno == null) return null;
      // if(this.legajoForm.apellido_materno != null) return this.legajoForm.apellido_materno.length > 0 ? true : false;
      if(this.state_registro)
        return (this.legajoForm.apellido_materno == null) ? false : this.legajoForm.apellido_materno.length > 0 && this.legajoForm.apellido_materno.length < 251;
      return (this.legajoForm.apellido_materno == null) ? null : this.legajoForm.apellido_materno.length > 0 && this.legajoForm.apellido_materno.length < 251;
    },
    validar_correoI() {
      // if(this.legajoForm.correo_institucional == null) return null;
      // if(this.legajoForm.correo_institucional != null) return this.legajoForm.correo_institucional.length > 0 ? true : false;
      if(this.state_registro)
        return (this.legajoForm.correo_institucional == null) ? false : this.legajoForm.correo_institucional.length > 0 && this.legajoForm.correo_institucional.length < 251;
      return (this.legajoForm.correo_institucional == null) ? null : this.legajoForm.correo_institucional.length > 0 && this.legajoForm.correo_institucional.length < 251;
    },
    validar_correoP() {
      // if(this.legajoForm.correo_principal == null) return null;
      // if(this.legajoForm.correo_principal != null) return this.legajoForm.correo_principal.length > 0 ? true : false;
      if(this.state_registro)
        return (this.legajoForm.correo_principal == null) ? false : this.legajoForm.correo_principal.length > 0 && this.legajoForm.correo_principal.length < 251;
      return (this.legajoForm.correo_principal == null) ? null : this.legajoForm.correo_principal.length > 0 && this.legajoForm.correo_principal.length < 251;
    },
    validar_celular() {
      // if(this.legajoForm.celular == null) return null;
      // if(this.legajoForm.celular != null) return this.legajoForm.celular.length > 0 ? true : false;
      if(this.state_registro)
        return (this.legajoForm.celular == null) ? false : this.legajoForm.celular.length > 0 && this.legajoForm.celular.length < 251;
      return (this.legajoForm.celular == null) ? null : this.legajoForm.celular.length > 0 && this.legajoForm.celular.length < 251;
    },
    validar_telefono() {
      // if(this.legajoForm.telefono == null) return null;
      // if(this.legajoForm.telefono != null) return this.legajoForm.telefono.length > 0 ? true : false;
      if(this.state_registro)
        return (this.legajoForm.telefono == null) ? false : this.legajoForm.telefono.length > 0 && this.legajoForm.telefono.length < 251;
      return (this.legajoForm.telefono == null) ? null : this.legajoForm.telefono.length > 0 && this.legajoForm.telefono.length < 251;
    },
    validar_sexo() {
      // if(this.legajoForm.sexo == null) return false;
      // if(this.legajoForm.sexo != null) return this.legajoForm.sexo.length > 0 ? true : false;
      if(this.state_registro)
        return (this.legajoForm.sexo == null) ? false : this.legajoForm.sexo.length > 0 && this.legajoForm.sexo.length < 251;
      return (this.legajoForm.sexo == null) ? null : this.legajoForm.sexo.length > 0 && this.legajoForm.sexo.length < 251;
    },
    validar_nacionalidad() {
      // if(this.legajoForm.nacionalidad == null) return false;
      // if(this.legajoForm.nacionalidad != null) return this.legajoForm.nacionalidad.length > 0 ? true : false;
      return (this.state_registro && this.legajoForm.nacionalidad == null) ?  false : true;
    },
    validar_fechaN(){
      // if(this.legajoForm.fecha_nacimiento == null) return false;
      // if(this.legajoForm.fecha_nacimiento != null) return this.legajoForm.fecha_nacimiento.length > 0 ? true : false;
      if(this.state_registro)
        return (this.legajoForm.fecha_nacimiento == null) ? false : this.legajoForm.fecha_nacimiento.length > 0 && this.legajoForm.fecha_nacimiento.length < 251;
      return (this.legajoForm.fecha_nacimiento == null) ? null : this.legajoForm.fecha_nacimiento.length > 0 && this.legajoForm.fecha_nacimiento.length < 251;      
    },
    validar_EstadoC(){
      // if(this.legajoForm.estado_civil == null) return false;
      // if(this.legajoForm.estado_civil != null) return this.legajoForm.estado_civil.length > 0 ? true : false;
      if(this.state_registro)
        return (this.legajoForm.estado_civil == null) ? false : this.legajoForm.estado_civil.length > 0 && this.legajoForm.estado_civil.length < 251;
      return (this.legajoForm.estado_civil == null) ? null : this.legajoForm.estado_civil.length > 0 && this.legajoForm.estado_civil.length < 251;      
    },
    validar_grupoS(){
      // if(this.legajoForm.grupo_sanguineo == null) return false;
      // if(this.legajoForm.grupo_sanguineo != null) return this.legajoForm.grupo_sanguineo.length > 0 ? true : false;
      if(this.state_registro)
        return (this.legajoForm.grupo_sanguineo == null) ? false : this.legajoForm.grupo_sanguineo.length > 0 && this.legajoForm.grupo_sanguineo.length < 251;
      return (this.legajoForm.grupo_sanguineo == null) ? null : this.legajoForm.grupo_sanguineo.length > 0 && this.legajoForm.grupo_sanguineo.length < 251;
    },
  },
  mounted(){
    this.$emit('persona_id', this.persona_id);
    this.$emit('sgte', this.sgte);
  },
  methods: {
    validar_state(){
      this.state_registro = true;
      if(this.validar_nacionalidad == false)
        return;
      if(
        this.validar_nombre == null || this.validar_nombre == false ||
        this.validar_apellidoP == null || this.validar_apellidoP == false ||
        this.validar_apellidoM == null || this.validar_apellidoM == false ||
        this.validar_correoI == null || this.validar_correoI == false ||
        this.validar_correoP == null || this.validar_correoP == false ||
        this.validar_celular == null || this.validar_celular == false ||
        this.validar_telefono == null || this.validar_telefono == false ||
        this.validar_sexo == null || this.validar_sexo == false ||
        // this.validar_nacionalidad == null || this.validar_nacionalidad == false ||
        this.validar_fechaN == null || this.validar_fechaN == false ||
        this.validar_EstadoC == null || this.validar_EstadoC == false ||
        this.validar_grupoS == null || this.validar_grupoS == false 
        )
        return;
      this.registrar();
    },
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