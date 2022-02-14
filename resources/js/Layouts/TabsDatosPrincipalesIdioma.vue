<template>
  <div>
    <b-card no-body>
      <b-tabs card lazy>
        <b-tab title="Idioma Principal y/o Nativo">
          <tabs-idiomas :idiomas="idiomas" @child-tabIndex="changeTabIndex"></tabs-idiomas>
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
          <tabs-idiomas :idiomas="idiomas"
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
  props: ["idiomas"],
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
    verNombreArchivo(event) {
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.idiomaForm.status_doc =  true;
    },
    registrar(){
       var self = this;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      let formData = new FormData();
      formData.append("idioma", this.files.file_doc);
      const json = JSON.stringify(this.idiomaForm);
      formData.append("idiomaForm", json);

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