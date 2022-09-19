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
          <li class="breadcrumb-item active">{{ accion }} Institución</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Descripción:" label-for="input-2">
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
          <b-form-group id="input-group-2" label="Tipo de Institución:" label-for="input-2">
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
            <div v-if="$page.props.errors.institucion" class="text-danger">
              {{ $page.props.errors.institucion }}
            </div>
          </b-form-group>
          <b-form-checkbox
            id="checkbox-1"
            v-model="status"
            name="checkbox-1"
            :disabled="accion == 'Mostrar'"
          >
            La institucion esta fuera del Peru?
          </b-form-checkbox>
          <div v-if="!status">
            <b-form-group id="input-group-2" label="Departamento:" label-for="input-2">
              <b-form-select 
                id="input-10" 
                v-model="ubigeosLocales.departamento"
                :disabled="accion == 'Mostrar'"
              >
                <template v-slot:first>
                  <option :value="null" selected disabled>
                    Seleccione...
                  </option>
                </template>
                <option
                  v-for="ubigeo in getUbigeos(1)"
                  :key="ubigeo.id"
                  :value="ubigeo.id"
                >
                  {{ ubigeo.description }}
                </option>
              </b-form-select>
              <div v-if="$page.props.errors.descripcion" class="text-danger">
                {{ $page.props.errors.descripcion }}
              </div>
            </b-form-group>
            <b-form-group id="input-group-2" label="Provincia:" label-for="input-2">
              <b-form-select 
                id="input-10" 
                v-model="ubigeosLocales.provincia"
                :disabled="accion == 'Mostrar'"
              >
                <template v-slot:first>
                  <option :value="null" selected disabled>
                    Seleccione...
                  </option>
                </template>
                <option
                  v-for="ubigeo in getUbigeos(ubigeosLocales.departamento)"
                  :key="ubigeo.id"
                  :value="ubigeo.id"
                >
                  {{ ubigeo.description }}
                </option>
              </b-form-select>
              <div v-if="$page.props.errors.descripcion" class="text-danger">
                {{ $page.props.errors.descripcion }}
              </div>
            </b-form-group>
            <b-form-group id="input-group-2" label="Distrito:" label-for="input-2">
              <b-form-select 
                id="input-10" 
                v-model="ubigeosLocales.distrito"
                :disabled="accion == 'Mostrar'"
              >
                <template v-slot:first>
                  <option :value="null" selected disabled>
                    Seleccione...
                  </option>
                </template>
                <option
                  v-for="ubigeo in getUbigeos(ubigeosLocales.provincia)"
                  :key="ubigeo.id"
                  :value="ubigeo.id"
                >
                  {{ ubigeo.description }}
                </option>
              </b-form-select>
              <div v-if="$page.props.errors.descripcion" class="text-danger">
                {{ $page.props.errors.descripcion }}
              </div>
            </b-form-group>
          </div>
          <div v-else>
            <b-form-group id="input-group-2" label="Pais:" label-for="input-2">
              <b-form-select 
                id="input-10" 
                v-model="ubigeosLocales.pais"
                :disabled="accion == 'Mostrar'"
              >
                <template v-slot:first>
                  <option :value="null" selected disabled>
                    Seleccione...
                  </option>
                </template>
                <option
                  v-for="ubigeo in getUbigeosPaises()"
                  :key="ubigeo.id"
                  :value="ubigeo.id"
                >
                  {{ ubigeo.description }}
                </option>
              </b-form-select>
              <div v-if="$page.props.errors.descripcion" class="text-danger">
                {{ $page.props.errors.descripcion }}
              </div>
            </b-form-group>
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
  name: "escalafon.instituciones.show",
  props: ["institucione","tipo_instituciones", "ubigeos"],
  components: {
    AdminLayout,
    TableCargoLaboral,
    FormCargoLaboral
  },
  data() {

    return {
      status: false,
      accion: "",
      ubigeosLocales: {
        pais:null,
        departamento:null,
        provincia:null,
        distrito:null,
      },
      institucionForm: {
        tipo_institucion_id: null,
        ubigeo_id: null,
      },
      selected: null,
      nacionalidad: false,
    };
  },
  created() {
    if (!this.institucione || !this.institucione.id) {
      this.accion = "Crear";
    } else {
      console.log(this.institucione);
      this.institucionForm = {
        descripcion: this.institucione.descripcion,
        tipo_institucion_id: this.institucione.tipo_institucion_id,
        ubigeo_id: this.institucione.ubigeo_id,
      };
      const nacionalidad = this.ubigeos.find(element => element.id === this.institucione.ubigeo_id);
      console.log('nacionalidad',nacionalidad);
      this.status = !nacionalidad.flag_upda;
      console.log('status',this.status);
      if(nacionalidad.flag_upda){
        console.log('peru');
        const ubigeoDistrito = this.ubigeos.find(element => element.id===this.institucione.ubigeo_id);
        console.log('ubigeo distrito',ubigeoDistrito);
        const ubigeoProvincia = this.ubigeos.find(element => element.id===ubigeoDistrito.parent_id);
        console.log('ubigeo provincia',ubigeoProvincia);
        const ubigeoDepartamento = this.ubigeos.find(element => element.id===ubigeoProvincia.parent_id);
        console.log('ubigeo departamento',ubigeoDepartamento);
        const ubigeoPais = this.ubigeos.find(element => element.id===ubigeoDepartamento.parent_id);
        console.log('ubigeo distrito',ubigeoPais);
        this.ubigeosLocales = {
          distrito: ubigeoDistrito.id,
          provincia: ubigeoDepartamento.id,
          departamento: ubigeoProvincia.id,
          pais: ubigeoPais.id,
        }
      }
      else{
        console.log('pais');
        this.ubigeosLocales = {
          pais: this.institucione.ubigeo_id,
        }
      }

      this.accion = "Mostrar";
    }
  },
  methods: {
    formatter (value) {
      return value.toUpperCase();
    },
    getUbigeosPaises(){
      return this.ubigeos.filter(ubigeo => ubigeo.id!==1 && ubigeo.parent_id===null && ubigeo.flag_upda!==true );
    },
    getUbigeos(uSelected){
      return this.ubigeos.filter(ubigeo => ubigeo.parent_id===uSelected);
    },
    registrar() {
      console.log(this.ubigeosLocales);
      this.institucionForm = {
        ...this.institucionForm,
        ubigeo_id: this.status ? this.ubigeosLocales.pais : this.ubigeosLocales.distrito, 
      }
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
