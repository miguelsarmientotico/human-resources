<template>
  <div>
    <b-card no-body>
      <b-tabs card lazy>

        <b-tab title="Conviviente">
          <tabs-familia
            :state="actualizarLabelTab"
            :info_familiar="info_conyugue_temp"
            :tipo_familiar="1"
            :rol="rol"
            :persona_id="persona_id"
            @child-tabIndex="changeTabIndex"
            @flag_update_label_familiar="flag_update_label_familiar=$event"
            >
          </tabs-familia>
        </b-tab>

        <b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="'Hijo ' + i">
          <div class="row">
            <div class="col text-right mb-3">
              <b-button
                v-if=" i >= info_hijos_temp.length  && tabs.length <= i"
                size="sm"
                variant="danger"
                @click="closeTab(i)"
              >Cerrar pestaña</b-button>
            </div>
          </div>
          <tabs-familia 
            :state="actualizarLabelTab"
            :info_familiar="info_hijos_temp[i]"
            :tipo_familiar="2"
            :rol="rol"
            :persona_id="persona_id"
            @child-tabIndex="changeTabIndex"
            @flag_update_label_familiar="flag_update_label_familiar=$event"
          ></tabs-familia>
        </b-tab>

        <template v-slot:tabs-end>
          <b-nav-item role="presentation" @click.prevent="newTab" href="#">
            Añadir hijo/a <b-icon icon="plus-square"></b-icon>
          </b-nav-item>
        </template>

      </b-tabs>
    </b-card>
  </div>
</template>

<script>
import TabsFamilia from "./TabsFamilia";

export default {
  name: "tabs-familiares",
  components: {
    TabsFamilia,
  },
  props: {
    persona_id: Number,
    info_conyugue: Object,
    info_hijos: Array,
    rol: Number,
  },
  data() {
    return {
      tabs: [],
      tabCounter: 1,
      flag_update_label_familiar:false,
      info_conyugue_temp:null,
      info_hijos_temp:[],
    };
  },
  created() {
    this.info_conyugue_temp = this.info_conyugue;
    this.info_hijos_temp = this.info_hijos;
    for (let i = 0; i < this.info_hijos_temp.length - 1; i++) this.tabs.push(this.tabCounter++);
  },
  computed: {
    actualizarLabelTab() {
        // console.log("Roo");
        if(this.flag_update_label_familiar){
          // console.log("entre de nuevo x4");
          try{
            axios
                .get(route("trabajador.actualizar_familiares_general"))
                .then(element=> {
                this.info_conyugue_temp = null;
                this.info_hijos_temp.length = 0;
                // this.titles.length = 0;
               //this.tabCounter= 1,
                this.tabs.length=0;
                this.tabCounter = 1;
                this.info_conyugue_temp= element.data[0];
                this.info_hijos_temp = element.data.slice(0);
                //  for(let i of element){
                //     if(i.tipo_familiar_id == 9)
                //       this.info_contacto = i;
                //   }
                for (let i = 0; i < this.info_hijos_temp.length - 1; i++) this.tabs.push(this.tabCounter++);
            })
            .catch(error => {
              console.log(error);
            });
          }catch(error ) {
              console.log(error);
          }
       
        }
       this.flag_update_label_familiar = false;
       return this.flag_update_label_familiar;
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