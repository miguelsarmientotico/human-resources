<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.documento_legajos.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.documento_legajos.index')">Lista de Documentos Legajo</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Documento Legajo</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Archivo:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="documentoLegajoForm.archivo_id"
              placeholder="Archivo"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Tipo de Documento Legajo:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="documentoLegajoForm.tipo_documento_legajo_id"
              placeholder="Tipo de Documento Legajo"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Rol Informacion Documento Legajo:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="documentoLegajoForm.rol_informacion_documento_legajo_id"
              placeholder="Rol Informacion Documento Legajo Id"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-1" label="Archivo:" label-for="input-2">
            <b-form-select 
              id="input-9" 
              v-model="documentoLegajoForm.archivo_id"
              :disabled="accion == 'Mostrar'"
            >
              <template v-slot:first>
                <option 
                  :value="null" 
                  :key="null" 
                  selected 
                  disabled
                >
                  Seleccionar Archivo
                </option>
              </template>
              <option
                v-for="archivo in archivos"
                :key="archivo.id"
                :value="archivo.id"
              >
                {{ archivo.nombre }}
              </option>
            </b-form-select>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Tipo de Documento Legajo:" label-for="input-2">
            <b-form-select 
              id="input-9" 
              v-model="documentoLegajoForm.tipo_documento_legajo_id"
              :disabled="accion == 'Mostrar'"
            >
              <template v-slot:first>
                <option 
                  :value="null" 
                  :key="null" 
                  selected 
                  disabled
                >
                  Seleccionar Tipo de Documento Legajo
                </option>
              </template>
              <option
                v-for="tipo_documento_legajo in tipo_documento_legajos"
                :key="tipo_documento_legajo.id"
                :value="tipo_documento_legajo.id"
              >
                {{ tipo_documento_legajo.nombre }}
              </option>
            </b-form-select>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-3" label="Rol Informacion Documento Legajo:" label-for="input-2">
            <b-form-select 
              id="input-9" 
              v-model="documentoLegajoForm.rol_informacion_documento_legajo_id"
              :disabled="accion == 'Mostrar'"
            >
              <template v-slot:first>
                <option 
                  :value="null" 
                  :key="null" 
                  selected 
                  disabled
                >
                  seleccione Rol Informacion Documento Legajo
                </option>
              </template>
              <option
                v-for="rol_informacion_documento_legajo in rol_informacion_documento_legajos"
                :key="rol_informacion_documento_legajo.id"
                :value="rol_informacion_documento_legajo.id"
              >
                {{ rol_informacion_documento_legajo.path }}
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
  name: "escalafon.documento_legajos.show",
  props: ["documento_legajo","archivos","tipo_documento_legajos","rol_informacion_documento_legajos"],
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
      documentoLegajoForm: {
      },

      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ]
      // datapicker'
    }; }, created() { if (!this.documento_legajo || !this.documento_legajo.id) { this.accion = "Crear";
    } else {
      this.documentoLegajoForm = {
        archivo_id: this.documento_legajo.archivo_id,
        tipo_documento_legajo_id: this.documento_legajo.tipo_documento_legajo_id,
        rol_informacion_documento_legajo_id: this.documento_legajo.rol_informacion_documento_legajo_id,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    formatter (value) {
      return value.toUpperCase()
    },
    registrar() {
      this.$inertia.post(route("escalafon.documento_legajos.store"), this.documentoLegajoForm);
    },
    actualizar() {
      // debugger;
      console.log("this.legajoForm:", this.documentoLegajoForm);
      this.$inertia.put(route("escalafon.documento_legajos.update", [this.documento_legajo.id]), this.documentoLegajoForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.documento_legajos.index"));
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
