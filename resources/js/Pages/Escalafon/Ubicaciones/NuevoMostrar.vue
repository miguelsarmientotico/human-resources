<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.ubicaciones.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.ubicaciones.index')">Lista de ubicaciones</inertia-link>
          </li>
          <li class="breadcrumb-item active">
            {{ accion }} ubicación
          </li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-1" label="Nombre:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="form.nombre"
              placeholder="Nombre de la ubicacion"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.description" class="text-danger">
              {{ $page.props.errors.description }}
            </div>                               
          </b-form-group>
          <b-form-group id="input-group-2" label="Descripcion:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="form.descripcion"
              placeholder="descripcion de la ubicacion"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.description" class="text-danger">
              {{ $page.props.errors.description }}
            </div>                               
          </b-form-group>
          <b-form-group id="input-group-2" label="Parent Location:" label-for="input-2">
            <b-form-select 
              id="input-9" 
              v-model="form.parent_id"
              :disabled="accion == 'Mostrar'"
            >
              <template v-slot:first>
                <option :value="null" selected >
                  Ninguno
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
            <div v-if="$page.props.errors.institucion" class="text-danger">
              {{ $page.props.errors.institucion }}
            </div>
          </b-form-group>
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
  name: "ubicaciones.mostrar",
  props: ["ubicacione", "ubicaciones"],
  components: {
    AdminLayout
  },
  data() {
    return {
      accion: "",
      form: {
        parent_id: null,
      },
      ubigeost: []
    };
  },
  created() {
    //this.ubigeost= this.ordenarUbigeos()
    if (!this.ubicacione || !this.ubicacione.id) {
      this.accion = "Crear";
    } else {
      this.form = {
        id: this.ubicacione.id,
        nombre: this.ubicacione.nombre,
        descripcion: this.ubicacione.descripcion,
        parent_id: this.ubicacione.parent_id,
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
      console.log("ubi", this.form);
      this.$inertia.post(route("escalafon.ubicaciones.store"), this.form);
    },
    actualizar() {
      this.$inertia.put(route("escalafon.ubicaciones.update", [this.ubicacione.id]), this.form);
    }
  }
};
</script>
