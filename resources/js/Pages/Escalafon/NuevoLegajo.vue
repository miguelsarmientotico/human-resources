<template>
  <admin-layout>
    <div class="card">
      <div class="card-body">
        <div>
          <b-card no-body>
            <b-tabs pills card vertical>
              
              <b-tab :active="step == 1" title="Datos Personales" title-item-class="mytab">
              <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                    <tabs-datos-personales 
                      @persona_id="persona_id=$event"
                      @sgte="sgte=$event"
                     >
                    </tabs-datos-personales>
                    </b-alert>
                  </b-container>

                </b-card-text>
              </b-tab>

              <b-tab :active="step == 2" :disabled="false" title="Documentos de Identidad" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-doc-identidades
                       :persona_id="persona_id">
                      </tabs-doc-identidades>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>

              <b-tab :active="step == 3" :disabled="false" title="Datos Ubicaciones" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-ubicaciones
                       :persona_id="persona_id">
                      </tabs-ubicaciones>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>

              <b-tab :active="step == 4" :disabled="false" title="Idiomas/Discapacidades" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                    <tabs-datos-principales-idioma 
                     :persona_id="persona_id"
                     >
                    </tabs-datos-principales-idioma>
                    </b-alert>
                  </b-container>
                </b-card-text>
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                    <tabs-datos-principales-discapacidad 
                      :persona_id="persona_id"
                      >
                    </tabs-datos-principales-discapacidad>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>

              <b-tab :active="step == 5" :disabled="false" title="Estudios Realizados" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-estudios-realizado 
                        :persona_id="persona_id"
                        >
                      </tabs-estudios-realizado>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>

              <b-tab :active="step == 6" :disabled="false" title="Datos Familiares" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-familiares 
                        :persona_id="persona_id"
                        >
                      </tabs-familiares>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>

            </b-tabs>
          </b-card>
          <!-- NO BORRAR DATOS DE BUSQUEDA POR DOCUMENTO DNI -->
          <!-- <b-card no-body>
            <b-alert show variant="dark">
            <b-container fluid>
              <b-row>
                <b-col class="text-center">
                  <h3 class="text-center" style="color: #64001D">Búsqueda de Personal UNSA</h3>
                </b-col>
              </b-row>
              <b-row>
                <b-col>
                </b-col>
                <b-col>
                  <b-form-group
                    id="input-group-search"
                    label="Documento Nacional de Identidad:"
                    label-for="input-search"
                  >
                    <b-form-input
                      id="input-search"
                      required
                      v-model="num_dni"
                      placeholder="Ingrese D.N.I."
                      @keypress="onlyNumber"
                      maxlength="8"
                    ></b-form-input>
                  </b-form-group>
                </b-col>
                <b-col>
                    <b-button @click="buscarDNI" class="btn-secondary"><b-icon icon="search"></b-icon>&nbsp;&nbsp;<b>BUSCAR</b>
                    </b-button>
                </b-col>
              </b-row>
            </b-container>
            </b-alert>
          </b-card> -->
        </div>
      </div>
    </div>
    <!-- STEEPER -->
      <!-- <div>
    <div class="card-style">
      <b-progress :value="progress" variant="success"></b-progress>
    </div>
    <b-card v-if="current_step==1" class="card-style" title="STEP1">
      <b-card-text>Something for first step.</b-card-text>
      <b-button class="float-right" variant="primary" @click="onClickNext">Next</b-button>
    </b-card>
    <b-card v-if="current_step==2" class="card-style" title="STEP2">
      <b-card-text>Do something for second step.</b-card-text>
      <b-button class="float-left" variant="secondary" @click="onClickBack">Back</b-button>
      <b-button class="float-right" variant="primary" @click="onClickNext">Next</b-button>
    </b-card>
    <b-card v-if="current_step==3" class="card-style" title="STEP3">
      <b-card-text>For furthermore in 3rd step.</b-card-text>
      <b-button class="float-left" variant="secondary" @click="onClickBack">Back</b-button>
      <b-button class="float-right" variant="primary" @click="onClickNext">Next</b-button>
    </b-card>
    <b-card v-if="current_step==4" class="card-style" title="STEP4">
      <b-card-text>Will soon finish.</b-card-text>
      <b-button class="float-left" variant="secondary" @click="onClickBack">Back</b-button>
      <b-button class="float-right" variant="primary" @click="onClickNext">Next</b-button>
    </b-card>
    <b-card v-if="current_step==5" class="card-style" title="STEP5">
      <b-card-text>Finished!</b-card-text>
      <b-button class="float-left" variant="secondary" @click="onClickBack">Back</b-button>
      <b-button class="float-center" variant="success" @click="onClickFirst">Back to first</b-button>
    </b-card>
  </div> -->
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import TabsFamilia from "@/Layouts/TabsFamilia";
import TabsDocIdentidades from "@/Layouts/TabsDocIdentidades";
import TabsDatosPrincipalesIdioma from "@/Layouts/TabsDatosPrincipalesIdioma";
import TabsDatosPrincipalesDiscapacidad from "@/Layouts/TabsDatosPrincipalesDiscapacidad";
import TabsEstudiosRealizado from "@/Layouts/TabsEstudiosRealizado";
import TabsFamiliares from "@/Layouts/TabsFamiliares";
import TabsDatosPersonales from "@/Layouts/TabsDatosPersonales";
import TabsUbicaciones from "@/Layouts/TabsUbicaciones";


export default {
  name: "escalafon.legajos.show",
  props: ["persona", "tipo_documentos", "idiomas", "tipo_discapacidades", "grados"],
  components: {
    AdminLayout,
    TabsFamilia,
    TabsDatosPrincipalesIdioma,
    TabsDocIdentidades,
    TabsDatosPrincipalesDiscapacidad,
    TabsEstudiosRealizado,
    TabsFamiliares,
    TabsDatosPersonales,
    TabsUbicaciones,
  },
  data() {
    return {
      // STEPPER
      //current_step: 2,
      //max_step: 6,
      persona_id: 1,
      sgte: "",
      step: 1,
      accion: "",
      num_dni: null,
      status_encontrado: null,
      legajoForm: {},
      cargoLaboralForm: {},
      files: {
        status_doc: null,
        file_doc: null,
      },

      optionsSexo: [
          { value: 'M', text: 'MASCULINO' },
          { value: 'F', text: 'FEMENINO' }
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
    if (!this.legajo || !this.legajo.id) {
      this.accion = "Crear";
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
  beforeUpdate() {
    if(this.sgte){
      this.step++;
    }
  },
  /*updated() {
    console.log("updated");
    console.log(this.sgte);
  },*/

  // STEEPER
  // computed: {
  //   progress: function() {
  //     return Math.round(100 / this.max_step) * this.current_step;
  //   }
  // },
  // STEPPER
  methods: {
    // onClickNext: function() {
    //   this.current_step++;
    // },
    // onClickBack: function() {
    //   this.current_step--;
    // },
    // onClickFirst: function() {
    //   this.current_step = 1;
    // },
  // FIN STEPPER
    onlyNumber($event) {
      let keyCode = $event.keyCode ? $event.keyCode : $event.which;
      if (keyCode < 48 || keyCode > 57) {
        $event.preventDefault();
      }
    },
    buscarDNI(){
      axios
        .get(
          `https://dniruc.apisperu.com/api/v1/dni/${this.num_dni}?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJlbWFpbCI6Im91aXNkZXNhcnJvbGxvQHVuc2EuZWR1LnBlIn0.Xv8voZ5qveUxuJNC35Nbg3OkixdzrIWgqL6dkyZaslE`
        )
        .then((response) => {
          if (response.data) {
            if (
              response.data.nombres === "" ||
              response.data.nombres === null
            ) {
              this.status_encontrado = false;
            } else {
              this.status_encontrado = true;
            }
            this.$nextTick(() => {
              this.legajoForm.nombres = response.data.nombres;
              this.legajoForm.apellido_paterno = response.data.apellidoPaterno;
              this.legajoForm.apellido_materno = response.data.apellidoMaterno;
            });
          }
        })
        .catch((error) => {
          this.status_encontrado = false;
        });
    },
    actualizar() {
      this.$inertia.put(route("escalafon.legajos.update", [this.legajo.id]), this.legajoForm);
    },
    limpiar() {
    },
    verNombreArchivo(event) {
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.files.status_doc =  true;
    },
    addArchivo(){
       var self = this;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      let formData = new FormData();
      formData.append("tipo_documento_legajo_id", '1');
      formData.append("documento", this.files.file_doc);
      console.log(formData);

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
  },
};
</script>
<style scoped>

  ::v-deep .nav-pills .mytab .nav-link:not(.active) {
    background-color: #F6F6F6 !important;
  }

  ::v-deep .nav-pills .mytab .nav-link {
    background-color: #64001D !important;
  }

  .tab-content > .tab-pane {
    border: 1px solid;
    border-left: 0px none;
    border-color: #F6F6F6;
  }
  .btn-secondary {
    color: white !important;
    background-color: #64001D !important;
    border-color: #380000 !important;
    margin-top: 1.75rem !important;
  }

/* ESTILO STEPPER */
  .card-style {
    width: 90%;
    margin: 0 auto;
  }
</style>
