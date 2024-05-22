<template>
  <admin-layout>
    <div>
      <div>
        <!-- El modal no se abrirá a través de un botón -->
        <b-modal ref="modal" size="lg" id="modal-scrollable" scrollable hide-footer hide-header no-close-on-backdrop
          class="custom-modal-width">
          <div class="declaration-content">
            <div class="modal-title">
              <h4 class="mb-3">Declaración Jurada</h4>
              <hr class="divider">
            </div>
            <div class="modal-body" v-html="declaracionHtml"></div>
            <div class="modal-footer">
              <b-button class="modal-ok-button" variant="primary" @click="onAceptarClick">Aceptar</b-button>
            </div>
          </div>
        </b-modal>
      </div>
    </div>
    <div class="card">
      <div class="card-header2">
        <i class="fas fa-bell" aria-hidden="true"></i>
        <h5 class="mb-0">Complete todos sus datos y suba todos los documentos de los cuales disponga.</h5>
      </div>
    
      <div class="card-header">
        <div class="d-flex justify-content-between">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <inertia-link :href="route('trabajador.datos-personales.index')">Trabajador</inertia-link>
            </li>
            <li class="breadcrumb-item active">{{ accion }} Datos Personales</li>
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
      <div class="card-body">
        <div>
          <b-card no-body>
            <!-- <div> -->
            <!-- <div class="text-center mb-3 d-flex justify-content-center">
                <b-spinner
                  v-for="variant in variants"
                  :variant="variant"
                  :key="variant"
                  type="grow"
                ></b-spinner>
              </div> -->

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
            <b-card v-if="estado_actual === 'NUEVO'" style="background-color: #F9FBB2;">
              <h4>Recuerde hacer click en el boton de enviar formulario, para registrar sus cambios.</h4>
            </b-card>
            <b-card v-if="estado_actual === 'OBSERVADO'" style="background-color: #FFCFD2">
              <h4>Su Formulario fue Observado.</h4>
            </b-card>
            <b-card v-if="estado_actual === 'FINALIZADO'" style="background-color: #72E1D1;">
              <h4>Su Formulario fue Finalizado con exito.</h4>
            </b-card>
            <b-tabs pills card vertical v-if="estado_actual === 'NUEVO' || estado_actual === 'OBSERVADO' || estado_actual === 'FINALIZADO'">
              <b-tab :active="step == 1" title="" title-item-class="mytab">
                <template v-slot:title>
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                      Datos Personales
                    </div>
                    <div >
                      <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                    </div>
                  </div>
                </template>
                <b-card-text>
                  <b-container fluid>

                    <b-alert variant="secondary" show>
                      <!-- <h1>EL TAB PARA DATOS PERSONALES</h1> -->
                      <tabs-datos-personales :personal_obs="personal_obs" :personal="personal"
                        :documentoConDNI="documentoConDNI" 
                        :info_numeros="info_numeros" :rol="rol" @persona_id="persona_id = $event" @sgte="sgte = $event">
                      </tabs-datos-personales>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>
              <!-- <b-tab title-item-class="mytab">
                <template v-slot:title>
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                      Documento de Identidades
                    </div>
                  
                  </div>
                </template>
  
                <b-card-text>
                  <b-container fluid>
                    <b-card-body>
                      <b-alert variant="secondary" show>
                        <stepper-documento-identidad 
                          :info_documento_identidad="info_documento_identidad">
                        </stepper-documento-identidad>
                      </b-alert>
                    </b-card-body>
                  </b-container>
                </b-card-text>
              </b-tab> -->

              <b-tab :active="step == 2" :disabled="persona_id == null" title="Documentos de Identidad"
                title-item-class="mytab">
                <template v-slot:title>
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                      Documento de Identidad
                    </div>
                    <div  v-if="estadosTabs[1].completado">
                      <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                    </div>
                  </div>
                </template>
                <b-card-text>
                  <b-container fluid>
                    <b-alert show>

                      <h5>Por favor, complete el siguiente formulario con la información correspondiente a su documentos</h5>

                    </b-alert>
                    <b-alert variant="secondary" show>
                      <!-- <h1>EL TAB PARA LOS DOCUMENTOS DE IDENTIDAD</h1> -->
                      <tabs-doc-identidades 
                        :info_documento_principal="info_documento_principal"
                        @registro-completado2="completarTabSolo(1)"
                        :info_documento_secundarios="info_documento_secundarios"
                        :info_documentos_obs="info_documentos_obs" 
                        :persona_id="persona_id" :rol="rol"
                        :key="documento_key">
                      </tabs-doc-identidades>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>

              <b-tab :disabled="persona_id == null" title="Datos Ubicaciones" title-item-class="mytab">
                <template v-slot:title>
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                      Datos Ubicaciones
                    </div>
                    <div  v-if="estadosTabs[2].completado">
                      <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                    </div>
                  </div>
                </template>
                <b-card-text>
                  <b-container fluid>
                    <b-alert show>Ubicaciones</b-alert>
                    <b-alert variant="secondary" show>
                      <!-- <h1>EL TAB PARA LOS LAS UBICACIONES</h1> -->
                      <tabs-ubicaciones 
                                :ubicaciones="ubicaciones" 
                                :persona_id="persona_id" :rol="rol"
                                @registro-completado2="completarTabSolo(2)"
                                :key="ubicacion_key" 
                                :ubicaciones_obs="ubicaciones_obs">
                      </tabs-ubicaciones>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>


              <b-tab :disabled="persona_id == null" title="Idiomas" title-item-class="mytab">
                <template v-slot:title>
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                      Idiomas
                    </div>
                    <div  v-if="estadosTabs[3].completado">
                      <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                    </div>
                  </div>
                </template>
                    
                <b-card-text>
                  <b-container fluid>
                    <b-alert show>Idiomas</b-alert>
                    <b-alert variant="secondary" show>
                      <!-- <h1>EL TAB PARA LOS IDIOMAS Y DISCAPACIDADES</h1> -->
                      <tabs-datos-principales-idioma :info_idioma_principal="info_idioma_principal"
                        :info_idioma_secundarios="info_idioma_secundarios" :info_idiomas_obs="info_idiomas_obs" :rol="rol"
                        :persona_id="persona_id" :key="idioma_key"
                        @registro-completado2="completarTabSolo(3)"
                        >
                      </tabs-datos-principales-idioma>
                    </b-alert>
                  </b-container>
                </b-card-text>                
              </b-tab>


              <b-tab :disabled="persona_id == null" title="Capacitación" title-item-class="mytab">
                <template v-slot:title>
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                      Capacitación
                    </div>
                    <div  v-if="estadosTabs[4].completado">
                      <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                    </div>
                  </div>
                </template>
                <b-card-text>
                  <b-container fluid>
                    <b-alert show><h5>Este formulario te permite subir tus capacitaciones y cursos. Registra aquí todas tus experiencias de aprendizaje para destacar tus habilidades y conocimientos adquiridos (Talleres  , diplomas , cursos y seminarios)</h5></b-alert>
                    <b-alert variant="secondary" show>
                      <!-- <h1>EL TAB PARA LOS TICs </h1> -->
                      <tabs-datos-principales-tics 
                        :info_tics_principal="info_tics_principal"
                        :info_tics_secundarios="info_tics_secundarios" 
                        :rol="rol" 
                        :persona_id="persona_id"
                        :info_tics_obs="info_tics_obs"
                        @registro-completado2="completarTabSolo(4)"
                        >
                      </tabs-datos-principales-tics>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>

         


              <b-tab :disabled="persona_id == null" title="" title-item-class="mytab">
                <template v-slot:title>
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                      Estudios / Especializaciones
                    </div>
                    <div  v-if="estadosTabs[6].completado">
                      <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                    </div>
                  </div>
                </template>
                <b-card-text>
                  <b-container fluid>
                    <b-alert show>
                      <p class="line-break" style="font-weight: bold;">En este apartado podrá registrar los siguientes
                        documentos:</p>
                      <p class="line-break">Primaria completa, Primaria Incompleta, Secundaria Completa, Secundaria
                        Incompleta, Técnico superior completa y Técnico superior incompleto</p>
                    </b-alert>
                    <b-alert variant="secondary" show>
                      <tabs-estudios-realizado :info_estudios="info_estudios" :persona_id="persona_id"
                        :institucion_ubigeos="institucion_ubigeos" :rol="rol" :key="estudio_key"
                        :info_estudios_obs="info_estudios_obs"
                        @registro-completado="completarTab"
                        >
                      </tabs-estudios-realizado>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>  

              <b-tab :disabled="persona_id == null" title="Grados Académicos / Titulo profesional"
                title-item-class="mytab">
                <template v-slot:title>
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                      Grados Académicos/Titulo Profesional
                    </div>
                    <div  v-if="estadosTabs[7].completado">
                      <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                    </div>
                  </div>
                </template>
                <b-card-text>
                  <b-container fluid>
                    <b-alert show>
                      <p class="line-break" style="font-weight: bold;">En este apartado podrá registrar los siguientes
                        documentos:</p>
                      <p class="line-break">Bachiller, Título Profesional, Segunda especialidad, Maestría completa,
                        Doctorado incompleta, Doctorado completa.</p>
                    </b-alert>
                    <b-alert variant="secondary" show>
                      <!-- <h1>EL TAB PARA LOS ESTUDIOS REALIZADOS</h1> -->
                      <!-- <tabs-grados-estudios-realizado :info_estudios="info_grado_estudios" :persona_id="persona_id"
                        :institucion_ubigeos="institucion_ubigeos_grados_academicos" :rol="rol" :key="estudio_key"
                        :info_grado_estudios_obs="info_grado_estudios_obs">
                      </tabs-grados-estudios-realizado> -->
                      <TabsGradoEstudiosNuevo :info_estudios="info_grado_estudios" :persona_id="persona_id"
                        :institucion_ubigeos="institucion_ubigeos_grados_academicos" :rol="rol" :key="estudio_key"
                        :info_grado_estudios_obs="info_grado_estudios_obs"
                        @registro-completado="completarTab"
                        >
                      </TabsGradoEstudiosNuevo>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>
              <b-tab :disabled="persona_id == null" title="Datos Familiares" title-item-class="mytab">
                <template v-slot:title>
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                      Datos Familiares
                    </div>
                    <div  v-if="estadosTabs[8].completado">
                      <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                    </div>
                  </div>
                </template>
                <b-card-text>
                  <b-container fluid>
                    <b-alert show>Familiar</b-alert>
                    <b-alert variant="secondary" show>
                      <!-- <h1>EL TAB PARA LOS DATOS FAMILIARES</h1> -->
                      <TabsFamiliaresNuevo 
                        :info_familiares="info_familiares" :persona_id="persona_id" :rol="rol" :key="familia_key"
                        :info_familiares_obs="info_familiares_obs"
                        @registro-completado="completarTab"
                        >
                      </TabsFamiliaresNuevo>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>

              <!-- <b-tab :disabled="persona_id == null" title="Datos Familiares" title-item-class="mytab">
                <b-card-text>
                  <b-container fluid>
                    <b-alert show>Familiar</b-alert>
                    <b-alert variant="secondary" show>
                    
                      <tabs-familiares 
                         :info_familiares="info_familiares"
                         :persona_id="persona_id" 
                         :institucion_ubigeos="institucion_ubigeos" 
                         :rol="rol" 
                         :info_familiares_obs="info_familiares_obs">
                      </tabs-familiares>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab> -->

              <b-tab :disabled="persona_id == null" title="Datos Vacunación" title-item-class="mytab">
                <template v-slot:title>
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                      Vacunación 
                    </div>
                    <div  v-if="estadosTabs[9].completado">
                      <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                    </div>
                  </div>
                </template>
                <b-card-text>
                  <b-container fluid>
                    <b-alert show>Vacunación : <mark>   <a href="https://carnetvacunacion.minsa.gob.pe/#/auth" title="Ministerio de Salud" target="_blank">Acceder al Ministerio de Salud</a> </mark>  </b-alert>
                    <b-alert variant="secondary" show>
                      <!-- <h1>EL TAB PARA LOS DATOS VACUNACION</h1> -->
                      <tabs-vacunaciones :persona_id="persona_id" :info_vacunas="info_vacunas" :rol="rol"
                        :key="vacuna_key" :info_vacunas_obs="info_vacunas_obs"
                        @registro-completado="completarTab"
                        >
                      </tabs-vacunaciones>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>
                   <!--DISCAPACIDADES-->
                   <b-tab :disabled="persona_id == null" title="Discapacidades" title-item-class="mytab">
                    <template v-slot:title>
                      <div class="d-flex justify-content-between align-items-center">
                        <div>
                          <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                          Discapacidades
                        </div>
                        <div  v-if="estadosTabs[5].completado">
                          <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                        </div>
                      </div>
                    </template>
                    <b-card-text>
                      <b-container fluid>
                        <b-alert show>
                          <h5>Si no cuenta con alguna discapacidad elija la opcion ("SIN DISCAPACIDAD") guarde y pase al siguiente </h5>
                        </b-alert>
                        <b-alert variant="secondary" show>
                          <tabs-datos-principales-discapacidad :info_discapacidades="info_discapacidades"
                            :persona_id="persona_id" :rol="rol" :key="discapacidad_key"
                            :info_discapacidades_obs="info_discapacidades_obs"
                            @registro-completado2="completarTabSolo(5)"
                            >
                          </tabs-datos-principales-discapacidad>
                        </b-alert>
                      </b-container>
                    </b-card-text>
                  </b-tab>

              <!-- <b-tab title="Contacto de Emergencia" title-item-class="mytab">
                <template v-slot:title>
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                      Contancto de Emergencia
                    </div>
                    <div  v-if="estadosTabs[10].completado">
                      <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                    </div>
                  </div>
                </template>
                <b-card-text>
                  <b-container fluid>
                    <b-alert show>Contacto de Emergencia</b-alert>
                    <b-alert variant="secondary" show>
                      <tabs-contacto-emergencia 
                        :persona_id="persona_id" 
                        :info_contacto="info_contacto" 
                        :rol="rol"
                        :info_contacto_obs="info_contacto_obs"
                        @registro-completado2="completarTabSolo(10)"
                      ></tabs-contacto-emergencia>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab> -->
              <b-tab title="Contacto de Emergencia" title-item-class="mytab">
                <template v-slot:title>
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                      Contancto de Emergencia
                    </div>
                    <div  v-if="estadosTabs[10].completado">
                      <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                    </div>
                  </div>
                </template>
                <b-card-text>
                  <b-container fluid>
                    <b-alert show>Contacto de Emergencia All</b-alert>
                    <b-alert variant="secondary" show>
                      <!-- EL TAB PARA EL CONTACTO DE EMERGENCIA -->
                      <TabsAllContactoEmergencia 
                        :persona_id="persona_id" 
                        :info_contacto_emergencia_principal="info_contacto_emergencia_principal" 
                        :info_contacto_emergencia_secundarios="info_contacto_emergencia_secundarios"
                        :rol="rol"
                        :info_contacto_obs="info_contacto_obs"
                        @registro-completado2="completarTabSolo(10)"
                      ></TabsAllContactoEmergencia>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>

              <b-tab title="Anexos" title-item-class="mytab">
                <template v-slot:title>
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <b-icon icon="person-fill" font-scale="1.5"></b-icon>
                      Anexo
                    </div>
                    <div  v-if="estadosTabs[11].completado">
                      <b-icon icon="check-circle-fill" scale="1.2" variant="success"></b-icon>
                    </div>
                  </div>
                </template>
                <b-card-text>
                  <b-container fluid>
                    <b-alert show>Anexos</b-alert>
                    <b-alert v-if="this.info_anexo_obs != null" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación: </b>{{ this.info_anexo_obs.observacion }} </b-alert>
                    <b-alert variant="secondary" show>

                      <tabs-documentacion-anexo-cv :persona_id="persona_id" :info_cv="info_cv"
                      @registro-completado2="completarTabSolo(11)"
                      >
                      </tabs-documentacion-anexo-cv>
                    </b-alert>
                  </b-container>
                </b-card-text>

                <b-card-text>
                  <b-container fluid>
                    <b-alert variant="secondary" show>
                      <!-- TAB PARA LA FOTO -->
                      <tabs-documentacion-anexo-foto :persona_id="persona_id"
                        :info_foto="info_foto"
                        @registro-completado2="completarTabSolo(11)"
                        ></tabs-documentacion-anexo-foto>
                    </b-alert>
                  </b-container>
                </b-card-text>
              </b-tab>
            </b-tabs>
          </b-card>
        </div>
      </div>
      <!-- <h1>WELCOME TO THE SECRET SHOP</h1> -->
    </div>
  </admin-layout>

</template>
<script>
import AdminLayout from "@/Layouts/AdminLayout";
import TabsFamilia from "@/Layouts/TabsFamilia";
import TabsDocIdentidades from "@/Layouts/TabsDocIdentidades";
import TabsDatosPrincipalesIdioma from "@/Layouts/TabsDatosPrincipalesIdioma";
import TabsGradosEstudiosRealizado from "@/Layouts/TabsGradosEstudiosRealizado";
import TabsGradoEstudiosNuevo from "@/Layouts/TabsGradoEstudiosNuevo";
import TabsFamiliaresNuevo from "@/Layouts/TabsFamiliaresNuevo";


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
import TabsDocenteCvRegistroProf from "@/Layouts/TabsDocenteCvRegistroProf";
import TabsDocenteCvMenbresiaActual from "@/Layouts/TabsDocenteCvMenbresiaActual";
import TabsDocenteCvHonores from "@/Layouts/TabsDocenteCvHonores";
import TabsDocenteCvPublicacion from "@/Layouts/TabsDocenteCvPublicacion";
import TabsDocenteCvInvestigacion from "@/Layouts/TabsDocenteCvInvestigacion";
import TabsDatosPrincipalesTics from "@/Layouts/TabsDatosPrincipalesTics";
import StepperDocumentoIdentidad from "@/Layouts/StepperDocumentoIdentidad";
import TabsAllContactoEmergencia from "@/Layouts/TabsAllContactoEmergencia";
import axios from "axios";

export default {
  name: "trabajador.datos-personales.index",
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
    "rol",
    "info_cv",
    "info_foto",
    "info_pn",
    "info_contacto",
    "institucion_ubigeos",
    "info_grado_estudios",
    "institucion_ubigeos_grados_academicos",
    "info_tics",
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
    "info_tics_obs",
    "info_contacto_obs",
    'info_anexo_obs',
    //NUEVOS TABs
    "info_documento_identidad",
    "documentoConDNI",
    "info_validaciones"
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
    TabsDatosPrincipalesTics,
    TabsDocenteCvRegistroProf,
    TabsDocenteCvMenbresiaActual,
    TabsDocenteCvHonores,
    TabsDocenteCvPublicacion,
    TabsDocenteCvInvestigacion,
    StepperDocumentoIdentidad,
    TabsEstudiosRealizado,
    TabsGradoEstudiosNuevo,
    TabsFamiliaresNuevo,
    TabsAllContactoEmergencia
  },
  data() {
    return {
      estado_actual: null,
      currentDate: new Date(),
      mostrarModal: false,
      nombres_completos: "",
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
      info_contacto_emergencia_principal:null,
      info_contacto_emergencia_secundarios:[],
      info_documento_principal: null,
      info_documento_secundarios: [],
      info_idioma_principal: null,
      info_tics_principal: null,
      info_idioma_secundarios: [],
      info_tics_secundarios: [],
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
      documento_identidad: "",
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
      formdeclaracion_jurada:
      {
        sesion: null,
        declaracion_jurada: null
      }
    };
  },
  provide: function () {
    return {
      info_validacion_vacunaciones: this.info_validaciones.info_validacion_vacunaciones,
    };
  },
  mounted() {
    // Abrir el modal automáticamente cuando el componente se monte
    const modalOpened = localStorage.getItem('modalOpened');

    if (!modalOpened) {
      // Abrir el modal automáticamente cuando el componente se monte
      this.currentDate = new Date();
      this.$refs.modal.show();

      // Marcar el modal como abierto en el almacenamiento local
      localStorage.setItem('modalOpened', 'true');
    }
  },
  methods: {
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
      const resp = await axios.put(`escalafon/validaciones/actualizar_estado/${this.info_validaciones.info_validacion_vacunaciones.validacion_id}`,{
        estado: estado
      });
      if (resp.status === 200) { 
        await this.getEstadoValidacionActual();
      }
    },
    async getEstadoValidacionActual(){
      const resp = await axios.get(`escalafon/validaciones/estado_validacion/${this.info_validaciones.info_validacion_vacunaciones.validacion_id}`);
      this.estado_actual = resp.data;
    },
    showMsgBoxTwo() {
        this.boxTwo = ''
        this.$bvModal.msgBoxOk('Data was submitted successfully', {
          title: 'Confirmation',
          size: 'sm',
          buttonSize: 'sm',
          okVariant: 'success',
          headerClass: 'p-2 border-bottom-0',
          footerClass: 'p-2 border-top-0',
          centered: true
        })
          .then(value => {
            this.boxTwo = value
          })
          .catch(err => {
            // An error occurred
          })
      },
    completarTab(data) {
      
        if(data.arreglo!=null){
          console.log("La data esR",data);
          this.estadosTabs[data.numero].completado = data.arreglo.length > 0 ? true :false;
          console.log("El estado es ", this.estadosTabs[data.numero].completado);
        }
       
       
    },  
    completarTabSolo(numero) {
      console.log("El valor del numero",numero);
      this.estadosTabs[numero].completado = true;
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
    getMonthName(monthIndex) {
      const monthNames = [
        'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
        'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
      ];
      return monthNames[monthIndex];
    },
    onAceptarClick() {
      // Aquí puedes agregar la lógica que deseas ejecutar cuando se hace clic en el botón "Aceptar"
      // Por ejemplo, puedes cerrar el modal aquí si es necesario
      this.formdeclaracion_jurada.sesion = "a";
      this.formdeclaracion_jurada.declaracion_jurada = this.declaracionHtml;
      console.log(this.formdeclaracion_jurada);
      let formData = new FormData();
      const json1 = JSON.stringify(this.formdeclaracion_jurada);
      formData.append("declaracion", json1);
      this.$refs.modal.hide();
      axios
        .post(route("trabajador.cargar-declaracion-jurada"), formData)
        .then(response => {
          if (response.data.status) {
            this.show_mensaje(response.data.mensaje, response.data.status);
          }
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
        });

      console.log("dd", this.declaracionHtml);
    }
  },
  computed: {
    declaracionHtml() {
      const currentDate = new Date();
      const monthNames = [
        'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
        'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
      ];

      const fecha = `
        <p class="declaration-signature">
          <em>Arequipa, ${currentDate.getDate()} de ${monthNames[currentDate.getMonth()]} del ${currentDate.getFullYear()}</em>
        </p>
      `;

      return `
        <div class="declaration-content">
          <div class="modal-title">
          </div>
          <div class="modal-body">
            <p class="declaration-text">
              Yo <span class="highlight"><b>${this.nombres_completos}</b></span>, identificado(a) con DNI/Carnet de Extranjería número <span class="highlight"><b>${this.documento_identidad}</b></span>, declaro bajo juramento la veracidad de toda la información consignada en este sistema y que es refrendada por todos los documentos cargados en el sistema de RRHH "<span class="highlight">https://apps.unsa.edu.pe/sisrrhh/public/</span>" garantizando que dichos documentos son copia fiel del original.
            </p>
            <p class="declaration-text">
              De igual forma me someto a la verificación inopinada que realizará la Subdirección Recursos Humanos de la UNSA sobre la veracidad de los documentos presentados.
            </p>
            <p class="declaration-text">
              En el caso de no ser cierta la información y documentación presentada, me someto a las sanciones correspondientes por parte de la Subdirección Recurso Humanos, asumo las consecuencias legales que pudieran derivarse de su actuación, y la Universidad, conforme a la
              normativa vigente, no reconocerá validez alguna de la información y documentación adjunta a los efectos para los que ha sido presentada.
            </p>
            ${fecha}
            <hr class="divider">
          </div>
        </div>
      `;
    },
  },

  created() {
    this.getEstadoValidacionActual();
    // console.log("info_numeros", this.info_numeros);

    // console.log("ID_PERSONA",this.persona_id);
    // console.log("La persona",this.personal);
    // console.log("Documento",this.info_documentos);

    //Documento Identidad
    this.info_documentos.length != 0 ? this.estadosTabs[1].completado = true : this.estadosTabs[1].completado = false;
    this.ubicaciones.length != 0 ? this.estadosTabs[2].completado = true : this.estadosTabs[2].completado = false; 
    this.info_idiomas.length!=0? this.estadosTabs[3].completado = true : this.estadosTabs[3].completado = false; 
    this.info_tics.length!=0? this.estadosTabs[4].completado = true : this.estadosTabs[4].completado = false;
    this.info_discapacidades.length!=0? this.estadosTabs[5].completado = true : this.estadosTabs[5].completado = false;
    this.info_estudios.length!=0? this.estadosTabs[6].completado = true : this.estadosTabs[6].completado = false;
    this.info_grado_estudios.length!=0? this.estadosTabs[7].completado = true : this.estadosTabs[7].completado = false;
    this.info_familiares.length!=0? this.estadosTabs[8].completado = true : this.estadosTabs[8].completado = false;
    this.info_vacunas.length!=0? this.estadosTabs[9].completado = true : this.estadosTabs[9].completado = false;
    this.info_contacto.length!=0? this.estadosTabs[10].completado = true : this.estadosTabs[10].completado = false;
    this.info_foto!=null || this.info_cv!=null? this.estadosTabs[11].completado = true : this.estadosTabs[11].completado = false;
    var a = this.declaracionHtml;
    
    this.info_documentos.forEach(element => {
      if (element.descripcion == "DNI") {
        this.documento_identidad = element.numero_documento;
      }
    });

    this.nombres_completos = this.personal.nombres + " " + this.personal.apellido_paterno + " " + this.personal.apellido_materno;
    if (this.info_documentos.length) {
      this.info_documento_principal = this.info_documentos[0];
      this.info_documento_secundarios = this.info_documentos.slice(0);
    }
    if(this.info_contacto.length){
      this.info_contacto_emergencia_principal = this.info_contacto[0];
      this.info_contacto_emergencia_secundarios = this.info_contacto.slice(0);
    }

    if (this.info_idiomas.length) {
      this.info_idioma_principal = this.info_idiomas[0];
      this.info_idioma_secundarios = this.info_idiomas.slice(0);
    }
    if (this.info_tics.length) {
      this.info_tics_principal = this.info_tics[0];
      this.info_tics_secundarios = this.info_tics.slice(0);
    }

    if (this.info_familiares.length) {
      this.info_conyugue = this.info_familiares[0];
      this.info_hijos = this.info_familiares.slice(0);
    }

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

.tab-content>.tab-pane {
  border: 1px solid;
  border-left: 0px none;
  border-color: #f6f6f6;
}

.btn-secondary {
  color: white !important;
  background-color: #64001d !important;
  border-color: #380000 !important;
  margin-top: 1.75rem !important;
}

/* ESTILO STEPPER */
.card-style {
  width: 90%;
  margin: 0 auto;
}

.declaration-content {
  text-align: justify;
  font-size: 16px;
  line-height: 1.5;
  padding: 20px;
}

.highlight {
  background-color: #ffeeba;
}

.declaration-text {
  margin-bottom: 20px;
}

.modal-ok-button {
  display: block;
  margin: 30px auto 0;
  text-align: center;
}

.declaration-signature {
  text-align: right;
  margin-top: 40px;
  font-style: italic;
}

.modal-title {
  text-align: center;
}

.custom-modal-width {
  max-width: 1500px;
  /* Cambia este valor según tus necesidades */
  width: 100%;
  /* Para asegurar que el contenido se ajuste en dispositivos pequeños */
}

.divider {
  border-top: 1px solid #dee2e6;
  margin: 1rem 0;
}

.elegant-alert {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  padding: 20px;
  border: 1px solid #000;
  border-radius: 8px;
  background-color: #f7f7f7;
  max-width: 500px;
  margin: 0 auto;
}

.elegant-alert p {
  color: #000;
  margin: 5px 0;
}

.elegant-alert p:first-child {
  margin-top: 0;
}

.elegant-alert p:last-child {
  margin-bottom: 0;
}

.line-break {
  /* Ajusta este valor para controlar el espaciado */
}
.card-header2 {
  background-color: #bfc9c8;
  padding: 20px; /* Aumentar el espaciado para mejorar la legibilidad */
  border-radius: 10px; /* Bordes más suaves */
  box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); /* Sombra más pronunciada */
  display: flex; /* Usar flexbox para alinear los elementos en una fila */
  align-items: center; /* Alinear verticalmente los elementos */
}

.card-header2 i {
  margin-right: 10px; /* Espacio entre el ícono y el texto */
  font-size: 2rem; /* Tamaño del ícono */
  color: #333; /* Color del ícono */
}

.card-header2 h5 {
  margin: 0; /* Eliminar el margen predeterminado del encabezado */
  color: #333; /* Color del texto */
  font-size: 1.2rem; /* Tamaño de fuente */
  font-weight: bold; /* Hacer el texto más audaz */
}

</style>
