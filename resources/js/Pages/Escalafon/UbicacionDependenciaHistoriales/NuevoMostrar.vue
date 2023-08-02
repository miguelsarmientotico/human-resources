<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.dependencias.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.dependencias.index')">Lista de Dependencias</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Dependencia</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Dependencia:" label-for="input-2">
            <b-form-select 
              id="input-9" 
              v-model="ubicacionDependenciaForm.dependencia_id"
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
                v-for="dependencia in dependencias"
                :key="dependencia.id"
                :value="dependencia.id"
              >
                {{ dependencia.nombre }}
              </option>
            </b-form-select>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Ubicacion:" label-for="input-2">
            <b-form-select 
              id="input-9" 
              v-model="ubicacionDependenciaForm.ubicacion_id"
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
                v-for="ubicacion in ubicaciones"
                :key="ubicacion.id"
                :value="ubicacion.id"
              >
                {{ ubicacion.nombre }}
              </option>
            </b-form-select>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Fecha Inicio:" label-for="input-2">
            <b-form-datepicker 
              id="fecha_inicio" 
              v-model="ubicacionDependenciaForm.fecha_inicio" 
              class="mb-2"
            ></b-form-datepicker>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <div class="flex flex-row">
            <b-form-group id="input-group-2" label="Fecha Fin:" label-for="input-2">
              <b-form-datepicker 
                id="fecha_fin" 
                v-model="ubicacionDependenciaForm.fecha_fin" 
                class="mb-2"
                :disabled="fechaFinEstate"
              ></b-form-datepicker>
              <div v-if="$page.props.errors.descripcion" class="text-danger">
                {{ $page.props.errors.descripcion }}
              </div>
            </b-form-group>
            <b-form-checkbox
              id="checkbox-1"
              v-model="fechaFinEstate"
              name="checkbox-1"
              :value=true
              :unchecked-value=false
            >
              Continua en la misma ubicacion
            </b-form-checkbox>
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
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.dependencias.show",
  props: ["rol_informacion_documento_legajo","dependencias", "ubicaciones"],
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
        parent_id: null,
      },
      ubicacionDependenciaForm: {
        dependencia_id: null,
        ubicacion_id: null,
        fecha_inicio: null,
        fecha_fin: null,
      },
      fechaFinEstate: false ,

      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ]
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
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    registrar() {
      if(this.fechaFinEstate){
        this.ubicacionDependenciaForm={
          ...this.ubicacionDependenciaForm,
          fecha_fin:null,
        }
      }
      this.ubicacionDependenciaForm={
        ...this.ubicacionDependenciaForm,
        rol_informacion_documento_legajo_id: this.rol_informacion_documento_legajo.id
      }
      this.$inertia.post(route("escalafon.ubicacion_dependencia_historiales.store"), this.ubicacionDependenciaForm);
    },
    actualizar() {
      // debugger;
      console.log("this.legajoForm:", this.institucionForm);
      this.$inertia.put(route("escalafon.dependencias.update", [this.dependencia.id]), this.institucionForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.dependencias.index"));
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
