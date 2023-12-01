<template>
  <div class="card">
    <div class="pr-1 mt-3 mr-3">
      <inertia-link class="float-right btn btn-success"
        :href="route('escalafon.informacion_roles_create', rol_informacion_documento_legajo)">
        Nuevo
      </inertia-link>
    </div>
    <div class="card-body">
      <b-alert show variant="success" v-if="$page.props.successMessage">
        {{ $page.props.successMessage }}</b-alert>
      <b-alert show variant="danger" v-if="$page.props.errorMessage">
        {{ $page.props.errorMessage }}
      </b-alert>
      <b-row>
        <b-col sm="12" md="4" lg="4" class="my-1">
          <b-form-group label="Registros por página: " label-cols-sm="6" label-align-sm="right"
            label-size="sm" label-for="perPageSelect" class="mb-0">
            <b-form-select v-model="perPage" id="perPageSelect" size="sm" :options="pageOptions">
            </b-form-select>
          </b-form-group>
        </b-col>
        <b-col sm="12" offset-md="3" md="5" lg="5" class="my-1">
          <b-form-group label="Buscar: " label-cols-sm="3" label-align-sm="right" label-size="sm"
            label-for="filterInput" class="mb-0">
            <b-input-group size="sm">
              <b-form-input v-model="filter" type="search" id="filterInput"
                placeholder="Escriba el texto a buscar..."></b-form-input>
              <b-input-group-append>
                <b-button :disabled="!filter" @click="filter = ''">Limpiar</b-button>
              </b-input-group-append>
            </b-input-group>
          </b-form-group>
        </b-col>
      </b-row>
      <b-table ref="tbl_informacion" show-empty striped hover bordered small responsive stacked="md"
        :items="myProviderInformacionRoles" :fields="fieldsInformacion" :current-page="currentPage"
        :per-page="perPage" :filter="filter" :sort-by:sync="sortBy" :sort-desc:sync="sortDesc"
        :sort-direction="sortDirection" @filtered="onFiltered"
        empty-text="No hay legajos para mostrar"
        empty-filtered-text="No hay legajos que coincidan con su búsqueda.">
        <template v-slot:cell(tipo_periodo_id)="data">
          {{ getTipoPeriodo(data.item.tipo_periodo_id) }}
        </template>
        <template v-slot:cell(estado)="row">
          <b-badge v-if="row.item.estado" variant="success">Activo</b-badge>
          <b-badge v-else variant="secondary">Inactivo</b-badge>
        </template>
        <template v-slot:cell(condicion)="row">
          <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
          <b-badge v-else variant="secondary">Inactivo</b-badge>
        </template>
        <template v-slot:cell(acciones)="row">
          <inertia-link v-if="!row.item.deleted_at" class="btn btn-primary btn-sm"
            :href="route('escalafon.informacion_roles_show', row.item.id)">
            <b-icon icon="eye"></b-icon>
          </inertia-link>
          <b-button v-if="!row.item.deleted_at" variant="success" size="sm" title="Activar"
            @click="activarInformacionRoles(row.item)">
            <b-icon icon="power"></b-icon>
          </b-button>
          <b-button v-if="!row.item.deleted_at" variant="danger" size="sm" title="Eliminar"
            @click="eliminarHistorial(row.item)">
            <b-icon icon="trash"></b-icon>
          </b-button>
          <b-button v-else variant="success" size="sm" title="Restaurar"
            @click="restaurarHistorial(row.item)">
            <b-icon icon="check"></b-icon>
          </b-button>
        </template>
      </b-table>
      <b-row>
        <b-col offset-md="8" md="4" class="my-1">
          <b-pagination v-model="currentPage" :total-rows="totalRows" :per-page="perPage"
            align="fill" size="sm" class="my-0"></b-pagination>
        </b-col>
      </b-row>
    </div>
  </div>
</template>
<script>
  export default {
    name: "component.detalle_contrato",
    props: ['persona_id', 'rol_informacion_documento_legajo'],
    inject: ['informacionRol', 'setInformacionRol'],
    data() {
      return {
        fieldsInformacion: [
          {
            key: "id",
            label: "ID",
            sortable: true,
            class: "text-center",
          },
          {
            key: "horas_semanales",
            label: "Horas Semanales",
            class: "text-center",
            sortable: true,
          },
          {
            key: "fecha_inicio",
            label: "Fecha Inicio",
            class: "text-center",
            sortable: true,
          },
          {
            key: "fecha_fin",
            label: "Fecha Fin",
            class: "text-center",
            sortable: true,
          },
          {
            key: "observacion",
            label: "Observacion",
            class: "text-center",
            sortable: true,
          },
          {
            key: "estado",
            label: "Estado",
            class: "text-center",
            sortable: true,
          },
          {
            key: "condicion",
            label: "Condicion",
            class: "text-center",
            sortable: true
          },
          {
            key: "acciones",
            label: "Acciones",
            class: "text-center"
          },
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
        tabIndex: 0,
      };
    },
    created(){
    },
    mounted(){
      this.informacionRefresh();
    },
    methods: {
      async informacionRefresh() {
        const informacionRol = await axios.get(`escalafon/informacion_roles/actual/${this.rol_informacion_documento_legajo.id}`);
        this.setInformacionRol(informacionRol.data);
        console.log('informacion rolll', await informacionRol);
      },
      myProviderInformacionRoles(ctx) {
        let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage + "&rol=" + this.rol_informacion_documento_legajo.id;

        if (ctx.filter !== "" && ctx.filter !== null) {
          params += "&filter=" + ctx.filter;
        }

        if (ctx.sortBy !== "" && ctx.sortBy !== null) {
          params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
        }

        const promise = axios.get(`escalafon/informacion_roles${params}`);

        return promise.then((response) => {
          const tipo_periodos = response.data.data;
          this.totalRows = response.data.total;
          return tipo_periodos || [];
        });
      },
      async restaurarHistorial(item) {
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
              this.$inertia.post(route("escalafon.informacion_roles.restore", [item.id]));
              this.$refs.tbl_informacion.refresh();
            }
          });
      },
      async activarInformacionRoles(item) {
        await this.$inertia.post(route("escalafon.informacion_roles.activar", [item.id]));
        this.$refs.tbl_informacion.refresh();
        this.informacionRefresh();
      },
      eliminarHistorial(item) {
        this.$bvModal
          .msgBoxConfirm("¿Esta seguro de querer desactivarlo?", {
            title: "Desactivar",
            okVariant: "danger",
            okTitle: "SI",
            cancelTitle: "NO",
            centered: true,
          })
          .then(async (value) => {
            if (value) {
              await axios.delete(route("escalafon.informacion_roles.destroy", [item.id]));
              this.$refs.tbl_informacion.refresh();
            }
          });
      },
    }
  };
</script>
