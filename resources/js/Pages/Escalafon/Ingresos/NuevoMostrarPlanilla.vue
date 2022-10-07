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
      <div>
      <b-alert variant="secondary" show>
        <b-row>
          <b-col></b-col>
          <b-col cols="8">
            <b-card
              style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
              border-variant="secondary"
              header="Nuevo Concepto"
              header-bg-variant="secondary"
              header-text-variant="white"      
            >
              <b-row>
                <b-col>
                    <div v-for="(input, i) in patrimonioForm" :key="i">
                      <b-row style="padding-bottom: .65rem;">
                        <b-col class="text-center">
                          <label for="duration" style="font-size: 15px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
                          variant="dark"><b>Concepto #{{i+1}}</b></label>
                        </b-col>
                      </b-row>
                      <b-row style="padding-top: 0rem; padding-left: 1rem; padding-right: 1rem;">
                        <b-col cols="12">
                          <b-form-group label="Concepto:"
                          label-size="sm"
                          >
                              <b-form-input
                              size="sm"
                              :disabled="accion == 'Mostrar'"
                              v-model="input.descripcion"
                              placeholder="Ingrese concepto"
                              type="text"
                              required
                              autocomplete="off"
                              trim
                              ></b-form-input>
                          </b-form-group>
                        </b-col>
                      </b-row>
                      <b-row style="padding-top: 0rem; padding-left: 1rem; padding-right: 1rem;">
                        <b-col cols="4">
                          <b-form-group label="Monto:"
                          label-size="sm"
                          >
                              <b-form-input
                              size="sm"
                              :disabled="accion == 'Mostrar'"
                              v-model="input.monto"
                              placeholder="Ingrese monto"
                              type="text"
                              required
                              autocomplete="off"
                              trim
                              ></b-form-input>
                          </b-form-group>
                        </b-col>
                        <b-col cols="4">
                          <b-form-group label="Razon:"
                          label-size="sm"
                          >
                              <b-form-input
                              size="sm"
                              :disabled="accion == 'Mostrar'"
                              v-model="input.razon"
                              placeholder="Ingrese razón"
                              type="text"
                              required
                              autocomplete="off"
                              trim
                              ></b-form-input>
                          </b-form-group>
                        </b-col>
                        <b-col cols="4">
                          <b-form-group label-size="sm"  label="Tipo de Movimiento:" 
                              invalid-feedback="Seleccione Tipo Movimiento"
                              >
                                <b-form-select
                                  v-model="input.tipo_movimiento_id"
                                  size="sm"
                                  :disabled="accion == 'Mostrar'"
                                  trim
                                  >
                                  <template v-slot:first>
                                    <option :value="null" disabled>Seleccione Tipo Movimiento</option>
                                  </template>
                                </b-form-select>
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
                        Agregar
                      </b-button>
                    </div>
                </b-col>
              </b-row>
              <hr>
              <b-row class="text-center">
                <b-col>
                  <b-button variant="success" squared  
                  >
                    Registrar
                  </b-button>
                  <b-button
                    variant="warning"
                    squared
                    >Editar</b-button
                  >
                  <b-button variant="success" squared
                  >Actualizar</b-button>
                </b-col>
              </b-row>
            </b-card>
          </b-col>
          <b-col></b-col>
        </b-row>
      </b-alert>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "escalafon.ingresos.show",
  props: [],
  components: {
    AdminLayout,
  },
  data() {
    return {
      accion: "",
      patrimonioForm: [
        {
          id: null,
          descripcion: null,
          monto: null,
          razon: null,
          tipo_movimiento_id: null,
        },
      ],
    };
  },
  created() {
  },
  methods: {
    add() {
      this.patrimonioForm.push({
        id: null,
        descripcion: null,
        monto: null,
        razon: null,
        tipo_movimiento_id: null,
      });
    },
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
