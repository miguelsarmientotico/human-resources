<template>
  <div>
    <b-card no-body>
      <b-tabs card lazy>
        <b-tab title="Idioma Principal y/o Nativo">
          <tabs-idiomas 
            :idiomas="idiomas"
            :principal="true" 
            :persona_id="persona_id"
            @child-tabIndex="changeTabIndex">
          </tabs-idiomas>
        </b-tab>
        <b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="'Idioma ' + i">
          <div class="row">
            <div class="col text-right mb-3">
              <b-button
                v-if="i == (tabs.length + idioma.length)"
                size="sm"
                variant="danger"
                @click="closeTab(i - idioma.length)"
              >Cerrar pestaña</b-button>
            </div>
          </div>
          <tabs-idiomas 
            :idiomas="idiomas"
            :principal="false" 
            :persona_id="persona_id"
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
  props: {
     persona_id: Number,
     idiomas: Array,
  },
  components: {
    TabsIdiomas,
  },
  data() {
    return {
      tabs: [],
      tabCounter: 1,
      idioma: [],
    };
  },
  created() {
    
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