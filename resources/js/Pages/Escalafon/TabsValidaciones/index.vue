<template>
  <validacion-layout :info_validaciones="info_validaciones">
    <b-row>
      <b-col></b-col>
      <b-col cols="6" md="8" fluid class="mt-3">
        <div>
            <b-card
              style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
              border-variant="dark"
              header-border-variant="dark"
              header= "Datos Personales del Trabajador"
              header-text-variant="white"
              header-tag="header"
              header-bg-variant="darkred"
              body-bg-variant="white"
              body-border-variant="dark"
              footer=" "
              footer-tag="footer"
              footer-bg-variant="darkred"
              footer-border-variant="dark"
              align="center"
            >
              <b-card-text>
                <!-- Header and footers variants. -->
                <b-row>
                  <b-col class="text-right">
                    <b-badge variant="darkred" align="right">Nombres:</b-badge>
                  </b-col>
                  <b-col class="text-left">
                    <span>
                      <b> {{this.persona.nombres}} </b>
                    </span>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col class="text-right">
                    <b-badge variant="darkred" align="right">Apellido Paterno:</b-badge>
                  </b-col>
                  <b-col class="text-left">
                    <span>
                      <b> {{this.persona.apellido_paterno}} </b>
                    </span>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col class="text-right">
                    <b-badge variant="darkred" align="right">Apellido Materno:</b-badge>
                  </b-col>
                  <b-col class="text-left">
                    <span>
                      <b> {{this.persona.apellido_materno}} </b>
                    </span>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col class="text-right">
                    <b-badge variant="darkred" align="right">Nacionalidad:</b-badge>
                  </b-col>
                  <b-col class="text-left">
                    <span>
                      <b> {{this.persona.nacionalidad}} </b>
                    </span>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col class="text-right">
                    <b-badge variant="darkred" align="right">Sexo:</b-badge>
                  </b-col>
                  <b-col class="text-left">
                    <span>
                      <b> {{this.persona.sexo}} </b>
                    </span>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col class="text-right">
                    <b-badge variant="darkred" align="right">Correo Institucional:</b-badge>
                  </b-col>
                  <b-col class="text-left">
                    <span>
                      <b> {{this.persona.correo_institucional}} </b>
                    </span>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col class="text-right">
                    <b-badge variant="darkred" align="right">Correo Principal:</b-badge>
                  </b-col>
                  <b-col class="text-left">
                    <span>
                      <b> {{this.persona.correo_principal}} </b>
                    </span>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col class="text-right">
                    <b-badge variant="darkred" align="right">Estado Civil:</b-badge>
                  </b-col>
                  <b-col class="text-left">
                    <span v-if="this.persona.estado_civil != null">
                      <b> {{this.persona.estado_civil}} </b>
                    </span>
                    <span v-if="this.persona.grupo_sanguineo == null">
                      <b> NO DISPONIBLE </b>
                    </span>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col class="text-right">
                    <b-badge variant="darkred" align="right">Grupo Sanguineo:</b-badge>
                  </b-col>
                  <b-col class="text-left">
                    <span v-if="this.persona.grupo_sanguineo != null">
                      <b> {{this.persona.grupo_sanguineo}} </b>
                    </span>
                    <span v-if="this.persona.grupo_sanguineo == null">
                      <b> NO DISPONIBLE </b>
                    </span>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col class="text-right">
                    <b-badge variant="darkred" align="right">Fecha Nacimiento:</b-badge>
                  </b-col>
                  <b-col class="text-left">
                    <span>
                      <b> {{this.persona.fecha_nacimiento}} </b>
                    </span>
                  </b-col>
                </b-row>
              </b-card-text>
            </b-card>
        </div>
      </b-col>
      <b-col></b-col>

    </b-row>
  </validacion-layout>
</template>

<script>
import ValidacionLayout from "@/Layouts/ValidacionLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";
 
export default {
  name: "escalafon.dependencias.show",
  props: ["info_validaciones","persona"],
  components: {
    ValidacionLayout,
    TableCargoLaboral,
    FormCargoLaboral,
  },
  data() {
    return {
      accion: "",
      institucionForm: {
        parent_id: null,
      },
      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ]
      // datapicker'
    };
  },
  created() {
    console.log("principal", this.info_validaciones);
  },
  methods: {
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    registrar() {
      this.$inertia.post(route("escalafon.dependencias.store"), this.institucionForm);
    },
    actualizar() {
      // debugger;
      console.log("this.legajoForm:", this.institucionForm);
      this.$inertia.put(route("escalafon.dependencias.update", [this.dependencia.id]), this.institucionForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.dependencias.index"));
    },   
  },
};
</script>
<style scoped>

  ::v-deep .nav-pills .mytab .nav-link:not(.active) {
    background-color: #F6F6F6 !important;
  }

  ::v-deep .nav-pills .mytab .nav-link {
    background-color: #64001D !important;
  }

  .tab-content > .tab-pane {
    border: 1px solid;
    border-left: 0px none;
    border-color: #F6F6F6;
  }

  /* estilo label */
  .label {
    color: #74788D;
    font-size: 14px;
    font-family: "Poppins", "Arial", "Helvetica Neue", sans-serif;
  }
  .input{
    border: #74788D solid 1px;
  }
</style>
