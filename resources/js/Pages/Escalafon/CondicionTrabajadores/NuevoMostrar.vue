<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.condicion_trabajadores.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.condicion_trabajadores.index')">Lista de Condiciones de Trabajador</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Condicion de Trabajador</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-1" label="Nombre:" label-for="input-1">
            <b-form-input
              id="input-1"
              v-model="condicionTrabajadorForm.nombre"
              placeholder="Nombre"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.nombre" class="text-danger">
              {{ $page.props.errors.nombre }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Descripcion:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="condicionTrabajadorForm.descripcion"
              placeholder="Descripcion"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-3" label="Tipo de Trabajador:" label-for="input-3">
            <b-form-select 
              id="input-3" 
              v-model="condicionTrabajadorForm.tipo_trabajador_id"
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
                v-for="tipo_trabajador in tipo_trabajadores"
                :key="tipo_trabajador.id"
                :value="tipo_trabajador.id"
              >
                {{ tipo_trabajador.nombre }}
              </option>
            </b-form-select>
            <div v-if="$page.props.errors.tipo_trabajador" class="text-danger">
              {{ $page.props.errors.tipo_trabajador }}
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
  name: "escalafon.condicion_trabajadores.show",
  props: ["condicion_trabajadore","tipo_trabajadores"],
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
      condicionTrabajadorForm: {
        tipo_trabajador_id: null,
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
    if (!this.condicion_trabajadore || !this.condicion_trabajadore.id) {
      this.accion = "Crear";
    } else {
      this.condicionTrabajadorForm = {
        nombre: this.condicion_trabajadore.nombre,
        descripcion: this.condicion_trabajadore.descripcion,
        tipo_trabajador_id: this.condicion_trabajadore.tipo_trabajador_id,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    registrar() {
      //console.log(this.condicionTrabajadorForm);
      this.$inertia.post(route("escalafon.condicion_trabajadores.store"), this.condicionTrabajadorForm);
    },
    actualizar() {
      // debugger;
      //console.log("this.legajoForm:", this.condicionTrabajadorForm);
      this.$inertia.put(route("escalafon.condicion_trabajadores.update", [this.condicion_trabajadore.id]), this.condicionTrabajadorForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.condicion_trabajadores.index"));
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
