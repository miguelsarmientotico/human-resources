<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.ubigeos.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.ubigeos.index')">Lista de ubigeos</inertia-link>
          </li>
          <li class="breadcrumb-item active">
            {{ accion }} ubigeo
          </li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Descripcion:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="form.description"
              placeholder="descripcion del ubigeo"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.description" class="text-danger">
              {{ $page.props.errors.description }}
            </div>                               
          </b-form-group>
          <b-form-group id="input-group-3" label="Pais:" label-for="input-3">
            <b-form-input
              id="input-3"
              v-model="form.pais"
              placeholder="pais"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter3"
            ></b-form-input>
            <div v-if="$page.props.errors.pais" class="text-danger">
              {{ $page.props.errors.pais }}
            </div>                               
          </b-form-group>
          <b-form-group id="input-group-4" label="Departamento:" label-for="input-4">
            <b-form-input
              id="input-4"
              v-model="form.dpto"
              placeholder="departamento"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter2"
            ></b-form-input>
            <div v-if="$page.props.errors.dpto" class="text-danger">
              {{ $page.props.errors.dpto }}
            </div>                               
          </b-form-group>
          <b-form-group id="input-group-5" label="Provincia:" label-for="input-5">
            <b-form-input
              id="input-5"
              v-model="form.prov"
              placeholder="provincia"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter2"
            ></b-form-input>
            <div v-if="$page.props.errors.prov" class="text-danger">
              {{ $page.props.errors.prov }}
            </div>                               
          </b-form-group>
          <b-form-group id="input-group-5" label="Distrito:" label-for="input-5">
            <b-form-input
              id="input-5"
              v-model="form.dist"
              placeholder="distrito"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter2"
            ></b-form-input>
            <div v-if="$page.props.errors.dist" class="text-danger">
              {{ $page.props.errors.dist }}
            </div>                               
          </b-form-group>

          <b-form-group id="input-group-5" label="Ubigeo:" label-for="input-5">
            <b-form-input
              id="input-5"
              v-model="form.ubigeo"
              placeholder="ubigeo"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter6"
            ></b-form-input>
            <div v-if="$page.props.errors.ubigeo" class="text-danger">
              {{ $page.props.errors.ubigeo }}
            </div>                               
          </b-form-group>

          <b-form-group
            id="input-group-3"
            label="A Nivel Nacional:"
            label-for="checkboxes"
          >
            <b-form-checkbox
              id="input-40"
              v-model="form.flag_upda"
              name="check-button"
              :disabled="accion == 'Mostrar'"
              switch
            >
              Activo
            </b-form-checkbox>
            <div
              v-if="$page.props.errors.flag_upda"
              class="text-danger"
            >
              {{ $page.props.errors.flag_upda }}
            </div>
          </b-form-group>
          <div v-if="form.flag_upda">
            <b-form-group id="input-group-2" label="Parent Location:" label-for="input-2">
              <b-form-select 
                id="input-9" 
                v-model="form.parent_id"
                :disabled="accion == 'Mostrar'"
              >
                <template v-slot:first>
                  <option :value="null" selected >
                    Seleccione...
                  </option>
                </template>
                <option
                  v-for="ubig in ubigeost"
                  :key="ubig.id"
                  :value="ubig.id"
                >
                  {{ ubig.description }}
                </option>
              </b-form-select>
              <div v-if="$page.props.errors.institucion" class="text-danger">
                {{ $page.props.errors.institucion }}
              </div>
            </b-form-group>
          </div>
          <b-button
            v-if="accion == 'Crear'"
            @click="registrar"
            variant="success"
          >
            Registrar
          </b-button>
          <b-button
            v-else-if="accion == 'Mostrar'"
            @click="accion = 'Editar'"
            variant="warning"
          >Editar</b-button
        >
          <b-button
            v-else-if="accion == 'Editar'"
            @click="actualizar"
            variant="success"
          >
            Actualizar
          </b-button>
        </b-form>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "ubigeos.mostrar",
  props: ["ubigeo", "ubigeos"],
  components: {
    AdminLayout
  },
  data() {
    return {
      accion: "",
      form: {
        flag_upda: false,
        parent_id: null,
      },
      ubigeost: []
    };
  },
  created() {
    this.ubigeost= this.ordenarUbigeos()
    console.log(this.ubigeost);
    if (!this.ubigeo || !this.ubigeo.id) {
      this.accion = "Crear";
    } else {
      this.form = {
        id: this.ubigeo.id,
        pais: this.ubigeo.pais,
        dpto: this.ubigeo.dpto,
        prov: this.ubigeo.prov,
        dist: this.ubigeo.dist,
        description: this.ubigeo.description,
        flag_upda: this.ubigeo.flag_upda? true: false,
        ubigeo: this.ubigeo.ubigeo,
        parent_id: this.ubigeo.parent_id,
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
    formatter3 (value) {
      return this.formatter(value).substring(0,3);
    },
    formatter2 (value) {
      return this.formatter(value).substring(0,2);
    },
    formatter6 (value) {
      return this.formatter(value).substring(0,6);
    },

    ordenarUbigeos() {
      let ubigeosRes = [];
      const ubigeosTemp = this.ubigeos.filter(element => element.parent_id===1);
      for(let i = 0;i<ubigeosTemp.length; i++){
        ubigeosRes.push(ubigeosTemp[i]);
        let ubigeost = this.ubigeos.filter(element => element.parent_id===ubigeosTemp[i].id);
        for(let j = 0;j<ubigeost.length; j++){
          ubigeost[j].description = `--${ubigeost[j].description}`;
          ubigeosRes.push(ubigeost[j]);
        }
      }
      return ubigeosRes;
    },
    registrar() {
      if(this.form.flag_upda === false){
        this.form.parent_id =null;
      }
      this.$inertia.post(route("escalafon.ubigeos.store"), this.form);
    },
    actualizar() {
      this.$inertia.put(route("escalafon.ubigeos.update", [this.ubigeo.id]), this.form);
    }
  }
};
</script>
