<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.ubigeos.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.ubigeos.index')">Lista de Ubigeos</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} ubigeo</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>

          <b-form-checkbox
            id="checkbox-1"
            v-model="esPais"
            name="checkbox-1"
            :disabled="accion == 'Mostrar'"
          >
            Fuera del Peru
          </b-form-checkbox>
          <div v-if="esPais">
            <b-form-group id="input-group-2" label="Pais:" label-for="input-2">
              <b-form-input
                id="input-2"
                v-model="ubigeoForm.pais"
                placeholder="Pais"
                autocomplete="off"
                :readonly="accion == 'Mostrar'"
              ></b-form-input>
              <div v-if="$page.props.errors.descripcion" class="text-danger">
                {{ $page.props.errors.descripcion }}
              </div>
            </b-form-group>
          </div>
          <div v-else>
            <b-form-checkbox
              id="checkbox-2"
              v-model="esProvincia"
              name="checkbox-2"
              :disabled="accion == 'Mostrar'"
            >
              Agregar una Provincia
            </b-form-checkbox>

            <div v-if="esProvincia">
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
              <b-form-checkbox
                id="checkbox-3"
                v-model="esDistrito"
                name="checkbox-3"
                :disabled="accion == 'Mostrar' "
              >
                Agregara un Distrito
              </b-form-checkbox>
              <div v-if="esDistrito">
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
              </div>
            </div>
          </div>
          <b-form-group id="input-group-2" label="Descripcion:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="ubigeoForm.descripcion"
              placeholder="Descripcion"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <b-button v-if="accion == 'Crear'" @click="registrar" variant="success">
            Registrar {{ubicacion()}}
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
  name: "escalafon.ubigeos.show",
  props: ["ubigeo","ubigeos"],
  components: {
    AdminLayout,
    TableCargoLaboral,
    FormCargoLaboral
  },
  data() {
    return {
      esPais: false,
      esDepartamento: false,
      esProvincia: false,
      esDistrito: false,

      ubigeosLocales: {
        pais:null,
        departamento:null,
        provincia:null,
        distrito:null,
      },
      accion: "",
      ubigeoForm: {
      },
    };
  },
  created() {
    
    if (!this.ubigeo || !this.ubigeo.id) {
      this.accion = "Crear";
    } else {
      this.ubigeoForm = {
        pais: this.ubigeo.pais,
        dpto: this.ubigeo.dpto,
        prov: this.ubigeo.prov,
        dist: this.ubigeo.dist,
        description: this.ubigeo.description,
        flag_upda: this.ubigeo.flag_upda,
        ubigeo: this.ubigeo.ubigeo,
        parent_id: this.ubigeo.parent_id,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    getUbigeos(uSelected){
      return this.ubigeos.filter(ubigeo => ubigeo.parent_id===uSelected);
    },
    ubicacion() {
      if(this.esPais){
        return "Pais";
      }
      if(this.esDistrito){
        return "Distrito";
      }
      if(this.esProvincia){
        return "Provincia";
      }
      return "Departamento";
    },
    registrar() {
      if(this.esPais){
        const ubigeoLast = this.ubigeos.filter(element=>!element.flag_upda);
        const lastElement = (parseInt(ubigeoLast[ubigeoLast.length - 1].ubigeo)+1).toString() ;
        this.ubigeoForm = {
          ...this.ubigeoForm,
          pais: this.ubigeoForm.description.subString(0,3).toUpperCase(),
          dpto: '00',
          prov: '00',
          dist: '00',
          description: this.ubigeoForm.description,
          flag_upda: false,
          ubigeo: '0'.repeat(lastElement.length%6)+lastElement,
          parent_id: null,
        };
      }
      else{
        const ubigeoLast = this.ubigeos.filter(element=>element.flag_upda && element.parent_id === 1);
        const lastElement = (parseInt(ubigeoLast[ubigeoLast.length - 1].dpto)+1).toString() ;
        if(this.esDepartamento){
          this.ubigeoForm = {
            ...this.ubigeoForm,
            pais: 'PER',
            dpto: '0'.repeat(lastElement.length%2)+lastElement,
            prov: '00',
            dist: '00',
            description: this.ubigeoForm.description,
            flag_upda: false,
            ubigeo: '0'.repeat(lastElement.length%6)+lastElement,
            parent_id: null,
          };
        }
        else if(this.esProvincia){
          this.ubigeoForm = {
            ...this.ubigeoForm,
            pais: this.ubigeoForm.description.subString(0,3).toUpperCase(),
            dpto: '00',
            prov: '00',
            dist: '00',
            description: this.ubigeo.description,
            flag_upda: false,
            ubigeo: '0'.repeat(lastElement.length%6)+lastElement,
            parent_id: null,
          };
        }
        else if(this.esDistrito){
          this.ubigeoForm = {
            ...this.ubigeoForm,
            pais: this.ubigeoForm.description.subString(0,3).toUpperCase(),
            dpto: '00',
            prov: '00',
            dist: '00',
            description: this.ubigeo.description,
            flag_upda: false,
            ubigeo: '0'.repeat(lastElement.length%6)+lastElement,
            parent_id: null,
          };
        }
      }
      this.ubigeoForm = {
        pais: this.esPais? 'PER':description.subString(0,3).toUpperCase(),
        dpto: this.ubigeo.dpto,
        prov: this.ubigeo.prov,
        dist: this.ubigeo.dist,
        description: this.ubigeo.description,
        flag_upda: this.ubigeo.flag_upda,
        ubigeo: this.ubigeo.ubigeo,
        parent_id: this.ubigeo.parent_id,
      };
      console.log("se inicio el registro")
      this.$inertia.post(route("escalafon.ubigeos.store"), this.ubigeoForm);
    },
    actualizar() {
      // debugger;
      // console.log("this.legajoForm:", this.legajoForm);
      this.$inertia.put(route("escalafon.ubigeos.update", [this.ubigeo.id]), this.ubigeoForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.ubigeos.index"));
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
