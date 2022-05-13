<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.tipo_ingresos.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.tipo_ingresos.index')">Lista de Tipo de Ingreso</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Ley Ingreso</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Descripcion:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="institucionForm.descripcion"
              placeholder="Descripcion"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Variable:" label-for="input-2">

            <b-form-checkbox
              id="input-40"
              v-model="institucionForm.variable"
              name="check-button"
              :disabled="accionRol == 'Mostrar'"
              switch
            >
              Activo
            </b-form-checkbox>
          </b-form-group>
          <b-form-group id="input-group-2" label="Monto S/. :" label-for="input-2">
            <b-form-input
              id="input-2"
              type="number"
              v-model="institucionForm.monto"
              placeholder="0.00"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatternumber"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Ley de Ingreso:" label-for="input-2">
            <b-form-select 
              id="input-9" 
              v-model="institucionForm.ley_ingreso_id"
              :disabled="accion == 'Mostrar'"
            >
              <template v-slot:first>
                <option 
                  :value="null" 
                  :key="null" 
                  selected 
                >
                  NINGUNO
                </option>
              </template>
              <option
                v-for="dependencia in ley_ingresos"
                :key="dependencia.id"
                :value="dependencia.id"
              >
                {{ dependencia.descripcion }}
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
  name: "escalafon.tipo_ingresos.show",
  props: ["tipo_ingreso", "ley_ingresos"],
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

      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ],
      institucionForm: {
        variable: false,
      }
      // datapicker'
    };
  },
  created() {
    if (!this.tipo_ingreso || !this.tipo_ingreso.id) {
      this.accion = "Crear";
    } else {
      this.institucionForm = {
        descripcion: this.tipo_ingreso.descripcion,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    formatternumber (value) {
      return value.substring(0,8);
    },
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    registrar() {
      this.$inertia.post(route("escalafon.tipo_ingresos.store"), this.institucionForm);
    },
    actualizar() {
      console.log("this.legajoForm:", this.institucionForm);
      this.$inertia.put(route("escalafon.tipo_ingresos.update", [this.tipo_ingreso.id]), this.institucionForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.tipo_ingresos.index"));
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
