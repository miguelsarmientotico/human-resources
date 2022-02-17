<template>
  <div>
    <b-card no-body>
      <b-tabs card lazy>
        <b-tab title="Estudio Principal">
          <tabs-estudios 
            :grados="grados"
            :persona_id="persona_id"
            :institucion_id="institucion_id"
            @child-tabIndex="changeTabIndex">
          </tabs-estudios>
        </b-tab>
        <b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="'Estudio ' + i">
          <div class="row">
            <div class="col text-right mb-3">
              <b-button
                v-if="i == (tabs.length + estudio.length)"
                size="sm"
                variant="danger"
                @click="closeTab(i - estudio.length)"
              >Cerrar pestaña</b-button>
            </div>
          </div>
          <tabs-estudios 
            :grados="grados"
            :persona_id="persona_id"
            :institucion_id="institucion_id"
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
  props: {
    persona_id: Number,
    grados: Array,
    institucion_id: Array,
  },
  components: {
  TabsEstudios,
  },
  data() {
    return {
      tabs: [],
      tabCounter: 1,
      estudio: [],
    };
  },
  created() {
    
  },
  methods: {
    verNombreArchivo(event) {
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.estudioForm.status_doc =  true;
    },
    registrar(){
       var self = this;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      let formData = new FormData();
      formData.append("estudio", this.files.file_doc);
      const json = JSON.stringify(this.estudioForm);
      formData.append("estudioForm", json);

      axios
        .post("escalafon/subir-archivo", formData, config)
        .then(function (response) {
          console.log(response.data);
        })
        .catch((error) => {
          self.$forceUpdate();
          console.log("Error: " + error);
        });
    },
    actualizar() {
    },
    limpiar() {
    },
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