<template>
  <documentos-layout :user_emisores="user_emisores">
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('emision_documentos.configuracion.tipo_documento_emitidos.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('emision_documentos.configuracion.tipo_documento_emitidos.index')">Lista de tipo_documento_emitidos</inertia-link>
          </li>
        </ol>
      </div>
      <div class="pr-1 mt-3 mr-3">
        <inertia-link
          class="float-right btn btn-success"
          :href="route('emision_documentos.configuracion.tipo_documento_emitidos.create')"
        >
          Nuevo
        </inertia-link>
      </div>
      <div class="card-body">
        <b-alert show variant="success" v-if="$page.props.successMessage">
          {{ $page.props.successMessage }}</b-alert
        >
        <b-alert show variant="danger" v-if="$page.props.errorMessage">
          {{ $page.props.errorMessage }}
        </b-alert>
        <b-row>
          <b-col sm="12" md="4" lg="4" class="my-1">
            <b-form-group
              label="Registros por página: "
              label-cols-sm="6"
              label-align-sm="right"
              label-size="sm"
              label-for="perPageSelect"
              class="mb-0"
            >
              <b-form-select
                v-model="perPage"
                id="perPageSelect"
                size="sm"
                :options="pageOptions"
              ></b-form-select>
            </b-form-group>
          </b-col>
          <b-col sm="12" offset-md="3" md="5" lg="5" class="my-1">
            <b-form-group
              label="Buscar: "
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              label-for="filterInput"
              class="mb-0"
            >
              <b-input-group size="sm">
                <b-form-input
                  v-model="filter"
                  type="search"
                  id="filterInput"
                  placeholder="Escriba el texto a buscar..."
                ></b-form-input>
                <b-input-group-append>
                  <b-button :disabled="!filter" @click="filter = ''">Limpiar</b-button>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>
          </b-col>
        </b-row>
        <b-table
          ref="tbl_tipo_documento_emitidos"
          show-empty
          striped
          hover
          bordered
          small
          responsive
          stacked="md"
          :items="myProvider"
          :fields="fields"
          :current-page="currentPage"
          :per-page="perPage"
          :filter="filter"
          :sort-by:sync="sortBy"
          :sort-desc:sync="sortDesc"
          :sort-direction="sortDirection"
          @filtered="onFiltered"
          empty-text="No hay legajos para mostrar"
          empty-filtered-text="No hay legajos que coincidan con su búsqueda."
        >
          <template v-slot:cell(parent_id)="data">
              {{getElementTable(data.item.parent_id)}}
          </template>
          <template v-slot:cell(condicion)="row">
              <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
              <b-badge v-else variant="secondary">Inactivo</b-badge>
          </template>
          <template v-slot:cell(acciones)="row">
            <inertia-link
              v-if="!row.item.deleted_at && $permissions.can([{ name: 'Mostrar Verificaciones' }])"
              class="btn btn-primary btn-sm"
              :href="route('emision_documentos.configuracion.tipo_documento_emitidos.show', row.item.id)"
            >
              <b-icon icon="eye"></b-icon>
            </inertia-link>
            <b-button
              v-if="!row.item.deleted_at && $permissions.can([{ name: 'Eliminar Verificaciones' }])"
              variant="danger"
              size="sm"
              title="Eliminar"
              @click="eliminar(row.item)"
            >
              <b-icon icon="trash"></b-icon>
            </b-button>
            <b-button
              v-else-if="$permissions.can([{ name: 'Restaurar Verificaciones' }])"
              variant="success"
              size="sm"
              title="Restaurar"
              @click="restaurar(row.item)"
            >
              <b-icon icon="check"></b-icon>
            </b-button>
          </template>
         </b-table>
        <b-row>
          <b-col offset-md="8" md="4" class="my-1">
            <b-pagination
              v-model="currentPage"
              :total-rows="totalRows"
              :per-page="perPage"
              align="fill"
              size="sm"
              class="my-0"
            ></b-pagination>
          </b-col>
        </b-row>
      </div>
    </div>
  </documentos-layout>
</template>

<script>
import DocumentosLayout from "@/Layouts/DocumentosLayout";
export default {
  name: "emision_documentos.configuracion.tipo_documento_emitidos.index",
  props:['tipo_documento_emitidos'],
  components: {
    DocumentosLayout,
  },
  data() {
    return {
      fields: [
        {
          key: "id",
          label: "Id",
          sortable: true,
          class: "text-center",
        },
        {
          key: "nombre",
          label: "Nombre",
          class: "text-center",
          sortable: true,
        },
        {
          key: "controlador",
          label: "Controlador",
          class: "text-center",
          sortable: true,
        },
        { key: "condicion", label: "Condición", class: "text-center", sortable: true },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      index: 1,
      totalRows: 1,
      currentPage: 1,
      perPage: 15,
      pageOptions: [30, 50, 100],
      sortBy: null,
      sortDesc: false,
      sortDirection: "asc",
      filter: null,
      user_emisores: []
    };
  },
  created(){
    this.user_emisores = this.userEmisores();
  },
  methods: {
    async userEmisores(){
      const response = await axios.get(route("emision_documentos.user_emisores"));
      return response.data.user_emisores;
    },
    getElementTable(parent_id) {
      const item = this.tipo_documento_emitidos.find(element => element.id === parent_id);
      return typeof(item) === 'undefined' ? "": item.nombre;
    },
    refreshTable() {
      this.$refs.tbl_tipo_documento_emitidos.refresh();
    },
    myProvider(ctx) {

      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`emision_documentos/configuracion/tipo_documento_emitidos${params}`);

      return promise.then((response) => {
        const legajos = response.data.data;
        this.totalRows = response.data.total;
        return legajos || [];
      });
    },
    eliminar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer desactivar esta Dependencia?", {
          title: "Desactivar Dependencia",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.delete(route("emision_documentos.configuracion.tipo_documento_emitidos.destroy", [item.id])).then(()=>{
              this.refreshTable();
            });
          }
        });
    },
    async restaurar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer restaurar esta Dependencia?", {
          title: "Restaurar Dependencia",
          okVariant: "primary",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.post(route("emision_documentos.configuracion.tipo_documento_emitidos.restore", [item.id])).then(()=> {
              this.refreshTable();
            });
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
