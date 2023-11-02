<template>
  <b-row>
    <b-col cols="4">
      <b-card
        no-body
        style="max-width: 20rem; background-color: #fffbff;"
        class="mx-auto"
      >
        <template #header>
          <h4 class="mb-0">Datos Principales</h4>
        </template>
        <b-card-body>
          <principal />
        </b-card-body>
      </b-card>
    </b-col>
    <b-col cols="8">
      <b-card
        no-body
        style="background-color: #fffbff;"
      >
        <template #header>
          <h4 class="mb-0">Ubicacion</h4>
        </template>
        <b-card-body>
          <b-row>
            <ubicacion :rol_informacion_documento_legajo="rol_informacion_documento_legajo" v-if="rol_informacion_documento_legajo !== null" />
          </b-row>
        </b-card-body>
      </b-card>
    </b-col>
  </b-row>
</template>
<script>
  import Principal from "./PuestoLaboral/Principal.vue";
  import Ubicacion from "./PuestoLaboral/Ubicacion.vue";
  export default {
    name: "component.puesto_laboral",
    props: ['persona_id', 'rol_informacion_documento_legajo', 'setRolMain'],
    components: {
      Principal,
      Ubicacion,
    },
    data() {
      return {
        rol: null,
      };
    },
    created(){
    },
    provide() {
      return {
        persona_id: this.persona_id,
        rol_informacion_documento_legajo: this.rol_informacion_documento_legajo,
        setRol: (rol) => {
          this.rol_informacion_documento_legajo = rol;
          this.setRolMain(rol);
        }
      }
    },
  };
</script>
