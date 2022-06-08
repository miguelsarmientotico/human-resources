<template>
  <div>
    <b-card no-body>
      <b-tabs card lazy>

        <b-tab title="Cónyuge">
          <tabs-familia
            :info_familiar="info_conyugue"
            :tipo_familiar="1"
            :rol="rol"
            :persona_id="persona_id"
            @child-tabIndex="changeTabIndex">
          </tabs-familia>
        </b-tab>

        <b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="'Hijo ' + i">
          <div class="row">
            <div class="col text-right mb-3">
              <b-button
                v-if=" i >= info_hijos.length  && tabs.length <= i"
                size="sm"
                variant="danger"
                @click="closeTab(i)"
              >Cerrar pestaña</b-button>
            </div>
          </div>
          <tabs-familia 
            :info_familiar="info_hijos[i]"
            :tipo_familiar="2"
            :rol="rol"
            :persona_id="persona_id"
            @child-tabIndex="changeTabIndex"
          ></tabs-familia>
        </b-tab>

        <template v-slot:tabs-end>
          <b-nav-item role="presentation" @click.prevent="newTab" href="#">
            Añadir hijo/a <b-icon icon="plus-square"></b-icon>
          </b-nav-item>
        </template>

      </b-tabs>
    </b-card>
  </div>
</template>

<script>
import TabsFamilia from "./TabsFamilia";

export default {
  name: "tabs-familiares",
  components: {
    TabsFamilia,
  },
  props: {
    persona_id: Number,
    info_conyugue: Object,
    info_hijos: Array,
    rol: Number,
  },
  data() {
    return {
      tabs: [],
      tabCounter: 1,
    };
  },
  created() {
    for (let i = 0; i < this.info_hijos.length - 1; i++) this.tabs.push(this.tabCounter++);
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