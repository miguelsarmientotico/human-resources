import Vue from 'vue'
import Vuex from 'vuex'
Vue.use(Vuex)

export default new Vuex.Store({
  state: {
    show_sidebar: true,
    array_estado_menu: [false, false, false, false]
  },
  mutations: {
    SET_SHOW_SIDEBAR(state, show_sidebar) {
      state.show_sidebar = show_sidebar
    },    
    SET_ESTADO_MENU(state, array_estado_menu) {
      state.array_estado_menu = array_estado_menu
    },    
  },
  actions: {
    setShowSideBar({commit}, show_sidebar) {
      commit('SET_SHOW_SIDEBAR', show_sidebar)
    },  
    setEstadoMenu({commit}, array_estado_menu) {
      commit('SET_ESTADO_MENU', array_estado_menu)
    },    
  },
  getters: {
    getShowSideBar: state => {
      return state.show_sidebar;
    },    
    getEstadosMenu: state => {
      return state.array_estado_menu;
    },    
  },
  modules: {
  }
})
