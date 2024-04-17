<template>
  <div class="formulariovalidacion">
    <!--
    <header>
      SISRRHH
    </header>
    -->
    <section>
      <section class="sidebar">
        <h4 id="sidebar-no-header-title">Validacion Datos Personales</h4>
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
            :class="store.componenteActual === 'DatosPersonales' ? 'select' : 'button'"
            @click="store.mostrarComponente('datos_personales')"
          >
            Datos Personales
            <b-icon v-if="store.datos_personales.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.datos_personales.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.datos_personales.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'DocumentosIdentidad' ? 'select' : 'button'"
            @click="store.mostrarComponente('documentos_identidad')"
          >
          Documentos de Identidad
            <b-icon v-if="store.documentos_identidad.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.documentos_identidad.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.documentos_identidad.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'IdiomasDiscapacidades' ? 'select' : 'button'"
            @click="store.mostrarComponente('idiomas_discapacidades')"
          >
            Idiomas y Discapacidades
            <b-icon v-if="store.idiomas_discapacidades.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.idiomas_discapacidades.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.idiomas_discapacidades.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'EstudiosRealizados' ? 'select' : 'button'"
            @click="store.mostrarComponente('estudios_realizados')"
          >
            Estudios Realizados
            <b-icon v-if="store.estudios_realizados.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.estudios_realizados.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.estudios_realizados.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'GradosAcademicos' ? 'select' : 'button'"
            @click="store.mostrarComponente('grados_academicos')"
          >
            Grados Academicos
            <b-icon v-if="store.grados_academicos.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.grados_academicos.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.grados_academicos.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'DatosFamiliares' ? 'select' : 'button'"
            @click="store.mostrarComponente('datos_familiares')"
          >
            Datos Familiares
            <b-icon v-if="store.datos_familiares.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.datos_familiares.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.datos_familiares.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'DatosVacunaciones' ? 'select' : 'button'"
            @click="store.mostrarComponente('datos_vacunaciones')"
          >
            Datos Vacunacion
            <b-icon v-if="store.datos_vacunaciones.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.datos_vacunaciones.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.datos_vacunaciones.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'DatosCapacitaciones' ? 'select' : 'button'"
            @click="store.mostrarComponente('datos_capacitaciones')"
          >
            Datos Capacitaciones
            <b-icon v-if="store.datos_capacitaciones.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.datos_capacitaciones.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.datos_capacitaciones.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'DatosAnexos' ? 'select' : 'button'"
            @click="store.mostrarComponente('datos_anexos')"
          >
            Datos Anexos
            <b-icon v-if="store.datos_anexos.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.datos_anexos.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.datos_anexos.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
          <button 
            :class="store.componenteActual === 'DatosDirecciones' ? 'select' : 'button'"
            @click="store.mostrarComponente('datos_direcciones')"
          >
            Datos Direcciones
            <b-icon v-if="store.datos_direcciones.estado === null" icon="exclamation-circle" font-scale="1" variant="warning"></b-icon>
            <b-icon v-if="store.datos_direcciones.estado === 'Completo'" icon="check-circle" font-scale="1" variant="success"></b-icon>
            <b-icon v-if="store.datos_direcciones.estado === 'Incompleto'" icon="x-circle" font-scale="1" variant="danger"></b-icon>
          </button>
        </div>
        <b-button 
          variant="danger" 
          block 
          @click="observar()"
          :disabled="isFinalizar()"
        >
          Observar
        </b-button>
        <b-button 
          variant="success" 
          block 
          @click="finalizar()"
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
import { useValidacionDatosPersonalesStore } from '../../../../Store/Validaciones/datos-personales';
import Historial from './Historial.vue';
import DatosPersonales from './DatosPersonales.vue';
import DocumentosIdentidad from './DocumentosIdentidad.vue';
import IdiomasDiscapacidades from './IdiomasDiscapacidades.vue';
import EstudiosRealizados from './EstudiosRealizados.vue';
import GradosAcademicos from './GradosAcademicos.vue';
import DatosFamiliares from './DatosFamiliares.vue';
import DatosVacunaciones from './DatosVacunaciones.vue';
import DatosCapacitaciones from './DatosCapacitaciones.vue';
import DatosAnexos from './DatosAnexos.vue';
import DatosDirecciones from './DatosDirecciones.vue';

export default {
  name: "escalafon.dependencias.show",
  props: ["validacion"],
  components: {
    Historial,
    DatosPersonales,
    DocumentosIdentidad,
    IdiomasDiscapacidades,
    EstudiosRealizados,
    GradosAcademicos,
    DatosFamiliares,
    DatosVacunaciones,
    DatosCapacitaciones,
    DatosAnexos,
    DatosDirecciones,
  },
  data() {
    return {};
  },
  setup(props) {
    const store = useValidacionDatosPersonalesStore();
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
      return this.store.datos_personales.estado === 'Completo'
        && this.store.documentos_identidad.estado === 'Completo'
        && this.store.idiomas_discapacidades.estado === 'Completo'
        && this.store.estudios_realizados.estado === 'Completo'
        && this.store.grados_academicos.estado === 'Completo'
        && this.store.datos_familiares.estado === 'Completo'
        && this.store.datos_capacitaciones.estado === 'Completo'
        && this.store.datos_anexos.estado === 'Completo'
        && this.store.datos_direcciones.estado === 'Completo'
        && this.store.datos_vacunaciones.estado === 'Completo';
    },
    async finalizar() {
      const resp = await this.store.finalizar();
      this.show_mensaje(resp.data.mensaje, resp.status);
      if (resp.status === 200) { 
        setTimeout(() => {
          window.history.back();
        }, 1000);
      }
    },
    async observar() {
      const resp = await this.store.observar();
      console.log('ffffff',resp);
      this.show_mensaje(resp.data.mensaje, resp.status);
      if (resp.status === 200) { 
        setTimeout(() => {
          window.history.back();
        }, 1000);
      }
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
        variant: status === 200 ? "success" : "danger",
      });
    },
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