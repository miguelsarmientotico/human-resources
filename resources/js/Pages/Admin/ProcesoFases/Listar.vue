<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb float-left">
          <li class="breadcrumb-item">
            <inertia-link :href="`/dashboard`">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item active">Lista de Modalidades</li>
        </ol>
        <inertia-link
          class="btn btn-success float-right"
          :href="route('admin.proceso_fases.create')"
        >
          Nuevo
        </inertia-link>
      </div>
      <div class="card-body">
        <b-alert show dismissible variant="success" v-if="$page.props.successMessage">{{
          $page.props.successMessage
        }}</b-alert>
        <b-alert show dismissible variant="danger" v-if="$page.props.errorMessage">{{
          $page.props.errorMessage
        }}</b-alert>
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
          ref="tbl_proceso_fases"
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
          :sort-by="sortBy"
          :sort-desc="sortDesc"
          :sort-direction="sortDirection"
          empty-text="No hay registros de Modalidades para mostrar"
          empty-filtered-text="No hay registros de Modalidades que coincidan con su búsqueda."
        >
          <template v-slot:cell(proceso)="row">
            {{ row.item.proceso.descripcion }}
          </template>
          <template v-slot:cell(fase)="row">
            {{ row.item.fase.descripcion }}
          </template>
          <template v-slot:cell(activo)="row">
            <b-badge v-if="row.item.activo" variant="success">Activo</b-badge>
            <b-badge v-else variant="secondary">Inactivo</b-badge>
          </template>
          <template v-slot:cell(activo_insc)="row">
            <b-badge v-if="row.item.activo_insc" variant="success">Activo</b-badge>
            <b-badge v-else variant="secondary">Inactivo</b-badge>
          </template>
          <template v-slot:cell(activo_reg)="row">
            <b-badge v-if="row.item.activo_reg" variant="success">Activo</b-badge>
            <b-badge v-else variant="secondary">Inactivo</b-badge>
          </template>
          <template v-slot:cell(activo_busqueda)="row">
            <b-badge v-if="row.item.activo_busqueda" variant="success">Activo</b-badge>
            <b-badge v-else variant="secondary">Inactivo</b-badge>
          </template>
          <template v-slot:cell(activo_conf)="row">
            <b-badge v-if="row.item.activo_conf" variant="success">Activo</b-badge>
            <b-badge v-else variant="secondary">Inactivo</b-badge>
          </template>
          <template v-slot:cell(descargar_carnet)="row">
            <b-badge v-if="row.item.descargar_carnet" variant="success">Activo</b-badge>
            <b-badge v-else variant="secondary">Inactivo</b-badge>
          </template>
          <template v-slot:cell(descargar_carnet_suficiencia)="row">
            <b-badge v-if="row.item.descargar_carnet_suficiencia" variant="success"
              >Activo</b-badge
            >
            <b-badge v-else variant="secondary">Inactivo</b-badge>
          </template>
          <template v-slot:cell(cambio_carrera)="row">
            <b-badge v-if="row.item.cambio_carrera" variant="success">Activo</b-badge>
            <b-badge v-else variant="secondary">Inactivo</b-badge>
          </template>
          <template v-slot:cell(tipo_cambio_carrera)="row">
            <div v-if="row.item.tipo_cambio_carrera == 1">
              Dentro de la misma área excluyendo suficiencia
            </div>
            <div v-else-if="row.item.tipo_cambio_carrera == 2">
              Dentro de la misma área incluyendo suficiencia
            </div>
            <div v-else-if="row.item.tipo_cambio_carrera == 3">
              Fuera de la misma área excluyendo suficiencia
            </div>
            <div v-else-if="row.item.tipo_cambio_carrera == 4">
              Fuera de la misma área incluyendo suficiencia
            </div>
            <div v-else>-</div>
          </template>
          <template v-slot:cell(acciones)="row">
            <inertia-link
              v-if="!row.item.deleted_at"
              class="btn btn-primary btn-sm"
              :href="route('admin.proceso_fases.show', row.item.id)"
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
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "admin.proceso_fases.index",
  components: {
    AdminLayout,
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
        { key: "proceso", label: "Proceso ID", sortable: true },
        { key: "fase", label: "Fase ID", class: "text-center" },
        { key: "anho", label: "Año", class: "text-center" },
        { key: "abreviatura", label: "Abrev.", class: "text-center" },
        { key: "activo", label: "Activo", class: "text-center" },
        { key: "activo_insc", label: "Activo Ins.", class: "text-center" },
        { key: "activo_reg", label: "Activo Reg.", class: "text-center" },
        { key: "activo_busqueda", label: "Activo Busqueda", class: "text-center" },
        { key: "activo_conf", label: "Confir. Turno", class: "text-center" },
        { key: "descargar_carnet", label: "Descarga carnets", class: "text-center" },
        {
          key: "descargar_carnet_suficiencia",
          label: "Descarga carnets Suf.",
          class: "text-center",
        },
        { key: "cambio_carrera", label: "Cambio carrera", class: "text-center" },
        {
          key: "tipo_cambio_carrera",
          label: "Tipo cambio carrera",
          class: "text-center",
        },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      index: 1,
      totalRows: 1,
      currentPage: 1,
      perPage: 30,
      pageOptions: [50, 100, 150],
      sortBy: "id",
      sortDesc: true,
      sortDirection: "desc",
      filter: null,
    };
  },
  methods: {
    refreshTable() {
      this.$refs.tbl_proceso_fases.refresh();
    },
    myProvider(ctx) {
      //console.log("provider")
      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`admin/proceso_fases${params}`);

      return promise.then((response) => {
        const proceso_fases = response.data.data;
        this.totalRows = response.data.total;

        return proceso_fases || [];
      });
    },
    eliminar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer eliminar esta Modalidad?", {
          title: "Eliminar modalidad",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.delete(route("admin.proceso_fases.destroy", [item.id]));
            this.refreshTable();
          }
        });
    },
    async restaurar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer restaurar esta Modalidad?", {
          title: "Restaurar modalidad",
          okVariant: "primary",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.post(route("admin.proceso_fases.restore", [item.id]));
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
