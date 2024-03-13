<template>
  <div>
    <b-card no-body>
      <b-alert v-if="this.observaciones!=null && this.observaciones.length > 3" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación: </b>{{ this.observaciones }} </b-alert>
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
    console.log("Tamaño de idioma primario",this.info_idiomas_principal_temp);
      console.log("Tamaño de idioma secundarios",this.info_idiomas_secundarios_temp);
    for (let i = 1; i < this.info_idiomas_secundarios_temp.length; i++){
      this.tabs.push(this.tabCounter++);
      this.titles[i] = this.info_idiomas_secundarios_temp[i].descripcion;
    }
  },
  computed: {
    actualizarLabelTab() {
        if(this.flag_update_label_idioma){
         this.emitirPadre();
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
  // watch:{
  //   actualizarLabelTab() {
  //     debugger;
      
  //   }
  // },
  methods: {
    emitirPadre(){
      this.$emit('registro-completado2');
    },
    eliminar(i) {
              this.$bvModal
                  .msgBoxConfirm("¿Estás seguro de querer eliminar este Idioma", {
                  title: "Eliminar Tics",
                  okVariant: "danger",
                  okTitle: "SI",
                  cancelTitle: "NO",
                  centered: true,
                  })
                  .then((value) => {
                  if (value) {           
                      axios
                      .post(route("trabajador.eliminar-idioma",this.info_idiomas_secundarios_temp[i].id))
                      .then((response) => {
                        this.flag_update_label_idioma = true;
                        // this.tabs.splice(i - 1, 1);
                        // this.tabCounter--;  
                        if((i+1)==this.info_idiomas_secundarios_temp.length)
                          this.closeTab(i);    
                        this.actualizarLabelTab();
                        
                      })
                      .catch((error) => {
                      this.$forceUpdate();
                      console.log("Error: " + error);
                      });
                  }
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
    eliminar(i) {
            this.$bvModal
                .msgBoxConfirm("¿Estás seguro de querer eliminar este Idioma", {
                title: "Eliminar Idioma",
                okVariant: "danger",
                okTitle: "SI",
                cancelTitle: "NO",
                centered: true,
                })
                .then((value) => {
                if (value) {
                     console.log("Objeto a Eliminar",this.info_idiomas_secundarios_temp[i].id)
                     
                     this.tabs.splice(i - 1, 1);
                     this.tabCounter--;                    
                    axios
                    .post(route("trabajador.eliminar-idioma",this.info_idiomas_secundarios_temp[i].id))
                    .then((response) => {
                      this.info_idiomas_secundarios_temp.splice(i, 1);
                      this.titles.splice(i, 1);
                      this.$forceUpdate();
                    //  var j = 0;
                    // response.data.listaOfimatica.forEach(element => {
                    //  this.ofimaticaForm[j].id =element.id;
                    //  this.ofimaticaForm[j].remove =false;
                    //   j++;
                    // });
                    // this.idx--;
                    // this.ofimaticaForm.splice(index, 1); 
                    this.show_mensaje(response.data.mensaje, response.data.status);
                    // this.$emit('eliminar-registro', response.data.listaOfimatica);
                    // this.$forceUpdate();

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
  },
};
</script>
<style scoped>
  ::v-deep nav-tabs .nav-link.active, .nav-tabs .nav-item.show .nav-link {
    font-weight: 1000 !important;
  }
</style>