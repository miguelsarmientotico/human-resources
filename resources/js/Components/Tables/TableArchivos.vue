<template>
  <b-table
    ref="tbl_cargos"
    show-empty
    striped
    hover
    bordered
    small
    responsive
    stacked="md"
    :items="myProviderArchivos"
    :fields="fields"
    :current-page="currentPage"
    :per-page="perPage"
    :filter="filter"
    :sort-by.sync="sortBy"
    :sort-desc.sync="sortDesc"
    :sort-direction="sortDirection"
    @filtered="onFiltered"
    empty-text="No hay Usuarios para mostrar"
    empty-filtered-text="No hay usuarios que coincidan con su búsqueda."
  >
    <template v-slot:cell(condicion)="row">
      <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
      <b-badge v-else variant="secondary">Inactivo</b-badge>
    </template>
    <template v-slot:cell(estado)="row">
      <b-badge v-if="row.item.estado" variant="success">Activo</b-badge>
      <b-badge v-else variant="secondary">Inactivo</b-badge>
    </template>
    <template v-slot:cell(acciones)="row">
      <inertia-link
        v-if="!row.item.deleted_at"
        class="btn btn-primary btn-sm"
        :href="route('admin.usuarios', row.item.id)"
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
</b-table>
</template>

<script>
export default {
  name: "escalafon.usuarios.index",
  data() {
    console.log(this.$root);
    console.log(this.$root.app_url);
    return {
      app_url: this.$root.app_url,
      fields: [
        {
          key: "id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        {
          key: "username",
          label: "Username",
          class: "text-center",
          sortable: true,
        },
        {
          key: "email",
          label: "Email",
          class: "text-center",
          sortable: true,
        },
        { key: "estado", label: "Estado", class: "text-center", sortable: true },
        { key: "acciones", label: "Acciones", class: "text-center", sortable: true },
      ],
      index: 1,
      totalRows: 1,
      currentPage: 1,
      perPage: 15,
      pageOptions: [30, 50, 100],
      sortBy: "id",
      sortDesc: false,
      sortDirection: "asc",
      filter: null,
    };
  },
  methods: {
    refreshTable() {
      this.$refs.tbl_usuarios.refresh();
    },
    myProviderArchivos(ctx) {
      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`admin/usuarios${params}`);
      console.log(promise);

      return promise.then((response) => {
        const usuario = response.data.data;
        this.totalRows = response.data.total;
        console.log("usuario",usuario);
        return usuario; 
      });
    },
    eliminar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer eliminar este Tipo de Convenio?", {
          title: "Eliminar Tipo de Convenio",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.delete(route("admin.usuarios.destroy", [item.id]));
            this.refreshTable();
          }
        });
    },
    async restaurar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer restaurar este Tipo de Convenio?", {
          title: "Restaurar Tipo de Convenio",
          okVariant: "primary",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.post(route("admin.usuarios.restore", [item.id]));
            this.refreshTable();
          }
        });
    },
    onFiltered(filteredItems) {
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
  },
};
</script>
