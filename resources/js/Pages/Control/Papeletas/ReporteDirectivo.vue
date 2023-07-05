<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')"  v-if="$permissions.can([{ name: 'Listar Inicio' }])">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <!-- <inertia-link :href="route('control.reporte_directivo.iniciar')">Reporte directivo de papeletas</inertia-link> -->
          </li>
        </ol>
      </div>
      <!-- <div class="pr-1 mt-3 mr-3">
        <inertia-link
          v-if="$permissions.can([{ name: 'Crear Papeleta' }])"
          class="float-right btn btn-success"
          :href="route('control.papeletas.create')"
        >
          Nuevo
        </inertia-link>
      </div> -->
      <div class="card-body">
        <b-alert show variant="success" v-if="$page.props.successMessage">
          {{ $page.props.successMessage }}</b-alert
        >
        <b-alert show variant="danger" v-if="$page.props.errorMessage">
          {{ $page.props.errorMessage }}
        </b-alert>
        <b-row>
          <b-col sm="12" md="3" lg="3" class="my-1">
            <b-form-group
              label="Registros por página: "
              label-cols-sm="8"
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
          <b-col sm="12" md="4" lg="4" class="my-1">
          </b-col>
          <b-col sm="12" md="4" lg="4" class="my-1">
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
        <b-row>
          <b-col sm="12" md="5" lg="5" class="my-1">
            <b-form-group
              label="Oficina: "
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              label-for="depend"
              class="mb-0"
            >
            <v-select 
              v-model="dependencia" 
              id="depend"
              :options="dependencias"
              :reduce="dependencia => dependencia.id"
              label="nombre"
              required
              placeholder="-- Dependencia --"
              >
                <template #search="{attributes, events}">
                  <input
                    class="vs__search"
                    v-bind="attributes"
                    v-on="events"
                  />
                </template>
                <template slot="no-options">
                    Opción no encontrada...
                </template>
              </v-select>
            </b-form-group>
          </b-col>
          <b-col sm="12" md="5" lg="5" class="my-1">
            <b-form-group
              label="Sub-oficina: "
              label-cols-sm="3"
              label-align-sm="right"
              label-size="sm"
              label-for="depend"
              class="mb-0"
            >
            <v-select 
              v-model="sub_dependencia" 
              id="depend"
              :options="sub_dependencias"
              :reduce="sub_dependencia => sub_dependencia.value"
  						:get-option-label="(sub_dependencia) => sub_dependencia.text"
              label="nombre"
              required
              placeholder="-- Dependencia --"
              >
                <template #search="{attributes, events}">
                  <input
                    class="vs__search"
                    v-bind="attributes"
                    v-on="events"
                  />
                </template>
                <template slot="no-options">
                    Opción no encontrada...
                </template>
              </v-select>
            </b-form-group>
          </b-col>
        </b-row>
        <b-table
          ref="tbl_papeletas"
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
          empty-text="No hay papeletas para mostrar"
          empty-filtered-text="No hay papeletas que coincidan con su búsqueda."
        >
          <template v-slot:cell(user)="row">
              {{row.item.user.name}}
          </template>
          <template v-slot:cell(tipo)="row">
              {{row.item.tipo_papeleta.nombre}}
          </template>
           <template v-slot:cell(condicion)="row">
              <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
              <b-badge v-else variant="secondary">Inactivo</b-badge>
          </template>
          <template v-slot:cell(total)="row">
              {{ row.item | calcula }}                                       
          </template>
          <!-- <template v-slot:cell(acciones)="row">
            <inertia-link
              v-if="!row.item.deleted_at && $permissions.can([{ name: 'Mostrar Papeleta' }])"
              class="btn btn-primary btn-sm"
              :href="route('control.papeletas.show', row.item.id)"
            >
              <b-icon icon="eye"></b-icon>
            </inertia-link>
            <b-button
              v-if="!row.item.deleted_at && $permissions.can([{ name: 'Eliminar Papeleta' }])"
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
          </template> -->
         </b-table>
        <b-row>
          <b-col>
            <b-td class="text-left">Descargar Reporte &nbsp; &nbsp;</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporte"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-col>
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
import moment from 'moment';
export default {
  name: "control.papeletas.index",
  props: ['dependencias'], 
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
        {
          key: "user",
          label: "Nombre del Personal",
          sortable: true,
        },
        {
          key: "tipo",
          label: "Tipo",
          sortable: true,
        },
        {
          key: "asunto",
          label: "Asunto",
          sortable: true,
        },
        {
          key: "fecha",
          label: "Fecha",
          class: "text-center",
          sortable: true,
        },
        {
          key: "hora_salida",
          label: "Hora de Salida",
          class: "text-center",
          sortable: true,
        },
        {
          key: "total",
          label: "Total",
          class: "text-center",
          sortable: true,
        },
        { key: "condicion", label: "Condicion", class: "text-center", sortable: true },
        //{ key: "acciones", label: "Acciones", class: "text-center" },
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
      dependencia: null,
      sub_dependencia: null,
      sub_dependencias: [],
      params: null,
    };
  },
  watch: {
    dependencia: function(value) {
      axios
        .get(`/control/get_sub_dependencias`, {
					params: {
						id: value,
					},
				})
        .then(response => {
          this.sub_dependencias=response.data
        })
        .catch(error => {
          console.log(error);
        });
      this.refreshTable();
    },
    sub_dependencia: function(value) {
      console.log(value)
      /*axios
        .get(`/control/get_sub_dependencias`, {
					params: {
						id: value,
					},
				})
        .then(response => {
          this.sub_dependencias=response.data
        })
        .catch(error => {
          console.log(error);
        });*/
      this.refreshTable();
    }
  },

  filters: {
        fecha_hora: function (date) {      
            return moment(date).format("DD-MM-YYYY, hh:mm A")  
        },
        calcula: function (element) {
          if(element.hora_retorno_propuesto!=null){
            var diff = moment.duration(moment(element.fecha+' '+element.hora_retorno_propuesto).diff(moment(element.fecha+' '+element.hora_salida)));    
            var hours = parseInt(diff.asHours());
            var minutes = parseInt(diff.asMinutes()%60);
            //this.total_acumulado+=diff;
            return String(hours).padStart(2,'0') + ':' + String(minutes).padStart(2,'0');
          } else {
            return null;
          }
        }
  },
  methods: {
    refreshTable() {
      this.$refs.tbl_papeletas.refresh();
    },
    myProvider(ctx) {

      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      if (this.dependencia !== null) {
        if (this.sub_dependencia !== null) {
          params += "&dependencia=" + this.sub_dependencia;
        } else {
          params += "&dependencia=" + this.dependencia;
        }
      }

      this.params = params;

      const promise = axios.get(`control/reporte_directivo${params}`);

      return promise.then((response) => {
        const papeletas = response.data.data;
        this.totalRows = response.data.total;
        return papeletas || [];
      });
    },
    eliminar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer desactivar esta papeleta de salida?", {
          title: "Desactivar papeleta de Salida",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.delete(route("control.papeletas.destroy", [item.id]));
            this.refreshTable();
          }
        });
    },
    async restaurar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer restaurar esta papeleta de salida?", {
          title: "Restaurar papeleta de Salida",
          okVariant: "primary",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.post(route("control.papeletas.restore", [item.id]));
            this.refreshTable();
          }
        });
    },
    onFiltered(filteredItems) {
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
    getReporte(){
      window.open(route("control.reportes_papeletas.excel", this.params), "_blank");
    },
  },
};
</script>
