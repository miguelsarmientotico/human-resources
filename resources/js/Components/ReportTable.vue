<template>
  <div class="card">
    <div class="card-header">
      <breadcum :tabs="breadcum_tabs"></breadcum>
      <select
        v-model="modalidad"
        @change="refreshTable"
        class="float-right mr-2 mt-2 p-2"
        v-if="modalidades"
      >
        <option v-for="p in modalidades" :key="p.id" :value="p.id">
          {{ p.nombre }}
        </option>
      </select>
      <slot name="header-actions"></slot>
    </div>
    <div class="card-body">
      <b-alert show variant="success" v-if="$page.props.successMessage">
        {{ $page.props.successMessage }}
      </b-alert>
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
                <b-button :disabled="!filter" @click="filter = ''"
                  >Limpiar</b-button
                >
              </b-input-group-append>
            </b-input-group>
          </b-form-group>
        </b-col>
      </b-row>
      <b-table
        ref="provider_tbl"
        show-empty
        striped
        hover
        bordered
        small
        responsive
        stacked="md"
        :items="itemsProvider"
        :fields="fields"
        :current-page="currentPage"
        :per-page="perPage"
        :filter="filter"
        :sort-by="sortBy"
        :sort-desc="sortDesc"
        empty-text="No hay elementos para mostrar"
        empty-filtered-text="No hay elementos que coincidan con su búsqueda."
      >
        <template
          v-for="slotName in Object.keys($scopedSlots)"
          v-slot:[slotName]="slotScope"
        >
          <slot :name="slotName" v-bind="slotScope"></slot>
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
</template>

<script>
import Breadcum from "./Breadcum";

export default {
  name: "ProviderTable",
  components: {
    Breadcum,
  },
  props: {
    fields: { type: Array },
    provider_url: { type: String },
    sortBy: { type: String },
    sortDesc: { type: Boolean, default: false },
    breadcum_tabs: { type: Array },
    modalidades: { type: Array },
  },
  data() {
    return {
      currentPage: 1,
      totalRows: 0,
      perPage: 5,
      pageOptions: [5, 10, 15, 30],
      filter: null,
      //index: 1,  // Solo se utiliza para seleccionar
      modalidad: null,
    };
  },
  created() {
    this.modalidad = this.modalidades ? this.modalidades[0].id : null;
  },
  methods: {
    refreshTable() {
      this.$refs.provider_tbl.refresh();
    },
    /*onFiltered(filteredItems) {
                this.totalRows = filteredItems.length;
                this.currentPage = 1;
            },*/
    /*selectRow(index) {
                this.$refs.provider_tbl.selectRow(index);
            },*/
    setNumberOfRows(nrows) {
      this.totalRows = nrows;
    },
    itemsProvider(ctx) {
      //console.log("llamando provider");
      let params =
        "?page=" +
        ctx.currentPage +
        "&size=" +
        ctx.perPage +
        "&proceso_fase_id=" +
        this.modalidad;
      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }
      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`${this.provider_url}${params}`);

      return promise
        .then((response) => {
          const items_data = response.data.data;
          this.totalRows = response.data.total;
          //console.log(items_data);
          return items_data || [];
        })
        .catch((error) => {
          console.log(error);
          return [];
        });
    },
  },
};
</script>

<style lang="scss" scoped></style>
