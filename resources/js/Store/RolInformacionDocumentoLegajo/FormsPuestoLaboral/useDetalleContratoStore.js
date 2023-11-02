import { defineStore } from "pinia";

const useDetalleContratoStore = defineStore('detalle-contrato', {
  state: () => ({
    codigo: null,
    puesto_laboral: null,
    tipo_trabajador: null,
    dependencia_trabajador: null,
    ubicacion_trabajador: null,
    es_jefe: null,
  }),
  getters: {
    getDetalleContrato: (state) => {
      return state;
    }
  },
  actions: {
    async registrar() {

    }
  }
})


export { useDetalleContratoStore };

