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
    :items="myProviderCargos"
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
  name: "card",
  props: {
    title: {
      type: String,
      description: "Card title"
    },
    subTitle: {
      type: String,
      description: "Card subtitle"
    },
    type: {
      type: String,
      description: "Card type (e.g primary/danger etc)"
    },
    headerClasses: {
      type: [String, Object, Array],
      description: "Card header css classes"
    },
    bodyClasses: {
      type: [String, Object, Array],
      description: "Card body css classes"
    },
    footerClasses: {
      type: [String, Object, Array],
      description: "Card footer css classes"
    }
  }
};
</script>
<style>
</style>
