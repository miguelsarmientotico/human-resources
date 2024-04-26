<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')"  v-if="$permissions.can([{ name: 'Listar Inicio' }])">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.papeletas.index')">Lista de papeletas</inertia-link>
          </li>
        </ol>
      </div>
      <div class="pr-1 mt-3 mr-3">
        <inertia-link
          v-if="$permissions.can([{ name: 'Crear Papeleta' }])"
          class="float-right btn btn-success"
          :href="route('control.papeletas.create')"
        >
          Nuevo
        </inertia-link>
      </div>
      <div v-if="spinnerV" class="overlay">
        <div class="spinner"></div>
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
          <template v-slot:cell(condicion)="row">
              <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
              <b-badge v-else variant="secondary">Inactivo</b-badge>
          </template>
          <template v-slot:cell(acciones)="row">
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
              v-if="row.item.estado === 'Aceptado' && row.item.jefe_retorno_id === null"
              variant="success"
              size="sm"
              title="Guardar Ubicación"
              @click="modal_guardar(row.item)"
          >
              <b-icon icon="vector-pen"></b-icon>
              Guardar Ultima Ubicación
          </b-button>

          <b-button
              v-if="row.item.estado === 'Aceptado' && row.item.jefe_retorno_id === null"
              variant="primary"
              size="sm"
              title="Guardar Ubicación Temporales"
              @click="modal_guardar_temporal(row.item)"
          >
              <b-icon icon="clock"></b-icon> <!-- Cambiado el icono -->
              Guardar Ubicación Temporal
          </b-button>



            <b-modal  size="lg" title="Guardar Ubicación" ref="guardar_ubicacion"  centered ok-title="Guardar" @ok="obtenerUbicacion()">
              <div class="text-center">
                <h5>Estas seguro de querer guardar tu ubicación?, esta acción no se podrá anular.</h5>
              </div>
            </b-modal>
            <b-modal  size="lg" style="background-color: #fff3cd; border: 2px solid #ffc107;" class="custom-modal temporal-location-modal" title="Guardar Ubicación Temporal" ref="guardar_ubicacion_temporal"  centered ok-title="Guardar" @ok="obtenerUbicacionTemporal()">
              <div class="text-center">
                <h5>Estas seguro de querer guardar tu ubicacion Temporal ?, esta acción no se podrá anular.</h5>
              </div>
            </b-modal>
            <!-- <b-modal
            size="lg"
            title="Guardar Ubicación Temporal"
            ref="guardar_ubicacion_temporal"
            centered
            ok-title="Guardar"
            @ok="obtenerUbicacionTemporal()"
            class="custom-modal"
          >
            <div class="text-center">
              <h5>¿Estás seguro de querer guardar tu ubicación temporal? Esta acción no se podrá deshacer.</h5>
            </div>
          </b-modal> -->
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
const axios = require("axios");

export default {
  name: "control.papeletas.index",
  components: {
    AdminLayout,
  },
  data() {
    return {
      spinnerV:false,
      fields: [
        {
          key: "id",
          label: "Id",
          sortable: true,
          class: "text-center",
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
          key: "estado",
          label: "Estado",
          class: "text-center",
          sortable: true,
        },
        { key: "condicion", label: "Condicion", class: "text-center", sortable: true },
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
      latitud: null,
      longitud: null,
      papeleta_id: null,
    };
  },
  filters: {
        fecha_hora: function (date) {      
            return moment(date).format("DD-MM-YYYY, hh:mm A")  
        },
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

      const promise = axios.get(`control/papeletas${params}`);

      return promise.then((response) => {
        const ubigeos = response.data.data;
        this.totalRows = response.data.total;
        return ubigeos || [];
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
    // async restaurar(item) {
    //   this.$bvModal
    //     .msgBoxConfirm("¿Esta seguro de querer restaurar esta papeleta de salida?", {
    //       title: "Restaurar papeleta de Salida",
    //       okVariant: "primary",
    //       okTitle: "SI",
    //       cancelTitle: "NO",
    //       centered: true,
    //     })
    //     .then((value) => {
    //       if (value) {
    //         this.$inertia.post(route("control.papeletas.restore", [item.id]));
    //         this.refreshTable();
    //       }
    //     });
    // },
    modal_guardar(item) {
      this.papeleta_id = item.id;
      this.$refs['guardar_ubicacion'].show()
    },
    modal_guardar_temporal(item) {
      this.papeleta_id = item.id;
      this.$refs['guardar_ubicacion_temporal'].show()
    },
    obtenerUbicacion(){
      if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(this.guardarUbicacion);
      }else{
        console.log("Geolocation is not supported.");
      }
      
    },
    obtenerUbicacionTemporal(){
      if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(this.guardarUbicacionTemporal);
      }else{
        console.log("Geolocation is not supported.");
      }
      
    },
    guardarUbicacion(position) {	
      this.latitud = position.coords.latitude;
      this.longitud = position.coords.longitude;
      this.spinnerV = true;
      axios.post(route('control.papeletas.guardar_ubicacion', this.papeleta_id), {
        'latitud':this.latitud,
        'longitud':this.longitud,
        'hora_destino': moment().format('HH:mm'),
      }).then((resp)=>{
        if(!resp.data.error){
            this.makeToast('success', true, resp.data.successMessage)
            this.spinnerV = false;
            this.refreshTable();
        }else{
            this.makeToast('danger', true, resp.data.errorMessage)
            this.spinnerV = false;
        }
      });
	  },
    guardarUbicacionTemporal(position) {	
      this.latitud = position.coords.latitude;
      this.longitud = position.coords.longitude;
      console.log("Ingrese para enviar Ubicaciòn");
      // this.spinnerV = true;
      axios.post(route('control.papeletas.guardar_ubicacion_temporal', this.papeleta_id), {
        'latitud':this.latitud,
        'longitud':this.longitud,
        'hora_destino': moment().format('HH:mm'),
      }).then((resp)=>{
        if(!resp.data.error){
            this.makeToast('success', true, resp.data.successMessage)
            this.spinnerV = false;
            this.refreshTable();
        }else{
            this.makeToast('danger', true, resp.data.errorMessage)
            this.spinnerV = false;
        }
      });
	  },
    onFiltered(filteredItems) {
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
    makeToast(variant = null, append = false, mensaje) {
      this.$bvToast.toast(mensaje, {
        title: `Guardar Ubicación`,
        toaster: 'b-toaster-bottom-right',
        solid: true,
        variant: variant,
        appendToast: append
      })
    },
  },
};
</script>
<style>
.save-location-btn {
  font-weight: bold;
  border-radius: 20px;
}

.save-temporary-location-btn {
  font-weight: bold;
  border-radius: 20px;
}
.overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(68, 66, 66, 0.5); /* Fondo semitransparente */
  z-index: 9999; /* Z-index alto para que esté sobre todos los demás elementos */
  display: flex;
  justify-content: center;
  align-items: center;
}

.spinner {
  border: 6px solid rgba(0, 0, 0, 0.3); /* Color del borde del spinner */
  border-top: 6px solid #333; /* Color del borde superior del spinner */
  border-radius: 50%;
  width: 50px;
  height: 50px;
  animation: spin 1s linear infinite; /* Animación de rotación */
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.temporal-location-modal .modal-content {
  border: 2px solid #ffc107; /* Agregamos un borde */
  background-color: #fff3cd; /* Cambiamos el color de fondo */
}

.temporal-location-modal .modal-header {
  background-color: #ffd700; /* Cambiamos el color de fondo del encabezado */
  color: #333; /* Cambiamos el color del texto del encabezado */
}

.temporal-location-modal .modal-footer {
  background-color: #ffd700; /* Cambiamos el color de fondo del pie de página */
  color: #333; /* Cambiamos el color del texto del pie de página */
}

</style>
