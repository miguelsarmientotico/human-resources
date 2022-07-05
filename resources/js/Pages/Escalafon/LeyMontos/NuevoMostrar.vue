<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.ley_ingresos.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.ley_ingresos.index')">Lista de Leyes de Ingresos</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Ley Ingreso</li>
        </ol>
      </div>
      <b-card
        style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
        border-variant="secondary"
        header="Información Patrimonio Conceptos"
        header-bg-variant="secondary"
        header-text-variant="white">
        <b-row>
          <b-col style="border: 1px solid; border-color: #74788D; border-radius: 0.5rem;">
            <b-row style="padding-top: 1rem; padding-left: 1rem; padding-right: 1rem;">
              <b-col>
                <b-form-group
                label="Descripcion:" label-for="input-2">
                  <b-form-input
                    v-model="institucionForm.descripcion"
                    placeholder="Descripcion"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    :formatter="formatter"
                  ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group label="Monto:" label-for="input-2">
                  <b-form-input
                    v-model="institucionForm.descripcion"
                    placeholder="Descripcion"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    :formatter="formatter"
                  ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row style="padding-top: 1rem; padding-left: 1rem; padding-right: 1rem;">
              <b-col>
                <b-form-group
                label="Razón:" label-for="input-2">
                  <b-form-input
                    v-model="institucionForm.descripcion"
                    placeholder="Descripcion"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    :formatter="formatter"
                  ></b-form-input>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group label="Tipo de Movimiento:" label-for="input-2">
                  <b-form-input
                    v-model="institucionForm.descripcion"
                    placeholder="Descripcion"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    :formatter="formatter"
                  ></b-form-input>
                </b-form-group>
              </b-col>
            </b-row>
          </b-col>
          <b-col style="border: 1px solid; border-color: #74788D; border-radius: 0.5rem;">
            <b-row style="padding-top: 1rem; padding-left: 1rem; padding-right: 1rem;">
              <b-col>
                <b-form-group label="Tipo Movimiento:" 
                label-for="input-2">
                  <b-form-select
                    placeholder="Descripcion<"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    :formatter="formatter"
                    trim
                  >
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione estado civil</option>
                    </template>
                  </b-form-select>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group label="Documento Patrimonio:" label-for="input-2"
                >
                  <b-form-select
                    placeholder="Descripcion<"
                    autocomplete="off"
                    :readonly="accion == 'Mostrar'"
                    :formatter="formatter"
                    trim
                  >
                    <template v-slot:first>
                      <option :value="null" disabled>Seleccione estado civil</option>
                    </template>
                  </b-form-select>
                </b-form-group>
              </b-col>
            </b-row>
              <!-- 123 -->
              <div v-for="(input, i) in patrimonioForm" :key="i">
                <b-row style="padding-top: 0rem; padding-left: 1rem; padding-right: 1rem;">
                  <b-col cols="6">
                    <b-form-group label="Descripcion:"
                    >
                        <b-form-input
                        v-model="input.descripcion"
                        placeholder="Ingrese numero teléfono y/o celular"
                        type="text"
                        required
                        autocomplete="off"
                        trim
                        ></b-form-input>
                    </b-form-group>
                  </b-col>
                  <b-col cols="6">
                    <b-form-group label="Enlace Documento:"
                    >
                        <b-form-input
                        v-model="input.enlace"
                        placeholder="Ingrese numero teléfono y/o celular"
                        type="text"
                        required
                        autocomplete="off"
                        trim
                        ></b-form-input>
                    </b-form-group>
                  </b-col>
                </b-row>
              </div>
              <div class="pb-3 text-center">
                <b-button 
                  pill
                  size="sm" 
                  variant="info" 
                  @click="add" 
                  class="text-center"
                  >
                  <b-icon icon="plus-circle-fill" size="sm" variant="light"></b-icon>
                   Añadir Ley&nbsp;&nbsp;&nbsp;
                </b-button>
              </div>
          </b-col>
        </b-row>
      </b-card>
      <div class="card-body">
        <b-form>
          <b-form-group label="Descripcion:" label-for="input-2">
            <b-form-input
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
          <b-form-group label="Monto S/. :" label-for="input-2">
            <b-form-input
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

          <b-form-group label="Tipo de Ingreso:" label-for="input-2">
            <b-form-select 
              v-model="institucionForm.dependencia_id"
              :disabled="accion == 'Mostrar'"
            >
              <template v-slot:first>
                <option :value="null" selected disabled>
                  Seleccione una opción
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
  name: "escalafon.ley_ingreso.show",
  props: ["ley_ingreso"],
  components: {
    AdminLayout,
    TableCargoLaboral,
    FormCargoLaboral
  },
  data() {
    return {
      accion: "",
      dependencias: [],
      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ],
      institucionForm: {},
      patrimonioForm: [
        {
          descripcion: null,
          enlace: null,
        },
      ],
    };
  },
  created() {
    if (!this.ley_ingreso || !this.ley_ingreso.id) {
      this.accion = "Crear";
    } else {
      this.institucionForm = {
        descripcion: this.ley_ingreso.descripcion,
      };
      this.accion = "Mostrar";
    }
  },
  methods: {
    add() {
      this.idx++;
      this.patrimonioForm.push({
        descripcion: null,
        enlace: null,
      });
    },
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
    registrar() {
      this.$inertia.post(route("escalafon.ley_ingresos.store"), this.institucionForm);
    },
    actualizar() {
      // debugger;
      console.log("this.legajoForm:", this.institucionForm);
      this.$inertia.put(route("escalafon.ley_ingresos.update", [this.ley_ingreso.id]), this.institucionForm);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.ley_ingresos.index"));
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
  .label {
    color: #74788D;
    font-size: 14px;
    font-family: "Poppins", "Arial", "Helvetica Neue", sans-serif;
  }
  .input{
    border: #74788D solid 1px;
  }
</style>
