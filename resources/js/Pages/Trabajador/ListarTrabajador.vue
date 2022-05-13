<template>
      <admin-layout>
        <div class="card">
          <div class="card-header">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <inertia-link :href="route('trabajador.datos-personales.index')">Trabajador</inertia-link>
              </li>
              <li class="breadcrumb-item active">{{ accion }} Datos Personales</li>
            </ol>
          </div>
          <div class="card-body">
            <div>
              <b-card no-body>
              <b-tabs pills card vertical>

                <b-tab title="Datos Personales" title-item-class="mytab">
                  <b-card-text>
                    <b-container fluid>
                      <b-alert variant="secondary" show>
                        <!-- <h1>EL TAB PARA DATOS PERSONALES</h1> -->
                        <tabs-datos-personales
                          :personal="personal"
                          :info_numeros="info_numeros"
                        >
                        </tabs-datos-personales>
                      </b-alert>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab title="Documentos de Identidad" title-item-class="mytab">
                  <b-card-text>
                    <b-container fluid>
                      <b-alert variant="secondary" show>
                        <!-- <h1>EL TAB PARA LOS DOCUMENTOS DE IDENTIDAD</h1> -->
                        <tabs-doc-identidades>
                        </tabs-doc-identidades>
                      </b-alert>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab title="Datos Ubicaciones" title-item-class="mytab">
                  <b-card-text>
                    <b-container fluid>
                      <b-alert variant="secondary" show>
                        <!-- <h1>EL TAB PARA LOS LAS UBICACIONES</h1> -->
                        <tabs-ubicaciones>
                        </tabs-ubicaciones>
                      </b-alert>
                    </b-container>
                  </b-card-text>
                </b-tab>          

                <b-tab title="Idiomas/Discapacidades" title-item-class="mytab">
                  <b-card-text>
                    <b-container fluid>
                      <b-alert variant="secondary" show>
                        <!-- <h1>EL TAB PARA LOS IDIOMAS Y DISCAPACIDADES</h1> -->
                        <tabs-datos-principales-idioma>
                        </tabs-datos-principales-idioma>
                      </b-alert>
                    </b-container>
                  </b-card-text>
                  <b-card-text>
                    <b-container fluid>
                    <b-alert variant="secondary" show>
                    <tabs-datos-principales-discapacidad>
                    </tabs-datos-principales-discapacidad>
                    </b-alert>
                  </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab title="Estudios Realizados" title-item-class="mytab">
                  <b-card-text>
                    <b-container fluid>
                      <b-alert variant="secondary" show>
                        <!-- <h1>EL TAB PARA LOS ESTUDIOS REALIZADOS</h1> -->
                        <tabs-estudios-realizado>
                        </tabs-estudios-realizado>
                      </b-alert>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab title="Datos Familiares" title-item-class="mytab">
                  <b-card-text>
                    <b-container fluid>
                      <b-alert variant="secondary" show>
                        <!-- <h1>EL TAB PARA LOS DATOS FAMILIARES</h1> -->
                        <tabs-familiares>
                        </tabs-familiares>
                      </b-alert>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab title="Datos Vacunación" title-item-class="mytab">
                  <b-card-text>
                    <b-container fluid>
                      <b-alert variant="secondary" show>
                        <!-- <h1>EL TAB PARA LOS DATOS VACUNACION</h1> -->
                        <tabs-vacunaciones>
                        </tabs-vacunaciones>
                      </b-alert>
                    </b-container>
                  </b-card-text>
                </b-tab>

                <b-tab title="Datos Medicos" title-item-class="mytab">
                  <b-card-text>
                    <b-container fluid>
                      <b-alert variant="secondary" show>
                        <!-- <h1>EL TAB PARA LOS DATOS MEDICOS</h1> -->
                        <tabs-datos-medicos>
                        </tabs-datos-medicos>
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
import TabsDatosPrincipalesDiscapacidad from "@/Layouts/TabsDatosPrincipalesDiscapacidad";
import TabsEstudiosRealizado from "@/Layouts/TabsEstudiosRealizado";
import TabsFamiliares from "@/Layouts/TabsFamiliares";
import TabsDatosPersonales from "@/Layouts/TabsDatosPersonales";
import TabsUbicaciones from "@/Layouts/TabsUbicaciones";
import TabsVacunaciones from "@/Layouts/TabsVacunaciones";
import TabsDatosMedicos from "@/Layouts/TabsDatosMedicos";


export default {
  name: "trabajador.datos-personales.show",
  props: ["personal", "info_numeros"],
  components:{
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
  },
  data(){
    return {
      accion:"",
    };
  },
  created(){
    console.log("correo_personal", this.correo_personal);
  },

}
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