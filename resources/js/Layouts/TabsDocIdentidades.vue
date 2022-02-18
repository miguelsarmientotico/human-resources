<template>
  <div>
    <b-card no-body>
      <b-tabs card lazy>

        <b-tab title="Documento Principal">
          <tabs-documentos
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
    tipo_documentos: Array,
  },
  data() {
    return {
      tabs: [],
      tabCounter: 1,
      documentos: [],
    };
  },
  methods: {
    closeTab(x) {
      this.tabs.splice(x - 1, 1);
      this.tabCounter--;
    },
    newTab() {
      this.tabs.push(this.tabCounter++);
    },
    /*getDocumentoss() {
      let me = this;

      axios
        .get(`parientes/${this.miembro.id}`)
        .then((response) => {
          me.documentos = response.data;
          me.tabCounter = me.documentos.length + 1;
        })
        .catch((error) => {
          console.log(error);
        });
    },*/
    changeTabIndex: function (value) {
      this.$emit("child-tabIndex", value);
    },
  },
};
</script>