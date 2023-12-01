<template>
  <admin-layout>
    <div class="card">
      <card-header />
      <div class="p-4 color-font d-flex">
        <div class="w-20 p-2 ml-2 d-flex flex-column">
          <div class="mx-auto card w-100">
            <card-personal />
          </div>
        </div>
        <listar-principal />
      </div>
    </div>
  </admin-layout>
</template>

<script>
  import AdminLayout from "@/Layouts/AdminLayout";
  import CardPersonal from "@/Components/RolInformacionDocumentoLegajos/CardPersonal.vue";
  import ListarPrincipal from "@/Components/RolInformacionDocumentoLegajos/ListarPrincipal"; 
  import CardHeader from "@/Components/RolInformacionDocumentoLegajos/CardHeader"; 
  export default {
    name: "escalafon.legajo.index",
    props: ['persona'],
    components: {
      AdminLayout,
      CardPersonal,
      CardHeader,
      ListarPrincipal,
    },
    computed: {
      dataPersona(){
        return {
          nombres: `${this.persona.apellido_paterno} ${this.persona.apellido_materno}, ${this.persona.nombres}`,
          correo_institucional: this.persona.correo_institucional,
          nacionalidad: this.persona.nacionalidad,
          fecha_nacimiento: this.persona.fecha_nacimiento,
        };
      },
      dataHeaders(){
        return [
          "Inicio",
          "Personas",
          `Puestos Laborales - ${this.persona.apellido_paterno} ${this.persona.apellido_materno}, ${this.persona.nombres}`,
        ];
      }
    },
    provide() {
      return {
        data_persona: this.dataPersona,
        persona_id: this.persona.id,
        header_list: this.dataHeaders
      }
    },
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
