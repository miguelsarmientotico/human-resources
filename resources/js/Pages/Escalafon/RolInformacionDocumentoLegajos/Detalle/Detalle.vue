<template>
  <admin-layout>
    <div class="card">
      <card-header />
      <div class="p-4 color-font d-flex">
        <div class="w-20 p-2 ml-2 d-flex flex-column">
            <card-personal/>
            <card-puesto/>
        </div>
        <div class="card flex-grow-1">
          <div class="card-body">
            <div>
              <b-card no-body>
                <b-tabs content-class="m-4 mt-3" v-model="tabIndex">
                  <b-tab title="Puesto Laboral">
                    <puesto-laboral :persona_id="persona.id" :rol_informacion_documento_legajo="rol_informacion_documento_legajo" :setRolMain="setRolMain"/>
                  </b-tab>
                  <b-tab title="Detalles de Contratos" :disabled="rol_informacion_documento_legajo === null">
                    <detalle-contrato :persona_id="persona.id" :rol_informacion_documento_legajo="rol_informacion_documento_legajo"/>
                  </b-tab>
                  <b-tab title="Eventos Laborales Por Contrato" :disabled="rol_informacion_documento_legajo === null">
                    <evento-laboral-contrato :persona_id="persona.id" :rol_informacion_documento_legajo="rol_informacion_documento_legajo" :informacionRol="informacion_rol"/>
                  </b-tab>
                </b-tabs>
              </b-card>
            </div>
          </div>
        </div>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import CardPersonal from "@/Components/RolInformacionDocumentoLegajos/CardPersonal.vue";
import CardPuesto from "@/Components/RolInformacionDocumentoLegajos/CardPuesto.vue";
import CardHeader from "@/Components/RolInformacionDocumentoLegajos/CardHeader";
import PuestoLaboral from "@/Components/RolInformacionDocumentoLegajos/PuestoLaboral";
import DetalleContrato from "@/Components/RolInformacionDocumentoLegajos/DetalleContrato";
import EventoLaboralContrato from "@/Components/RolInformacionDocumentoLegajos/EventoLaboralContrato";

export default {
  name: "detalle_trabajador",
  props: [
    'persona',
    'rol_informacion_documento_legajo',
  ],
  components: {
    AdminLayout,
    CardHeader,
    CardPersonal,
    CardPuesto,
    PuestoLaboral,
    DetalleContrato,
    EventoLaboralContrato,
  },
  data() {
    return {
      accion: "",
      rol: null,
      informacion_rol:null
    };
  },
  beforeUpdate() {
    this.accion = "Crear";
  },
  provide() {
    return {
      persona_id: this.persona.id,
      informacionRol: this.informacion_rol,
      setInformacionRol: (rol)=>this.setInformacionRol(rol),
      data_persona: this.dataPersona,
      header_list: this.dataHeaders
    }
  },
  created() {
  },
  computed: {
    actualizarDrop(valor) {
    },
    dataHeaders(){
      return [
        "Inicio",
        "Personas",
        `Puestos Laborales - ${this.persona.apellido_paterno} ${this.persona.apellido_materno}, ${this.persona.nombres}`,
      ];
    },
    dataPersona(){
      return {
        nombres: `${this.persona.apellido_paterno} ${this.persona.apellido_materno}, ${this.persona.nombres}`,
        correo_institucional: this.persona.correo_institucional,
        nacionalidad: this.persona.nacionalidad,
        fecha_nacimiento: this.persona.fecha_nacimiento,
      };
    },
  },
  methods: {
    setInformacionRol(informacion_rol){
      this.informacion_rol = null;
      setTimeout(()=>{
        this.informacion_rol = informacion_rol;
      }, 1000);
      //this.informacion_rol = informacion_rol;
    },
    setRolMain(rol){
      this.rol_informacion_documento_legajo = rol;
    }
  }
};
</script>
<style>
body {
  font-family: 'Saira Semi Condensed', sans-serif;
}

.color-font {
  background-color: #F2F3F4;
}

.w-fonts {
  width: 30%;
  background-color: #FFFFFF;
  margin-top: 40px;
  margin-bottom: 40px
}

.tick {
  position: relative;
  top: 0.5vh
}

.main {
  height: auto;
  width: 35vw;
  background-color: white;
  margin: auto;
  position: relative;
  top: 15vh;
  padding: 3vh
}

.picture img {
  height: 8vw;
  width: 8vw;
  position: relative;
  top: 1vw
}

.add {
  background-color: #43a047;
  position: relative;
  top: 3vw;
  right: 2vw
}

.name {
  font-size: 20px
}

.details p {
  position: relative;
  top: 1vw
}

.name i {
  color: blue
}

td {
  text-align: center
}

tr {
  border: 2px solid white
}

.table {
  margin-top: 2vw
}

.edit {
  background-color: #43a047;
  width: 90%;
  color: #fff !important
}

@media only screen and (max-width: 425px) {
  .main {
    width: 100vw;
    height: auto
  }

  .picture img {
    height: 40vw;
    width: 40vw;
    position: relative;
    left: 5vw
  }

  .details p {
    position: relative;
    top: 5vw
  }

  .add {
    position: relative;
    top: 8vw
  }
}

@media only screen and (max-height: 725px) {
  .main {
    height: auto
  }
}
</style>
