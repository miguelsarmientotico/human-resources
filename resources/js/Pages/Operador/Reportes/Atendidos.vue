<template>
  <admin-layout>
    <!-- Table -->
    <report-table
      ref="provider_table"
      :fields="fields"
      :provider_url="'operador/reportes/viewatendidos'"
      :sortBy="'id'"
      :modalidades="modalidades_activas"
      :breadcum_tabs="tabs"
    >
      <template v-slot:cell(acciones)="row">
        <b-button-group>
          <b-button size="sm" variant="success" @click="consulta_selected(row.item)"
              ><b-icon icon="eye"></b-icon
            ></b-button>
        </b-button-group>        
      </template>
    </report-table>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import ReportTable from "@/Components/ReportTable";

export default {
  name: "operador.reportes.viewatendidos",
  props: ["modalidades_activas"],
  components: {
    AdminLayout,
    ReportTable,
  },
  data() {
    return {
      modalidad: null,
      fields: [
        {
          key: "id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        { key: "postulante.user.full_name", label: "Nombre", sortable: false },
        { key: "postulante.user.email", label: "Correo", sortable: false },
        { key: "escuela.nesc", label: "Programa", class: "text-center", sortable: false },
        { key: "codigo_web", label: "Codigo web", class: "text-center", sortable: true },
        {
          key: "created_at",
          label: "Fecha Inscrito",
          class: "text-center",
          sortable: true,
        },
        {
          key: "atenciones.0.fecha_atendido",
          label: "Fecha atendido",
          class: "text-center",
          sortable: false,
        },
        { key: "estado", label: "Estado", class: "text-center", sortable: true },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      tabs: [
        {
          name: "Inicio",
          path: route("admin.dashboard"),
        },
        {
          name: "Reporte de atendidos",
          path: "#",
          active: true,
        },
      ],
    };
  },
  created() {
    //console.log(this.modalidades_activas);
  },
  methods: {
    consulta_selected(item) {
      //console.log(item);
      this.$inertia.get(route("operador.reportes.revisar", { atencion: item.atenciones[0].id }));
    },
  },
};
</script>
