<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.familias.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.familias.index')">Lista de Cargos Laborales</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Cargo Laboral</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Titular:" label-for="input-2">
            <b-form-select 
              id="input-9" 
              v-model="institucionForm.titular_persona_id"
              :disabled="accion == 'Mostrar'"
            >
              <template v-slot:first>
                <option :value="null" selected disabled>
                  Seleccione una opción
                </option>
              </template>
              <option
                v-for="persona in personas"
                :key="persona.id"
                :value="persona.id"
              >
                {{ persona.nombres }}
              </option>
            </b-form-select>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Familiar:" label-for="input-2">
            <b-form-select 
              id="input-9" 
              v-model="institucionForm.familiar_persona_id"
              :disabled="accion == 'Mostrar'"
            >
              <template v-slot:first>
                <option :value="null" selected disabled>
                  Seleccione una opción
                </option>
              </template>
              <option
                v-for="persona in personas"
                :key="persona.id"
                :value="persona.id"
              >
                {{ persona.nombres }}
              </option>
            </b-form-select>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Tipo de Familiar:" label-for="input-2">
            <b-form-select 
              id="input-9" 
              v-model="institucionForm.tipo_familia_id"
              :disabled="accion == 'Mostrar'"
            >
              <template v-slot:first>
                <option :value="null" selected disabled>
                  Seleccione una opción
                </option>
              </template>
              <option
                v-for="tipo_familia in tipo_familias"
                :key="tipo_familia.id"
                :value="tipo_familia.id"
              >
                {{ tipo_familia.descripcion }}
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
  name: "escalafon.familias.show",
  props: ["familia","personas",'tipo_familias'],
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
        titular_persona_id: null,
        familiar_persona_id: null,
        tipo_familia_id: null,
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
    
    if (!this.familia || !this.familia.id) {
      this.accion = "Crear";
    } else {
      this.institucionForm = {
        titular_persona_id: this.familia.titular_persona_id,
        familiar_persona_id: this.familia.familiar_persona_id,
        tipo_familia_id: this.familia.tipo_familia_id,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("escalafon.familias.store"), this.institucionForm);
    },
    actualizar() {
      // debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      this.$inertia.put(route("escalafon.familias.update", [this.familia.id]), this.institucionForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.familias.index"));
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
