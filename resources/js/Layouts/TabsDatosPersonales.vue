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
                    :formatter="formatter"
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
                    v-model="legajoForm.apellido_paterno"
                    placeholder="Ingrese apellido paterno"
                    :formatter="formatter"
                    autocomplete="off"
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
                    v-model="legajoForm.apellido_materno"
                    :formatter="formatter"
                    placeholder="Ingrese apellido materno"
                    autocomplete="off"
                    ></b-form-input>
                    <div v-if="$page.props.errors.apellido_materno" class="text-danger">
                    {{ $page.props.errors.apellido_materno }}
                    </div>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-10" label="Nacionalidad:" label-for="input-10">
                    <b-form-select 
                      v-model="legajoForm.nacionalidad" 
                      :options="optionPais" 
                      class="mt-0">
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
                      v-model="legajoForm.sexo"
                      value="M"
                      >Masculino
                    </b-form-radio>
                    <b-form-radio
                      v-model="legajoForm.sexo"
                      value="F"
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
                    v-model="legajoForm.fecha_nacimiento"
                    locale="es-ES"
                    placeholder="Seleccione fecha"
                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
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
                      v-model="legajoForm.estado_civil" 
                      :options="optionEstadoCivil" 
                      class="mt-0">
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
                <b-form-group id="input-group-18" label="Grupo Sanguineo:" label-for="input-18">
                    <b-form-select 
                      v-model="legajoForm.grupo_sanguineo" 
                      :options="optionGrupoSanguineo" 
                      class="mt-0">
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione grupo sanguineo</option>
                      </template>
                    </b-form-select>
                    <div v-if="$page.props.errors.grupo_sanguineo" class="text-danger">
                    {{ $page.props.errors.grupo_sanguineo }}
                    </div>
                </b-form-group>
              </b-col>
              
            </b-row>
            <b-row>
              <b-col>
                <b-form-group id="input-group-13" label="Correo Institucional:" label-for="input-13">
                    <b-form-input
                    id="input-13"
                    v-model="legajoForm.correo_institucional"
                    placeholder="Ingrese correo insitucional"
                    autocomplete="off"
                    ></b-form-input>
                    <div v-if="$page.props.errors.correo_institucional" class="text-danger">
                    {{ $page.props.errors.correo_institucional }}
                    </div>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-14" label="Correo Personal:" label-for="input-14">
                    <b-form-input
                    id="input-14"
                    v-model="legajoForm.correo_principal"
                    placeholder="Ingrese correo personal"
                    autocomplete="off"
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
                    v-model="legajoForm.celular"
                    placeholder="Ingrese numero celular"
                    autocomplete="off"
                    type="text"
                    @keypress="isNumber($event)"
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
                    v-model="legajoForm.telefono"
                    placeholder="Ingrese numero de telefóno"
                    autocomplete="off"
                    type="text"
                    @keypress="isNumber($event)"
                    ></b-form-input>
                    <div v-if="$page.props.errors.telefono" class="text-danger">
                    {{ $page.props.errors.telefono }}
                    </div>
                </b-form-group>                
              </b-col>
            </b-row>
            <b-row class="text-center">
              <b-col>
                <b-button variant="danger"  @click="limpiar">Limpiar</b-button>
                <b-button v-if="accion == 'Crear'" @click="registrar" variant="success">
                  Registrar
                </b-button>
                <b-button
                  v-else-if="accion == 'Mostrar' || accion == 'Mostrar_persona'"
                  @click="accion = 'Editar'"
                  variant="warning"
                  >Editar</b-button
                >
                <b-button v-else-if="accion == 'Editar'" @click="actualizar" variant="success">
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
      persona_id: 1,
      sgte: false,
      legajoForm: {
        nacionalidad: null,
        estado_civil: null,
        grupo_sanguineo: null,
        sexo: null,
        fecha_nacimiento: null,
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
    },
  },
};
</script>