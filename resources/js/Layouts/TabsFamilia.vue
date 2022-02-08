<template>
  <div>
    <b-card no-body>
      <b-tabs card lazy>
        <b-tab title="Datos hijo(a)">
          d
        </b-tab>

        <!--<b-tab v-for="i in tabs" :key="'dyn-tab-' + i" :title="'Familiar ' + i">
          <div class="row">
            <div class="col text-right mb-3">
              <b-button
                v-if="i == (tabs.length + familiares.length)"
                size="sm"
                variant="danger"
                @click="closeTab(i - familiares.length)"
              >Cerrar pestaña</b-button>
            </div>
          </div>
          <form_familiar
            :miembro="miembro"
            :form_familiar="form_familiar"
            @child-tabIndex="changeTabIndex"
          ></form_familiar>
        </b-tab>-->

        <!-- New Tab Button (Using tabs-end slot) -->
        <template v-slot:tabs-end>
          <b-nav-item role="presentation" @click.prevent="newTab" href="#">
            <b>Añadir hijo(a) +</b>
          </b-nav-item>
        </template>
      </b-tabs>
    </b-card>
  </div>
</template>

<script>

export default {
  name: "tabs-familia",
  data() {
    return {
      tabs: [],
      familiares: [],
      tabCounter: 1,
      form_familiar: {
        id: null,
        parentesco: null,
        nombres: "",
        apellidos: "",
        dni: "",
        fec_nac: "",
        edad: "",
        sexo: "",
        seguro: null,
        telefono: "",
        telefono_alternativo: "",
        ocupacion: "",
        correo: "",
        domicilio: "",
        departamento_id: null,
        provincia_id: null,
        distrito_id: null,
      },
    };
  },
  created() {
    
  },
  methods: {
    closeTab(x) {
      this.tabs.splice(x - 1, 1);
      this.tabCounter--;
    },
    newTab() {
      this.tabs.push(this.tabCounter++);
    },
    /*getFamiliares() {
      let me = this;

      axios
        .get(`parientes/${this.miembro.id}`)
        .then((response) => {
          me.familiares = response.data;
          me.tabCounter = me.familiares.length + 1;
        })
        .catch((error) => {
          console.log(error);
        });
    },*/
    changeTabIndex: function (value) {
      this.$emit("child-tabIndex", value);
    },
  },
};
</script>