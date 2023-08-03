<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.validaciones.specific', 1)">Inicio</inertia-link>
          </li>
          <li v-if="validacion_estado == 1" class="breadcrumb-item">
            <inertia-link :href="route('escalafon.validaciones.specific', 1)">Lista de Validaciones Por Atender</inertia-link>
          </li>
          <li v-if="validacion_estado == 3" class="breadcrumb-item">
            <inertia-link :href="route('escalafon.validaciones.specific', 3)">Lista de Validaciones Observados</inertia-link>
          </li>
          <li v-if="validacion_estado == 2" class="breadcrumb-item">
            <inertia-link :href="route('escalafon.validaciones.specific', 2)">Lista de Validaciones Atendidos</inertia-link>
          </li>
        </ol>
      </div>
      <div class="pr-1 mt-3 mr-3">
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
          ref="tbl_validaciones"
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
          <template v-slot:cell(persona)="data">
              {{data.item.persona.nombres}} {{data.item.persona.apellido_paterno}} {{data.item.persona.apellido_materno}}
          </template>
          <template v-slot:cell(estado_validacion)="data">
              {{data.item.estado_validacion.nombre}} 
          </template>
          <template v-slot:cell(updated_at)="data">
              {{data.item.updated_at.substring(0,10)}} / {{data.item.updated_at.substring(11,19)}}
          </template>
          <template v-slot:cell(condicion)="row">
              <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
              <b-badge v-else variant="secondary">Inactivo</b-badge>
          </template>
          <template v-slot:cell(acciones)="row">
            <inertia-link
              v-if="!row.item.deleted_at"
              class="btn btn-primary btn-sm"
              :href="route('escalafon.automatizacion_validaciones.show', row.item.id)"
            >
              Editar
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
import { useAdminNavStore } from '@/Store/admin-nav';
export default {
  name: "escalafon.validaciones.index",
  props:['validaciones', 'validacion_estado'],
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
        { key: "persona", label: "Persona", class: "text-center", sortable: true },
        { key: "estado_validacion", label: "Estado de Validacion", class: "text-center", sortable: true },
        { key: "updated_at", label: "Fecha/Hora", class: "text-center", sortable: true },
        { key: "condicion", label: "Condición", class: "text-center", sortable: true },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      index: 1,
      totalRows: 1,
      currentPage: 1,
      perPage: 30,
      pageOptions: [30, 50, 100],
      sortBy: null,
      sortDesc: false,
      sortDirection: "asc",
      filter: null,
    };
  },
  created() {
    console.log("validaciones",this.validaciones);
    console.log("validacion_estado",this.validacion_estado);
  },
  methods: {

    getElementTable(parent_id) {
      const item = this.validaciones.find(element => element.id === parent_id);
      return typeof(item) === 'undefined' ? "": item.nombre;
    },
    refreshTable() {
      this.$refs.tbl_validaciones.refresh();
    },
    myProvider(ctx) {

      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage ;
      //+ "&estado_validacion=" + this.validacion_estado;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`escalafon/automatizacion_validaciones${params}`);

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
            this.$inertia.delete(route("escalafon.validaciones.destroy", [item.id])).then(()=>{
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
            this.$inertia.post(route("escalafon.validaciones.restore", [item.id])).then(()=> {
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
