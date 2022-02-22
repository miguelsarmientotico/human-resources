<template>
  <div>
    <b-container >
      <b-card>
        <h5 style="color: #64001D;">Dirección de nacimiento:</h5>
            <b-row>
              <b-col>
                <b-form-group id="input-group-21" label="País:" label-for="input-21">
                    <b-form-select 
                      v-model="legajoForm.paisN" 
                      :options="optionPais" 
                      class="mt-0">
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione país</option>
                      </template>
                    </b-form-select>
                    <div v-if="$page.props.errors.paisN" class="text-danger">
                    {{ $page.props.errors.paisN }}
                    </div>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group id="input-group-22" label="Departamento:" label-for="input-22">
                    <b-form-select 
                      v-model="legajoForm.departamentoN" 
                      :options="optionDepartamento" 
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
              <b-col>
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
              <b-col>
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
                    :readonly="accion == 'Mostrar'"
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
                    :readonly="accion == 'Mostrar'"
                    ></b-form-input>
                    <div v-if="$page.props.errors.referenciaN" class="text-danger">
                    {{ $page.props.errors.referenciaN }}
                    </div>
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
                v-model="legajoForm.paisDA" 
                :options="optionPais" 
                class="mt-0">
                <template v-slot:first>
                  <option :value="null" disabled>Seleccione pais</option>
                </template>
              </b-form-select>
              <div v-if="$page.props.errors.paisDA" class="text-danger">
              {{ $page.props.errors.paisDA }}
              </div>
          </b-form-group>
        </b-col>
        <b-col>
          <b-form-group id="input-group-22" label="Departamento:" label-for="input-22">
              <b-form-select 
                v-model="legajoForm.departamentoDA" 
                :options="optionDepartamento" 
                class="mt-0">
                <template v-slot:first>
                  <option :value="null" disabled>Seleccione departamento</option>
                </template>
              </b-form-select>
              <div v-if="$page.props.errors.departamentoDA" class="text-danger">
              {{ $page.props.errors.departamentoDA }}
              </div>
          </b-form-group>
        </b-col>
        <b-col>
          <b-form-group id="input-group-23" label="Provincia:" label-for="input-23">
              <b-form-select 
                v-model="legajoForm.provinciaDA" 
                :options="optionProvincia" 
                class="mt-0">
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
        <b-col>
          <b-form-group id="input-group-24" label="Distrito:" label-for="input-24">
              <b-form-select 
                v-model="legajoForm.distritoDA" 
                :options="optionDistrito" 
                class="mt-0">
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
              v-model="legajoForm.direccionDA"
              placeholder="Ingrese dirección"
              :formatter="formatter"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              ></b-form-input>
              <div v-if="$page.props.errors.direccionDA" class="text-danger">
              {{ $page.props.errors.direccionDA }}
              </div>
          </b-form-group>
        </b-col>
        <b-col>
          <b-form-group id="input-group-26" label="Referencia:" label-for="input-26">
              <b-form-input
              id="input-26"
              v-model="legajoForm.referenciaDA"
              placeholder="Ingrese referencia"
              autocomplete="off"
              :formatter="formatter"
              :readonly="accion == 'Mostrar'"
              ></b-form-input>
              <div v-if="$page.props.errors.referenciaDA" class="text-danger">
              {{ $page.props.errors.referenciaDA }}
              </div>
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
                v-model="legajoForm.paisDNI" 
                :options="optionPais" 
                class="mt-0">
                <template v-slot:first>
                  <option :value="null" disabled>Seleccione pais</option>
                </template>
              </b-form-select>
              <div v-if="$page.props.errors.paisDNI" class="text-danger">
              {{ $page.props.errors.paisDNI }}
              </div>
          </b-form-group>
        </b-col>
        <b-col>
          <b-form-group id="input-group-22" label="Departamento:" label-for="input-22">
              <b-form-select 
                v-model="legajoForm.departamentoDNI" 
                :options="optionDepartamento" 
                class="mt-0">
                <template v-slot:first>
                  <option :value="null" disabled>Seleccione departamento</option>
                </template>
              </b-form-select>
              <div v-if="$page.props.errors.departamentoDNI" class="text-danger">
              {{ $page.props.errors.departamentoDNI }}
              </div>
          </b-form-group>
        </b-col>
        <b-col>
          <b-form-group id="input-group-23" label="Provincia:" label-for="input-23">
              <b-form-select 
                v-model="legajoForm.provinciaDNI" 
                :options="optionProvincia" 
                class="mt-0">
                <template v-slot:first>
                  <option :value="null" disabled>Seleccione provincia</option>
                </template>
              </b-form-select>
              <div v-if="$page.props.errors.provinciaDNI" class="text-danger">
              {{ $page.props.errors.provinciaDNI }}
              </div>
          </b-form-group>
        </b-col>
      </b-row>
      <b-row>
        <b-col>
          <b-form-group id="input-group-24" label="Distrito:" label-for="input-24">
              <b-form-select 
                v-model="legajoForm.distritoDNI" 
                :options="optionDistrito" 
                class="mt-0">
                <template v-slot:first>
                  <option :value="null" disabled>Seleccione distrito</option>
                </template>
              </b-form-select>
              <div v-if="$page.props.errors.distritoDNI" class="text-danger">
              {{ $page.props.errors.distritoDNI }}
              </div>
          </b-form-group>
        </b-col>
        <b-col>
          <b-form-group id="input-group-25" label="Dirección:" label-for="input-25">
              <b-form-input
              id="input-25"
              v-model="legajoForm.direccionDNI"
              placeholder="Ingrese dirección"
              :formatter="formatter"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              ></b-form-input>
              <div v-if="$page.props.errors.direccionDNI" class="text-danger">
              {{ $page.props.errors.direccionDNI }}
              </div>
          </b-form-group>
        </b-col>
        <b-col>
          <b-form-group id="input-group-26" label="Referencia:" label-for="input-26">
              <b-form-input
              id="input-26"
              v-model="legajoForm.referenciaDNI"
              placeholder="Ingrese referencia"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
              ></b-form-input>
              <div v-if="$page.props.errors.referenciaDNI" class="text-danger">
              {{ $page.props.errors.referenciaDNI }}
              </div>
          </b-form-group>
        </b-col>
      </b-row>
      </b-card>
    </b-container>
    <b-container>
      <!-- <b-card> -->
        <b-row>
          <b-col class="text-center">
            <b-button variant="danger">Limpiar</b-button>
            <b-button @click="registrar" variant="success">
              Registrar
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

  data() {
    return {
      legajoForm: {
        paisN:null,
        provinciaN:null,
        departamentoN:null,
        distritoN:null,

        paisDA:null,
        provinciaDA:null,
        departamentoDA:null,
        distritoDA:null,

        paisDNI:null, 
        provinciaDNI:null,
        departamentoDNI:null,
        distritoDNI:null,
      },
      optionPais:[
        // { value: 'PERÚ', text: 'PERÚ' },
        // { value: 'CHILE', text: 'CHILE' },
        // { value: 'COLOMBIA', text: 'COLOMBIA' },
        // { value: 'BRASIL', text: 'BRASIL' },
        // { value: 'PARAGUAY', text: 'PARAGUAY' },
        // { value: 'VENEZUELA', text: 'VENEZUELA' },
        // { value: 'BOLIVIA', text: 'BOLIVIA' },
      ],
      optionDepartamento:[
        { value: 'AREQUIPA', text: 'AREQUIPA' },
        { value: 'LIMA', text: 'LIMA' },
        { value: 'AMAZONAS', text: 'AMAZONAS' },
        { value: 'ICA', text: 'ICA' },
        { value: 'LAMBAYEQUE', text: 'LAMBAYEQUE' },
      ],
      optionProvincia:[
        { value: 'AREQUIPA', text: 'AREQUIPA' },
        { value: 'LA UNIÓN', text: 'LA UNIÓN' },
        { value: 'CASTILLA', text: 'CASTILLA' },
        { value: 'APLAO', text: 'APLAO' },
        { value: 'CAYLLONA', text: 'CAYLLONA' },
        { value: 'CAMANA', text: 'CAMANA' },
        { value: 'ISLAY', text: 'ISLAY' },
      ],
      optionDistrito: [
        { value: 'MARIANO MELGAR', text: 'MARIANO MELGAR' },
        { value: 'ALTO SELVA ALEGRE', text: 'ALTO SELVA ALEGRE' },
        { value: 'HUNTER', text: 'HUNTER' },
        { value: 'CONO NORTE', text: 'CONO NORTE' },
        { value: 'PAUCARPATA', text: 'MARIANO MELGAR' },
        { value: 'MARIANO MELGAR', text: 'MARIANO MELGAR' },
      ],
      tipo_discapacidades: [],
      //PARA ENVIAR A LOS DATOS DE LA TABLA INFO_IDIOMAS
      discapacidadForm:{
        tipo_discapacidad_id: this.tipo_discapacidad_id,
        tipo_documento_legajo_id: 3,
        persona_id: this.persona_id,
      },
      files: {
        status_doc: null,
        file_doc: null,
      },
      tabs: [],
      tabCounter: 1,
    };
  },
  created() {
    // this.buscarUbigTipo();
  },
  methods: {
    isNumber (event) {
      if (!/^[0-9]+$/.test(event.key) || event.key === '.') return event.preventDefault();    
    },
    formatter (value) {
      return value.toUpperCase();
    },
    verNombreArchivo(event) {
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.discapacidadForm.status_doc =  true;
    },
    registrar(){
       var self = this;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      let formData = new FormData();
      formData.append("documento", this.files.file_doc);
      const json = JSON.stringify(this.discapacidadForm);
      formData.append("discapacidadForm", json);

      axios
        .post("escalafon/registrar-discapacidad", formData, config)
        .then(function (response) {
          // console.log(response.data);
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
    // async buscarUbigTipo() {
    //   let me = this;
    //   await axios
    //     .get(`api/ubig_tipos/tipo-ubigeos`)
    //     .then(function (response) {
    //       me.optionPais = response.data;
    //       console.log("me.optionPais:", me.optionPais)
    //     })
    //     .catch(function (error) {
    //       console.log(error);
    //     });
    // },
  },
};
</script>