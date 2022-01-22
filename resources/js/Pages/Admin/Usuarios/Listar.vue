<!--<template>
  <admin-layout>
    <provider-table
      ref="provider_table"
      :fields="fields"
      :provider_url="'admin/operadores'"
      :sortBy="'name'"
      :sortDesc="false"
      :breadcum_tabs="tabs"
      :action_buttons="action_buttons"
    >
      <template v-slot:cell(is_admin)="row">
        <b-badge v-if="row.item.is_admin" variant="success">Si</b-badge>
        <b-badge v-else variant="secondary">No</b-badge>
      </template>
      <template v-slot:cell(is_supervisor)="row">
        <b-badge v-if="row.item.is_supervisor" variant="success">Si</b-badge>
        <b-badge v-else variant="secondary">No</b-badge>
      </template>
      <template v-slot:cell(acciones)="row">
        <inertia-link
          v-if="!row.item.deleted_at"
          class="btn btn-primary btn-sm"
          :href="route('admin.operadores.show', row.item.id)"
        >
          <b-icon icon="eye"></b-icon>
        </inertia-link>
        <b-button
          v-if="!row.item.deleted_at"
          variant="danger"
          size="sm"
          title="Eliminar"
          @click="eliminar(row.item)"
        >
          <b-icon icon="trash"></b-icon>
        </b-button>
        <b-button
          v-else
          variant="success"
          size="sm"
          title="Restaurar"
          @click="restaurar(row.item)"
        >
          <b-icon icon="check"></b-icon>
        </b-button>
      </template>
    </provider-table>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import ProviderTable from "@/Components/ProviderTable";

export default {
  name: "admin.operadores.index",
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
        { key: "name", label: "Nombre", sortable: true },
        { key: "email", label: "Correo", class: "text-center" },
        { key: "is_admin", label: "Admin", class: "text-center" },
        { key: "is_supervisor", label: "Supervisor", class: "text-center" },
        { key: "supervisor_id", label: "ID Supervisor", class: "text-center" },
        { key: "created_at", label: "F. Creado", class: "text-center" },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      tabs: [
        {
          name: "Inicio",
          path: route("admin.dashboard"),
        },
        {
          name: "Lista operadores",
          path: "#",
          active: true,
        },
      ],
      action_buttons: [
        {
          name: "Nuevo",
          path: route("admin.operadores.create"),
          classes: "btn btn-success float-right",
        },
      ],
    };
  },
  methods: {
    concatenar(item) {
      return item.firstname + ' ' + item.fathername + ' ' + item.mothername;
    },
    eliminar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer eliminar este operador?", {
          title: "Eliminar cargo",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.delete(route("admin.operadores.destroy", [item.id]), {
              onFinish: (visit) => {
                this.$refs.provider_table.refreshTable();
              },
            });
          }
        });
    },
    async restaurar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer restaurar este operador?", {
          title: "Restaurar operador",
          okVariant: "primary",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then(async (value) => {
          if (value) {
            await this.$inertia.post(route("admin.operadores.restore", [item.id]));
            await this.$refs.provider_table.refreshTable();
          }
        });
    },
  },
};
</script>
-->
<template>
  <admin-layout>
    <provider-table
      ref="provider_table"
      :fields="fields"
      :provider_url="'admin/usuarios'"
      :sortBy="'name'"
      :sortDesc="false"
      :breadcum_tabs="tabs"
      :action_buttons="action_buttons"
    >
      <template v-slot:cell(acciones)="row">
        <inertia-link
          v-if="!row.item.deleted_at"
          class="btn btn-primary btn-sm"
          :href="route('admin.usuarios.show', row.item.id)"
        >
          <b-icon icon="eye"></b-icon>
        </inertia-link>
        <b-button
          v-if="!row.item.deleted_at"
          variant="danger"
          size="sm"
          title="Eliminar"
          @click="eliminar(row.item)"
        >
          <b-icon icon="trash"></b-icon>
        </b-button>
        <b-button
          v-else
          variant="success"
          size="sm"
          title="Restaurar"
          @click="restaurar(row.item)"
        >
          <b-icon icon="check"></b-icon>
        </b-button>
      </template>
    </provider-table>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import ProviderTable from "@/Components/ProviderTable";

export default {
  name: "admin.usuarios.index",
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
        { key: "name", label: "Nombre", sortable: true },
        { key: "email", label: "Correo", class: "text-center" },
        //{ key: "rol", label: "Rol", class: "text-center" },
        //{ key: "condicion", label: "Condición", class: "text-center" },
        { key: "acciones", label: "Acciones", class: "text-center" }
        /*{ key: "name", label: "Nombre", sortable: true },
        { key: "email", label: "Correo", class: "text-center" },
        { key: "is_admin", label: "Admin", class: "text-center" },
        { key: "is_supervisor", label: "Supervisor", class: "text-center" },
        { key: "supervisor_id", label: "ID Supervisor", class: "text-center" },
        { key: "created_at", label: "F. Creado", class: "text-center" },
        { key: "acciones", label: "Acciones", class: "text-center" },*/
      ],
      tabs: [
        {
          name: "Inicio",
          path: route("admin.dashboard"),
        },
        {
          name: "Lista usuarios",
          path: "#",
          active: true,
        },
      ],
      action_buttons: [
        {
          name: "Nuevo",
          path: route("admin.usuarios.create"),
          classes: "btn btn-success float-right",
        },
      ],
    };
  },
  methods: {
    concatenar(item) {
      return item.firstname + ' ' + item.fathername + ' ' + item.mothername;
    },
    eliminar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer eliminar este usuario?", {
          title: "Eliminar cargo",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.delete(route("admin.usurios.destroy", [item.id]), {
              onFinish: (visit) => {
                this.$refs.provider_table.refreshTable();
              },
            });
          }
        });
    },
    async restaurar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer restaurar este usuario?", {
          title: "Restaurar usuario",
          okVariant: "primary",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then(async (value) => {
          if (value) {
            await this.$inertia.post(route("admin.usuarios.restore", [item.id]));
            await this.$refs.provider_table.refreshTable();
          }
        });
    },
  },
};
</script>
