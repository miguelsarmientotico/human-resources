<template>
  <admin-layout>
    <!-- Table -->
    <report-table
      ref="provider_table"
      :fields="fields"
      :provider_url="'operador/reportes/viewpreinscritos'"
      :sortBy="'id'"
      :sortDesc="true"
      :modalidades="modalidades_activas"
      :breadcum_tabs="tabs"
    >
      <template v-slot:cell(acciones)="row">
        <b-button
          variant="success"
          size="sm"
          @click="consulta_selected(row.item)"
          ><b-icon icon="eye"></b-icon
        ></b-button>
      </template>
    </report-table>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import ReportTable from "@/Components/ReportTable";

export default {
  name: "operador.reportes.viewpreinscritos",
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
        {
          key: "escuela.nesc",
          label: "Programa",
          class: "text-center",
          sortable: false,
        },
        {
          key: "codigo_web",
          label: "Codigo web",
          class: "text-center",
          sortable: true,
        },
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
        {
          key: "tipo_extraordinario_id",
          label: "M",
          class: "text-center",
        },
        {
          key: "estado",
          label: "Estado",
          class: "text-center",
          sortable: true,
        },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      tabs: [
        {
          name: "Inicio",
          path: route("admin.dashboard"),
        },
        {
          name: "Reporte de pre-inscritos",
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
      this.$inertia.get(route("supervision.revisar", { inscripcion: item.id }));
    },
  },
};
</script>
