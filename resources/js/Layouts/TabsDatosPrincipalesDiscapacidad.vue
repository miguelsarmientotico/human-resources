<template>
  <div>
    <b-card no-body>
      <b-tabs card lazy>
        <b-tab :title="info_discapacidad_1 ? info_discapacidad_1.descripcion : 'Discapacidad 1'">
          <tabs-discapacidades 
            :info_discapacidad="info_discapacidad_1"
            :persona_id="persona_id"
            :rol="rol"
            @child-tabIndex="changeTabIndex">
          </tabs-discapacidades>
        </b-tab>

        <b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="titles.length > i ? titles[i] : 'Discapacidad ' + (i + 1)">
          <div class="row">
            <div class="col text-right mb-3">
              <b-button
                v-if="i >= info_discapacidades.length && tabs.length <= i"
                size="sm"
                variant="danger"
                @click="closeTab(i)"
              >Cerrar pestaña</b-button>
            </div>
          </div>
          <tabs-discapacidades 
            :info_discapacidad="info_discapacidad_data[i]"
            :persona_id="persona_id"
            :rol="rol"
            @child-tabIndex="changeTabIndex"
          ></tabs-discapacidades>
        </b-tab>

        <template v-slot:tabs-end>
          <b-nav-item role="presentation" @click.prevent="newTab" href="#">
            Nueva discapacidad <b-icon icon="plus-square"></b-icon>
          </b-nav-item>
        </template>

      </b-tabs>
    </b-card>
  </div>
</template>

<script>
import TabsDiscapacidades from "./TabsDiscapacidades";

export default {
  name: "tabs-datos-principales-discapacidad",
  props: {
     persona_id: Number,
     info_discapacidades: Array,
     rol: Number,
  },
  components: {
    TabsDiscapacidades,
  },
  data() {
    return {
      tabs: [],
      tabCounter: 1,
      info_discapacidad_1: null,
      info_discapacidad_data: [],
      titles: new Array(this.info_discapacidades.length),
    };
  },
  created() {
    console.log("info_discapacidades", this.info_discapacidades);
    for (let i = 1; i < this.info_discapacidades.length; i++){
      this.tabs.push(this.tabCounter++);
      this.titles[i] = this.info_discapacidades[i].descripcion;
    }
    if(this.info_discapacidades.length){
      this.info_discapacidad_1 = this.info_discapacidades[0];
      this.info_discapacidad_data = this.info_discapacidades.slice(0);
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