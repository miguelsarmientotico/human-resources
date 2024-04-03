
<template>
    <admin-layout>
      <div class="card">
        <div class="card-header">
          <div class="d-flex justify-content-between">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <inertia-link :href="route('trabajador.datos-personales.index')">Trabajador</inertia-link>
              </li>
              <li class="breadcrumb-item active">{{ accion }} Curriculum Vitae</li>
            </ol>
            <div v-if="estado_actual==='NUEVO'" class="card">
              <div class="card-body d-flex flex-row align-items-center">
                <h5 class="mx-2 my-auto fw-bold">Si completo todos sus formularios haga click aqui</h5>
                <button v-b-modal.modal-lg type="button" class="btn btn-success">Enviar Formularios</button>
                <b-modal ok-title="ENVIAR" cancel-title="CANCELAR" id="modal-lg" size="lg" title="Mensaje de Confirmacion" @ok="sendPrimeraAtencion()">
                  Recuerde que al enviar el formulario los datos se registraran y no podra volver a subir hasta que se haga la revision correspondiente.
                  <br/>
                  Desea confirmar el envio de todos sus datos?
                </b-modal>
              </div>
            </div>
            <div v-if="estado_actual==='OBSERVADO'" class="card">
              <div class="card-body d-flex flex-row align-items-center">
                <h5 class="mx-2 my-auto fw-bold">Si completo todos sus formularios haga click aqui</h5>
                <button v-b-modal.modal-lg type="button" class="btn btn-success">Enviar Formularios</button>
                <b-modal ok-title="ACTUALIZAR" cancel-title="CANCELAR" id="modal-lg" size="lg" title="Mensaje de Confirmacion" @ok="sendCorregido()">
                  Recuerde que al enviar el formulario los datos se registraran y no podra volver a subir hasta que se haga la revision correspondiente.
                  <br/>
                  Desea confirmar la actualizacion de todos sus datos?
                </b-modal>
              </div>
            </div>
            <div v-if="estado_actual==='FINALIZADO'" class="card">
              <div class="card-body d-flex flex-row align-items-center">
                <h5 class="mx-2 my-auto fw-bold">Si completo todos sus formularios haga click aqui</h5>
                <button v-b-modal.modal-lg type="button" class="btn btn-success">Enviar Formularios</button>
                <b-modal ok-title="ACTUALIZAR" cancel-title="CANCELAR" id="modal-lg" size="lg" title="Mensaje de Confirmacion" @ok="sendModificado()">
                  Recuerde que al enviar el formulario los datos se registraran y no podra volver a subir hasta que se haga la revision correspondiente.
                  <br/>
                  Desea confirmar la actualizacion de todos sus datos?
                </b-modal>
              </div>
            </div>
          </div>
        </div>
        
          <div>
            <!-- <b-alert show variant="secondary">Portafolio Docente</b-alert> -->
            <b-card no-body>
              <div v-if="estado_actual === null" class="text-center d-flex justify-content-center">
                  <b-spinner
                    v-for="variant in variants"
                    :variant="variant"
                    :key="variant"
                    size="lg"
                  ></b-spinner>
              </div>
              <b-card v-if="estado_actual === 'PRIMERA ATENCION' || estado_actual === 'CORREGIDO' || estado_actual === 'MODIFICADO'">
                <h3>Estamos revisando sus datos.</h3>
                <h4>En los siguientes días le enviaremos un correo electronico en caso de que estén correctos sus datos o exista alguna observación.</h4>
                <h5>Agradecemos su tiempo.</h5>
              </b-card>
              <b-card v-if="estado_actual === 'OBSERVADO'">
                <h4>Su Formulario fue Observado.</h4>
              </b-card>
              <b-card v-if="estado_actual === 'FINALIZADO'">
                <h3>Su Formulario fue Finalizado con exito.</h3>
              </b-card>
              <b-tabs pills card vertical v-if="estado_actual === 'NUEVO' || estado_actual === 'OBSERVADO' || estado_actual === 'FINALIZADO'">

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
                  
                    <!-- <b-icon icon="person-fill"  font-scale="1.5"></b-icon>
                    
                    <div >
                      <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                    </div> -->
                    <div class="d-flex justify-content-between align-items-center">
                      <div>
                        <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                        Experiencia en la Docencia
                      </div>
                      <div  v-if="estadosTabs[0].completado">
                        <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                      </div>
                    </div>
                  </template>
                
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              
                              <b-alert v-if="exp_docencia_obs != null" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación : {{ exp_docencia_obs.observacion }} </b> </b-alert>
                              <tabs-docente-cv-experiencia-uni
                                :info_exp_docencia="info_exp_docencia"
                                @registro-completado="completarTab"
                              >
                              </tabs-docente-cv-experiencia-uni>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>


                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <div class="d-flex justify-content-between align-items-center">
                      <div>
                        <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                        Experiencia en cargos directivos/administrativos
                      </div>
                      <div  v-if="estadosTabs[1].completado">
                        <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                      </div>
                    </div>
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <b-alert v-if="cargo_obs != null" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación : {{ cargo_obs.observacion }} </b> </b-alert>
                              
                              <tabs-docente-cv-cargos
                                :info_cargo="info_cargo"
                                @registro-completado="completarTab"
                              >
                              </tabs-docente-cv-cargos>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab  title-item-class="mytab">
                  <template v-slot:title> 
                    <div class="d-flex justify-content-between align-items-center">
                      <div>
                        <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                        Registro o Licencia Profesional
                      </div>
                      <div  v-if="estadosTabs[2].completado">
                        <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                      </div>
                    </div>
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <b-alert v-if="registro_obs != null" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación : {{ registro_obs.observacion }} </b> </b-alert>
                              <tabs-docente-cv-registro-prof
                                :info_registro="info_registro"
                                @registro-completado="completarTab"
                              >
                              </tabs-docente-cv-registro-prof>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <div class="d-flex justify-content-between align-items-center">
                      <div>
                        <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                        Reconocimiento/Honores
                      </div>
                      <div  v-if="estadosTabs[3].completado">
                        <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                      </div>
                    </div>
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <b-alert v-if="reconocimiento_obs != null" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación : {{ reconocimiento_obs.observacion }} </b> </b-alert>
                              
                              <tabs-docente-cv-honores
                                :info_reconocimiento="info_reconocimiento"
                                @registro-completado="completarTab"
                              >
                              </tabs-docente-cv-honores>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <div class="d-flex justify-content-between align-items-center">
                      <div>
                        <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                        Actividades de investigación
                      </div>
                      <div  v-if="estadosTabs[4].completado">
                        <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                      </div>
                    </div>
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <b-alert v-if="evento_obs != null" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación : {{ evento_obs.observacion }} </b> </b-alert>
                              <tabs-docente-cv-evento-social
                                :info_evento_social="info_evento_social"
                                @registro-completado="completarTab"
                              >
                              </tabs-docente-cv-evento-social>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>

                
                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <div class="d-flex justify-content-between align-items-center">
                      <div>
                        <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                        Publicación
                      </div>
                      <div  v-if="estadosTabs[5].completado">
                        <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                      </div>
                    </div>
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <b-alert v-if="publicacion_obs != null" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación : {{ publicacion_obs.observacion }} </b> </b-alert>
                              
                              <tabs-docente-cv-publicacion
                                :info_publicacion="info_publicacion"
                                @registro-completado="completarTab"
                              >
                              </tabs-docente-cv-publicacion>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <div class="d-flex justify-content-between align-items-center">
                      <div>
                        <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                        Movilidad académica
                      </div>
                      <div  v-if="estadosTabs[6].completado">
                        <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                      </div>
                    </div>
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <b-alert v-if="eve_obs != null" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación : {{ eve_obs.observacion }} </b> </b-alert>
                              <tabs-docente-cv-evento-profesional
                                :info_eventos="info_eventos"
                                @registro-completado="completarTab"
                              >
                              </tabs-docente-cv-evento-profesional>
                            </b-alert>
                          </b-card-body>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab  title-item-class="mytab">
                  <template v-slot:title>
                    <div class="d-flex justify-content-between align-items-center">
                      <div>
                        <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                        Experiencia externa no academicas
                      </div>
                      <div  v-if="estadosTabs[7].completado">
                        <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                      </div>
                    </div>
                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <b-alert v-if="ext_obs != null" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación : {{ ext_obs.observacion }} </b> </b-alert>
                              
                              <tabs-docente-cv-experiencia-ext
                                :info_externa="info_externa"
                                @registro-completado="completarTab"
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
                    <div class="d-flex justify-content-between align-items-center">
                      <div>
                        <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                        Membresias
                      </div>
                      <div  v-if="estadosTabs[8].completado">
                        <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                      </div>
                    </div>

                  </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-card-body>
                            <b-alert variant="secondary" show>
                              <b-alert v-if="men_obs != null" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación : {{ men_obs.observacion }} </b> </b-alert>
                              
                              <tabs-docente-cv-menbresia-actual
                                :info_menbresia="info_menbresia"
                                @registro-completado="completarTab"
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
      'info_registro',
      'validacion',
      'exp_docencia_obs',
      'cargo_obs',
      'registro_obs',
      'reconocimiento_obs',
      'evento_obs',
      'publicacion_obs',
      'eve_obs',
      'ext_obs',
      'men_obs'
    ],
    components: {
      AdminLayout,
      TabsFamilia,
      TabsDatosPrincipalesIdioma,
      TabsDocIdentidades,
      TabsDatosPrincipalesDiscapacidad,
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
      ////////////////////
        estado_actual: null,
        estado_validacion: null,
      ////////////////////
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
        estadosTabs: [
        { completado: false, infoData: null }, // Tab 1
        { completado: false, infoData: null }, // Tab 2
        { completado: false, infoData: null }, // Tab 3
        { completado: false, infoData: null }, // Tab 4
        { completado: false, infoData: null }, // Tab 5
        { completado: false, infoData: null }, // Tab 6
        { completado: false, infoData: null }, // Tab 7
        { completado: false, infoData: null }, // Tab 8
        { completado: false, infoData: null },  // Tab 9
        { completado: false, infoData: null },  // Tab 10
        { completado: false, infoData: null },  // Tab 11
        { completado: false, infoData: null },
      ],
  
        is_loading: false,
      };
    },
    created() {
      ////////////////////
      this.getEstadoValidacionActual();
      ////////////////////
      console.log(this.info_exp_docencia.length);
      this.info_exp_docencia.length != 0 ? this.estadosTabs[0].completado = true : this.estadosTabs[0].completado = false;
      this.info_cargo.length != 0 ? this.estadosTabs[1].completado = true : this.estadosTabs[1].completado = false;
      this.info_registro.length != 0 ?this.estadosTabs[2].completado = true : this.estadosTabs[2].completado = false;
      this.info_reconocimiento.length != 0 ?this.estadosTabs[3].completado = true : this.estadosTabs[3].completado = false;
      this.info_evento_social.length != 0 ?this.estadosTabs[4].completado = true : this.estadosTabs[4].completado = false;
      this.info_publicacion.length != 0 ?this.estadosTabs[5].completado = true : this.estadosTabs[5].completado = false;
      this.info_eventos.length != 0 ?this.estadosTabs[6].completado = true : this.estadosTabs[6].completado = false;
      this.info_externa.length!= 0 ?this.estadosTabs[7].completado = true : this.estadosTabs[7].completado = false;
      this.info_menbresia.length!=0 ?this.estadosTabs[8].completado = true : this.estadosTabs[8].completado = false;
    
    },
    methods:{
      ////////////////////
      async sendPrimeraAtencion(){
        await this.sendEstado('PRIMERA ATENCION');
      },
      async sendCorregido(){
        await this.sendEstado('CORREGIDO');
      },
      async sendModificado(){
        await this.sendEstado('MODIFICADO');
      },
      async sendEstado(estado) {
        const resp = await axios.put(`escalafon/validaciones/actualizar_estado/${this.validacion.id}`,{
          estado: estado
        });
        if (resp.status === 200) { 
          await this.getEstadoValidacionActual();
        }
      },
      async getEstadoValidacionActual(){
        const resp = await axios.get(`escalafon/validaciones/estado_validacion/${this.validacion.id}`);
        this.estado_actual = resp.data;
      },
      ////////////////////
        completarTab(data) {  
            console.log(data);
            if(data.arreglo!=null){
              this.estadosTabs[data.numero].completado = data.arreglo.length > 0 ? true :false;
            }
        }, 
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
  