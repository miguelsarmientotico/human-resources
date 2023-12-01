import { defineStore } from "pinia";

const usePuestoLaboralStore = defineStore('puesto-laboral', {
  state: () => ({
    codigo: null,
    puesto_laboral: null,
    tipo_trabajador: null,
    dependencia_trabajador: null,
    ubicacion_trabajador: null,
    es_jefe: null,
  }),
  getters: {
    getPuestoLaboral: (state) => {
      return state;
    }
  },
  actions: {
    async registrar() {

    }
  }
})


export { usePuestoLaboralStore };

