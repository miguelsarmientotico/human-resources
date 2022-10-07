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
              <b-col>
            <b-input-group prepend="Nivel:" class="mt-3">
              <b-form-input
                v-model="documentoPatrimonioForm.nivel"
                placeholder="Ingrese Nivel"
                autocomplete="off"
                :readonly="accion == 'Mostrar'"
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
                <b-row>
                  <b-col class="text-center">
                    <b-alert show variant="info">
                      <label for="duration" style="font-size: 15px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
                      variant="primary"><b>PATRIMONIO CONCEPTO #{{i+1}}</b></label>
                    </b-alert>
                  </b-col>
                </b-row>
                <b-row style="padding-top: 0rem; padding-left: 1rem; padding-right: 1rem;">
                  <b-col cols="6">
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
                  <b-col cols="6">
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
                </b-row>
                <b-row style="padding-top: 0rem; padding-left: 1rem; padding-right: 1rem;">
                  <b-col cols="6">
                    <b-form-group label="Porcentaje:"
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
                  <b-col cols="6">
                    <!-- <b-form-group label="Tipo Movimiento:"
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
                    </b-form-group> -->
                    
                    <b-form-group label-size="sm"  label="Tipo de Movimiento:" 
                        invalid-feedback="Seleccione Tipo Movimiento"
                        >
                          <b-form-select
                            v-model="input.tipo_movimiento_id"
                            size="sm"
                            :disabled="accion == 'Mostrar'"
                            :options="tipo_movimiento"
                            trim
                            >
                            <template v-slot:first>
                              <option :value="null" disabled>Seleccione Tipo Movimiento</option>
                            </template>
                          </b-form-select>
                      </b-form-group>
                  </b-col>
                </b-row>
                <!-- <b-row style="padding-top: 0rem; padding-left: 1rem; padding-right: 1rem;">
                  <b-col cols="6">
                 <b-form-input
                        size="sm"
                        :disabled="accion == 'Mostrar'"
                        v-model="input.nivel"
                        placeholder="Ingrese Nivel"
                        type="text"
                        required
                        autocomplete="off"
                        trim
                        ></b-form-input>
                  </b-col>
                  <b-col cols="6">
                  </b-col>
                </b-row> -->
              <hr>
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
            <!-- <b-button v-if="accion == 'Crear' || accion == 'Editar'" variant="danger" @click="limpiar" squared>Limpiar</b-button> -->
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
  props: ["ley_ingreso","patrimonio_concepto","tipo_movimiento"],
  components: {
    AdminLayout,
    TableCargoLaboral,
    FormCargoLaboral
  },
  data() {
    return {
      accion: "",
      documento_patrimonio_id:null,
      dependencias: [],
      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ],
      institucionForm: {},
      documentoPatrimonioForm: {
        id: null,
        descripcion: null,
        enlace_documento: null,
        nivel:null,
      },
      patrimonioForm: [
        {
          id: null,
          descripcion: null,
          monto: null,
          razon: null,
          tipo_movimiento_id: null,
          nivel:null,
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
        id: this.ley_ingreso.id,
        descripcion: this.ley_ingreso.descripcion,
        enlace_documento: this.ley_ingreso.enlace_documento,
        nivel : this.ley_ingreso.nivel,
      };
      // if(this.patrimonio_concepto.length >= 1){
        for(let i = 0; i < this.patrimonio_concepto.length; i++){
          if (i == 0) {
            this.patrimonioForm[0] = {
              id: this.patrimonio_concepto[i].id,
              descripcion: this.patrimonio_concepto[i].descripcion,
              monto: this.patrimonio_concepto[i].monto,
              razon: this.patrimonio_concepto[i].razon,
              tipo_movimiento_id: this.patrimonio_concepto[i].tipo_movimiento_id,
            };
          } else {
            this.patrimonioForm.push({
              id: this.patrimonio_concepto[i].id,
              descripcion: this.patrimonio_concepto[i].descripcion,
              monto: this.patrimonio_concepto[i].monto,
              razon: this.patrimonio_concepto[i].razon,
              tipo_movimiento_id: this.patrimonio_concepto[i].tipo_movimiento_id,
            });
          }
        }
      // }
      this.accion = "Mostrar";
    }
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
    formatter (value) {
      if(parseInt(value)){
        return "";
      }
      return value.toUpperCase();
    },
     validar(){
      if(this.accion == "Crear")
        this.registrar();
      else if(this.accion == "Editar")
        this.actualizar();
    },
    registrar() {
       const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
        };
      let formData = new FormData();
      const json = JSON.stringify(this.documentoPatrimonioForm);
      const json1 = JSON.stringify(this.patrimonioForm);
      formData.append("patrimonioForm", json1);
      formData.append("documentoPatrimonioForm", json);
      axios
        .post("escalafon/registrar-ley-ingresos", formData, config)
        .then((response) => {
          if(response.data.status){
            this.documento_patrimonio_id = response.data.documento_patrimonio_id;
            console.log(this.documento_patrimonio_id );
            this.accion = "Mostrar";  
            this.show_mensaje(response.data.mensaje, response.data.status);
          }
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
      });

    },
    actualizar() {
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      let formData = new FormData();
      const json = JSON.stringify(this.documentoPatrimonioForm);
      const json1 = JSON.stringify(this.patrimonioForm);
      formData.append("patrimonioForm", json1);
      formData.append("documentoPatrimonioForm", json);

      axios
        .post("escalafon/actualizar-ley-ingresos", formData, config)
        .then((response) => {
          if(response.data.status){
            this.documento_patrimonio_id = response.data.documento_patrimonio_id;
            console.log(this.documento_patrimonio_id );
            this.accion = "Mostrar";  
            this.show_mensaje(response.data.mensaje, response.data.status);
          }
        })
        .catch((error) => {
          this.$forceUpdate();
          console.log("Error: " + error);
      });

    },
    cancelar() {
      this.$inertia.get(route("escalafon.ley_ingresos.index"));
    },
    show_mensaje(mensaje, status) {
      const h = this.$createElement;
      const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [mensaje]);
      const vNodesTitle = h(
        "div",
        { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
        [h("strong", { class: "mr-2" }, "Mensaje:")]
      );
      this.$bvToast.toast([vNodesMsg], {
        title: [vNodesTitle],
        solid: true,
        variant: status ? "success" : "danger",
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
  .label {
    color: #74788D;
    font-size: 14px;
    font-family: "Poppins", "Arial", "Helvetica Neue", sans-serif;
  }
  .input{
    border: #74788D solid 1px;
  }
</style>
