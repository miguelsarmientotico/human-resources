<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')" v-if="$permissions.can([{ name: 'Listar Inicio' }])">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.vacaciones.iniciar')" v-if="$permissions.can([{ name: 'Programar Vacaciones' }])">Programar Vacaciones</inertia-link>
          </li>
          <li class="breadcrumb-item active">
            Solicitudes
          </li>
        </ol>
      </div>
      <div class="pr-1 mt-3 mr-3">
        <inertia-link
          class="float-right btn btn-success"
          v-if="vacacione.dias_acumulados > 0 && vacacione.estado !== 'Aceptado' && $permissions.can([{ name: 'Crear Vacaciones' }])"
          :href="route('control.vacaciones.crear_solicitud', vacacione.id)"
        >
          Nuevo
        </inertia-link>
        <b-button
          class="float-right btn btn-warning"
          style="margin-right:20px"
          title="Enviar a Revisión"
          v-if="vacacione.estado === 'Observado'"
          :disabled="vacacione.dias_acumulados > 0 || vacacione.num_sabados < 4 || vacacione.num_domingos < 4"
          @click="actualizar()"
        >
          Enviar a Revisión
        </b-button>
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
          ref="tbl_solicitudes"
          show-empty
          striped
          hover
          bordered
          small
          responsive
          stacked="md"
          :items="myProvider"
          :fields="fields"
          :filter="filter"
          :sort-by:sync="sortBy"
          :sort-desc:sync="sortDesc"
          :sort-direction="sortDirection"
          @filtered="onFiltered"
          empty-text="No hay solicitudes para mostrar"
          empty-filtered-text="No hay solicitudes que coincidan con su búsqueda."
        >
          <!-- <template v-slot:cell(observacion)="row">
              <span v-html="row.item.observacion" />
          </template> -->
          <template v-slot:custom-foot>
            <b-tr>
              <b-td></b-td>
              <b-td></b-td>
              <b-td class="bg-dark text-center text-white"><b>TOTAL:</b></b-td>
              <b-td class="text-left" :variant='num_sabados >= 4 ? "success" : "danger"'><b>{{num_sabados}}</b></b-td>
              <b-td class="text-left" :variant='num_domingos >= 4 ? "success" : "danger"'><b>{{num_domingos}}</b></b-td>
              <b-td></b-td>
            </b-tr>
            <!-- <tr>

              <td></td>
              <td></td>
              <td class="bg-dark text-white">
                <b>TOTAL:</b>
              </td>
              <td class="bg-light text-dark">
                {{num_sabados}}
              </td>
              <td class="bg-light text-dark">
                {{num_domingos}}
              </td>
            </tr> -->
          </template>
          <template v-slot:cell(condicion)="row">
              <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
              <b-badge v-else variant="secondary">Inactivo</b-badge>
          </template>
          <template v-slot:cell(acciones)="row">
            <inertia-link
              class="btn btn-primary btn-sm"
              :href="route('control.vacaciones.mostrar_solicitud', row.item.id)"
              v-if="vacacione.estado !== 'Aceptado' && $permissions.can([{ name: 'Mostrar Vacaciones' }])"
            >
              <b-icon icon="eye"></b-icon>
            </inertia-link>
            <!-- <b-button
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
            </b-button> -->
          </template>
         </b-table>
        <!-- <b-row>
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
        </b-row> -->
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
export default {
  name: "control.solicitudes",
  props: ['vacacione'],
  components: {
    AdminLayout,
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
        { key: "fecha_inicio", label: "Fecha Inicio", class: "text-center", sortable: true },
        { key: "fecha_fin", label: "Fecha Fin", class: "text-center", sortable: true },
        { key: "num_sabados", label: "N° Sábados", class: "text-left", sortable: true },
        { key: "num_domingos", label: "N° Domingos", class: "text-left", sortable: true },
        // { key: "estado", label: "Estado", class: "text-center", sortable: true },
        // { key: "observacion", label: "Observación", class: "text-left", sortable: true },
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
      num_sabados: 0,
      num_domingos: 0,
    };
  },
  methods: {
    refreshTable() {
      this.$refs.tbl_solicitudes.refresh();
    },
    myProvider(ctx) {

      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`control/vacaciones/${this.vacacione.id}/filter${params}`);

      return promise.then((response) => {
        const previas = response.data.data;
        // this.totalRows = response.data.total;
        this.num_sabados = 0;
        this.num_domingos = 0;
        previas.forEach(previa => {
          this.num_sabados += previa.num_sabados;
          this.num_domingos += previa.num_domingos;
        });
        return previas || [];
      });
    },
    actualizar() {
      this.$inertia.put(route("control.vacaciones.update", [this.vacacione.id]));
    },
    // eliminar(item) {
    //   this.$bvModal
    //     .msgBoxConfirm("¿Esta seguro de querer desactivar este Grado?", {
    //       title: "Desactivar Grado",
    //       okVariant: "danger",
    //       okTitle: "SI",
    //       cancelTitle: "NO",
    //       centered: true,
    //     })
    //     .then((value) => {
    //       if (value) {
    //         this.$inertia.delete(route("escalafon.grados.destroy", [item.id])).then(()=>{
    //           this.refreshTable();
    //         });
    //       }
    //     });
    // },
    // async restaurar(item) {
    //   this.$bvModal
    //     .msgBoxConfirm("¿Esta seguro de querer restaurar este Grado?", {
    //       title: "Restaurar Grado",
    //       okVariant: "primary",
    //       okTitle: "SI",
    //       cancelTitle: "NO",
    //       centered: true,
    //     })
    //     .then((value) => {
    //       if (value) {
    //         this.$inertia.post(route("escalafon.grados.restore", [item.id])).then(()=>{
    //           this.refreshTable();
    //         });
    //       }
    //     });
    // },
    onFiltered(filteredItems) {
      // this.totalRows = filteredItems.length;
      // this.currentPage = 1;
    },
  },
};
</script>
<style>
  .table-success{background-color:#28a745!important;color: #fff}
  .table-danger{background-color:#dc3545!important;color: #fff}
</style>
