<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.instituciones.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.instituciones.index')">Lista de Instituciones</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} institucion</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="descripcion:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="institucionForm.descripcion"
              placeholder="Descripcion"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="tipo institucion:" label-for="input-2">
            <b-form-select 
              id="input-9" 
              v-model="institucionForm.tipo_institucion_id"
              :disabled="accion == 'Mostrar'"
            >
              <template v-slot:first>
                <option :value="null" selected disabled>
                  Seleccione...
                </option>
              </template>
              <option
                v-for="tipo_institucione in tipo_instituciones"
                :key="tipo_institucione.id"
                :value="tipo_institucione.id"
              >
                {{ tipo_institucione.descripcion }}
              </option>
            </b-form-select>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="tipo institucion:" label-for="input-2">
            <b-form-select 
              id="input-10" 
              v-model="institucionForm.ubigeo_id"
              :disabled="accion == 'Mostrar'"
            >
              <template v-slot:first>
                <option :value="null" selected disabled>
                  Seleccione...
                </option>
              </template>
              <option
                v-for="ubigeo in ubigeos"
                :key="ubigeo.id"
                :value="ubigeo.id"
              >
                {{ ubigeo.codigo }}
              </option>
            </b-form-select>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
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
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.instituciones.show",
  props: ["institucione","tipo_instituciones", "ubigeos"],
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
      accion: "",
      institucionForm: {
        tipo_institucion_id: null,
        ubigeo_id: null,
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
    console.log("tipoinstitucionea", this.tipo_instituciones)
    console.log("ubigeos", this.ubigeos)
    console.log("institucione", this.institucione)
    
    if (!this.institucione || !this.institucione.id) {
      this.accion = "Crear";
    } else {
      this.institucionForm = {
        descripcion: this.institucione.descripcion,
        tipo_institucion_id: this.institucione.tipo_institucion_id,
        ubigeo_id: this.institucione.ubigeo_id,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("escalafon.instituciones.store"), this.institucionForm);
    },
    actualizar() {
      // debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      this.$inertia.put(route("escalafon.instituciones.update", [this.institucione.id]), this.institucionForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.instituciones.index"));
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
