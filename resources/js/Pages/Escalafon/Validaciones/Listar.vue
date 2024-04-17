<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        Seleccione el formulario a validar:
          <b-button 
            :variant="formValidacionTipo==='DATOS PERSONALES' ? 'primary' : 'secondary'"
            @click="cambiarFormValidacionTipo('DATOS PERSONALES')"
          >
            Datos Personales
            <b-icon v-if="formValidacionTipo==='DATOS PERSONALES'" icon="check-lg" aria-hidden="true" variant="success"></b-icon>
          </b-button>
          <b-button 
            :variant="formValidacionTipo==='CV' ? 'primary' : 'secondary'"
            @click="cambiarFormValidacionTipo('CV')"
          >
            CV
            <b-icon v-if="formValidacionTipo==='CV'" icon="check-lg" aria-hidden="true" variant="success"></b-icon>
          </b-button>
      </div>
      <div>
        Tipo de Validacion Actual: <span class="primary">{{ formValidacionTipo }}</span>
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
              {{data.item.persona !== null ?`${data.item.persona.nombres} ${data.item.persona.apellido_paterno} ${data.item.persona.apellido_materno}`: 'persona inhabilitada'}} 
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
              v-if="!row.item.deleted_at && estado_validacion !== 'NUEVO' && estado_validacion !== 'OBSERVADO' && estado_validacion !== 'FINALIZADO'"
              class="btn btn-primary btn-sm"
              :href="route('escalafon.tabs_validaciones.show_tabs', row.item.id)"
            >
              Atender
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
//import { useAdminNavStore } from '@/Store/admin-nav';
import { useValidacionListStateStore } from "../../../Store/ValidacionLIstState";
const store = useValidacionListStateStore();
export default {
  name: "escalafon.validaciones.index",
  props:['estado_validacion'],
  components: {
    AdminLayout,
  },
  data() {
    return {
      formValidacionTipo: '',
      fields: [
        {
          key: "id",
          label: "Id",
          sortable: true,
          class: "text-center",
        },
        { key: "persona", label: "Persona", class: "text-center", sortable: true },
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
  mounted(){
    const store = useValidacionListStateStore();
    this.formValidacionTipo = store.getFormValidacionTipo;
    console.log('store', store.getFormValidacionTipo);
  },
  created() {
    console.log("estado_validacion",this.estado_validacion);
  },
  methods: {
    refreshTable() {
      this.$refs.tbl_validaciones.refresh();
    },
    cambiarFormValidacionTipo(tipo){
      const store = useValidacionListStateStore();
      store.updateFormValidacionTipo(tipo);
      this.formValidacionTipo = tipo;
      this.refreshTable();
    },
    myProvider(ctx) {

      let params = "?form_validacion_tipo=" + this.formValidacionTipo + "&estado_validacion=" + this.estado_validacion + "&page=" + ctx.currentPage + "&size=" + ctx.perPage;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`escalafon/validaciones/estado_validacion${params}`);

      return promise.then((response) => {
        const legajos = Object.values(response.data.data);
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
