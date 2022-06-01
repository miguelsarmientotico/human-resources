<template>
  <div>
    <b-card no-body>
      <b-tabs card lazy>
        <b-tab :title="info_idioma_principal ? info_idioma_principal.descripcion : 'Idioma Principal'">
          <tabs-idiomas 
            :info_idioma="info_idioma_principal"
            :persona_id="persona_id"
            :principal="true" 
            :rol="rol"
            @child-tabIndex="changeTabIndex">
          </tabs-idiomas>
        </b-tab>
        <b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="titles.length > i ? titles[i] : 'Idioma ' + (i + 1)">
          <div class="row">
            <div class="col text-right mb-3">
              <b-button
                v-if="i >= info_idioma_secundarios.length && tabs.length <= i"
                size="sm"
                variant="danger"
                @click="closeTab(i)"
              >Cerrar pestaña</b-button>
            </div>
          </div>
          <tabs-idiomas 
            :info_idioma="info_idioma_secundarios[i]"
            :persona_id="persona_id"
            :principal="false" 
            :rol="rol"
            @child-tabIndex="changeTabIndex"
          ></tabs-idiomas>
        </b-tab>

        <template v-slot:tabs-end>
          <b-nav-item role="presentation" @click.prevent="newTab" href="#">
            Nuevo idioma <b-icon icon="plus-square"></b-icon>
          </b-nav-item>
        </template>

      </b-tabs>
    </b-card>
  </div>
</template>

<script>
import TabsIdiomas from "./TabsIdiomas";

export default {
  name: "tabs-datos-principales-idioma",
  components: {
    TabsIdiomas,
  },
  props: {
     persona_id: Number,
     info_idioma_principal: Object,
     info_idioma_secundarios: Array,
     rol: Number,
  },
  data() {
    return {
      tabs: [],
      titles: new Array(this.info_idioma_secundarios.length),
      tabCounter: 1,
    };
  },
  created() {
    for (let i = 1; i < this.info_idioma_secundarios.length; i++){
      this.tabs.push(this.tabCounter++);
      this.titles[i] = this.info_idioma_secundarios[i].descripcion;
    }
  },
  methods: {
    closeTab(x) {
      this.tabs.splice(x - 1, 1);
      this.tabCounter--;
    },
    newTab() {
      this.tabs.push(this.tabCounter++);
    },
    changeTabIndex: function (value) {
      this.$emit("child-tabIndex", value);
    },
  },
};
</script>
<style scoped>
  ::v-deep nav-tabs .nav-link.active, .nav-tabs .nav-item.show .nav-link {
    font-weight: 1000 !important;
  }
</style>