<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.biometricos.index')">Lista de Datos Biometricos</inertia-link>
          </li>
        </ol>
      </div>
      <div class="pr-1 mt-3 mr-3">
        <inertia-link 
          class="float-right btn btn-success"
          :href="route('control.biometricos.create')"
        >
          Nuevo
        </inertia-link>
        <b-button @click="mostrarModalImportar = !mostrarModalImportar" class=" mr-2 float-right btn btn-warning">
          Importar
        </b-button>
        <b-button @click="mostrarModalProcesar = !mostrarModalProcesar" class=" mr-2 float-right btn btn-secondary">
          Procesar
        </b-button>
        <b-modal v-model="mostrarModalImportar" @ok="subir_archivo">
          <b-form enctype="multipart/form-data" @submit.prevent="registrarArchivo" class="my-3">
            <b-form-group label="Archivo a importar:" label-for="input-1">
              <b-form-file
                id="input-1"
                v-model="file"
                :state="Boolean(file)"
                placeholder="Elija un archivo o suéltelo aquí..."
                drop-placeholder="Suelta el archivo aquí..."
              ></b-form-file>
            </b-form-group>
          </b-form>
        </b-modal>
        <b-modal v-model="mostrarModalProcesar" @ok="procesar">
          <b-form @submit.prevent="procesar" class="my-3">
            <b-form-group label="Tiempo mínimo de jornada (en minutos):" label-for="input-2">
              <b-form-input
              id="input-2"
              v-model="tiempo_procesarmiento"
              type="number"
              placeholder="Tiempo minimo de jornada (en minutos)"
              ></b-form-input>
            </b-form-group>
          </b-form>
        </b-modal>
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
          ref="tbl_biometricos"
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
          empty-text="No hay registros para mostrar"
          empty-filtered-text="No hay registros que coincidan con su búsqueda."
        >
          <template v-slot:cell(fecha_hora)="row">
              {{ row.item.fecha_hora | fecha_hora }}
          </template>
          <template v-slot:cell(acciones)="row">
            <inertia-link
              v-if="!row.item.deleted_at"
              class="btn btn-primary btn-sm"
              :href="route('control.biometricos.show', row.item.id)"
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
import moment from 'moment';
export default {
  name: "control.biometricos.index",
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
          key: "numero_documento",
          label: "Numero de documento",
          class: "text-center",
          sortable: true,
        },
        {
          key: "fecha_hora",
          label: "Fecha y hora",
          class: "text-center",
          sortable: true,
        },
        {
          key: "tipo",
          label: "Tipo",
          class: "text-center",
          sortable: true,
        },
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
      mostrarModalImportar: false,
      mostrarModalProcesar: false,
      file: null,
      tiempo_procesarmiento: 7,
    };
  },
  filters: {
        fecha_hora: function (date) {      
            return moment(date).format("DD-MM-YYYY, hh:mm A")  
        },
  },
  methods: {
    refreshTable() {
      this.$refs.tbl_biometricos.refresh();
    },
    myProvider(ctx) {

      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`control/biometricos${params}`);

      return promise.then((response) => {
        const ubigeos = response.data.data;
        this.totalRows = response.data.total;
        return ubigeos || [];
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
            this.$inertia.delete(route("control.biometricos.destroy", [item.id]));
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
            this.$inertia.post(route("control.biometricos.restore", [item.id]));
            this.refreshTable();
          }
        });
    },
    onFiltered(filteredItems) {
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
    async subir_archivo(){
      let formData = new FormData();

			formData.append("archivo", this.file);
			formData.append("type", this.file.type);
			formData.append("nombre_archivo", this.file.name);

			let config = { headers: { "Content-Type": "multipart/form-data" } };
      await this.$inertia.post(route("control.biometricos.upload"), formData, config);
			this.refreshTable();
      /* axios
        .post('/control/biometricos/upload', formData, config)
				.then((response) => {
					this.$store.dispatch("setMostrarErrores", false);
					this.$store.dispatch("setErrors", []);
        })
        .catch((error) => {
						console.log(error.response.data.errors.archivo);
						this.$bvToast.toast(error.response.data.errors.archivo, {
							title: `Error al adjuntar`,
							variant: "danger",
							solid: true,
						});
				});
       */
    },
    async procesar(){
      let params = {
        tiempo_procesarmiento: this.tiempo_procesarmiento,
      };
      await this.$inertia.post(route("control.biometricos.procesar"),params );
			this.refreshTable();
    }
  },
};
</script>
