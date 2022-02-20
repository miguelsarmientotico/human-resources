<template>
  <div>
    <b-card no-body>
      <b-tabs card lazy>
        <b-tab title="Cónyuge">
          <tabs-familia 
            @child-tabIndex="changeTabIndex">
          </tabs-familia>
        </b-tab>
        <b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="'Hijo ' + i">
          <div class="row">
            <div class="col text-right mb-3">
              <b-button
                v-if="i == (tabs.length + familia.length)"
                size="sm"
                variant="danger"
                @click="closeTab(i - familia.length)"
              >Cerrar pestaña</b-button>
            </div>
          </div>
          <tabs-familia 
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
  props: {
  },
  components: {
    TabsFamilia,
  },
  data() {
    return {
      tabs: [],
      tabCounter: 1,
      familia: [],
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