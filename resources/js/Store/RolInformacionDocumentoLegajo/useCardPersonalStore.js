import { defineStore } from "pinia";

const useCardPersonalStore = defineStore('card-personal', {
  state: () => ({
    nombres: null,
    correo_institucional: null,
    nacionalidad: null,
    fecha_nacimiento: null,
    celular: null,
  }),
  getters: {
    getCardPersonal: (state) => {
      return state;
    }
  },
  actions: {
    async registrar() {

    }
  }
})


export { useCardPersonalStore };

