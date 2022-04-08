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
              Roles - {{persona.apellido_paterno}} {{persona.apellido_materno}}, {{persona.nombres}}
            </inertia-link>
            </li>
          <li class="breadcrumb-item active">Creando Rol</li>
          <li class="breadcrumb-item active">Creando Historial</li>
        </ol>
      </div>
      <div class="px-4 pt-2">
        <b-card title="Personal" sub-title="Datos">
          <b-card-text>
            <h5 class="flex-row align-items-center d-flex ">
              <p>
                Nombres: {{persona.apellido_paterno}} {{persona.apellido_materno}}, {{persona.nombres}}
              </p>
            </h5>
            <h5 class="flex-row align-items-center d-flex ">
              <p>
                Correo Institucional: {{persona.correo_institucional}}
              </p>
            </h5>
            <h5 class="flex-row align-items-center d-flex ">
              <p>
                Celular: {{persona.celular}} 
              </p>
            </h5>
          </b-card-text>
        </b-card>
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
              >
                <b-form>
                  <b-form-group id="input-group-2" label="Tipo de Periodo:" label-for="input-2">
                    <b-form-select 
                      id="input-9" 
                      v-model="institucionForm.tipo_periodo_id"
                      :disabled="accion == 'Mostrar'"
                    >
                      <template v-slot:first>
                        <option :value="null" selected disabled>
                          Seleccione una opción
                        </option>
                      </template>
                      <option
                        v-for="tipo_periodo in tipo_periodos"
                        :key="tipo_periodo.id"
                        :value="tipo_periodo.id"
                      >
                        {{ tipo_periodo.descripcion }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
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
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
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
              <b-tab 
                title="Reconocimientos"
                disabled
              >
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
  props: ["tipo_periodos", "informacion_role","historiale","persona"],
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
        informacion_rol_id: this.historiale.informacion_rol_id
      };
      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      try{
        if(this.institucionForm.informacion_rol_id===null){
          this.institucionForm.informacion_rol_id = this.informacion_role.id;
        }
      }
      catch(error){
      }
      console.log("registrar",this.institucionForm);
      this.$inertia.post(route("escalafon.historiales.store"), this.institucionForm);
    },
    actualizar() {
      // debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      this.$inertia.put(route("escalafon.historialinformacionrolupdate", [this.historiale.id]), this.institucionForm);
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
</style>
