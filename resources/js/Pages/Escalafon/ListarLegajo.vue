<template>
  <admin-layout>
    <div class="card">
      <div class="mt-3 mr-3 pr-1">
        <inertia-link
          class="btn btn-success float-right"
          :href="route('escalafon.legajos.create')"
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
                  placeholder="Escriba el codigo del personal a buscar..."
                ></b-form-input>
                <b-input-group-append>
                  <b-button :disabled="!filter" @click="filter = ''">Limpiar</b-button>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>
          </b-col>
        </b-row>
        <b-table
          ref="tbl_personas"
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
          <template v-slot:cell(condicion)="row">
              <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
              <b-badge v-else variant="secondary">Inactivo</b-badge>
          </template>
          <template v-slot:cell(acciones)="row">
            <inertia-link
              v-if="!row.item.deleted_at"
              class="btn btn-primary btn-sm"
              :href="route('escalafon.legajos.show', row.item.id)"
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
            <b-button
                size="sm"
                @click="row.toggleDetails"
                class="mr-2 mt-1"
            >
                {{ row.detailsShowing ? "Ocultar" : "Mostrar" }} Detalles
            </b-button>
          </template>
          <template v-slot:row-details="row">
              <data_form_legajo :consulta="row.item"></data_form_legajo>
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
import data_form_legajo from "@/Components/data-legajo.vue";

export default {
  name: "escalafon.legajo.index",
  components: {
    AdminLayout,
    data_form_legajo,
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
        {
          key: "codigo",
          label: "CODIGO",
          class: "text-center",
          sortable: true,
        },
        {
          key: "estado",
          label: "ESTADO",
          class: "text-center",
          sortable: true,
        },
        {
          key: "vinculo_laboral",
          label: "VINCULO LABORAL",
          class: "text-center",
          sortable: true,
        },
        {
          key: "duracion_semanal_actividades",
          label: "HRS. X SEM.",
          class: "text-center",
          sortable: true,
        },
        {
          key: "categoria",
          label: "CATEGORÍA",
          class: "text-center",
          sortable: true,
        },
        {
          key: "observacion",
          label: "OBSERVACIÓN",
          class: "text-center",
          sortable: true,
        },
        // {
        //   key: "sexo",
        //   label: "SEXO",
        //   class: "text-center",
        //   sortable: true,
        // },
        // {
        //   key: "correo_insitucional",
        //   label: "CORREO-UNSA",
        //   class: "text-center",
        //   sortable: true,
        // },
        // {
        //   key: "correo_personal",
        //   label: "CORREO",
        //   class: "text-center",
        //   sortable: true,
        // },
        // {
        //   key: "telefono",
        //   label: "TELEFONO",
        //   class: "text-center",
        //   sortable: true,
        // },
        // {
        //   key: "celular",
        //   label: "CELULAR",
        //   class: "text-center",
        //   sortable: true,
        // },
        // {
        //   key: "estado_civil",
        //   label: "ESTADO CIVIL",
        //   class: "text-center",
        //   sortable: true,
        // },
        // {
        //   key: "edad",
        //   label: "EDAD",
        //   class: "text-center",
        //   sortable: true,
        // },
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
    };
  },
  methods: {
    refreshTable() {
      this.$refs.tbl_personas.refresh();
    },
    myProvider(ctx) {

      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`escalafon/legajos${params}`);

      return promise.then((response) => {
        const legajos = response.data.data;
        this.totalRows = response.data.total;
        return legajos || [];
      });
    },
    eliminar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer desactivar este Legajo?", {
          title: "Desactivar Legajo",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.delete(route("escalafon.legajos.destroy", [item.id]));
            this.refreshTable();
          }
        });
    },
    async restaurar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer restaurar este Legajo?", {
          title: "Restaurar Legajo",
          okVariant: "primary",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.post(route("escalafon.legajos.restore", [item.id]));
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