<template>
  <div>
    <b-card no-body>
      <b-tabs card lazy>

        <b-tab title="Documento Principal">
          <tabs-documentos
            :info_documento="info_documento_principal"
            :persona_id="persona_id"
            :principal="true"
            @child-tabIndex="changeTabIndex"
          ></tabs-documentos>
        </b-tab>

        <b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="'Documento ' + i">
          <div class="row">
            <div class="col text-right mb-3">
              <b-button
                v-if="i == (tabs.length + documentos.length)"
                size="sm"
                variant="danger"
                @click="closeTab(i - documentos.length)"
              >Cerrar pestaña</b-button>
            </div>
          </div>
          <tabs-documentos
            :info_documento="info_documento_secundarios[i]"
            :persona_id="persona_id"
            :principal="false"
            @child-tabIndex="changeTabIndex"
          ></tabs-documentos>
        </b-tab>

        <template v-slot:tabs-end>
          <b-nav-item role="presentation" @click.prevent="newTab" href="#">
            Nuevo documento <b-icon icon="plus-square"></b-icon>
          </b-nav-item>
        </template>

      </b-tabs>
    </b-card>
  </div>
</template>

<script>
import TabsDocumentos from "./TabsDocumentos";

export default {
  name: "tabs-doc-identidades",
  components: {
    TabsDocumentos,
  },
  props: {
    persona_id: Number,
    info_documento_principal: Object,
    info_documento_secundarios: Array,
  },
  data() {
    return {
      tabs: [],
      tabCounter: 1,
      documentos: [],
    };
  },
  created() {
    for (let i = 0; i < this.info_documento_secundarios.length - 1; i++) this.tabs.push(this.tabCounter++);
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