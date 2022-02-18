<template>
  <div>
    <b-card no-body>
      <b-tabs card lazy>
        <b-tab title="Discapacidad Principal">
          <tabs-discapacidades 
            :persona_id="persona_id"
            :tipo_discapacidades="tipo_discapacidades" 
          @child-tabIndex="changeTabIndex">
          </tabs-discapacidades>
        </b-tab>
        <b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="'Discapacidad ' + i">
          <div class="row">
            <div class="col text-right mb-3">
              <b-button
                v-if="i == (tabs.length + discapacidades.length)"
                size="sm"
                variant="danger"
                @click="closeTab(i - discapacidades.length)"
              >Cerrar pestaña</b-button>
            </div>
          </div>
          <tabs-discapacidades 
            :tipo_discapacidades="tipo_discapacidades"
            :persona_id="persona_id"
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
  props: ["tipo_discapacidades"],
  components: {
     persona_id: Number,
     tipo_discapacidades: Array,
  },
  data() {
    return {
      tabs: [],
      tabCounter: 1,
      discapacidades: [],
    };
  },
  created() {
    
  },
  methods: {
    verNombreArchivo(event) {
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.discapacidadForm.status_doc =  true;
    },
    registrar(){
       var self = this;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      let formData = new FormData();
      formData.append("dicapacidad", this.files.file_doc);
      const json = JSON.stringify(this.discapacidadForm);
      formData.append("discapacidadForm", json);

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