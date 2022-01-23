<template>
  <div style="background-color: white">
    <b-row>
      <b-col sm="12" md="4" lg="4" class="my-1">
        <b-form-group
          label="Registros por página: "
          label-cols-sm="6"
          label-align-sm="left"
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

    <!-- Main table element -->
    <b-table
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
      :filterIncludedFields="filterOn"
      :sort-by.sync="sortBy"
      :sort-desc.sync="sortDesc"
      :sort-direction="sortDirection"
      @filtered="onFiltered"
      empty-text="No hay expedientes para mostrar"
      empty-filtered-text="No hay expedientes que coincidan con su búsqueda."
      :busy="isBusy"
    >
      <template v-slot:cell(estado)="row">
        <b-badge v-if="row.item.estado == '1'" variant="primary">Nuevo</b-badge>
        <b-badge v-if="row.item.estado == '4'" variant="warning">Derivado</b-badge>
      </template>
      <template v-slot:cell(actions)="row">
        <!--<b-button variant="success" size="sm" @click="consulta_selected(row.item)"
          >Atender</b-button
        >-->
        <b-button
          variant="warning"
          size="sm"
          data-toggle="tooltip"
          data-placement="right"
          title="Subir archivos del postulante"
          @click="subir_archivos(row.item)"
        >
          <i class="fas fa-file-upload"></i
        > Subir archivos</b-button>
      </template>
      <template v-slot:cell(postulante)="row">
        {{
          row.item.inscripcion.postulante.user.firstname +
          " " +
          row.item.inscripcion.postulante.user.fathername +
          " " +
          row.item.inscripcion.postulante.user.mothername
        }}
      </template>
      <template v-slot:table-busy>
        <div class="text-center text-danger my-2">
          <b-spinner class="align-middle"></b-spinner>
          <strong>Cargando...</strong>
        </div>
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
</template>

<script>
export default {
  name: "cola-asignaciones",
  props: {
    proceso_fase_id: {
      type: Number,
      required: true,
    },
  },
  data() {
    return {
      items: [],
      fields: [
        // { key: "id", label: "ID", sortable: true, class: "text-center" },
        // { key: "postulante", label: "Postulante", class: "text-center" },
        // { key: "codigo_web", label: "Codigo web", sortable: true },
        // { key: "programa_estudio", label: "Programa de Estudios", sortable: true },
        // //{ key: "sede", label: "Sede", class: "text-center" },
        // { key: "razon", label: "Razon" },
        // { key: "fecha_atendido", label: "Fecha Atencion", sortable: true },
        // { key: "actions", label: "Acciones", class: "text-center" },

        { key: "id", label: "ID", sortable: true, class: "text-center" },
        { key: "postulante", label: "Postulante", sortable: true, class: "text-center" },
        { key: "inscripcion.codigo_web", label: "Codigo web", sortable: false },
        {
          key: "inscripcion.escuela.nesc",
          label: "Programa de Estudios",
          sortable: false,
        },
        { key: "razon", label: "Indicación", sortable: true },

        //{ key: "sede", label: "Sede", class: "text-center" },
        //{ key: "estado", label: "Estado", sortable: true },
        { key: "fecha_atendido", label: "Fecha inscripcion", sortable: true },
        { key: "actions", label: "Acciones", class: "text-center" },
      ],
      totalRows: 1,
      currentPage: 1,
      perPage: 10,
      pageOptions: [10, 20, 30],
      sortBy: "",
      sortDesc: false,
      sortDirection: "asc",
      filter: null,
      filterOn: [],
      isBusy: false,
    };
  },
  created() {
    //console.log("atenciones del proceso " + this.proceso_fase_id);
  },
  methods: {
    onFiltered(filteredItems) {
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
    toggleBusy() {
      this.isBusy = !this.isBusy;
    },
    myProvider(ctx) {
      //console.log("provider");
      let params =
        "?page=" +
        ctx.currentPage +
        "&size=" +
        ctx.perPage +
        "&proceso_fase_id=" +
        this.proceso_fase_id;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`operador/asignaciones_observadas${params}`);

      return promise.then((response) => {
        const asignaciones = response.data.data;
        this.totalRows = response.data.total;
        //console.log(asignaciones);

        return asignaciones || [];
      });
    },
    consulta_selected(item) {
      //console.log(item);
      this.$inertia.get(route("operador.revisar", { atencion: item.id }));
    },
    subir_archivos(item) {
      //console.log(item);
      this.$inertia.get(route("operador.subir_archivos", { atencion: item.id }));
    },
  },
};
</script>
