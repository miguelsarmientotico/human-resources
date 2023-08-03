import { defineStore } from "pinia";

export const useAdminNavStore = defineStore('admin-nav', {
  state: () => ({path:[], tab: null, subtab: null, index: null}),
  getters: {
    getPath: (state) => state.path,
    getTab: (state) => state.tab,
    getSubtab: (state) => state.subtab,
    getIndex: (state) => state.index,
  },
  actions: {
    addPath(path){
      console.log('pathpath',path);
      this.path = [...path];
    },
    updateTab(tab){
      this.tab = tab;
      this.subtab = null;
      this.index = null;
      console.log('tab',this.tab);
      console.log('subtab',this.subtab);
    },
    updateSubtab(subtab){
      this.subtab = subtab;
      console.log('tab',this.tab);
      console.log('subtab',this.subtab);
    },
    updateIndex(index){
      this.index = index;
      console.log('tab',this.tab);
      console.log('subtab',this.subtab);
    },
  },
})
