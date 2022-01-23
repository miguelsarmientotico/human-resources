<template>
  <admin-layout>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item ml-auto">
          <inertia-link :href="route('dashboard')">Inicio</inertia-link>
        </li>
        <li class="breadcrumb-item">
          <inertia-link :href="route('supervision.busquedageneral')">
            Busqueda General
          </inertia-link>
        </li>
        <li class="breadcrumb-item">
            Revisar Inscripcion
        </li>
      </ol>
    </nav>
    <div>
      <b-container>
        <b-card>
          <h3>Informacion del postulante</h3>
          <p><strong>Nombre: </strong>{{ this.nombre }}</p>
          <p><strong>Nro. Doc: </strong>{{ this.ndoc }}</p>
          <p><strong>Modalidad: </strong>{{ this.modalidad }}</p>
          <p><strong>Codigo Web: </strong>{{ this.codigo_web }}</p>
          <hr />
          <h3>Recibos</h3>
          <b-table
            :items="items"
            :fields="fields"
            select-mode="multi"
            selectable
            bordered
            head-variant="dark"
            responsive="sm"
            @row-selected="onRowSelected"
          >
          </b-table>
        </b-card>
      </b-container>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "operador.reportes.descuento",
  props: [
    "recibos",
    "suficiencia",
    "nombre",
    "ndoc",
    "modalidad",
    "inscripcion_id",
    "codigo_web"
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
        { key: "monto_concepto", label: "Monto" },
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
    nroResolucionState() {
      if (!this.form.nro_resolucion) return null;
      let parts = this.form.nro_resolucion.split("-");
      if (parts.length != 3) return false;
      return parts[1].length == 4 && parts[2].length > 0;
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

      // Request disccount on selected recibos
      this.form.recibo_concepto_ids = this.recibo_conceptos.map(
        ({ id, concepto_monto_id }) => [id, concepto_monto_id]
      );
      this.form.inscripcion_id = this.inscripcion_id;

      this.$inertia.post(route("operador.descuentos.aplicar"), this.form);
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
