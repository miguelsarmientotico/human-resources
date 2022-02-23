<template>
  <div>
    <b-card>
      <b-alert show variant="secondary">
        id del personal principal: {{persona_id}}<br>
        id del tipo de familiar: {{familia.id}}
        <h5 style="color: #64001D;">Datos personales del {{familia.name}}</h5>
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
            </b-alert>
            <br>
            <b-alert show variant="secondary">
            <h5 style="color: #64001D;">Dirección de nacimiento del {{familia.name}}:</h5>
            <b-row>
              <b-col>
                <b-form-group id="input-group-21" label="País:" label-for="input-21">
                    <b-form-select 
                      v-model="legajoForm.paisN" 
                      :options="optionPais" 
                      class="mt-0">
                    </b-form-select>
                    <div v-if="$page.props.errors.paisN" class="text-danger">
                    {{ $page.props.errors.paisN }}
                    </div>
                </b-form-group>
              </b-col>
              <b-col v-if="legajoForm.paisN == 'PERU'">
                <b-form-group id="input-group-22" label="Departamento:" label-for="input-22">
                    <b-form-select 
                      v-model="legajoForm.departamentoN" 
                      :options="optionDepartamentoN" 
                      class="mt-0">
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione departamento</option>
                      </template>
                    </b-form-select>
                    <div v-if="$page.props.errors.departamentoN" class="text-danger">
                    {{ $page.props.errors.departamentoN }}
                    </div>
                </b-form-group>
              </b-col>
              <b-col v-if="legajoForm.paisN == 'PERU'">
                <b-form-group id="input-group-23" label="Provincia:" label-for="input-23">
                    <b-form-select 
                      v-model="legajoForm.provinciaN" 
                      :options="optionProvincia" 
                      class="mt-0">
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
              <b-col v-if="legajoForm.paisN == 'PERU'">
                <b-form-group id="input-group-24" label="Distrito:" label-for="input-24">
                    <b-form-select 
                      v-model="legajoForm.distritoN" 
                      :options="optionDistrito" 
                      class="mt-0">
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
                    v-model="legajoForm.direccionN"
                    placeholder="Ingrese dirección"
                    autocomplete="off"
                    :formatter="formatter"
                    ></b-form-input>
                    <div v-if="$page.props.errors.direccionN" class="text-danger">
                    {{ $page.props.errors.direccionN }}
                    </div>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-26" label="Referencia:" label-for="input-26">
                    <b-form-input
                    id="input-26"
                    v-model="legajoForm.referenciaN"
                    placeholder="Ingrese referencia"
                    autocomplete="off"
                    :formatter="formatter"
                    ></b-form-input>
                    <div v-if="$page.props.errors.referenciaN" class="text-danger">
                    {{ $page.props.errors.referenciaN }}
                    </div>
                </b-form-group>
              </b-col>
            </b-row>
            </b-alert>
            <b-row>
              <b-col class="text-center">
                <b-button variant="danger">Limpiar</b-button>
                <b-button @click="registrar" variant="success">
                  Registrar
                </b-button>
              </b-col>
            </b-row>
        <template v-slot:tabs-end>
          <b-nav-item role="presentation" @click.prevent="newTab" href="#">
            <b>Añadir Hijo(a) +</b>
          </b-nav-item>
        </template>
    </b-card>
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
      legajoForm: {
        nacionalidad: null,
        estado_civil: null,
        grupo_sanguineo: null,
        sexo: null,
        fecha_nacimiento: null,
        paisN: "PERU",
        departamentoN: null,
        provinciaN: null,
        distritoN: null,
        direccionN: null,
        referenciaN: null,
      },
      tabs: [],
      familiares: [],
      tabCounter: 1,
      optionPais:[
      ],
      optionDepartamento:[
      ],
      optionProvincia:[
      ],
      optionDistrito: [
      ],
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
  },
  watch: {
    "legajoForm.departamentoN" (val) {
      if (val != null) {
        this.loadProvinciasN(val);
        this.form.provinciaN = null;
        this.form_nacimiento.ubigeo = null;
      }
    },
    "legajoForm.provinciaN" (val) {
      if (val != null) {
        this.loadDistritosN(val);
        this.form.distritoN = null;
        this.form_nacimiento.ubigeo = null;
      }
    },
    "legajoForm.paisN" (val) {
      if (this.form.paisN != "PERU") {
        var found = this.optionPais.find((element) => element.value == this.form.paisN);
        this.form_nacimiento.ubigeo = found.ubigeo;
      } 
        this.form.departamentoN = null;
        this.form.provinciaN = null;
        this.form_nacimiento.ubigeo = null;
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
          // this.optionDepartamentoDA = response.data;
          // this.optionDepartamentoDNI = response.data;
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
      var self = this;
      axios
        .post(route("escalafon.legajos.store"), this.legajoForm)
        .then(response => {
          this.persona_id = response.data.persona_id;
          // this.accion = "Mostrar_persona";
          self.show_mensaje(response.data.mensaje, response.data.status);
        })
        .catch((error) => {
          self.$forceUpdate();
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