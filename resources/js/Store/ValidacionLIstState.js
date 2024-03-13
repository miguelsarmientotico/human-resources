import { defineStore } from "pinia";

const storeName = 'validacionListState';

let persistedState = null;
const storedValue = localStorage.getItem(storeName);

if(storedValue === 'undefined'){
  persistedState = null;
}
else{
  persistedState = JSON.parse(localStorage.getItem(storeName));
}

const initialState = persistedState || {
  formValidacionTipo: 'DATOS PERSONALES',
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
