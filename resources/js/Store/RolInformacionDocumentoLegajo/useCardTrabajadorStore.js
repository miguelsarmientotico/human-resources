import { defineStore } from "pinia";

const useCardTrabajadorStore = defineStore('card-trabajador', {
  state: () => ({
    codigo: null,
    estado: null,
    tipo_trabajador: null,
    condicion_trabajador: null,
    categoria_trabajador: null,
    dependencia_trabajador: null,
    ubicacion_trabajador: null,
    es_jefe: false,
  }),
  getters: {
    getCardTrabajador: (state) => {
      return state;
    }
  },
  actions: {
    async registrar() {

    }
  }
})


export { useCardTrabajadorStore };

