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
        <b-row style="padding-bottom: 0.65rem">
          <b-col>
            <b-input-group prepend="Descripcion:" class="mt-3">
              <b-form-input
                v-model="documentoPatrimonioForm.descripcion"
                placeholder="Ingrese la descripcion y/o concepto del patrimonio"
                autocomplete="off"
                :readonly="accion == 'Mostrar'"
                :formatter="formatter"
              >
              </b-form-input>
              <!-- <b-input-group-append>
                <b-button variant="outline-success">Button</b-button>
                <b-button variant="info">Button</b-button>
              </b-input-group-append> -->
            </b-input-group>
            <!-- <b-form-group
              label="Descripcion:" label-for="input-2">
            <b-form-input
                v-model="institucionForm.descripcion"
                placeholder="Descripcion"
                autocomplete="off"
                :readonly="accion == 'Mostrar'"
                :formatter="formatter"
              ></b-form-input>
            </b-form-group> -->
          </b-col>
          <b-col>
            <b-input-group prepend="Enlace:" class="mt-3">
              <b-form-input
                v-model="documentoPatrimonioForm.enlace_documento"
                placeholder="Ingrese el enlace y/o link del documento"
                autocomplete="off"
                :readonly="accion == 'Mostrar'"
                :formatter="formatter"
              >
              </b-form-input>
            </b-input-group>
            <!-- <b-form-group
              label="Enlace:" label-for="input-2">
            <b-form-input
                v-model="institucionForm.descripcion"
                placeholder="Enlace y/o Link del documento"
                autocomplete="off"
                :readonly="accion == 'Mostrar'"
                :formatter="formatter"
              ></b-form-input>
            </b-form-group> -->
          </b-col>
        </b-row>
        <hr>
        <b-row>
          <b-col>
              <!-- 123 -->
              <div v-for="(input, i) in patrimonioForm" :key="i">
                <b-row style="padding-bottom: .65rem;">
                  <b-col class="text-center">
                    <label for="duration" style="font-size: 15px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
                    variant="dark"><b>Patrimonio Concepto #{{i+1}}</b></label>
                  </b-col>
                </b-row>
                <b-row style="padding-top: 0rem; padding-left: 1rem; padding-right: 1rem;">
                  <b-col cols="3">
                    <b-form-group label="Concepto:"
                    label-size="sm"
                    >
                        <b-form-input
                        size="sm"
                        v-model="input.descripcion"
                        placeholder="Ingrese concepto"
                        type="text"
                        required
                        autocomplete="off"
                        trim
                        ></b-form-input>
                    </b-form-group>
                  </b-col>
                  <b-col cols="3">
                    <b-form-group label="Monto:"
                    label-size="sm"
                    >
                        <b-form-input
                        size="sm"
                        v-model="input.monto"
                        placeholder="Ingrese monto"
                        type="text"
                        required
                        autocomplete="off"
                        trim
                        ></b-form-input>
                    </b-form-group>
                  </b-col>
                  <b-col cols="3">
                    <b-form-group label="Razon:"
                    label-size="sm"
                    >
                        <b-form-input
                        size="sm"
                        v-model="input.razon"
                        placeholder="Ingrese razón"
                        type="text"
                        required
                        autocomplete="off"
                        trim
                        ></b-form-input>
                    </b-form-group>
                  </b-col>
                  <b-col cols="3">
                    <b-form-group label="Tipo Movimiento:"
                    label-size="sm"
                    >
                        <b-form-input
                        size="sm"
                        v-model="input.tipo_movimiento_id"
                        placeholder="Ingrese tipo de movimiento"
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
                   Añadir Nuevo Concepto&nbsp;&nbsp;&nbsp;
                </b-button>
              </div>
          </b-col>
        </b-row>
        <hr>
        <b-row class="text-center">
          <b-col>
            <b-button v-if="accion == 'Crear' || accion == 'Editar'" variant="danger" @click="limpiar" squared>Limpiar</b-button>
            <b-button v-if="accion == 'Crear'" @click="validar()" variant="success" squared  
            >
              Registrar
            </b-button>
            <b-button
              v-if="accion == 'Mostrar'"
              @click="accion = 'Editar'"
              variant="warning"
              squared
              >Editar</b-button
            >
            <b-button v-if="accion == 'Editar'" @click="validar()" variant="success" squared
            >Actualizar</b-button>
          </b-col>
        </b-row>
      </b-card>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.ley_ingreso.show",
  props: ["ley_ingreso","patrimonio_concepto"],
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
      documentoPatrimonioForm: {
        descripcion: null,
        enlace_documento: null,
      },
      patrimonioForm: [
        {
          descripcion: null,
          monto: null,
          razon: null,
          tipo_movimiento_id: null,
        },
      ],
    };
  },
  created() {
    console.log("ley_ingreso", this.ley_ingreso);
    console.log("ley_ingreso", this.patrimonio_concepto);
    if (!this.ley_ingreso || !this.ley_ingreso.id) {
      this.accion = "Crear";
    } else {
      this.documentoPatrimonioForm = {
        descripcion: this.ley_ingreso.descripcion,
        enlace_documento: this.ley_ingreso.enlace_documento,
      };
      if(this.patrimonio_concepto.length >= 1){
        for(let i=0; i<this.patrimonio_concepto.length; i++){
          if(i == 0){
            this.patrimonioForm[0] = {
              descripcion: this.patrimonio_concepto[i].descripcion,
              monto: this.patrimonio_concepto[i].monto,
              razon: this.patrimonio_concepto[i].razon,
              tipo_movimiento_id: this.patrimonio_concepto[i].tipo_movimiento_id,
            }
          }
          else{
            this.patrimonioForm.push({
              descripcion: this.patrimonio_concepto[i].descripcion,
              monto: this.patrimonio_concepto[i].monto,
              razon: this.patrimonio_concepto[i].razon,
              tipo_movimiento_id: this.patrimonio_concepto[i].tipo_movimiento_id,
            });
          }
        }
      }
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
