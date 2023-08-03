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
      <!-------------------------------------------------------TABLA-------------------------------------------------->


      <div v-if="form.field=='allpersons'">
        
        <b-card border-variant="light" header="Reportes Rápidos" class="text-center">
        
          <b-row>
            <b-col lg="3" class="my-1">
            <b-tr >
              <b-td class="text-left" >Reporte General</b-td>
              <b-td class="text-center"
                ><b-button variant="outline-success" @click="getReportAll" 
                  ><i class="fas fa-file-excel fa-2x" variant="success"></i
                ></b-button>
              </b-td>
            </b-tr>
            </b-col>

   
          </b-row>
          <div v-if="loading">
              <div class="d-flex align-items-center mb-3">
                <b-progress class="w-100" :max="maxLoadingTime" height="1.5rem">
                  <b-progress-bar :value="loadingTime" :label="`${((loadingTime / maxLoadingTime) * 100).toFixed(2)}%`"></b-progress-bar>
                </b-progress>
              </div>
          </div>
        </b-card>
    </div>
  <div v-if="form.field!='allpersons'">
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
            <b-button
                size="sm"
                 variant="success"
                 @click="getReporteVarones(row.item)"
                class="mt-0 mr-2"
              >
              <b-icon icon="file-earmark-excel"></b-icon>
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
  </div>
    <!--------------------------------------------FINAL TABLAAAAA----------------------------------------------->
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
        {value:"allpersons",text:"General"}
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
      loading: false,
      loadingTime: 0,
      maxLoadingTime: 3
    };
  },
    methods: {
      getReportAll() {
      // Simular una carga de consulta a la base de datos
      this.loading = true;
      this.loadingTime = 0;

      const simulationInterval = setInterval(() => {
        this.loadingTime++;
        if (this.loadingTime === this.maxLoadingTime) {
          clearInterval(simulationInterval);

          // Simulación de carga completada
          this.loading = false;

          // Abrir enlace para descargar el PDF
            window.open(route("escalafon.ccreporteVarones"), "_blank");
          }
        }, 1000);
     },
  
      // getReportAll(){
      // window.open(route("escalafon.ccreporteVarones"), "_blank");
      // },
      getReporteVarones(selecionado){
        console.log("Selecionado",selecionado);
      window.open(route("escalafon.ccreportePersonas",selecionado), "_blank");
      },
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
