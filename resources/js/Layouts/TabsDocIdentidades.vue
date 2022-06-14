<template>
  <div>
    <b-card no-body>
      <b-tabs card lazy>

        <b-tab :title="info_documento_principal ? info_documento_principal.descripcion : 'Documento Principal'">
          <tabs-documentos
            :state="changeState"
            :info_documento="info_documento_principal"
            :persona_id="persona_id"
            :rol="rol"
            :principal="true"
            @child-tabIndex="changeTabIndex"
            @state2="state2=$event"
          ></tabs-documentos>
        </b-tab>

        <b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="titles.length > i ? titles[i] : 'Documento ' + (i + 1)">
          <div class="row">
            <div class="col text-right mb-3">
              <b-button
                v-if="i >= info_documento_secundarios.length && tabs.length <= i"
                size="sm"
                variant="danger"
                @click="closeTab(i)"
              >Cerrar pestaña</b-button>
            </div>
          </div>
          <tabs-documentos
            :state="changeState"
            :info_documento="info_documento_secundarios[i]"
            :persona_id="persona_id"
            :rol="rol"
            :principal="false"
            @child-tabIndex="changeTabIndex"
            @state2="state2=$event"
            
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
    info_documento_principal: Object,
    info_documento_secundarios: Array,
    rol: Number,
  },
  data() {
    return {
      tabs: [],
      state2:false,
      titles: new Array(this.info_documento_secundarios.length),
      tabCounter: 1,
      // info_documento_principal: null,
      // info_documento_secundarios: [],
    };
  },
  created() {

    for (let i = 1; i < this.info_documento_secundarios.length; i++){
      this.tabs.push(this.tabCounter++);
      this.titles[i] = this.info_documento_secundarios[i].descripcion;
    }
  },
  // beforeUpdate() {
  //   console.log(console.log("aaa88",this.state2));
  // },
  computed: {
    changeState () {
      // `this` apunta a la instancia vm
        if(this.state2){
                axios
          .get(route("trabajador.actualizar_documentos_general"))
          .then(element=> {
              // this.info_documento_secundarios=[];
              this.documentoSecundario = null;
              this.documentoPrimario = null;
              this.titles.length = 0;
              this.info_documento_principal = element.data[0];
              this.info_documento_secundarios = element.data.slice(0);
              for (let i = 1; i < this.info_documento_secundarios.length; i++){
                // this.tabs.push(this.tabCounter++);
                this.titles[i] = this.info_documento_secundarios[i].descripcion;
              }
          })
          .catch(error => {
            console.log(error);
          });
        }
      this.state2 = false;
       console.log(console.log("aaa88",this.state2));
       return this.state2
    },
    documentoPrimario: {
      get() {
        return this.info_documento_principal;
      },
      set(newValue) {
        // Note: we are using destructuring assignment syntax here.
        // console.log("aaa");
        this.info_documento_principal = null;
      }
    },
    documentoSecundario: {
      get() {
        return this.info_documento_secundarios;
      },
      set(newValue) {
        // Note: we are using destructuring assignment syntax here.
        console.log("aaa");
        this.info_documento_secundarios.length = 0;
      }
    }
  },
  methods: {
    closeTab(x) {
      this.tabs.splice(x - 1, 1);
      this.tabCounter--;
    },
    newTab() {
      // this.info_documento_principal = null;
  
      this.tabs.push(this.tabCounter++);
    },
    changeTabIndex: function (value) {
      console.log("aaa");
      this.$emit("child-tabIndex", value);
    },
  }

};
</script>