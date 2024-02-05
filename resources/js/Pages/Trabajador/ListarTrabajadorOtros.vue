<template>
    <admin-layout>
      <div class="card">
        <div class="card-header">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <inertia-link :href="route('trabajador.datos-personales.index')"
                >Trabajador otros</inertia-link
              >
            </li>
            <li class="breadcrumb-item active">{{ accion }} CV </li>
          </ol>
        </div>
        
          <div>
            <!-- <b-alert show variant="secondary">Portafolio Docente</b-alert> -->
            <b-card no-body>
              <b-tabs pills card vertical> 
                <!-- CV DOCENTES ::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::-->
      
                <!-- <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <b-icon icon="person-fill"  font-scale="1.5"></b-icon>
                    Datos Personales
                  </template>
                  <b-card-text>
                    <b-container fluid>
                          <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-datos-personales
                                :personal="personal"
                              >
                              </tabs-docente-cv-datos-personales>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab> -->

<!-- 

                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <b-icon icon="person-fill"  font-scale="1.5"></b-icon>
                    Educación
                  </template>
                    <b-card-text>
                      <b-container fluid>
                            <b-card-body>
                              <b-alert variant="secondary" show>
                                <tabs-docente-cv-educacion
                                  :info_educacion="info_educacion"
                                >
                                </tabs-docente-cv-educacion>
                              </b-alert>
                            </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab> -->

                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <b-icon icon="person-fill"  font-scale="1.5"></b-icon>
                    Experiencia en la Docencia
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-experiencia-uni
                                :info_exp_docencia="info_exp_docencia"
                              >
                              </tabs-docente-cv-experiencia-uni>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>


                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <b-icon icon="person-fill"  font-scale="1.5"></b-icon>
                    Experiencia en cargos directivos/administrativos
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-cargos
                                :info_cargo="info_cargo"
                              >
                              </tabs-docente-cv-cargos>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <b-icon icon="person-fill"  font-scale="1.5"></b-icon>
                    Registro o Licencia Profesional
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-registro-prof
                                :info_registro="info_registro"
                              >
                              </tabs-docente-cv-registro-prof>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <b-icon icon="person-fill"  font-scale="1.5"></b-icon>
                    Reconocimiento/Honores
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-honores
                                :info_reconocimiento="info_reconocimiento"
                              >
                              </tabs-docente-cv-honores>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <b-icon icon="person-fill"  font-scale="1.5"></b-icon>
                    Actividades de investigación
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-evento-social
                                :info_evento_social="info_evento_social"
                              >
                              </tabs-docente-cv-evento-social>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>

                
                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <b-icon icon="person-fill"  font-scale="1.5"></b-icon>
                    Publicación
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-publicacion
                                :info_publicacion="info_publicacion"
                              >
                              </tabs-docente-cv-publicacion>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <b-icon icon="person-fill"  font-scale="1.5"></b-icon>
                    Movilidad académica
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-evento-profesional
                                :info_eventos="info_eventos"
                              >
                              </tabs-docente-cv-evento-profesional>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <b-icon icon="person-fill"  font-scale="1.5"></b-icon>
                    Experiencia externa no academicas
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-experiencia-ext
                                :info_externa="info_externa"
                              >
                              </tabs-docente-cv-experiencia-ext>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <!-- <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <b-icon icon="person-fill"  font-scale="1.5"></b-icon>
                    Actividad de servicio
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-actividad-servicio
                                :info_servicio="info_servicio"
                              >
                              </tabs-docente-cv-actividad-servicio>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab> -->

              

                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <b-icon icon="person-fill"  font-scale="1.5"></b-icon>
                    Membresias
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-menbresia-actual
                                :info_menbresia="info_menbresia"
                              >
                              </tabs-docente-cv-menbresia-actual>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>


              </b-tabs>
            </b-card>
          </div>
              
<!-- 
                  <b-card-text>
                    <b-container fluid>
                      <div class="accordion" role="tablist">
                        <b-card-header header-tag="header" class="p-1" role="tab">
                          <b-button block v-b-toggle.accordion-3 variant="info" style="background-color: #e3e4e8 ; color: black;">3.-Experiencia en docencia Universitaria</b-button>
                        </b-card-header>
                        <b-collapse id="accordion-3" visible accordion="my-accordion"  role="tabpanel">
                          <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-experiencia-uni
                                :info_exp_docencia="info_exp_docencia"
                              >
                              </tabs-docente-cv-experiencia-uni>
                            </b-alert>
                          </b-card-body>
                        </b-collapse>
                      </div>
                  </b-container>
                  </b-card-text> -->

                  <!-- <b-card-text>
                    <b-container fluid>
                      <div class="accordion" role="tablist">
                        <b-card-header header-tag="header" class="p-1" role="tab">
                          <b-button block v-b-toggle.accordion-4 variant="info" style="background-color: #e3e4e8 ; color: black;">4.-Experiencia en cargos directivos / administrativos universitarios</b-button>
                        </b-card-header>
                        <b-collapse id="accordion-4" visible accordion="my-accordion"  role="tabpanel">
                          <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-cargos
                                :info_cargo="info_cargo"
                              >
                              </tabs-docente-cv-cargos>
                            </b-alert>
                          </b-card-body>
                        </b-collapse>
                      </div>
                  </b-container>
                  </b-card-text> -->

                  <!-- <b-card-text>
                    <b-container fluid>
                      <div class="accordion" role="tablist">
                        <b-card-header header-tag="header" class="p-1" role="tab">
                          <b-button block v-b-toggle.accordion-5 variant="info" style="background-color: #e3e4e8 ; color: black;">5.-Membresía actual en organizaciones profesionales de su disciplina</b-button>
                        </b-card-header>
                        <b-collapse id="accordion-5" visible accordion="my-accordion"  role="tabpanel">
                          <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-menbresia-actual
                                :info_menbresia="info_menbresia"
                              >
                              </tabs-docente-cv-menbresia-actual>
                            </b-alert>
                          </b-card-body>
                        </b-collapse>
                      </div>
                  </b-container>
                  </b-card-text> -->
<!-- 
                      <b-card-text>
                    <b-container fluid>
                      <div class="accordion" role="tablist">
                        <b-card-header header-tag="header" class="p-1" role="tab">
                          <b-button block v-b-toggle.accordion-7 variant="info" style="background-color: #e3e4e8 ; color: black;">6.-Honores, premios y reconocimientos:</b-button>
                        </b-card-header>
                        <b-collapse id="accordion-7" visible accordion="my-accordion"  role="tabpanel">
                          <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-honores
                                :info_reconocimiento="info_reconocimiento"
                              >
                              </tabs-docente-cv-honores>
                            </b-alert>
                          </b-card-body>
                        </b-collapse>
                      </div>
                  </b-container>
                  </b-card-text> -->
                     

                  
                  <!-- <b-card-text>
                    <b-container fluid>
                      <div class="accordion" role="tablist">
                        <b-card-header header-tag="header" class="p-1" role="tab">
                          <b-button block v-b-toggle.accordion-4 variant="info" style="background-color: #e3e4e8">4.-Experiencia en cargos directivos / administrativos universitarios:</b-button>
                        </b-card-header>
                        <b-collapse id="accordion-4" visible accordion="my-accordion" role="tabpanel">
                          <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-cargos
                                :persona_id="persona_id"
                                :info_cv="info_cv"
                              >
                              </tabs-docente-cv-cargos>
                            </b-alert>
                          </b-card-body>
                        </b-collapse>
                      </div>
                    </b-container>
                  </b-card-text> -->
                  <!-- <b-card-text>
                    <b-container fluid>
                      <div class="accordion" role="tablist">
                        <b-card-header header-tag="header" class="p-1" role="tab">
                          <b-button block v-b-toggle.accordion-5 variant="info" style="background-color: #e3e4e8;">5.-Experiencia externa no académica:</b-button>
                        </b-card-header>
                        <b-collapse id="accordion-5" visible accordion="my-accordion" role="tabpanel">
                          <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-experiencia-ext
                                :persona_id="persona_id"
                                :info_cv="info_cv"
                              >
                              </tabs-docente-cv-experiencia-ext>
                            </b-alert>
                          </b-card-body>
                        </b-collapse>
                      </div>
                    </b-container>
                  </b-card-text> -->
                  <!-- <b-card-text>
                    <b-container fluid>
                      <div class="accordion" role="tablist">
                        <b-card-header header-tag="header" class="p-1" role="tab">
                          <b-button block v-b-toggle.accordion-6 variant="info" style="background-color: #e3e4e8;">6.-Actividades de servicio:
  (Consultor, evaluador, etc.)</b-button>
                        </b-card-header>
                        <b-collapse id="accordion-6" visible accordion="my-accordion" role="tabpanel">
                          <b-card-body>
                            <b-alert variant="secondary" show>
                              <TabsDocenteCvActividadServicio
                                :persona_id="persona_id"
                                :info_cv="info_cv"
                              >
                              </TabsDocenteCvActividadServicio>
                            </b-alert>
                          </b-card-body>
                        </b-collapse>
                      </div>
                    </b-container>
                  </b-card-text> -->
                  <!-- <b-card-text>
                    <b-container fluid>
                      <div class="accordion" role="tablist">
                        <b-card-header header-tag="header" class="p-1" role="tab">
                          <b-button block v-b-toggle.accordion-7 variant="info" style="background-color: #e3e4e8">7.-Registro o Licencia Profesional:</b-button>
                        </b-card-header>
                        <b-collapse id="accordion-7" visible accordion="my-accordion" role="tabpanel">
                          <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-registro-prof
                                :persona_id="persona_id"
                                :info_cv="info_cv"
                              >
                              </tabs-docente-cv-registro-prof>
                            </b-alert>
                          </b-card-body>
                        </b-collapse>
                      </div>
                    </b-container>
                  </b-card-text> -->
                  <!-- <b-card-text>
                    <b-container fluid>
                      <div class="accordion" role="tablist">
                        <b-card-header header-tag="header" class="p-1" role="tab">
                          <b-button block v-b-toggle.accordion-8 variant="info" style="background-color: #e3e4e8;">8.-Membresía actual en organizaciones profesionales de su disciplina</b-button>
                        </b-card-header>
                        <b-collapse id="accordion-8" visible accordion="my-accordion" role="tabpanel">
                          <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-menbresia-actual
                                :persona_id="persona_id"
                                :info_cv="info_cv"
                              >
                              </tabs-docente-cv-menbresia-actual>
                            </b-alert>
                          </b-card-body>
                        </b-collapse>
                      </div>
                    </b-container>
                  </b-card-text> -->
            
                  <!-- <b-card-text>
                    <b-container fluid>
                      <div class="accordion" role="tablist">
                        <b-card-header header-tag="header" class="p-1" role="tab">
                          <b-button block v-b-toggle.accordion-9 variant="info" style="background-color: #e3e4e8">9.-Honores, premios y reconocimientos:
  (Dentro y fuera de la institución)</b-button>
                        </b-card-header>
                        <b-collapse id="accordion-9" visible accordion="my-accordion" role="tabpanel">
                          <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-honores
                                :persona_id="persona_id"
                                :info_cv="info_cv"
                              >
                              </tabs-docente-cv-honores>
                            </b-alert>
                          </b-card-body>
                        </b-collapse>
                      </div>
                    </b-container>
                  </b-card-text> -->
                  <!-- <b-card-text>
                    <b-container fluid>
                      <div class="accordion" role="tablist">
                        <b-card-header header-tag="header" class="p-1" role="tab">
                          <b-button block v-b-toggle.accordion-10 variant="info" style="background-color: #e3e4e8">10.-Listar brevemente las publicaciones y presentaciones más importante en los últimos 5 años</b-button>
                        </b-card-header>
                        <b-collapse id="accordion-10" visible accordion="my-accordion" role="tabpanel">
                          <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-publicacion
                                :persona_id="persona_id"
                                :info_cv="info_cv"
                              >
                              </tabs-docente-cv-publicacion>
                            </b-alert>
                          </b-card-body>
                        </b-collapse>
                      </div>
                    </b-container>
                  </b-card-text> -->
  
                  <!-- <b-card-text>
                    <b-container fluid>
                      <div class="accordion" role="tablist">
                        <b-card-header header-tag="header" class="p-1" role="tab">
                          <b-button block v-b-toggle.accordion-11 variant="info" style="background-color: #74788d">11.-Listar brevemente las actividades de desarrollo profesional</b-button>
                        </b-card-header>
                        <b-collapse id="accordion-11" visible accordion="my-accordion" role="tabpanel">
                          <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-desarrollo-prof
                                :persona_id="persona_id"
                                :info_cv="info_cv"
                              >
                              </tabs-docente-cv-desarrollo-prof>
                            </b-alert>
                          </b-card-body>
                        </b-collapse>
                      </div>
                    </b-container>
                  </b-card-text> -->
                  <!-- <b-card-text>
                    <b-container fluid>
                      <div class="accordion" role="tablist">
                        <b-card-header header-tag="header" class="p-1" role="tab"  >
                          <b-button block v-b-toggle.accordion-12 variant="info" style="background-color: #74788d;" >12.-Lista de actividades de investigación y responsabilidad social realizadas en los últimos 5 años:</b-button>
                        </b-card-header>
                        <b-collapse id="accordion-12" visible accordion="my-accordion" role="tabpanel">
                          <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-docente-cv-investigacion
                                :persona_id="persona_id"
                                :info_cv="info_cv"
                              >
                              </tabs-docente-cv-investigacion>
                            </b-alert>
                          </b-card-body>
                        </b-collapse>
                      </div>
                    </b-container>
                  </b-card-text> -->
  
               
  
                  <!-- <b-card-text>
                    <b-container fluid>
                      <div class="accordion" role="tablist">
                        <b-card-header header-tag="header" class="p-1" role="tab">
                          <b-button block v-b-toggle.accordion-4 variant="info">Accordion 1</b-button>
                        </b-card-header>
                        <b-collapse id="accordion-4" visible accordion="my-accordion" role="tabpanel">
                          <b-card-body>
                            <b-alert variant="secondary" show>
                              <tabs-documentacion-anexo-cv
                                :persona_id="persona_id"
                                :info_cv="info_cv"
                              >
                              </tabs-documentacion-anexo-cv>
                            </b-alert>
                          </b-card-body>
                        </b-collapse>
                      </div>
                    </b-container>
                  </b-card-text> -->
  
          
         
        </div>
        <!-- <h1>WELCOME TO THE SECRET SHOP</h1> -->
      
    </admin-layout>
  </template>
  <script>
  import AdminLayout from "@/Layouts/AdminLayout";
  import TabsFamilia from "@/Layouts/TabsFamilia";
  import TabsDocIdentidades from "@/Layouts/TabsDocIdentidades";
  import TabsDatosPrincipalesIdioma from "@/Layouts/TabsDatosPrincipalesIdioma";
  import TabsGradosEstudiosRealizado from "@/Layouts/TabsGradosEstudiosRealizado";
  import TabsDatosPrincipalesDiscapacidad from "@/Layouts/TabsDatosPrincipalesDiscapacidad";
  import TabsEstudiosRealizado from "@/Layouts/TabsEstudiosRealizado";
  import TabsFamiliares from "@/Layouts/TabsFamiliares";
  import TabsDatosPersonales from "@/Layouts/TabsDatosPersonales";
  import TabsUbicaciones from "@/Layouts/TabsUbicaciones";
  import TabsVacunaciones from "@/Layouts/TabsVacunaciones";
  import TabsDatosMedicos from "@/Layouts/TabsDatosMedicos";
  import TabsContactoEmergencia from "@/Layouts/TabsContactoEmergencia";
  import TabsDocumentacionAnexo from "@/Layouts/TabsDocumentacionAnexo";
  import TabsDocumentacionAnexoCv from "@/Layouts/TabsDocumentacionAnexoCv";
  import TabsDocumentacionAnexoFoto from "@/Layouts/TabsDocumentacionAnexoFoto";
  import TabsDocumentacionAnexoPn from "@/Layouts/TabsDocumentacionAnexoPn";
  import TabsDocenteCvDatosPersonales from "@/Layouts/TabsDocenteCvDatosPersonales";
  import TabsDocenteCvEducacion from "@/Layouts/TabsDocenteCvEducacion";
  import TabsDocenteCvExperienciaUni from "@/Layouts/TabsDocenteCvExperienciaUni";
  import TabsDocenteCvCargos from "@/Layouts/TabsDocenteCvCargos";
  import TabsDocenteCvExperienciaExt from "@/Layouts/TabsDocenteCvExperienciaExt";
  import TabsDocenteCvEventoSocial from "@/Layouts/TabsDocenteCvEventoSocial";
  import TabsDocenteCvRegistroProf from "@/Layouts/TabsDocenteCvRegistroProf";
  import TabsDocenteCvMenbresiaActual from "@/Layouts/TabsDocenteCvMenbresiaActual";
  import TabsDocenteCvHonores from "@/Layouts/TabsDocenteCvHonores";
  import TabsDocenteCvPublicacion from "@/Layouts/TabsDocenteCvPublicacion";
  import TabsDocenteCvInvestigacion from "@/Layouts/TabsDocenteCvInvestigacion";
  import TabsDocenteCvEventoProfesional from "@/Layouts/TabsDocenteCvEventoProfesional";
  import TabsDocenteCvActividadServicio from "@/Layouts/TabsDocenteCvActividadServicio";
  
  
  
  export default {
    name: "trabajador.datos-personales.index",
    props: [
      "info_exp_docencia",
      "info_cargo",
      "info_menbresia",
      'info_reconocimiento',
      'info_evento_social',
      'info_publicacion',
      'info_eventos',
      'info_externa',
      'info_servicio',
      'info_registro'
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
      TabsDocumentacionAnexo,
      TabsDocumentacionAnexoCv,
      TabsDocumentacionAnexoFoto,
      TabsDocumentacionAnexoPn,
      TabsGradosEstudiosRealizado,
      TabsDocenteCvDatosPersonales,
      TabsDocenteCvEducacion,
      TabsDocenteCvExperienciaUni,
      TabsDocenteCvCargos,
      TabsDocenteCvExperienciaExt,
      TabsDocenteCvEventoSocial,
      TabsDocenteCvRegistroProf,
      TabsDocenteCvMenbresiaActual,
      TabsDocenteCvHonores,
      TabsDocenteCvPublicacion,
      TabsDocenteCvInvestigacion,
      TabsDocenteCvEventoProfesional,
      TabsDocenteCvActividadServicio,
    },
    data() {
      return {
        variants: [
          // "primary",
          // "secondary",
          // "danger",
          "warning",
          // "success",
          // "info",
          // "light",
          // "dark",
        ],
        accion: "",
        persona_id: this.personal == null ? null : this.personal.id,
        sgte: false,
        step: 1,
        num_dni: null,
        status_encontrado: null,
  
        info_documento_principal: null,
        info_documento_secundarios: [],
        info_idioma_principal: null,
        info_idioma_secundarios: [],
        info_conyugue: null,
        info_hijos: [],
  
        //KEYS DE RENDERIZADO
        documento_key: 0,
        ubicacion_key: 0,
        idioma_key: 0,
        discapacidad_key: 0,
        estudio_key: 0,
        familia_key: 0,
        vacuna_key: 0,
  
        is_loading: false,
      };
    },
    created() {

  
      // console.log("info_numeros", this.info_numeros);
      // console.log("ID_PERSONA",this.persona_id);
      // if (this.info_documentos.length) {
      //   this.info_documento_principal = this.info_documentos[0];
      //   this.info_documento_secundarios = this.info_documentos.slice(0);
      // }
  
      // if (this.info_idiomas.length) {
      //   this.info_idioma_principal = this.info_idiomas[0];
      //   this.info_idioma_secundarios = this.info_idiomas.slice(0);
      // }
  
      // if (this.info_familiares.length) {
      //   this.info_conyugue = this.info_familiares[0];
      //   this.info_hijos = this.info_familiares.slice(0);
      // }
  
      // for (let i of this.info_familiares) {
      //   if (i.tipo_familiar_id == 9) this.info_contacto = i;
      // }
      // setTimeout(() => this.is_loading = true, 500);
    },
    beforeUpdate() {
      if (this.sgte && this.persona_id != null) {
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
  };
  </script>
  <style scoped>
  ::v-deep .nav-pills .mytab .nav-link:not(.active) {
    background-color: #f6f6f6 !important;
  }
  
  ::v-deep .nav-pills .mytab .nav-link {
    background-color: #64001d !important;
  }
  
  .tab-content > .tab-pane {
    border: 1px solid;
    border-left: 0px none;
    border-color: #f6f6f6;
  }
  .btn-secondary {
    color: white !important;
    background-color: #64001d !important;
    border-color: #380000 !important;
    margin-top: 0rem !important;
  }
  
  /* ESTILO STEPPER */
  .card-style {
    width: 90%;
    margin: 0 auto;
  }
  </style>
  