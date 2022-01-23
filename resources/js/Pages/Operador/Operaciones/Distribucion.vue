<template>
  <admin-layout>
    <!-- Table -->
    <provider-table
      ref="provider_table"
      :fields="fields"
      :provider_url="'operador/distribucion'"
      :sortBy="'id'"
      :sortDesc="true"
      :breadcum_tabs="tabs"
    >
      <template v-slot:cell(acciones)="row">
        <inertia-link
          class="btn btn-info btn-sm"
          :href="route('operador.get_personal_asignado', row.item.id)"
        >
          <b-icon icon="person-plus-fill"></b-icon>
        </inertia-link>
      </template>
    </provider-table>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import ProviderTable from "@/Components/ProviderTable";

export default {
  name: "operador.distribucion",
  components: {
    AdminLayout,
    ProviderTable,
  },
  data() {
    return {
      fields: [
        {
          key: "id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        { key: "proceso", label: "Proceso", sortable: true },
        { key: "activo_insc", label: "Activo", class: "text-center", sortable: true },
        { key: "operadores", label: "Operadores", class: "text-center" },
        { key: "total_atenciones", label: "Total", class: "text-center" },
        //{ key: "atendiendo", label: "Atienden", class: "text-center" },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      tabs: [
        {
          name: "Inicio",
          path: route("admin.dashboard"),
        },
        {
          name: "Distribucion atenciones",
          path: "#",
          active: true,
        },
      ],
    };
  },
  methods: {},
};
</script>
