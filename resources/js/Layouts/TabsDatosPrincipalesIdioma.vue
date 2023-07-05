<template>
  <div>
    <b-card no-body>
      <b-alert v-if="this.observaciones != 'S/O'" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación: </b>{{ this.observaciones }} </b-alert>
      <b-tabs card lazy>
        <b-tab :title="info_idiomas_principal_temp ? info_idiomas_principal_temp.descripcion : 'Idioma Principal'">
          <tabs-idiomas 
            :state="actualizarLabelTab"
            :info_idioma="info_idiomas_principal_temp"
            :persona_id="persona_id"
            :principal="true" 
            :rol="rol"
            @child-tabIndex="changeTabIndex"
            @flag_update_label_idioma="flag_update_label_idioma=$event"
            @flag_is_escalafon="flag_is_escalafon=$event"
            >
          </tabs-idiomas>
        </b-tab>
        <b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="titles.length > i ? titles[i] : 'Idioma ' + (i + 1)">
          <div class="row">
            <div class="col text-right mb-3">
              <b-button
                v-if="i >= info_idiomas_secundarios_temp.length && tabs.length <= i"
                size="sm"
                variant="danger"
                @click="closeTab(i)"
              >Cerrar pestaña</b-button>
            </div>
          </div>
          <tabs-idiomas 
            :state="actualizarLabelTab"
            :info_idioma="info_idiomas_secundarios_temp[i]"
            :persona_id="persona_id"
            :principal="false" 
            :rol="rol"
            @child-tabIndex="changeTabIndex"
            @flag_update_label_idioma="flag_update_label_idioma=$event"
            @flag_is_escalafon="flag_is_escalafon=$event"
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
  components: {
    TabsIdiomas,
  },
  props: {
     persona_id: Number,
     info_idioma_principal: Object,
     info_idioma_secundarios: Array,
     rol: Number,
     info_idiomas_obs: Object,
  },
  data() {
    return {
      tabs: [],
      flag_update_label_idioma:false,
      flag_is_escalafon:false,
      titles: new Array(this.info_idioma_secundarios.length),
      tabCounter: 1,
      info_idiomas_principal_temp:null,
      info_idiomas_secundarios_temp:[],
      observaciones: "S/O",
    };
  },
  created() {
    if(this.info_idiomas_obs != null) this.observaciones = this.info_idiomas_obs.observacion;
    this.info_idiomas_principal_temp = this.info_idioma_principal;
    this.info_idiomas_secundarios_temp = this.info_idioma_secundarios;
    for (let i = 1; i < this.info_idiomas_secundarios_temp.length; i++){
      this.tabs.push(this.tabCounter++);
      this.titles[i] = this.info_idiomas_secundarios_temp[i].descripcion;
    }
  },
  computed: {
    actualizarLabelTab() {
        if(this.flag_update_label_idioma){
          try{
            axios
                .get(route("trabajador.actualizar_idiomas_general"))
                .then(element=> {
                // console.log("estoy aqui "+element);
                this.info_idiomas_principal_temp = null;
                this.info_idiomas_secundarios_temp.length=0;
        
                this.titles.length = 0;
                this.info_idiomas_principal_temp = element.data[0];
                this.info_idiomas_secundarios_temp = element.data.slice(0);
                for (let i = 1; i < this.info_idiomas_secundarios_temp.length; i++){
                  this.titles[i] = this.info_idiomas_secundarios_temp[i].descripcion;
                }
            })
            .catch(error => {
              console.log(error);
            });
          }catch(error ) {
              console.log(error);
          }
       }

       if(this.flag_is_escalafon){
          try{
            axios
                .get(route("escalafon.actualizar_idiomas_general"))
                .then(element=> {
                // console.log("estoy aqui "+element);
                this.info_idiomas_principal_temp = null;
                this.info_idiomas_secundarios_temp.length=0;
        
                this.titles.length = 0;
                this.info_idiomas_principal_temp = element.data[0];
                this.info_idiomas_secundarios_temp = element.data.slice(0);
                for (let i = 1; i < this.info_idiomas_secundarios_temp.length; i++){
                  this.titles[i] = this.info_idiomas_secundarios_temp[i].descripcion;
                }
            })
            .catch(error => {
              console.log(error);
            });
          }catch(error ) {
              console.log(error);
          }
       }

       this.flag_update_label_idioma = false;
       this.flag_is_escalafon = false;

       return this.flag_update_label_idioma;
    },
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