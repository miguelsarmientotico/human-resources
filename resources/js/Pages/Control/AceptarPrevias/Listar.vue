<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.registro_previas.iniciar')">Lista para Aceptar Previas</inertia-link>
          </li>
        </ol>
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
          ref="tbl_previas"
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
          empty-text="No hay previas para mostrar"
          empty-filtered-text="No hay previas que coincidan con su búsqueda."
        >
          <template v-slot:cell(persona)="row">
            {{row.item.contrato.persona.apellido_paterno + ' ' + row.item.contrato.persona.apellido_materno + ', ' + row.item.contrato.persona.nombres}}
          </template>
          <template v-slot:cell(condicion)="row">
              <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
              <b-badge v-else variant="secondary">Inactivo</b-badge>
          </template>
          <template v-slot:cell(acciones)="row">
            <b-button
                variant="success"
                size="sm"
                title="Aceptar"
                @click="modal_aceptar(row.item.id)"
            >
              Aceptar
            </b-button>
            <b-button
                variant="warning"
                size="sm"
                title="Observar"
                @click="modal_observar(row.item.id)"
            >
              Observar
            </b-button>
            <b-modal  size="lg" title="Aceptar Previa" ref="Aceptar"  centered ok-title="Aceptar" @ok="aceptar">
              <div class="text-center">
                <h5>¿Está seguro de aceptar la previa de vacaciones?</h5>
              </div>
            </b-modal>
            <b-modal  size="lg" title="Observar Previa" ref="Observar" centered ok-title="Observar" @ok="observar">
                <div class="text-center">
                  <h5>¿Está seguro de observar la previa de vacaciones?</h5>
                </div>
            </b-modal>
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
const axios = require("axios");

export default {
  name: "control.aceptarPrevias",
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
        { key: "fecha_inicio", label: "Fecha Inicio", class: "text-center", sortable: true },
        { key: "fecha_fin", label: "Fecha Fin", class: "text-center", sortable: true },
        { key: "estado", label: "Estado", class: "text-center", sortable: true },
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
      previa_id: null,
    };
  },
  methods: {
    refreshTable() {
      this.$refs.tbl_previas.refresh();
    },
    myProvider(ctx) {
      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`control/aceptar_previas${params}`);

      return promise.then((response) => {
        const previas = response.data.data;
        this.totalRows = response.data.total;
        return previas || [];
      });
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
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
    modal_aceptar(previa_id) {
      this.previa_id = previa_id;
      this.$refs['Aceptar'].show()
    },
    modal_observar(previa_id) {
      this.previa_id = previa_id;
      this.$refs['Observar'].show()
    },
    Aceptar(){
      console.log('Aceptar')
      axios.post(route('control.aceptar_previas.aceptar',this.previa_id))
      .then((resp)=>{
        if(!resp.data.error){
          this.makeToast('success',true,resp.data.successMessage)
          this.refreshTable();
        }else{
            this.makeToast('danger',true,resp.data.errorMessage)
        }
        this.previa_id = null;
      })
    },
    Observar(){
      axios.post(route('control.aceptar_previas.observar',this.previa_id))
      .then((resp)=>{
        if(!resp.data.error){
          this.makeToast('warning',true,resp.data.successMessage)
          this.refreshTable();
        }else{
            this.makeToast('danger',true,resp.data.errorMessage)
        }
        this.previa_id = null;
    })
  }
  },
};
</script>
