<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.personales.index')">Lista de Legajos</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Datos Personales</li>
        </ol>
      </div>
      <div class="card-body">
        <div>
          <b-card no-body>
            <b-tabs pills card vertical>
              <!-- <b-tab :active="step == 1" title="Datos Personales/Documento Identidad" title-item-class="mytab"> -->
              <b-tab title="Datos Personales/Documento Identidad" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                    <tabs-datos-personales
                      :personal_obs="personal_obs"
                      :personal="personal"
                      :info_numeros="info_numeros"
                      @persona_id="persona_id=$event"
                      @sgte="sgte=$event"
                     >
                    </tabs-datos-personales>
                    </b-alert>
                  </b-container>
                </b-card-text>
                <b-card-text v-if="persona_id != null">
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-doc-identidades
                       :info_documento_principal="info_documento_principal"
                       :info_documento_secundarios="info_documento_secundarios"
                       :persona_id="persona_id"
                       :key="documento_key"
                       :info_documentos_obs="info_documentos_obs"
                      >
                      </tabs-doc-identidades>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>
              <!-- <b-tab :active="step == 2" :disabled="persona_id == null" title="Documentos de Identidad" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-doc-identidades
                       :info_documento_principal="info_documento_principal"
                       :info_documento_secundarios="info_documento_secundarios"
                       :persona_id="persona_id"
                       :key="documento_key"
                      >
                      </tabs-doc-identidades>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab> -->

              <b-tab :disabled="persona_id == null" title="Datos Ubicaciones" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-ubicaciones
                       :ubicaciones="ubicaciones"
                       :persona_id="persona_id"
                       :key="ubicacion_key"
                       :ubicaciones_obs="ubicaciones_obs"
                       >
                      </tabs-ubicaciones>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>

              <b-tab :disabled="persona_id == null" title="Idiomas/Discapacidades" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                    <tabs-datos-principales-idioma 
                     :info_idioma_principal="info_idioma_principal"
                     :info_idioma_secundarios="info_idioma_secundarios"
                     :persona_id="persona_id"
                     :key="idioma_key"
                     :info_idiomas_obs="info_idiomas_obs"
                     >
                    </tabs-datos-principales-idioma>
                    </b-alert>
                  </b-container>
                </b-card-text>
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                    <tabs-datos-principales-discapacidad 
                      :info_discapacidades="info_discapacidades"
                      :persona_id="persona_id"
                      :key="discapacidad_key"
                      :info_discapacidades_obs="info_discapacidades_obs"
                      >
                    </tabs-datos-principales-discapacidad>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>

              <b-tab :disabled="persona_id == null" title="Estudios Realizados" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-estudios-realizado 
                        :info_estudios="info_estudios"
                        :persona_id="persona_id"
                        :institucion_ubigeos="institucion_ubigeos"
                        :key="estudio_key"
                        :info_estudios_obs="info_estudios_obs"
                        >
                      </tabs-estudios-realizado>
                    </b-alert>
                  </b-container>
                </b-card-text>  
              </b-tab>

              <b-tab :disabled="persona_id == null" title="Grados Académicos" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-grados-estudios-realizado 
                        :info_estudios="info_estudios_academicos"
                        :persona_id="persona_id"
                        :institucion_ubigeos="institucion_academicos_ubigeos"
                        :key="estudio_key"
                        :info_grado_estudios_obs="info_grado_estudios_obs"
                        >
                      </tabs-grados-estudios-realizado>
                    </b-alert>
                  </b-container>
                </b-card-text>  
              </b-tab>

            

              <b-tab :disabled="persona_id == null" title="Datos Familiares" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-familiares 
                        :info_conyugue="info_conyugue"
                        :info_hijos="info_hijos"
                        :persona_id="persona_id"
                        :key="familia_key"
                        >
                      </tabs-familiares>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>
              <b-tab :disabled="persona_id == null" title="Datos Vacunación" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-vacunaciones
                        :persona_id="persona_id"
                        :info_vacunas="info_vacunas"
                        :key="vacuna_key"
                      >
                      </tabs-vacunaciones>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>
              <!-- <b-tab :disabled="persona_id == null" title="Contacto de Emergencia" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-contacto-emergencia
                      :persona_id="persona_id"
                      :info_contacto="info_contacto"
                      >
                      </tabs-contacto-emergencia>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab> -->
              <!-- <b-tab :disabled="persona_id == null" title="Datos Medicos" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <tabs-datos-medicos
                        :persona_id="persona_id"
                        :info_datos_medicos="info_datos_medicos"
                      >
                      </tabs-datos-medicos>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab> -->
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
import TabsVacunaciones from "@/Layouts/TabsVacunaciones";
import TabsDatosMedicos from "@/Layouts/TabsDatosMedicos";
import TabsContactoEmergencia from "@/Layouts/TabsContactoEmergencia";
import TabsGradosEstudiosRealizado from "@/Layouts/TabsGradosEstudiosRealizado";

export default {
  name: "escalafon.legajos.show",
  props: [
    "personal", 
    "info_documentos", 
    "ubicaciones", 
    "info_idiomas", 
    "info_estudios", 
    "info_familiares", 
    "info_discapacidades", 
    "info_vacunas", 
    "info_numeros", 
    "info_datos_medicos",
    "institucion_ubigeos",
    "info_estudios_academicos",
    "institucion_academicos_ubigeos",
    //OBSERVACIONES
    "personal_obs",
    "info_documentos_obs",
    "ubicaciones_obs",
    "info_idiomas_obs",
    "info_discapacidades_obs",
    "info_estudios_obs",
    "info_grado_estudios_obs",
    "info_familiares_obs",
    "info_vacunas_obs",
  ],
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
    TabsVacunaciones,
    TabsDatosMedicos,
    TabsContactoEmergencia,
    TabsGradosEstudiosRealizado,
  },
  data() {
    return {
      // STEPPER
      //current_step: 2,
      //max_step: 6,
      accion:"",
      persona_id: this.personal == null ? null : this.personal.id,
      sgte: false,
      step: 1,
      num_dni: null,
      status_encontrado: null,

      legajoForm: {},
      info_documento_principal: null,
      info_documento_secundarios: [],
      info_idioma_principal: null,
      info_idioma_secundarios: [],
      info_conyugue: null,
      info_hijos: [],
      info_contacto: null,

      //KEYS DE RENDERIZADO
      documento_key: 0,
      ubicacion_key: 0,
      idioma_key: 0,
      discapacidad_key: 0,
      estudio_key: 0,
      familia_key: 0,
      vacuna_key: 0,
    };
  },
  created() {   
    // if(this.info_numeros.length = 0) this.info_numeros = [];
    if(this.info_documentos.length){
      this.info_documento_principal = this.info_documentos[0];
      this.info_documento_secundarios = this.info_documentos.slice(0);
    }
    
    if(this.info_idiomas.length){
      this.info_idioma_principal = this.info_idiomas[0];
      this.info_idioma_secundarios = this.info_idiomas.slice(0);
    }

    if(this.info_familiares.length){
      // console.log("info_familiares", this.info_familiares);
      this.info_conyugue = this.info_familiares[0];
      this.info_hijos = this.info_familiares.slice(0);
    }
    for(let i of this.info_familiares){
      if(i.tipo_familiar_id == 9)
        this.info_contacto = i;
    }
  },
  beforeUpdate() {
    if(this.sgte && this.persona_id != null){
      this.step++;
      this.documento_key++;
      this.ubicacion_key++;
      this.idioma_key++;
      this.discapacidad_key++;
      this.estudio_key++;
      this.familia_key++;
      this.vacuna_key++;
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
