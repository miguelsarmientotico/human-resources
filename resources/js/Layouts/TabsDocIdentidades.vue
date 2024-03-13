<template>
  <div>
    <b-card no-body>
      <b-alert v-if="this.observaciones != null && this.observaciones.length > 3 " show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación: </b>{{ this.observaciones }} </b-alert>
      <b-tabs card lazy>
        <b-tab :title="info_documento_principal_temp ? info_documento_principal_temp.descripcion : 'Documento Principal'">
          <tabs-documentos
            :state="actualizarLabelTab"
            :info_documento="info_documento_principal_temp"
            :persona_id="persona_id"
            :rol="rol"
            :principal="true"
            @child-tabIndex="changeTabIndex"
            @flag_update_label_documento="flag_update_label_documento=$event"
            @flag_is_escalafon="flag_is_escalafon=$event"
            @flag_doc_llenos="flag_doc_llenos=$event"
            
          ></tabs-documentos>
        </b-tab>

        <b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="titles.length > i ? titles[i] : 'Documento ' + (i + 1)">
          <div class="row">
            <div class="col text-right mb-3">
              <b-button
                v-if="i >= info_documento_secundarios_temp.length && tabs.length <= i"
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
          <tabs-documentos
            :state="actualizarLabelTab"
            :info_documento="info_documento_secundarios_temp[i]"
            :persona_id="persona_id"
            :rol="rol"
            :principal="false"
            @child-tabIndex="changeTabIndex"
            @flag_update_label_documento="flag_update_label_documento=$event"
            @flag_is_escalafon="flag_is_escalafon=$event"
            @flag_doc_llenos="flag_doc_llenos=$event"
          ></tabs-documentos>
        </b-tab>
       
          <template v-slot:tabs-end>
                <b-nav-item 
                  role="presentation" 
                  @click.prevent="newTab" 
                  href="#" 
                  v-show="!flag_doc_llenos"
                  v-b-tooltip.hover title="Agrega otro documento de Identidad"
                >
                Nuevo documento<b-icon icon="plus-square"></b-icon>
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
    rol: Number,
    info_documentos_obs: Object,
  },
  data() {
    return {
      tabs: [],
      flag_update_label_documento:false,
      flag_is_escalafon:false,
      titles: new Array(this.info_documento_secundarios.length),
      tabCounter: 1,
      info_documento_principal_temp:null,
      flag_doc_llenos:false,
      info_documento_secundarios_temp:[],
      observaciones: "",
    };
  },
  created() {
    if(this.info_documentos_obs != null) this.observaciones = this.info_documentos_obs.observacion;

    this.info_documento_principal_temp= this.info_documento_principal;
    this.info_documento_secundarios_temp = this.info_documento_secundarios;
    for (let i = 1; i < this.info_documento_secundarios_temp.length; i++){
      this.tabs.push(this.tabCounter++);
      this.titles[i] = this.info_documento_secundarios_temp[i].descripcion;
    }
  },
  computed: {
    actualizarLabelTab() {
        this.$emit('registro-completado2');
        if(this.flag_update_label_documento){
          //this.$emit('registro-completado', { arreglo: this.tabs, numero: 1 , objeto:this.info_documento_principal_temp ,tipo:0});
          try{
            axios
                .get(route("trabajador.actualizar_documentos_general"))
                .then(element=> {

                this.info_documento_principal_temp = null;
                this.info_documento_secundarios_temp.length=0;
        
                this.titles.length = 0;
                this.info_documento_principal_temp = element.data[0];
                this.info_documento_secundarios_temp = element.data.slice(0);
                for (let i = 1; i < this.info_documento_secundarios_temp.length; i++){
                  this.titles[i] = this.info_documento_secundarios_temp[i].descripcion;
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
                .get(route("escalafon.actualizar_documentos_general"))
                .then(element=> {

                this.info_documento_principal_temp = null;
                this.info_documento_secundarios_temp.length=0;
        
                this.titles.length = 0;
                this.info_documento_principal_temp = element.data[0];
                this.info_documento_secundarios_temp = element.data.slice(0);
                for (let i = 1; i < this.info_documento_secundarios_temp.length; i++){
                  this.titles[i] = this.info_documento_secundarios_temp[i].descripcion;
                }
            })
            .catch(error => {
              console.log(error);
            });
          }catch(error ) {
              console.log(error);
          }
       
        }
       this.flag_update_label_documento = false;
       this.flag_is_escalafon = false;
       
       return this.flag_update_label_documento;
    },
  },
  methods: {
    eliminar(i) {
              this.$bvModal
                  .msgBoxConfirm("¿Estás seguro de querer eliminar este Documento", {
                  title: "Eliminar Tics",
                  okVariant: "danger",
                  okTitle: "SI",
                  cancelTitle: "NO",
                  centered: true,
                  })
                  .then((value) => {
                  if (value) {
                                 
                      axios
                      .post(route("trabajador.eliminar-documento",this.info_documento_secundarios_temp[i].id))
                      .then((response) => {
                          this.flag_update_label_documento = true;
                          if((i+1)==this.info_documento_secundarios_temp.length)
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
    closeTab(x) {
      this.tabs.splice(x - 1, 1);
      this.tabCounter--;
    },
    newTab() {
      this.tabs.push(this.tabCounter++);
    },
    changeTabIndex: function (value) {
      // console.log("aaa");
      this.$emit("child-tabIndex", value);
    },
  }

};
</script>