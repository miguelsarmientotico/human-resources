<template>
    <div>
      <b-card no-body>
        <b-alert v-if="this.observaciones != 'S/O'" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación: </b>{{ this.observaciones }} </b-alert>
        <b-tabs card lazy>
          <b-tab :title="info_estudio_1 ? info_estudio_1.escuela_grado : 'Estudio 1'">
            <tabs-grados-estudios 
              :state="actualizarLabelTab"
              :info_estudio="info_estudio_1"
              :persona_id="persona_id"
              :institucion_ubigeos="institucion_ubigeos[0]"
              :rol="rol"
              @child-tabIndex="changeTabIndex"
              @flag_update_label_estudio="flag_update_label_estudio=$event"
              @flag_is_escalafon="flag_is_escalafon=$event"
              >
            </tabs-grados-estudios>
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
            <tabs-grados-estudios 
              :state="actualizarLabelTab"
              :info_estudio="info_estudio_data[i]"
              :persona_id="persona_id"
              :institucion_ubigeos="institucion_ubigeos[i]"
              :rol="rol"
              @child-tabIndex="changeTabIndex"
              @flag_update_label_estudio="flag_update_label_estudio=$event"
              @flag_is_escalafon="flag_is_escalafon=$event"
            ></tabs-grados-estudios>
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
  import TabsGradosEstudios from "./TabsGradosEstudios";
  
  export default {
    name: "tabs-grados-estudios-realizado",
    components: {
        TabsGradosEstudios,
    },
    props: {
      persona_id: Number,
      info_estudios: Array,
      institucion_ubigeos: Array,
      rol: Number,
      info_grado_estudios_obs: Object,
    },
    data() {
      return {
        tabs: [],
        flag_update_label_estudio:false,
        flag_is_escalafon:false,
        tabCounter: 1,
        info_estudio_1: null,
        info_estudio_data: [],
        info_estudio_temp:[],
        titles: new Array(this.info_estudios.length),
        observaciones: "S/O",
      };
    },
    created() {
      if(this.info_grado_estudios_obs != null) this.observaciones = this.info_grado_estudios_obs.observacion;
      this.info_estudio_temp = this.info_estudios;
      for (let i = 1; i < this.info_estudio_temp.length; i++) {
        this.tabs.push(this.tabCounter++);
        this.titles[i] = this.info_estudio_temp[i].escuela_grado;
      }
  
      if(this.info_estudio_temp.length){
        this.info_estudio_1 = this.info_estudio_temp[0];
        this.info_estudio_data = this.info_estudio_temp.slice(0);
      }
    },
    computed: {
      actualizarLabelTab() {
          if(this.flag_update_label_estudio){
            try{
              axios
                  .get(route("trabajador.actualizar_grado_estudios_general"))
                  .then(element=> {
                  this.info_estudio_temp.length = 0;
                  this.info_estudio_1 = null;
                  this.info_estudio_data.length = 0;
          
                  this.titles.length = 0;
                  // this.tabCounter = 1;
                  this.info_estudio_1= element.data[0];
                  this.info_estudio_data = element.data.slice(0);
                  for (let i = 1; i < this.info_estudio_data.length; i++){
                      // this.tabs.push(this.tabCounter++);
                      this.titles[i] = this.info_estudio_data[i].escuela_grado;
                  }
                  // for (let i = 1; i < this.info_documento_secundarios_temp.length; i++){
                  //   this.titles[i] = this.info_documento_secundarios_temp[i].descripcion;
                  // }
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
                  .get(route("escalafon.actualizar_estudios_academicos_general"))
                  .then(element=> {
                  this.info_estudio_temp.length = 0;
                  this.info_estudio_1 = null;
                  this.info_estudio_data.length = 0;        
                  this.titles.length = 0;
                  this.info_estudio_1= element.data[0];
                  this.info_estudio_data = element.data.slice(0);
                  for (let i = 1; i < this.info_estudio_data.length; i++){
                      // this.tabs.push(this.tabCounter++);
                      this.titles[i] = this.info_estudio_data[i].escuela_grado;
                  }
                })
                .catch(error => {
                  console.log(error);
                });
            }catch(error ) {
                  console.log(error);
            }
          }
         this.flag_update_label_estudio = false;
         this.flag_is_escalafon = false;
         
         return this.flag_update_label_estudio;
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