<template>
  <div>
    <b-card no-body>
      <b-tabs card lazy>
        <b-tab :title="info_estudio_1 ? info_estudio_1.escuela_grado : 'Estudio 1'">
          <tabs-estudios 
            :info_estudio="info_estudio_1"
            :persona_id="persona_id"
            :rol="rol"
            @child-tabIndex="changeTabIndex">
          </tabs-estudios>
        </b-tab>

        <b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="titles.length > i ? titles[i] : 'Estudio '+ (i + 1)">
          <div class="row">
            <div class="col text-right mb-3">
              <b-button
                v-if="i >= info_estudios.length && tabs.length <= i"
                size="sm"
                variant="danger"
                @click="closeTab(i)"
              >Cerrar pestaña</b-button>
            </div>
          </div>
          <tabs-estudios 
            :info_estudio="info_estudio_data[i]"
            :persona_id="persona_id"
            :rol="rol"
            @child-tabIndex="changeTabIndex"
          ></tabs-estudios>
        </b-tab>

        <template v-slot:tabs-end>
          <b-nav-item role="presentation" @click.prevent="newTab" href="#">
            Nuevo estudio <b-icon icon="plus-square"></b-icon>
          </b-nav-item>
        </template>

      </b-tabs>
    </b-card>
  </div>
</template>

<script>
import TabsEstudios from "./TabsEstudios";

export default {
  name: "tabs-estudios-realizado",
  components: {
    TabsEstudios,
  },
  props: {
    persona_id: Number,
    info_estudios: Array,
    rol: Number,
  },
  data() {
    return {
      tabs: [],
      tabCounter: 1,
      info_estudio_1: null,
      info_estudio_data: [],
      titles: new Array(this.info_estudios.length),
    };
  },
  created() {
    for (let i = 1; i < this.info_estudios.length; i++) {
      this.tabs.push(this.tabCounter++);
      this.titles[i] = this.info_estudios[i].escuela_grado;
    }

    if(this.info_estudios.length){
      this.info_estudio_1 = this.info_estudios[0];
      this.info_estudio_data = this.info_estudios.slice(0);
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