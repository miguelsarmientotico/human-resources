<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.categoria_trabajadores.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.categoria_trabajadores.index')">Lista de Categorias de Trabajadores</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Categoria del Trabajador</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-1" label="Nombre:" label-for="input-1">
            <b-form-input
              id="input-1"
              v-model="categoriaTrabajadorForm.nombre"
              placeholder="Descripcion"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Descripcion:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="categoriaTrabajadorForm.descripcion"
              placeholder="Descripcion"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-3" label="Tipo Trabajador:" label-for="input-3">
            <b-form-select 
              id="input-3" 
              v-model="categoriaTrabajadorForm.tipo_trabajador_id"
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
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-4" label="Condicion Trabajador:" label-for="input-4">
            <b-form-select 
              id="input-4" 
              v-model="categoriaTrabajadorForm.condicion_trabajador_id"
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
                v-for="condicion_trabajador in getCondicionesForTipo()"
                :key="condicion_trabajador.id"
                :value="condicion_trabajador.id"
              >
                {{ condicion_trabajador.nombre }}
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
  name: "escalafon.categoria_trabajadores.show",
  props: ["categoria_trabajadore","condicion_trabajadores","tipo_trabajadores"],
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
      categoriaTrabajadorForm: {
        tipo_trabajador_id: null,
        condicion_trabajador_id: null,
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
    if (!this.categoria_trabajadore || !this.categoria_trabajadore.id) {
      this.accion = "Crear";
    } else {
      this.categoriaTrabajadorForm = {
        nombre: this.categoria_trabajadore.nombre,
        descripcion: this.categoria_trabajadore.descripcion,
        tipo_trabajador_id: this.condicion_trabajadores.find(condicion=>condicion.id===this.categoria_trabajadore.condicion_trabajador_id).tipo_trabajador_id,
        condicion_trabajador_id: this.categoria_trabajadore.condicion_trabajador_id,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    getCondicionesForTipo(){
      //console.log('condiciones',this.condicion_trabajadores);
      //console.log(this.categoriaTrabajadorForm.tipo_trabajador_id);
      return this.condicion_trabajadores.filter((condicion)=>condicion.tipo_trabajador_id===this.categoriaTrabajadorForm.tipo_trabajador_id);
    },
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    registrar() {
      //console.log('tipo de trabajador', this.categoriaTrabajadorForm);
      //console.log('condiciones',this.getCondicionesForTipo());
      this.$inertia.post(route("escalafon.categoria_trabajadores.store"), this.categoriaTrabajadorForm);
    },
    actualizar() {
      // debugger;
      console.log("this.legajoForm:", this.categoriaTrabajadorForm);
      this.$inertia.put(route("escalafon.categoria_trabajadores.update", [this.categoria_trabajadore.id]), this.categoriaTrabajadorForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.categoria_trabajadores.index"));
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
