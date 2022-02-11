<template>
  <div>
    <b-card no-body>
      <b-tabs card lazy>
        <b-tab title="Documento de identidad">
        <b-container fluid>
          <h5 style="color: #64001D;">Datos para crear un nuevo Documento de Identidad</h5>
            <b-row>
            <b-col>
              <b-form-group id="input-group-19" label="Tipo Documento:" label-for="input-19">
                  <b-form-select 
                    v-model="documentoForm.tipo_documento_id" 
                    :options="optionsDocumentoI" 
                    
                    class="mt-0">
                  </b-form-select>
                  <div v-if="$page.props.errors.tipo_documento_id" class="text-danger">
                  {{ $page.props.errors.tipo_documento_id }}
                  </div>
              </b-form-group>
            </b-col>
            <b-col>
              <b-form-group id="input-group-8" label="Número documento:" label-for="input-8">
                  <b-form-input
                  id="input-8"
                  v-model="documentoForm.numero_documento"
                  placeholder="Ingrese número de documento"
                  autocomplete="off"
                  
                  ></b-form-input>
                  <div v-if="$page.props.errors.numero_documento" class="text-danger">
                  {{ $page.props.errors.numero_documento }}
                  </div>
              </b-form-group>
            </b-col>
            <b-col>
              <b-form-group label-size="sm" id="input-group-21" label="Fecha de Obtencion:" label-for="input-2">
                <b-form-datepicker
                  v-model="documentoForm.fecha_vencimiento"
                  size="sm"
                  class="mb-2">
                  </b-form-datepicker>
              </b-form-group>
            </b-col>
          </b-row>
          <b-row>
            <b-card-body class="text-center tw-justify-items-center">
              <div
                  class="border border-secondary rounded text-secondary m-3 p-3"
                  style="border-width: 3px !important"
                >
                  <div class="w-8 border-r px-1">
                    <div class="container">
                      <div class="m-2" v-if="documentoForm.status_doc == null || documentoForm.status_doc == false">
                        Ningún archivo seleccionado
                      </div>
                      <div v-else class="m-2">
                        <b>Archivo cargado:</b> {{ files.file_doc.name }}
                      </div>
                      <div
                          style="background-color: #113b66; width: 300px"
                          class="text-center text-light rounded container"
                        >
                          <label>
                            <span
                              v-if="documentoForm.status_doc == null || documentoForm.status_doc == false"
                              >Click para subir archivo
                            </span>
                            <span v-else>Click para cambiar archivo</span>
                            <input
                              @change="verNombreArchivo($event)"
                              type="file"
                              class="sr-only"
                            />
                          </label>
                        </div>
                    </div>
                  </div>
                </div>
            </b-card-body>
          </b-row>
          <b-row>
            <b-col cols="4">
            </b-col>
            <b-col>
              <b-button variant="danger">Limpiar</b-button>
              <b-button @click="registrar" variant="success">
                Registrar
              </b-button>
            </b-col>
            <b-col>
            </b-col>
          </b-row>
        </b-container>
        </b-tab>

        <template v-slot:tabs-end>
          <b-nav-item role="presentation" @click.prevent="newTab" href="#">
            <b>Añadir nuevo documento (+)</b>
          </b-nav-item>
        </template>
      </b-tabs>
    </b-card>
  </div>
</template>

<script>

export default {
  name: "tabs-documentos",
  data() {
    return {
      documentoForm: {
        tipo_documento_id: 1,
        numero_documento: null,
        servicio_militar: null,
        arma_militar: null,
        clase_militar: null,
        grado_militar: null,
        persona_id: 1,
        fecha_vencimiento: null,
        es_principal: true,
        status_doc: null,
        tipo_documento_legajo_id: 1,
      },
      files: {
        status_doc: null,
        file_doc: null,
      },
      tabs: [],
      tabCounter: 1,

      familiares: [],
      form_familiar: {
        id: null,
        parentesco: null,
        nombres: "",
        apellidos: "",
        dni: "",
        fec_nac: "",
        edad: "",
        sexo: "",
        seguro: null,
        telefono: "",
        telefono_alternativo: "",
        ocupacion: "",
        correo: "",
        domicilio: "",
        departamento_id: null,
        provincia_id: null,
        distrito_id: null,
      },
      optionsDocumentoI: [        
        { value: 'D.N.I.', text: 'D.N.I.' },
        { value: 'L.M.', text: 'L.M.' },
        { value: 'C.E.', text: 'C.E.' },
        { value: 'PASAPORTE', text: 'PASAPORTE' },
      ],
      optionPais:[
        { value: 'PERÚ', text: 'PERÚ' },
        { value: 'CHILE', text: 'CHILE' },
        { value: 'COLOMBIA', text: 'COLOMBIA' },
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
    };
  },
  created() {
    
  },
  methods: {
    verNombreArchivo(event) {
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.documentoForm.status_doc =  true;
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
      const json = JSON.stringify(this.documentoForm);
      formData.append("documentoForm", json);

      axios
        .post("escalafon/subir-archivo", formData, config)
        .then(function (response) {
          console.log(response.data);
        })
        .catch((error) => {
          self.$forceUpdate();
          console.log("Error: " + error);
        });
    },
    actualizar() {
      // debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      // this.$inertia.put(route("escalafon.legajos.update", [this.legajo.id]), this.legajoForm);
    },
    limpiar() {
      // this.$inertia.get(route("escalafon.legajos.index"));
    },
    closeTab(x) {
      this.tabs.splice(x - 1, 1);
      this.tabCounter--;
    },
    newTab() {
      this.tabs.push(this.tabCounter++);
    },
    /*getFamiliares() {
      let me = this;

      axios
        .get(`parientes/${this.miembro.id}`)
        .then((response) => {
          me.familiares = response.data;
          me.tabCounter = me.familiares.length + 1;
        })
        .catch((error) => {
          console.log(error);
        });
    },*/
    changeTabIndex: function (value) {
      this.$emit("child-tabIndex", value);
    },
  },
};
</script>