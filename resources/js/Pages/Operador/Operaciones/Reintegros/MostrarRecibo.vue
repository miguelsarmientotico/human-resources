<template>
  <admin-layout>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item ml-auto">
          <inertia-link :href="route('dashboard')">Inicio</inertia-link>
        </li>
        <li class="breadcrumb-item">
          <inertia-link :href="route('operador.descuentos.show')">
            Reintegros
          </inertia-link>
        </li>
      </ol>
    </nav>
    <div>
      <b-alert show variant="warning" v-if="suficiencia"
        >El descuento se aplicara solo al monto de la inscripción</b-alert
      >
      <b-alert
        show
        dismissible
        variant="success"
        v-if="$page.props.successMessage"
        >{{ $page.props.successMessage }}</b-alert
      >
      <b-alert
        show
        dismissible
        variant="danger"
        v-if="$page.props.errorMessage"
        >{{ $page.props.errorMessage }}</b-alert
      >
      <b-container>
        <b-card>
          <h3>Informacion del postulante</h3>
          <p><strong>Nombre: </strong>{{ this.nombre }}</p>
          <p><strong>Nro. Doc: </strong>{{ this.ndoc }}</p>
          <p><strong>Modalidad: </strong>{{ this.modalidad }}</p>
          <hr />
          <h3>Recibos</h3>
          <b-table
            :items="items"
            :fields="fields"
            select-mode="multi"
            bordered
            head-variant="dark"
            responsive="sm"
          >
            <template v-slot:cell(descuento)="row">
              <b-badge v-show="row.item.descuento" variant="primary"
                >{{ row.item.descuento }}%</b-badge
              >
            </template>
          </b-table>
          <b-button @click="agregarDescuento()"> Generar Reintegro </b-button>
        </b-card>
      </b-container>
    </div>
    <b-modal
      id="modal-disccount"
      ref="disccount-modal"
      title="Aplicar Reintegro"
      @hidden="resetModal"
      @show="resetModal"
      @ok="handleOk"
    >
      <form ref="form" @submit.stop.prevent="handleSubmit">
        <b-form-group label="Monto de Reintegro" label-for="monto-calculado">
          <b-form-input
            id="name-input"
            v-model="form.monto_calculado_total"
            required
          ></b-form-input>
        </b-form-group>
        <b-form-group label="Motivo del Reintegro" label-for="resolucion">
          <b-form-input
            id="resolucion"
            v-model="form.nro_resolucion"
            required
            aria-describedby="input-live-feedback"
          ></b-form-input>
        </b-form-group>
      </form>
    </b-modal>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "operador.reportes.reintegro",
  props: [
    "recibos",
    "suficiencia",
    "nombre",
    "ndoc",
    "modalidad",
    "inscripcion_id",
  ],
  components: {
    AdminLayout,
  },
  data() {
    return {
      numero_resolucion: null,
      anio: null,
      oficina: null,
      fields: [
        "concepto",
        "monto_concepto",
        "descuento",
        "monto_a_pagar",
        "nro_resolucion",
        "monto_pagado",
        "fecha_pagado",
      ],
      form: {
        id: null,
        monto_calculado_total: this.monto_calculado_total,
        descuento: null,
        nro_resolucion: null,
        recibo_concepto_ids: [],
      },
      nameState: null,
      recibo_conceptos: [],
    };
  },
  created() {
    if (this.recibos.length == 0) {
      alert("El postulante no tiene recibos generados.");
      return;
    }
    let nro_resolucion = this.recibos[0].nro_resolucion;
    if (nro_resolucion != null) {
      var indice_1 = nro_resolucion.indexOf("-");
      var indice_2 = nro_resolucion.lastIndexOf("-");
      var indice_3 = nro_resolucion.length;

      this.numero_resolucion = nro_resolucion.substring(0, indice_1);
      this.anio = nro_resolucion.substring(indice_1 + 1, indice_2);
      this.oficina = nro_resolucion.substring(indice_2 + 1, indice_3);
    }
  },
  computed: {
    monto_calculado_total() {
      let monto_total = 0;
      this.recibo_conceptos.forEach((item) => {
        monto_total += Number(item.monto_concepto);
      });
      return monto_total;
    },
    monto_descontado_total() {
      if (this.monto_calculado_total && this.form.descuento) {
        if (this.form.descuento == 100) {
          return 5;
        }
        let monto =
          this.monto_calculado_total -
          (this.monto_calculado_total * this.form.descuento) / 100;
        monto = Math.ceil(monto * 10) / 10;
        return monto > 0 ? monto.toFixed(2) : monto;
      }
      return null;
    },
    items() {
      var items = [];
      if (this.recibos.length > 0) {
        items = Object.assign([], this.recibos);
        items.forEach((item) => {
          if (item.monto_pagado != null || item.descuento_recibo != null) {
            item = this.setRowVariant(item);
          }
        });
      }
      return items;
    },
  },
  methods: {
    onRowSelected(items) {
      this.recibo_conceptos = items;
    },
    agregarDescuento() {
      //this.recibo_seleccionado = {...item};
      this.$bvModal.show("modal-disccount");
    },
    checkFormValidity() {
      const valid = this.$refs.form.checkValidity();
      this.nameState = valid;
      return valid;
    },
    resetModal() {
      this.form = {
        id: null,
        monto_calculado_total: this.monto_calculado_total,
        descuento: null,
        nro_resolucion: null,
      };
    },
    handleOk(bvModalEvt) {
      // Prevent modal from closing
      bvModalEvt.preventDefault();
      // Trigger submit handler
      this.handleSubmit();
    },
    handleSubmit() {
      // Exit when the form isn't valid
      if (!this.checkFormValidity()) {
        return;
      }

      this.form.inscripcion_id = this.inscripcion_id;

      this.$inertia.post(
        route("operador.descuentos.aplicar_reintegro"),
        this.form
      );
      /*axios
                .post(route("operador.descuentos.aplicar"), this.form)
                .then(response => {
                    console.log(response.data);
                })
                .catch(error => {
                    console.log(error);
                })*/

      // Hide the modal manually
      this.$nextTick(() => {
        this.$bvModal.hide("modal-disccount");
      });
    },
    setRowVariant(item) {
      return (item._rowVariant = "row-disabled");
    },
  },
};
</script>

<style>
input[type="number"]::-webkit-inner-spin-button,
input[type="number"]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

input[type="number"] {
  -moz-appearance: textfield;
}
.b-table-sticky-header > .table,
.table-responsive > .table,
[class*="table-responsive-"] > .table {
  margin-bottom: 0;
}

.table .table-row-disabled {
  background-color: greenyellow;
  cursor: not-allowed !important;
  pointer-events: none !important;
}
</style>
