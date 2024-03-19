import { defineStore } from "pinia";

const initialState = {
  
};

export const useValidacionListStateStore = defineStore('validacion-list-state', {
  state: () => initialState,
  getters: {
    getFormValidacionTipo: (state) => state.formValidacionTipo,
  },
  actions: {
    updateFormValidacionTipo(formValidacionTipo) {
      this.formValidacionTipo = formValidacionTipo;
      localStorage.setItem(storeName, JSON.stringify(this.$state));
    },
  },
});
