<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.grados.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.personales.index')">Lista de Legajos</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link 
              :href="route('escalafon.rolinformaciondocumentolegajopersona', persona)"
            >
              Puestos Laborales - {{persona.apellido_paterno}} {{persona.apellido_materno}}, {{persona.nombres}}
            </inertia-link>
          </li>
          <li class="breadcrumb-item">Creando Puesto Laboral</li>
          <li class="breadcrumb-item active">Creando Reconocimiento</li>
        </ol>
      </div>
      <div class="px-4 pt-2">
        <div class="row">
          <div class="col-sm-6 picture">
            <center><img class="circle responsive-img" src="https://external-content.duckduckgo.com/iu/?u=https%3a%2f%2fwww.iconpacks.net%2ficons%2f2%2ffree-user-icon-3296-thumb.png&f=1&nofb=1"></center>
          </div>
          <div class="col-sm-6 details">
            <center>
              <p class="name"><b>
                  nombres: {{persona.apellido_paterno}} {{persona.apellido_materno}}, {{persona.nombres}}
              </b></p>
            </center>
            <center>
              <p>
                correo institucional: {{persona.correo_institucional}}
              </p>
            </center>
            <center>
              <p>
                celular: {{persona.celular}} 
              </p>
            </center>
          </div>
        </div>
        <table class="table" hidden>
          <tr>
            <td>
              <p><b>1,236</b></p>
              <p>Posts</p>
            </td>
            <td>
              <p><b>767K</b></p>
              <p>Followers</p>
            </td>
            <td>
              <p><b>892</b></p>
              <p>Following</p>
            </td>
          </tr>
        </table>
        <center hidden><a class="mt-4 waves-effect waves-light btn edit">Editar Perfil</a></center>
      </div>
      <div class="card-body">
        <div>
          <b-card no-body>
            <b-tabs pills card vertical start v-model="tabIndex">
              <b-tab 
                title="Rol" 
                disabled
              >
              </b-tab>
              <b-tab 
                title="Informacion"
                disabled
              >
              </b-tab>
              <b-tab 
                title="Historiales"
                disabled
              >
              </b-tab>
              <b-tab 
                title="Reconocimientos"
              >
                <b-form>
                  <b-form-group id="input-group-2" label="Tipo de Reconocimiento:" label-for="input-2">
                    <v-select
                      v-model="institucionForm.tipo_reconocimiento_id"
                      :options="tipo_reconocimientos"
                      label="descripcion"
                      value="id"
                      :reduce="(tipo_reconocimiento) => tipo_reconocimiento.id"
                      placeholder="Búsqueda por Tipo de Reconocimiento"
                      :disabled="accion == 'Mostrar'"
                      class="mt-0 input"
                      size="lg"
                      style="border-radius:8px;"
                      trim
                    />
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Tiempo Efectivo:" label-for="input-2">
                    <b-form-input
                      id="input-2"
                      v-model="institucionForm.tiempo_efectivo"
                      placeholder="0"
                      autocomplete="off"
                      :formatter="formatter6"
                      :readonly="accion == 'Mostrar'"
                    ></b-form-input>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Fecha:" label-for="input-2">
                    <b-form-input
                      id="input-2"
                      v-model="institucionForm.fecha"
                      placeholder="Nombre"
                      autocomplete="off"
                      type="date"
                      :readonly="accion == 'Mostrar'"
                    ></b-form-input>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Fecha de Finalizacion:" label-for="input-2">
                     <div>
                       <b-form-file
                         v-model="file1"
                         :state="Boolean(file1)"
                         placeholder="Choose a file or drop it here..."
                         drop-placeholder="Drop file here..."
                       ></b-form-file>
                       <div class="mt-3">Selected file: {{ file1 ? file1.name : '' }}</div>
                     </div>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>
                  </b-form-group>
                  <div class="my-3">
                  </div>
                  <b-button v-if="accion == 'Crear'" @click="registrar" variant="success">
                    Registrar
                  </b-button>
                  <b-button
                    v-else-if="accion == 'Mostrar'"
                    @click="accion = 'Editar'"
                    variant="warning"
                  >Editar</b-button
                >
                  <b-button v-else-if="accion == 'Editar'" @click="actualizar" variant="success">
                    Actualizar
                  </b-button>
                </b-form>
              </b-tab>
            </b-tabs>
          </b-card>
        </div>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";
export default {
  name: "escalafon.historiales.show",
  props: ["tipo_reconocimientos", "informacion_role","reconocimiento", "persona"],
  components: {
    AdminLayout,
    TableCargoLaboral,
    FormCargoLaboral
  },
  data() {
    //const responseTipoInstituciones = await axios.get(`escalafon/tipo_instituciones`);
    //const responseUbigeos = await axios.get(`escalafon/ubigeos`);
    //console.log(responseTipoInstituciones);
    //console.log(responseUbigeos);
    return {
      file1: null,
      file2: null,
      accion: "",
      institucionForm: {
        tipo_reconocimiento_id: null,
        informacion_rol_id: null,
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

    if (!this.reconocimiento || !this.reconocimiento.id) {
      this.accion = "Crear";
    } else {
      this.institucionForm = {
        tipo_reconocimiento_id: this.reconocimiento.tipo_reconocimiento_id,
        tiempo_efectivo: this.reconocimiento.tiempo_efectivo,
        fecha: this.reconocimiento.fecha,
        informacion_rol_id: this.reconocimiento.informacion_rol_id
      };
      this.accion = "Mostrar";
    }
  },
  methods: {
    formatter6(value) {
      console.log(value);
      return (value).substring(0,6);
    },
    registrar() {
      try{
        if(this.institucionForm.informacion_rol_id===null){
          this.institucionForm.informacion_rol_id = this.informacion_role.id;
        }
      }
      catch(error){
      }
      console.log("registrar",this.institucionForm);
      this.$inertia.post(route("escalafon.reconocimientos.store"), this.institucionForm);
    },
    actualizar() {
      // debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      this.$inertia.put(route("escalafon.reconocimientoinformacionrolupdate", [this.reconocimiento.id]), this.institucionForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.historiales.index"));
    }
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
body {
  font-family: 'Saira Semi Condensed', sans-serif;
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
