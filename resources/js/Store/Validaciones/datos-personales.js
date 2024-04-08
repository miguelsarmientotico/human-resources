import { defineStore } from 'pinia';
import axios from 'axios';

export const useValidacionDatosPersonalesStore = defineStore('validacion-datos-personales', {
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
    datos_personales: {
      id: null,
      observacion: null,
      estado: null,
    },
    documentos_identidad: {
      id: null,
      observacion: null,
      estado: null,
    },
    idiomas_discapacidades: {
      id: null,
      observacion: null,
      estado: null,
    },
    estudios_realizados: {
      id: null,
      observacion: null,
      estado: null,
    },
    grados_academicos: {
      id: null,
      observacion: null,
      estado: null,
    },
    datos_familiares: {
      id: null,
      observacion: null,
      estado: null,
    },
    datos_vacunaciones: {
      id: null,
      observacion: null,
      estado: null,
    },
    datos_capacitaciones: {
      id: null,
      observacion: null,
      estado: null,
    },
    datos_anexos: {
      id: null,
      observacion: null,
      estado: null,
    },
    datos_direcciones: {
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

        const response = await axios.get(`/escalafon/validaciones/${validacion_id}/datos_personales/estados`);
        console.log('resspspspspsp', response.data);
        const {
          datos_personales,
          documentos_identidad,
          idiomas_discapacidades,
          estudios_realizados,
          estudios_academicos,
          datos_familiares,
          datos_vacunaciones,
          anexos,
          capacitaciones,
          datos_ubicacion,
        } = response.data;

        this.datos_personales = datos_personales;
        this.documentos_identidad = documentos_identidad;
        this.idiomas_discapacidades = idiomas_discapacidades;
        this.estudios_realizados = estudios_realizados;
        this.grados_academicos = estudios_academicos;
        this.datos_familiares = datos_familiares;
        this.datos_vacunaciones = datos_vacunaciones;
        this.datos_capacitaciones = capacitaciones;
        this.datos_anexos = anexos;
        this.datos_direcciones = datos_ubicacion;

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
        case 'datos_personales':
          this.componenteActual = 'DatosPersonales';
          break;
        case 'documentos_identidad':
          this.componenteActual = 'DocumentosIdentidad';
          break;
        case 'idiomas_discapacidades':
          this.componenteActual = 'IdiomasDiscapacidades';
          break;
        case 'estudios_realizados':
          this.componenteActual = 'EstudiosRealizados';
          break;
        case 'grados_academicos':
          this.componenteActual = 'GradosAcademicos';
          break;
        case 'datos_familiares':
          this.componenteActual = 'DatosFamiliares';
          break;
        case 'datos_vacunaciones':
          this.componenteActual = 'DatosVacunaciones';
          break;
        case 'datos_capacitaciones':
          this.componenteActual = 'DatosCapacitaciones';
          break;
        case 'datos_anexos':
          this.componenteActual = 'DatosAnexos';
          break;
        case 'datos_direcciones':
          this.componenteActual = 'DatosDirecciones';
          break;
      }
    },
    async finalizar() {
      const resp = await axios.get(`/escalafon/validaciones/${this.$state.validacion_id}/datos_personales/finalizar`);
      return resp;
      if (resp.status === 200) {
        window.history.back();
      }
    },
    async observar() {
      const resp = await axios.get(`/escalafon/validaciones/${this.$state.validacion_id}/datos_personales/observar`);
      return resp;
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
    async getDatosPersonales() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.datos_personales.id}/info?formulario=datos_personales`);
      return resp.data;
    },
    async getDocumentosIdentidad() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.documentos_identidad.id}/info?formulario=documento_identidades`);
      return resp.data;
    },
    async getIdiomasDiscapacidad() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.idiomas_discapacidades.id}/info?formulario=idioma_discapacidades`);
      return resp.data;
    },
    async getEstudiosRealizados() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.estudios_realizados.id}/info?formulario=estudios_realizados`);
      return resp.data;
    },
    async getGradosAcademicos() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.grados_academicos.id}/info?formulario=grados_academicos`);
      return resp.data;
    },
    async getDatosFamiliares() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.datos_familiares.id}/info?formulario=datos_familiares`);
      return resp.data;
    },
    async getDatosVacunaciones() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.datos_vacunaciones.id}/info?formulario=datos_vacunaciones`);
      return resp.data;
    },
    async getDatosCapacitaciones() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.datos_capacitaciones.id}/info?formulario=datos_capacitaciones`);
      return resp.data;
    },
    async getDatosAnexos() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.datos_anexos.id}/info?formulario=datos_anexos`);
      return resp.data;
    },
    async getDatosDirecciones() {
      const resp = await axios.get(`/escalafon/validaciones/info_validacion/${this.$state.datos_direcciones.id}/info?formulario=datos_direcciones`);
      return resp.data;
    },
  },
});