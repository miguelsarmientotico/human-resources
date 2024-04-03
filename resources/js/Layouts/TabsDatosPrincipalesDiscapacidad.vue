<template>
  <div>
    <b-card no-body>
    <b-alert v-if="this.observaciones != null && this.observaciones.length > 3 " show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación: </b>{{ this.observaciones }} </b-alert>
      <b-tabs card lazy>
        <b-tab :title="info_discapacidad_1 ? info_discapacidad_1.descripcion : 'Discapacidad 1'">
          <tabs-discapacidades 
            :state="actualizarLabelTab"
            :info_discapacidad="info_discapacidad_1"
            :persona_id="persona_id"
            :rol="rol"
            @child-tabIndex="changeTabIndex"
            @flag_update_label_discapacidad="flag_update_label_discapacidad=$event"
            @flag_is_escalafon="flag_is_escalafon=$event"
            >
          </tabs-discapacidades>
        </b-tab>

        <b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="titles.length > i ? titles[i] : 'Discapacidad ' + (i + 1)">
          <div class="row">
            <div class="col text-right mb-3">
              <b-button 
                v-if="i >= info_discapacidades.length && tabs.length <= i && titles[i]==null"
                size="sm"
                variant="danger"
                @click="closeTab(i)"
              >Cerrar pestaña</b-button>
              <b-button v-if="titles[i]!=null"
                  variant="danger"
                  size="sm"
                  title="Eliminar"
                  @click="eliminar(i)"
                >
                <b-icon icon="trash"></b-icon>
            </b-button>
            </div>
          </div>
          <tabs-discapacidades 
            :state="actualizarLabelTab"
            :info_discapacidad="info_discapacidad_data[i]"
            :persona_id="persona_id"
            :rol="rol"
            @child-tabIndex="changeTabIndex"
            @flag_update_label_discapacidad="flag_update_label_discapacidad=$event"
            @flag_is_escalafon="flag_is_escalafon=$event"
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
     info_discapacidades_obs: Object,
  },
  components: {
    TabsDiscapacidades,
  },
  data() {
    return {
      tabs: [],
      flag_update_label_discapacidad:false,
      flag_is_escalafon:false,
      tabCounter: 1,
      info_discapacidad_1: null,
      info_discapacidad_data: [],
      info_discapacidad_temp:[],
      titles: new Array(this.info_discapacidades.length),
      observaciones: "S/O",
    };
  },
  created() {
    
    if(this.info_discapacidades_obs != null) this.observaciones = this.info_discapacidades_obs.observacion;
    //console.log("info_discapacidades", this.info_discapacidades);
    this.info_discapacidad_temp= this.info_discapacidades;
    console.log("Las discapacidades",this.info_discapacidad_temp);
    // this.info_discapacidad_secundarios_temp = this.info_documento_secundarios;
    for (let i = 1; i < this.info_discapacidad_temp.length; i++){
      this.tabs.push(this.tabCounter++);
      this.titles[i] = this.info_discapacidad_temp[i].descripcion;
    }
    if(this.info_discapacidad_temp.length){
      this.info_discapacidad_1 = this.info_discapacidad_temp[0];
      this.info_discapacidad_data = this.info_discapacidad_temp.slice(0);
    }
  },
  computed: {
    actualizarLabelTab() {
        if(this.flag_update_label_discapacidad){
          this.$emit('registro-completado2');
          try{
            axios
                .get(route("trabajador.actualizar_discapacidades_general"))
                .then(element=> {
                this.info_discapacidad_temp.length = 0;
                this.info_discapacidad_1 = null;
                this.info_discapacidad_data.length = 0;
        
                this.titles.length = 0;
                // this.tabCounter = 1;
                this.info_discapacidad_1= element.data[0];
                this.info_discapacidad_data = element.data.slice(0);
                for (let i = 1; i < this.info_discapacidad_data.length; i++){
                    // this.tabs.push(this.tabCounter++);
                    this.titles[i] = this.info_discapacidad_data[i].descripcion;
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
                .get(route("escalafon.actualizar_discapacidades_general"))
                .then(element=> {
                this.info_discapacidad_temp.length = 0;
                this.info_discapacidad_1 = null;
                this.info_discapacidad_data.length = 0;
        
                this.titles.length = 0;
                // this.tabCounter = 1;
                this.info_discapacidad_1= element.data[0];
                this.info_discapacidad_data = element.data.slice(0);
                for (let i = 1; i < this.info_discapacidad_data.length; i++){
                    // this.tabs.push(this.tabCounter++);
                    this.titles[i] = this.info_discapacidad_data[i].descripcion;
                }
            })
            .catch(error => {
              console.log(error);
            });
        }catch(error ) {
              console.log(error);
        }
       }
       this.flag_update_label_discapacidad = false;
       this.flag_is_escalafon = false;
       
       return this.flag_update_label_discapacidad;
    },
  },
  methods: {
    eliminar(i) {
              this.$bvModal
                  .msgBoxConfirm("¿Estás seguro de querer eliminar este Capacitación", {
                  title: "Eliminar Capacitación",
                  okVariant: "danger",
                  okTitle: "SI",
                  cancelTitle: "NO",
                  centered: true,
                  })
                  .then((value) => {
                  if (value) {
                                  
                      axios
                      .post(route("trabajador.eliminar-discapacidad",this.info_discapacidad_data[i].id))
                      .then((response) => {
                        this.flag_update_label_discapacidad = true;
                        // this.tabs.splice(i - 1, 1);
                        // this.tabCounter--; 
                        //this.info_idiomas_secundarios_temp.splice(i, 1);
                        
                        if((i+1)==this.info_discapacidad_data.length){
                          this.closeTab(i);  
                        } 
                        this.actualizarLabelTab();
                        this.show_mensaje(response.data.mensaje, response.data.status);
                        this.$forceUpdate(); 
                      })
                      .catch((error) => {
                        this.$forceUpdate();
                        console.log("Error: " + error);
                      });
                  }
                  });
    },

    show_mensaje(mensaje, status) {
              const h = this.$createElement;
              const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [mensaje]);
              const vNodesTitle = h(
                "div",
                { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
                [h("strong", { class: "mr-2" }, "Mensaje:")]
              );
              this.$bvToast.toast([vNodesMsg], {
                title: [vNodesTitle],
                solid: true,
                variant: status ? "success" : "danger",
              });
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