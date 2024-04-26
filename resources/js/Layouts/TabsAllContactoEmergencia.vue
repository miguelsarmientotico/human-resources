<template>
    <div>
      <b-card no-body>
        <!-- <b-alert v-if="this.observaciones != 'S/O'" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación: </b>{{ this.observaciones }} </b-alert> -->
        <b-alert v-if="this.observaciones!=null && this.observaciones.length > 3" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación: </b>{{ this.observaciones }} </b-alert>
        <b-tabs card lazy>
          <b-tab :title="'Contacto Emergencia Principal'">
            <TabsContactoEmergencia 
            :state="actualizarLabelTab"
            :info_tics="info_contancto_emergencia_principal_temp"
            :persona_id="persona_id"
            :principal="true" 
            :rol="rol"
            @child-tabIndex="changeTabIndex"
            @flag_update_label_tics="flag_update_label_tics=$event"
            @flag_is_escalafon="flag_is_escalafon=$event"
          ></TabsContactoEmergencia>
          </b-tab>
          <b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="titles.length > i ? titles[i] : 'Capacitación ' + (i + 1)">
            <div class="row">
              <div class="col text-right mb-3">
                <b-button
                  v-if="i >= info_contacto_emergencia_secundarios_temp.length && tabs.length <= i"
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
                <!-- @click="eliminar(input.id,i)" -->
              </div>
            </div>
            <TabsContactoEmergencia 
              :state="actualizarLabelTab"
              :info_tics="info_contacto_emergencia_secundarios_temp[i]"
              :persona_id="persona_id"
              :rol="rol"
              :principal="false" 
              @child-tabIndex="changeTabIndex"
              @flag_update_label_tics="flag_update_label_tics=$event"
              @flag_is_escalafon="flag_is_escalafon=$event"
            ></TabsContactoEmergencia>
          </b-tab>
  
          <template v-slot:tabs-end>
            <b-nav-item role="presentation" @click.prevent="newTab" href="#">
              Nuevo Contacto<b-icon icon="plus-square"></b-icon>
            </b-nav-item>
          </template>
  
        </b-tabs>
      </b-card>
    </div>
  </template>
  
  <script>
  import TabsContactoEmergencia from "./TabsContactoEmergencia";
  
  export default {
    name: "tabs-contacto-emergencia-principal",
    components: {
        TabsContactoEmergencia,
    },
    props: {
       persona_id: Number,
       info_contancto_emergencia_principal: Object,
       info_contacto_emergencia_secundarios: Array,
       rol: Number,
       info_contacto_emergencia_obs: Object,
    },
    data() {
      return {
        tabs: [],
        flag_update_label_tics:false,
        flag_is_escalafon:false,
        titles: new Array(this.info_contacto_emergencia_secundarios.length),
        tabCounter: 1,
        info_contancto_emergencia_principal_temp:null,
        info_contacto_emergencia_secundarios_temp:[],
        observaciones: null,
      };
    },
    created() {
  
      // if(this.info_idiomas_obs != null) this.observaciones = this.info_idiomas_obs.observacion;
      //debugger;
      if(this.info_contacto_emergencia_obs != null) this.observaciones = this.info_contacto_emergencia_obs.observacion;
      this.tabs=[];
      this.info_contancto_emergencia_principal_temp = this.info_contancto_emergencia_principal;
      this.info_contacto_emergencia_secundarios_temp = this.info_contacto_emergencia_secundarios;
      // console.log("Tamaño de tics primario",this.info_contancto_emergencia_principal_temp);
      // console.log("Tamaño de tics secundarios",this.info_contacto_emergencia_secundarios_temp);
      for (let i = 1; i < this.info_contacto_emergencia_secundarios_temp.length; i++){  
        this.tabs.push(this.tabCounter++);
        // console.log("aa",this.info_contacto_emergencia_secundarios_temp.length);
        // console.log("Ya Mira",this.tabCounter++);
        //this.titles[i] = this.info_contacto_emergencia_secundarios_temp[i].descripcion;
        this.titles[i] = this.info_contacto_emergencia_secundarios_temp[i].tipo_tics;
      }
    },
    computed: {
      actualizarLabelTab() {
        
        //   if(this.flag_update_label_tics){
        //     this.emitirPadre();
        //     try{
        //       axios
        //           .get(route("trabajador.actualizar_tics_general"))
        //           .then(element=> {

        //           console.log("Lista para actualizar Tics ",element);
        //           this.info_contacto_emergencia_secundarios_temp.length=0;
        //           this.titles.length = 0;
        //           this.info_contacto_emergencia_secundarios_temp = element.data.slice(0);
        //           this.info_contancto_emergencia_principal_temp = element.data[0];
        //           for (let i = 0; i < this.info_contacto_emergencia_secundarios_temp.length; i++){
        //             this.titles[i] = this.info_contacto_emergencia_secundarios_temp[i].tipo_tics;

        //           };
                  
        //       })
        //       .catch(error => {
        //         console.log(error);
        //       });
        //     }catch(error ) {
        //         console.log(error);
        //     }
        //  }
  
  
         this.flag_update_label_tics = false;
         this.flag_is_escalafon = false;
  
         return this.flag_update_label_tics;
      },
    },
    methods: {
      emitirPadre(){
        this.$emit('registro-completado2');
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
                  .msgBoxConfirm("¿Estás seguro de querer eliminar este Tics", {
                  title: "Eliminar Tics",
                  okVariant: "danger",
                  okTitle: "SI",
                  cancelTitle: "NO",
                  centered: true,
                  })
                  .then((value) => {
                  if (value) {
                       console.log("Objeto a Eliminar",this.info_contacto_emergencia_secundarios_temp[i].id)              
                      axios
                      .post(route("trabajador.eliminar-tics",this.info_contacto_emergencia_secundarios_temp[i].id))
                      .then((response) => {
                        this.flag_update_label_tics = true;
                        // this.tabs.splice(i - 1, 1);
                        // this.tabCounter--;  
                        if((i+1)==this.info_contacto_emergencia_secundarios_temp.length)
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