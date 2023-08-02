<template>
  <validacion-layout :info_validaciones="info_validaciones">
    <div class="card">
      <div class="card-header">
        <b-row>
          <b-col>
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <inertia-link :href="route('escalafon.dependencias.index')"
                  >Inicio</inertia-link
                >
              </li>
              <li class="breadcrumb-item">
                <inertia-link :href="route('escalafon.dependencias.index')"
                  >Lista de Dependencias</inertia-link
                >
              </li>
              <li class="breadcrumb-item active">{{ accion }} Dependencia</li>
            </ol>
          </b-col>
        </b-row>
        <b-row>
          <b-col cols="auto" class="p-3 mr-auto">
            <b-button variant="warning" v-b-modal.modal-observacion>
              Observacion <b-icon icon="plus-circle"></b-icon>
            </b-button>
            <b-modal id="modal-observacion" size="xl" centered title="Observaciones">
              <p class="my-4">
                <b-form-textarea
                  id="textarea"
                  placeholder="Descripcion de la Obsernacion..."
                  rows="3"
                  max-rows="6"
                ></b-form-textarea>
              </p>
            </b-modal>
          </b-col>
          <b-col cols="auto" class="p-3">
            <inertia-link :href="route('escalafon.validaciones.specific',1)">
              <b-button variant="success">Salir</b-button>
            </inertia-link>
          </b-col>
        </b-row>
      </div>
    </div>
    <b-card bg-variant="default" header="Observaciones" class="text-center">
      <b-card-text>{{tempObservacion.observacion}}</b-card-text>
    </b-card>
    <div class="card">
      <b-row>
        <b-col>
          <b-row class="text-center">
            <b-col>
              <span class="p-2 text-white d-block bg-dark"
                >Informacion de Datos Medicos y Clinicos</span
              >
            </b-col>
          </b-row>
          <div class="card-header">
            <b-row>
              <b-col>
                <b-form-group
                  id="input-group-1"
                  label="Examen Medico:"
                  label-for="input-2"
                >
                  <b-form-input
                    id="input-1"
                    type="Examen Medico"
                    placeholder="Examen Medico"
                    required
                  >
                  </b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group
                  id="input-group-1"
                  label="Fecha examen:"
                  label-for="input-2"
                >
                  <b-form-input
                    id="input-1"
                    type="Fecha examen"
                    placeholder="Fecha examen"
                    required
                  >
                  </b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-col>
                <b-form-group
                  id="input-group-1"
                  label="Fecha inicial descanso medico:"
                  label-for="input-2"
                >
                  <b-form-input
                    id="input-1"
                    type="Fije fecha inicio"
                    placeholder="Fije fecha inicio"
                    required
                  >
                  </b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group
                  id="input-group-1"
                  label="Fecha final descanso medico:"
                  label-for="input-2"
                >
                  <b-form-input
                    id="input-1"
                    type="Fije fecha fin"
                    placeholder="Fije fecha fin"
                    required
                  >
                  </b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group
                  id="input-group-1"
                  label="Horas Descanso:"
                  label-for="input-2"
                >
                  <b-form-input
                    id="input-1"
                    type="Horas Descanso"
                    placeholder="Ingresa las horas de descanso medico"
                    required
                  >
                  </b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
          </div>
        </b-col>
        <b-col>
          <b-row class="text-center">
            <b-col>
              <span class="p-2 text-white d-block bg-dark">Visor de Informacion</span>
            </b-col>
          </b-row>
          <div class="card-header" role="tablist">
            <b-card no-body class="mb-1">
              <b-card-header header-tag="header" class="p-1" role="tab">
                <b-button block v-b-toggle.accordion-1 variant="info"
                  >Informacion Almacenada del Trabajador</b-button
                >
              </b-card-header>
              <b-collapse
                id="accordion-1"
                visible
                accordion="my-accordion"
                role="tabpanel"
              >
                <b-card-body>
                  <b-card-text>Informacion Antigua del Usuario</b-card-text>
                </b-card-body>
              </b-collapse>
            </b-card>

            <b-card no-body class="mb-1">
              <b-card-header header-tag="header" class="p-1" role="tab">
                <b-button block v-b-toggle.accordion-2 variant="info"
                  >Documento 1</b-button
                >
              </b-card-header>
              <b-collapse
                id="accordion-2"
                visible
                accordion="my-accordion"
                role="tabpanel"
              >
                <b-card-body>
                  <b-card-text>Informacion de PDF</b-card-text>
                </b-card-body>
              </b-collapse>
            </b-card>
          </div>
        </b-col>
      </b-row>
    </div>
    <div class="card">
      <b-row>
        <b-col>
          <div class="card-header">
            <b-row class="text-center">
              <b-col>
                <b-button variant="warning">Editar</b-button>
              </b-col>
              <b-col>
                <b-button variant="success">Completo</b-button>
              </b-col>
              <b-col>
                <b-button variant="danger">Incompleto</b-button>
              </b-col>
            </b-row>
          </div>
        </b-col>
        <b-col> </b-col>
      </b-row>
    </div>
  </validacion-layout>
</template>

<script>
import ValidacionLayout from "@/Layouts/ValidacionLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.dependencias.show",
  props: ["info_validaciones"],
  components: {
    ValidacionLayout,
    TableCargoLaboral,
    FormCargoLaboral,
  },
  data() {
    //const responseTipoInstituciones = await axios.get(`escalafon/tipo_instituciones`);
    //const responseUbigeos = await axios.get(`escalafon/ubigeos`);
    //console.log(responseTipoInstituciones);
    //console.log(responseUbigeos);
    return {
      accion: "",
      institucionForm: {
        parent_id: null,
      },
      // ejemplo para los selects
      selected: null,
      options: [{ value: null, text: "Seleccione una opcion" }],
      // datapicker'
    };
  },
  created() {
    if (!this.dependencia || !this.dependencia.id) {
      this.accion = "Crear";
    } else {
      this.institucionForm = {
        nombre: this.dependencia.nombre,
        parent_id: this.dependencia.parent_id,
        acronimo: this.dependencia.acronimo,
        short: this.dependencia.short,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    formatter(value) {
      if (parseInt(value)) {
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
      this.$inertia.put(
        route("escalafon.dependencias.update", [this.dependencia.id]),
        this.institucionForm
      );
    },
    cancelar() {
      this.$inertia.get(route("escalafon.dependencias.index"));
    },
  },
};
</script>
<style scoped>
::v-deep .nav-pills .mytab .nav-link:not(.active) {
  background-color: #f6f6f6 !important;
}

::v-deep .nav-pills .mytab .nav-link {
  background-color: #64001d !important;
}

.tab-content > .tab-pane {
  border: 1px solid;
  border-left: 0px none;
  border-color: #f6f6f6;
}
</style>
