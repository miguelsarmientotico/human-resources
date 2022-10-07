<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.grados.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.personales.index')">Lista de Leyes de Ingreso</inertia-link>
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
          <b-form-group id="input-group-2" label="Tipo de Ingresos:" label-for="input-2">
            <b-form-select 
              id="input-9" 
              v-model="institucionForm.tipo_ingreso_id"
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
                v-for="tipo_ingreso in tipo_ingresos"
                :key="tipo_ingreso.id"
                :value="tipo_ingreso.id"
              >
                {{ tipo_ingreso.descripcion }}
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
  name: "escalafon.ingresos.show",
  props: ["ingreso", 'tipo_ingresos', 'informacion_role'],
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
        tipo_ingreso_id: null,
      }
      // datapicker'
    };
  },
  created() {
    if (!this.ingreso || !this.ingreso.id) {
      this.accion = "Crear";
    } else {
      this.institucionForm = {
        descripcion: this.ingreso.descripcion,
        monto: this.ingreso.monto,
        tipo_ingreso_id: this.ingreso.tipo_ingreso_id,
        informacion_rol_id: this.ingreso.informacion_rol_id,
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
      try{
          this.institucionForm.informacion_rol_id = this.informacion_role.id;
        if(this.institucionForm.informacion_rol_id===null){
          this.institucionForm.informacion_rol_id = this.informacion_role.id;
        }
      }
      catch(error){
      }
      console.log("registrar",this.institucionForm);
      this.$inertia.post(route("escalafon.ingresos.store"), this.institucionForm);

    },
    actualizar() {
      // debugger;
      console.log("this.legajoForm:", this.institucionForm);
      this.$inertia.put(route("escalafon.ingresoinformacionrolupdate", [this.ingreso.id]), this.institucionForm);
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
