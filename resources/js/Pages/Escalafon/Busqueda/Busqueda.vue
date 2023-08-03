<template>
    <admin-layout>
        <b-card
            header="Busqueda de Persona"
            header-tag="header"
            footer=""
            footer-tag=""
        >
            <b-alert show variant="success" v-if="$page.props.successMessage" >
                {{ $page.props.successMessage }}
            </b-alert>
            <b-alert show variant="danger" v-if="$page.props.errorMessage">
                {{ $page.props.errorMessage }}
            </b-alert>
            <b-form @submit.prevent="onSubmit"  @reset="onReset" v-if="show" ref="search_form">
                <!-- <b-form-group id="input-group-1" label="Proceso Fase:" label-for="input-1">
          <b-form-select id="input-1"  required>
            <b-form-select-option
            >
            </b-form-select-option>
            <b-form-select-option :value="null"> General </b-form-select-option>
          </b-form-select>
        </b-form-group> -->
                <!-- <b-form-group id="input-group-3" label="Buscar por:" label-for="input-3">
          <b-form-select
            id="input-3"
      
          ></b-form-select>
        </b-form-group> -->
                <b-form-group id="input-group-3" label="Buscar por:" label-for="input-3">
                  <b-form-select
                    id="input-3"
                    v-model="form.field"
                    :options="options"
                    required
                  ></b-form-select>
                </b-form-group>
              <b-form-group id="input-group-2" label="Terminos:" label-for="input-2">
                <b-form-input
                  id="input-2"
                  v-model="form.keywords"
                  placeholder="Escribe aqui"
                  required
                ></b-form-input>
              </b-form-group>
                <!-- <b-form-group
                    id="input-group-2"
                    label="Codigo:"
                    label-for="input-2"
                >
                    <b-form-input id="input-2"></b-form-input>
                </b-form-group> -->
                <!-- <b-form-group
                    id="input-group-2"
                    label="Apellidos y Nombres:"
                    label-for="input-2"
                >
                    <b-form-input id="input-2"></b-form-input>
                </b-form-group> -->
                <b-button type="submit" variant="primary">Buscar</b-button>
                <b-button type="reset" variant="danger">Limpiar</b-button>
            </b-form>
        </b-card>
    <b-overlay
      id="overlay-table"
      :show="loadingData"
      :opacity="0.54"
      rounded="sm"
      class="card"
    >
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
          </b-form-group> </b-col
      ></b-row>
      <b-table
        ref="bdatatable"
        :items="personas_encontradas"
        :fields="columns"
        responsive="sm"
        primary-key="id"
        show-empty
        striped
        hover
        bordered
        small
        stacked="md"
        :current-page="currentPage"
        :per-page="perPage"
        :filter="filter"
        :filterIncludedFields="filterOn"
        :sort-by.sync="sortBy"
        :sort-desc.sync="sortDesc"
        :sort-direction="sortDirection"
        empty-text="No hay registros para mostrar"
        @filtered="onFiltered"
      >
        <!-- <template v-slot:cell(postulante_id)="row">
                    <b-badge v-if="row.item.postulante_id" variant="success"
                        >Si</b-badge
                    >
                    <b-badge v-else variant="secondary">No</b-badge>
                </template> -->
      
        <template v-slot:cell(acciones)="row">
            <inertia-link
              v-if="!row.item.deleted_at"
              class="btn btn-warning btn-sm"
              :href="route('escalafon.personales.show', row.item.id)"
            >
              <b-icon icon="pencil-square"
               variant="light"></b-icon>
            </inertia-link> 
            <b-button
                size="sm"
                 variant="danger"
                @click="loadDocument(row.item)"
                class="mt-0 mr-2"
              >
                <b-icon icon="cloud-download"></b-icon>
            </b-button>
           <!-- <inertia-link
              v-if="!row.item.deleted_at"
              class="btn btn-primary btn-sm"
              :href="route('export-pdf.downloadpdf2', row.item.id)"
            >
              <b-icon icon="cloud-download"></b-icon>
            </inertia-link> -->
        </template>
      </b-table>
      <b-row>
        <b-col>
          <a class="page-link">Se encontraron {{ totalRows }} resultados en total.</a>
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
    </b-overlay>
    </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import { useAdminNavStore } from '@/Store/admin-nav';
export default {
    name: "escalafon.busqueda",
    components: {
        AdminLayout
    },
    data() {
    return {
      options: [
        { value: null, text: "Selecciona una opcion" },
        { value: "ndoc", text: "Documento de identidad" },
        // { value: "codigo_web", text: "Codigo web" },
        { value: "nombre_completo", text: "Apellidos y Nombres" },
        //{ value: "fathername", text: "Apellido paterno" },
        //{ value: "mothername", text: "Apellido materno" },
        //{ value: "firstname", text: "Nombres" },
        // { value: "email", text: "Correo electronico" },
        //{ value: 'd', text: 'This one is disabled', disabled: true }
      ],
      form: {
        field: null,
        keywords: "",
      
      },
      data: {},
      show: true,
      loadingData: false,
      personas_encontradas: [],
      columns: [
        // {
        //   key: "documento",
        //   label: "Documento",
        //   sortable: true,
        //   class: "text-center",
        // },
        {
          key: "ndoc",
          label: "Número Doc",
          sortable: true,
          class: "text-center",
        },
        {
          key: "nombre",
          label: "Apellidos y Nombre",
          sortable: true,
          class: "text-center",
        },
        // {
        //   key: "nacionalidad",
        //   label: "Nacionalidad",
        //   sortable: true,
        // },
         {
          key: "celular",
          label: "Celular",
          sortable: true,
        },
        // {
        //     key: "postulante_id",
        //     label: "Es postulante"
        // },
        // {
        //   key: "estado",
        //   label: "Estado",
        // },
        // {
        //   key: "modalidad",
        //   label: "Modalidad",
        //   sortable: true,
        //   class: "text-center",
        // },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      totalRows: 0,
      currentPage: 1,
      perPage: 10,
      pageOptions: [10, 20, 50],
      sortBy: "nombre",
      sortDesc: false,
      sortDirection: "asc",
      filter: null,
      filterOn: [],
      user_data: null,
    };
  },
    methods: {
      loadDocument(persona) {
        window.open(
          route("escalafon.export-pdf2", persona),
          "_blank"
        );
      },
       onFiltered(filteredItems) {
          this.totalRows = filteredItems.length;
          this.currentPage = 1;
        },
        onSubmit(event) {
            //event.preventDefault();
           // console.log("entre");
            // if (this.form.field == null) {
            //     return;
            // }
          
            this.loadingData = true;
            axios
                .get(route("escalafon.busqueda.search"), {
                    params: this.form
                })
                .then(response => {
                    
                    this.personas_encontradas = response.data;
                    this.totalRows = this.personas_encontradas.length;
                })
                .catch(error => {
                    console.log(error);
                }) .then(() => {
                  this.loadingData = false;
                });
            //this.onReset();
        },
        onReset(event) {
          event.preventDefault();
          // Reset our form values
          this.form.field = null;
          this.form.keywords = "";
          this. personas_encontradas= [];
          // Trick to reset/clear native browser form validation state
          this.show = false;
          this.$nextTick(() => {
            this.show = true;
          });
        },
        }
};
</script>
