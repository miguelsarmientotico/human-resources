<template>
  <admin-layout>
    <!-- Table -->
    <report-table
      ref="provider_table"
      :fields="fields"
      :provider_url="'operador/reportes/viewpostulantes'"
      :sortBy="'id'"
     
      :breadcum_tabs="tabs"
    >
      <template v-slot:cell(acciones)="row">
        <b-button variant="danger" size="sm" @click="consulta_selected(row.item)"
          ><b-icon icon="trash"></b-icon
        ></b-button>
      </template>
    </report-table>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import ReportTable from "@/Components/ReportTable";

export default {
  name: "operador.reportes.viewpostulantes",
  props: ["modalidades_activas","is_supervisor"],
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
        { key: "full_name", label: "Nombre", sortable: false },
        { key: "docu_tipo.desc", label: "Tipo Documento", class: "text-center", sortable: false },
        { key: "ndoc", label: "Documento", class: "text-center", sortable: true },
        { key: "email", label: "Correo", sortable: true },
        {
          key: "created_at",
          label: "Fecha Registro",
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
          name: "Reporte de Postulantes",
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
      this.$bvModal.msgBoxConfirm('¿Esta seguro de elimar este postulante?', {
          title: 'Eliminar Postulante',
          
          okVariant: 'danger',
          okTitle: 'Eliminar',
          cancelTitle: 'Cancelar',
          footerClass: 'p-2',
          hideHeaderClose: false,
          centered: true
        })
          .then(value => {
            //this.boxTwo = value
            if(value){ // if confim
              this.$inertia.post(route("operador.reportes.eliminar_postulante", { user: item.id }));
              this.$refs.provider_table.refresh();
            }
          })
          .catch(err => {
            // An error occurred
          })
    },
  },
};
</script>
