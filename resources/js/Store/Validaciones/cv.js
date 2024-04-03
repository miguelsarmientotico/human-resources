import { defineStore } from 'pinia';
import axios from 'axios';

export const useValidacionCvStore = defineStore('validacion-cv', {
  state: () => ({
    validacion_id: null,
    persona: {
      nombres: null,
      apellido_paterno: null,
      apellido_materno: null,
      sexo: null,
      fecha_nacimiento: null,
      correo_institucional: null,
      correo_principal: null,
    },
    experiencias_docentes: {
      id: null,
      observacion: null,
      estado: null,
    },
    experiencias_cargos: {
      id: null,
      observacion: null,
      estado: null,
    },
    licencias_profesionales: {
      id: null,
      observacion: null,
      estado: null,
    },
    reconocimientos_honores: {
      id: null,
      observacion: null,
      estado: null,
    },
    actividades_investigaciones: {
      id: null,
      observacion: null,
      estado: null,
    },
    datos_publicaciones: {
      id: null,
      observacion: null,
      estado: null,
    },
    movilidades_academicas: {
      id: null,
      observacion: null,
      estado: null,
    },
    experiencias_externas: {
      id: null,
      observacion: null,
      estado: null,
    },
    datos_membresias: {
      id: null,
      observacion: null,
      estado: null,
    },
    componenteActual: 'Historial',
  }),
  actions: {
    async fetchData(validacion_id) {
      try {
        this.validacion_id = validacion_id;
        const persona = await axios.get(`/escalafon/validaciones/persona/${validacion_id}`);
        this.persona = persona.data;
        console.log('personaaa', this.persona);

        const response = await axios.get(`/escalafon/validaciones/${validacion_id}/cv/estados`);
        console.log(response.data);

        const {
          actividad_investigacion,
          experiencia_cargos,
          experiencia_docente,
          experiencia_externa,
          membresias,
          movilidad_academica,
          publicaciones,
          reconocimiento_honores,
          registro_profesional,
        } = response.data;
        this.experiencias_docentes = experiencia_docente;
        this.experiencias_cargos = experiencia_cargos;
        this.licencias_profesionales = registro_profesional;
        this.reconocimientos_honores = reconocimiento_honores;
        this.actividades_investigaciones = actividad_investigacion;
        this.datos_publicaciones = publicaciones;
        this.movilidades_academicas = movilidad_academica;
        this.experiencias_externas = experiencia_externa;
        this.datos_membresias = membresias;
      } catch (error) {
        console.error('Error al obtener datos del backend:', error);
      }
    },
    async cambiarFormularioEstado(formulario, estado) {
      if (this[formulario].estado !== estado) {
        const response = await axios.get(`/escalafon/validaciones/info_validacion/${this[formulario].id}/actualizar?estado=${estado}`);
        if (response.status === 200) {
          this[formulario].estado = estado;
        }
        else {
          console.log('no se puedo hacer cambios');
        }
      }
      else {
        return;
      }
    },
    async cambiarFormularioEstadoCompleto(formulario) {
      await this.cambiarFormularioEstado(formulario, 'Completo');
      await this.actualizarObservacion(formulario, { observacion: null });
    },
    async cambiarFormularioEstadoIncompleto(formulario) {
      await this.cambiarFormularioEstado(formulario, 'Incompleto');
    },
    mostrarComponente(componente) {
      switch (componente) {
        case 'historial':
          this.componenteActual = 'Historial';
          break;
        case 'experiencias_docentes':
          this.componenteActual = 'ExperienciasDocentes';
          break;
        case 'experiencias_cargos':
          this.componenteActual = 'ExperienciasCargos';
          break;
        case 'licencias_profesionales':
          this.componenteActual = 'LicenciasProfesionales';
          break;
        case 'reconocimientos_honores':
          this.componenteActual = 'ReconocimientosHonores';
          break;
        case 'actividades_investigaciones':
          this.componenteActual = 'ActividadesInvestigaciones';
          break;
        case 'datos_publicaciones':
          this.componenteActual = 'DatosPublicaciones';
          break;
        case 'movilidades_academicas':
          this.componenteActual = 'MovilidadesAcademicas';
          break;
        case 'experiencias_externas':
          this.componenteActual = 'ExperienciasExternas';
          break;
        case 'datos_membresias':
          this.componenteActual = 'DatosMembresias';
          break;
      }
    },
    async finalizar() {
      const resp = await axios.get(`/escalafon/validaciones/${this.$state.validacion_id}/cv/finalizar`);
      if (resp.status === 200) {
        window.history.back();
      }
    },
    async observar() {
      const resp = await axios.get(`/escalafon/validaciones/${this.$state.validacion_id}/cv/observar`);
      if (resp.status === 200) {
        window.history.back();
      }
    },
    async actualizarObservacion(formulario, dato) {
      const resp = await axios.put(
        `/escalafon/validaciones/info_validacion/${this[formulario].id}/observar`,
        { ...dato }
      );
      if (resp.status === 200) {
        this[formulario].observacion = resp.data.observacion;
        if (dato.observacion !== null) {
          this.cambiarFormularioEstadoIncompleto(formulario);
        }
        else {
          return;
        }
      }
    }
  },
  getters: {
    async getHistorial() {
      const resp = await axios.get(`/escalafon/validaciones/${this.$state.validacion_id}/historial`);
      return resp.data;
    },
    async getExperienciasDocentes() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.experiencias_docentes.id}/info?formulario=experiencias_docentes`);
      return resp.data;
    },
    async getExperienciasCargos() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.experiencias_cargos.id}/info?formulario=experiencias_cargos`);
      return resp.data;
    },
    async getLicenciasProfesionales() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.licencias_profesionales.id}/info?formulario=licencias_profesionales`);
      return resp.data;
    },
    async getReconocimientosHonores() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.reconocimientos_honores.id}/info?formulario=reconocimientos_honores`);
      return resp.data;
    },
    async getActividadesInvestigaciones() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.actividades_investigaciones.id}/info?formulario=actividades_investigaciones`);
      return resp.data;
    },
    async getDatosPublicaciones() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.datos_publicaciones.id}/info?formulario=datos_publicaciones`);
      return resp.data;
    },
    async getMovilidadesAcademicas() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.movilidades_academicas.id}/info?formulario=movilidades_academicas`);
      return resp.data;
    },
    async getExperienciasExternas() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.experiencias_externas.id}/info?formulario=experiencias_externas`);
      return resp.data;
    },
    async getDatosMembresias() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.datos_membresias.id}/info?formulario=datos_membresias`);
      return resp.data;
    },
  },
});