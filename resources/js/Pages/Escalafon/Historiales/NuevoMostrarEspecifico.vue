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
          <li class="breadcrumb-item active">
            <inertia-link
            >
              Creando Puesto Laboral
            </inertia-link>
          </li>
          <li class="breadcrumb-item active">Creando Historial</li>
        </ol>
      </div>

      <div class="p-4 color-font d-flex">
        <div class="card-body">
          <div>
            <b-card no-body>
                  <b-form>
                    <b-form-group id="input-group-2" label="Tipo de Evento:" label-for="input-2">
                      <v-select
                        v-model="institucionForm.tipo_periodo_id"
                        :options="tipo_periodos"
                        label="descripcion"
                        value="id"
                        :reduce="(tipo_periodo) => tipo_periodo.id"
                        placeholder="Búsqueda por Tipo de Evento"
                        :disabled="accion == 'Mostrar'"
                        class="mt-0 input"
                        size="lg"
                        style="border-radius:8px;"
                        trim
                      />
                      <div v-if="!institucionForm.tipo_periodo_id && error" class="text-danger">
                        Se necesita completar el tipo de Evento
                      </div>
                    </b-form-group>
                    <b-form-group id="input-group-2" label="Fecha de Inicio:" label-for="input-2">
                      <b-form-input
                        id="input-2"
                        v-model="institucionForm.fecha_inicio"
                        placeholder="Nombre"
                        autocomplete="off"
                        type="date"
                        :readonly="accion == 'Mostrar'"
                      ></b-form-input>
                      <div v-if="!institucionForm.fecha_inicio && error" class="text-danger">
                        Se necesita completar Fecha de Inicio
                      </div>
                    </b-form-group>
                    <b-form-group id="input-group-2" label="Fecha de Finalizacion:" label-for="input-2">
                      <b-form-input
                        id="input-2"
                        v-model="institucionForm.fecha_fin"
                        placeholder="Nombre"
                        autocomplete="off"
                        type="date"
                        :readonly="accion == 'Mostrar'"
                      ></b-form-input>
                      <div v-if="!institucionForm.fecha_fin && error" class="text-danger">
                        Se necesita completar Fecha de Finalizacion
                      </div>
                    </b-form-group>

                    <b-form-group id="input-group-2" label="Tipo de Documento:" label-for="input-2">
                      <v-select
                        v-model="institucionForm.tipo_documento_legajo_id"
                        :options="tipo_documento_legajos"
                        label="nombre"
                        value="id"
                        :reduce="(tipo_documento_legajo) => tipo_documento_legajo.id"
                        placeholder="Búsqueda por Tipo de Documento"
                        :disabled="accion == 'Mostrar'"
                        class="mt-0 input"
                        size="lg"
                        style="border-radius:8px;"
                        trim
                      />
                      <div v-if="!institucionForm.tipo_documento_legajo_id && error" class="text-danger">
                        Se necesita completar el tipo de Documento
                      </div>
                    </b-form-group>
                    <b-form-group id="input-group-2" label="Documento:" label-for="input-2">
                      <div>
                        <b-form-file
                          v-model="institucionForm.file"
                          :state="Boolean(institucionForm.file)"
                          placeholder="Choose a file or drop it here..."
                          drop-placeholder="Drop file here..."
                        ></b-form-file>
                      <div v-if="!institucionForm.file && error" class="text-danger">
                        Se necesita completar el Documento
                      </div>
                        <div class="mt-3">Selected file: {{ institucionForm.file ? institucionForm.file.name : '' }}</div>
                      </div>
                    </b-form-group>
                    <div v-if="historiale">
                      <b-form-group id="input-group-2" label="Documento Subido Previamente:" label-for="input-2">
                        <b-button :href="showDocumentEspecific(historiale.documento_legajo)" variant="success">
                          Ver
                        </b-button>
                      </b-form-group>
                    </div>
                    <div class="my-3">
                    </div>
                    <b-button v-if="accion == 'Crear'" @click="registrar" variant="success">
                      Registrar
                    </b-button>
                    <b-button
                      v-else-if="accion == 'Mostrar'"
                      @click="accion = 'Editar'"
                      variant="warning"
                    >
                      Editar
                    </b-button
                  >
                  <b-button v-else-if="accion == 'Editar'" @click="actualizar" variant="success">
                      Actualizar
                    </b-button>
                  </b-form>
            </b-card>
          </div>
        </div>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";
import moment from 'moment';
export default {
  name: "escalafon.historiales.show",
  props: ["tipo_periodos","tipo_documento_legajos","informacion_role","historiale","persona"],
  components: {
    AdminLayout,
    moment,
    TableCargoLaboral,
    FormCargoLaboral
  },
  data() {
    //const responseTipoInstituciones = await axios.get(`escalafon/tipo_instituciones`);
    //const responseUbigeos = await axios.get(`escalafon/ubigeos`);
    //console.log(responseTipoInstituciones);
    //console.log(responseUbigeos);
    return {
      error: false,
      file1: null,
      file2: null,
      accion: "",
      institucionForm: {
        tipo_periodo_id: null,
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
    if (!this.historiale || !this.historiale.id) {
      this.accion = "Crear";
    } else {
      this.institucionForm = {
        tipo_periodo_id: this.historiale.tipo_periodo_id,
        fecha_inicio: this.historiale.fecha_inicio,
        fecha_fin: this.historiale.fecha_fin,
        informacion_rol_id: this.historiale.informacion_rol_id,
        tipo_documento_legajo_id: this.historiale.documento_legajo.tipo_documento_legajo_id
      };
      this.accion = "Mostrar";
    }
  },
  methods: {
    showDocumentEspecific(documento_legajo) {
      // console.log();
      if (documento_legajo === null) {
        return process.env.MIX_APP_URL + `api/documentos_general/show/${null}`;
      }
      return process.env.MIX_APP_URL + `api/documentos_general/show/${documento_legajo.archivo.id}`;
    },
    registrar() {
      try{
        if(this.institucionForm.informacion_rol_id===null){
          this.institucionForm.informacion_rol_id = this.informacion_role.id;
        }
      }
      catch(error){
      }
      this.institucionForm.dias_evento = moment(this.institucionForm.fecha_fin).add(1, 'days').diff(moment(this.institucionForm.fecha_inicio), 'days');
      //debugger;
      this.error = true;
      this.$inertia.post(route("escalafon.historiales.store"), this.institucionForm);
    },
    actualizar() {
       //debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      this.error = true;
      this.$inertia.post(route("escalafon.historialinformacionrolupdate", [this.historiale.id]), {...this.institucionForm});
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
