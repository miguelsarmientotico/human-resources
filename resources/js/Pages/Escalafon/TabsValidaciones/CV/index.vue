<template>
  <div class="formulariovalidacion">
    <!--
    <header>
      SISRRHH
    </header>
    -->
    <section>
      <section class="sidebar">
        <h4 id="sidebar-no-header-title">Validacion CV</h4>
        <p>
          Revision de los datos personales llenados en los respectivos formularios
        </p>
        <b-button 
          pill
          variant="outline-secondary" 
          size="sm"
          @click="goback()"
        >
          Salir
        </b-button>
        <p style="margin-bottom: 24px; margin-top: 24px;">
          Validaciones
        </p>
        <div style="margin-bottom: 62px;">
          <button 
            :class="store.componenteActual === 'Historial' ? 'select' : 'button'"
            @click="store.mostrarComponente('historial')"
          >
            Historial de Validaciones
          </button>
          <button 
            :class="store.componenteActual === 'ExperienciasDocentes' ? 'select' : 'button'"
            @click="store.mostrarComponente('experiencias_docentes')"
          >
            Experiencias Docente
            <b-icon v-if="store.experiencias_docentes.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.experiencias_docentes.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.experiencias_docentes.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'ExperienciasCargos' ? 'select' : 'button'"
            @click="store.mostrarComponente('experiencias_cargos')"
          >
            Experiencias Cargos
            <b-icon v-if="store.experiencias_cargos.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.experiencias_cargos.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.experiencias_cargos.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'LicenciasProfesionales' ? 'select' : 'button'"
            @click="store.mostrarComponente('licencias_profesionales')"
          >
            Licencias Profesionales
            <b-icon v-if="store.licencias_profesionales.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.licencias_profesionales.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.licencias_profesionales.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'ReconocimientosHonores' ? 'select' : 'button'"
            @click="store.mostrarComponente('reconocimientos_honores')"
          >
            ReconocimientosHonores
            <b-icon v-if="store.reconocimientos_honores.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.reconocimientos_honores.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.reconocimientos_honores.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'ActividadesInvestigaciones' ? 'select' : 'button'"
            @click="store.mostrarComponente('actividades_investigaciones')"
          >
            Actividades de Investigacion
            <b-icon v-if="store.actividades_investigaciones.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.actividades_investigaciones.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.actividades_investigaciones.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'DatosPublicaciones' ? 'select' : 'button'"
            @click="store.mostrarComponente('datos_publicaciones')"
          >
            Publicaciones
            <b-icon v-if="store.datos_publicaciones.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.datos_publicaciones.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.datos_publicaciones.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'MovilidadesAcademicas' ? 'select' : 'button'"
            @click="store.mostrarComponente('movilidades_academicas')"
          >
            Movilidades Academicas
            <b-icon v-if="store.movilidades_academicas.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.movilidades_academicas.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.movilidades_academicas.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'ExperienciasExternas' ? 'select' : 'button'"
            @click="store.mostrarComponente('experiencias_externas')"
          >
            Experiencias Externas
            <b-icon v-if="store.experiencias_externas.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.experiencias_externas.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.experiencias_externas.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'DatosMembresias' ? 'select' : 'button'"
            @click="store.mostrarComponente('datos_membresias')"
          >
            Membresias
            <b-icon v-if="store.datos_membresias.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.datos_membresias.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.datos_membresias.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
        </div>
        <b-button 
          variant="danger" 
          block 
          @click="store.observar()"
          :disabled="isFinalizar()"
        >
          Observar
        </b-button>
        <b-button 
          variant="success" 
          block 
          @click="store.finalizar()"
          :disabled="!isFinalizar()"
        >
          Finalizar
        </b-button>
      </section>
      <section class="content">
        <section class="content-datos">
          <div style="grid-column-start: 1; grid-column-end:3;">
            <span class="font-weight-bold text-capitalize">nombres: </span><br/>
            {{ store.persona.nombres }}
          </div>
          <div>
            <span class="font-weight-bold text-capitalize">apellido paterno: </span><br/>
            {{ store.persona.apellido_paterno }}
          </div>
          <div>
            <span class="font-weight-bold text-capitalize">apellido materno: </span><br/>
            {{ store.persona.apellido_materno }}
          </div>
          <div>
            <span class="font-weight-bold text-capitalize">sexo: </span><br/>
            {{ store.persona.sexo }}
          </div>
          <div>
            <span class="font-weight-bold text-capitalize">fecha de nacimiento: </span><br/>
            {{ store.persona.fecha_nacimiento }}
          </div>
          <div>
            <span class="font-weight-bold text-capitalize">correo institucional: </span><br/>
            {{ store.persona.correo_institucional }}
          </div>
          <div>
            <span class="font-weight-bold text-capitalize">correo principal: </span><br/>
            {{ store.persona.correo_principal }}
          </div>
        </section>
        <section class="content-formulario">
          <component :is="store.componenteActual" />
        </section>
      </section>
    </section>
  </div>
</template>

<script>
import { useValidacionCvStore } from '../../../../Store/Validaciones/cv';
import Historial from './Historial.vue';
import ActividadesInvestigaciones from './ActividadesInvestigaciones.vue';
import DatosMembresias from './DatosMembresias.vue';
import DatosPublicaciones from './DatosPublicaciones.vue';
import ExperienciasDocentes from './ExperienciasDocentes.vue';
import ExperienciasCargos from './ExperienciasCargos.vue';
import ExperienciasExternas from './ExperienciasExternas.vue';
import LicenciasProfesionales from './LicenciasProfesionales.vue';
import MovilidadesAcademicas from './MovilidadesAcademicas.vue';
import ReconocimientosHonores from './ReconocimientosHonores.vue';

export default {
  name: "escalafon.dependencias.show",
  props: ["validacion"],
  components: {
    Historial,
    ExperienciasDocentes,
    ActividadesInvestigaciones,
    DatosMembresias,
    DatosPublicaciones,
    ExperienciasDocentes,
    ExperienciasCargos,
    ExperienciasExternas,
    LicenciasProfesionales,
    MovilidadesAcademicas,
    ReconocimientosHonores,
  },
  data() {
    return {};
  },
  setup(props) {
    const store = useValidacionCvStore();
    store.fetchData(props.validacion.id);
    return {store};
  },
  computed: {
  },
  methods: {
    goback(){
      window.history.back();
    },
    isFinalizar() { 
      return false;
      //return this.store.datos_personales.estado === 'Completo'
        //&& this.store.documentos_identidad.estado === 'Completo'
        //&& this.store.idiomas_discapacidades.estado === 'Completo'
        //&& this.store.estudios_realizados.estado === 'Completo'
        //&& this.store.grados_academicos.estado === 'Completo'
        //&& this.store.datos_familiares.estado === 'Completo'
        //&& this.store.datos_capacitaciones.estado === 'Completo'
        //&& this.store.datos_anexos.estado === 'Completo'
        //&& this.store.datos_direcciones.estado === 'Completo'
        //&& this.store.datos_vacunaciones.estado === 'Completo';
    }
  },
};
</script>

<style>
/* Estilos para que .formulariovalidacion ocupe toda la pantalla */
html, body {
  height: 100%;
  margin: 0;
  padding: 0;
}

.formulariovalidacion {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  height: 100vh;
  overflow: hidden;
  /* Otros estilos según tus necesidades */
}

header {
  display: flex;
  align-items: center;
  height: 60px;
  background-color: #7F1D1D;
  color: #fff;
  padding: 8px;
  z-index: 5;
}

section {
  flex: 1; /* Ocupa todo el espacio disponible verticalmente */
  display: flex;
  flex-direction: row;
  background-color: #000000;
  align-items: stretch;
  padding: 16px;
  overflow: hidden;
}

section.sidebar {
  display: flex;
  flex: 1;
  overflow: auto;
  flex-direction: column;
  background-color: #FFFFFF;
  width: 240px;
  max-width: 240px;
  margin-right: 16px;
  border-radius: 16px;
  box-shadow: 20px 20px 60px #bebebe, -20px -20px 60px #ffffff;
  color: #000000;
}
section.content {
  display: flex;
  flex: 1;
  overflow: hidden;
  flex-direction: column;
  background-color: #FFFFFF;
  border-radius: 16px;
  box-shadow: 20px 20px 60px #bebebe, -20px -20px 60px #ffffff;
}

section.content-datos {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr 1fr;
  background-color: #ffdea6;
  border-radius: 8px;
  min-height: 100px;
  max-height: 100px;
  margin-bottom: 16px;
  color: #000000;
  font-size: 12px;
}
section.content-formulario {
  flex: 1;
  background-color: #FFF8F7;
  border-radius: 8px;
  font-size: 12px;
  color: #000000;
  overflow: hidden;
  padding-top: 5px;
  padding-right: 5px;
  padding-left: 5px;
  padding-bottom: 0px;
}

footer {
  height: 90px;
  background-color: #7F1D1D;
  color: #fff;
}

.button {
  display: inline-block;
  padding: 6px 12px;
  border: 1px solid #a53936;
  border-radius: 4px;
  transition: all 0.2s ease-in;
  position: relative;
  overflow: hidden;
  font-size: 12px;
  cursor: pointer;
  color: #a53936;
  z-index: 1;
  width: 100%;
  margin-bottom: 10px;
  background-color: #FFFFFF;
}
.select {
  display: inline-block;
  padding: 6px 12px;
  border: 1px solid #a53936;
  border-radius: 4px;
  transition: all 0.2s ease-in;
  position: relative;
  overflow: hidden;
  font-size: 12px;
  cursor: pointer;
  color: #ffffff;
  z-index: 1;
  width: 100%;
  margin-bottom: 10px;
  background-color: #a53936;
  box-shadow: 0px 0px 10px #000;
}
.button:before {
  content: "";
  position: absolute;
  left: 50%;
  transform: translateX(-50%) scaleY(1) scaleX(1.25);
  top: 100%;
  width: 140%;
  height: 180%;
  background-color: rgba(0, 0, 0, 0.05);
  border-radius: 50%;
  display: block;
  transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
  z-index: -1;
}
.button:after {
  content: "";
  position: absolute;
  left: 55%;
  transform: translateX(-50%) scaleY(1) scaleX(1.45);
  top: 180%;
  width: 160%;
  height: 190%;
  background-color: #a53936;
  border-radius: 50%;
  display: block;
  transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
  z-index: -1;
}

.button:hover {
  color: #ffffff;
  border: 1px solid #a53936;
}

.button:hover:before {
  top: -35%;
  background-color: #a53936;
  transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
}

.button:hover:after {
  top: -45%;
  background-color: #a53936;
  transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
}
</style>