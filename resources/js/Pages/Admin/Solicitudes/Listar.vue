<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb float-left">
          <li class="breadcrumb-item">
            <inertia-link :href="`/dashboard`">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item active">Lista de Solicitudes</li>
        </ol>
      </div>
      <div class="card-body">
        <b-alert show dismissible variant="success" v-if="$page.props.successMessage">{{
          $page.props.successMessage
        }}</b-alert>
        <b-alert show dismissible variant="danger" v-if="$page.props.errorMessage">{{
          $page.props.errorMessage
        }}</b-alert>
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
          :current-page="currentPage"
          :per-page="perPage"
          :filter="filter"
          :sort-by="sortBy"
          :sort-desc="sortDesc"
          :sort-direction="sortDirection"
          empty-text="No hay registros de Solicitudes para mostrar"
          empty-filtered-text="No hay registros de Solicitudes que coincidan con su búsqueda."
        >
          <!--<template v-slot:cell(registro)="row">
                        <b-badge v-if="row.item.inscripcion == 3" variant="primary"
                            >Inscrito</b-badge
                        >
                        <b-badge v-else-if="row.item.inscripcion == 5" variant="primary"
                            >Preinscrito</b-badge
                        >
                        <b-badge v-else-if="row.item.postulante" variant="success"
                            >Usuario registrado</b-badge
                        >
                        <b-badge v-else-if="row.item.user" variant="secondary"
                            >Usuario</b-badge
                        >
                        <b-badge v-else variant="warning">Consulta externa</b-badge>
                  </template>-->
          <template v-slot:cell(actions)="row">
            <b-button variant="success" size="sm" @click="atender(row.item)"
              >Atender
            </b-button>
          </template>
          <template v-slot:cell(postulante)="row">
            {{
              row.item.inscripcion.postulante.user.firstname +
              " " +
              row.item.inscripcion.postulante.user.fathername +
              " " +
              row.item.inscripcion.postulante.user.mothername
            }}
          </template>
          <template v-slot:table-busy>
            <div class="text-center text-danger my-2">
              <b-spinner class="align-middle"></b-spinner>
              <strong>Cargando...</strong>
            </div>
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
      <b-modal
        ref="modal-info"
        title="Atender solicitud del postulante"
        @show="resetModal"
        @hidden="resetModal"
        @ok="handleOkderivar"
      >
        <form ref="form" @submit.stop.prevent="guardar">
          <b-list-group-item>
            <b-row>
              <label><b>Apellidos y Nombres:</b> </label>
              <label>{{ solicitud.name }}</label>
            </b-row>
            <b-row>
              <label><b>DNI:</b></label>
              <label>{{ solicitud.dni }}</label>
            </b-row>
            <b-row>
              <label><b>Email:</b></label>
              <label>{{ solicitud.email }}</label>
            </b-row>
            <b-row>
              <label><b>Fecha que presentó la solicitud:</b></label>
              <label>{{ solicitud.fecha }}</label>
            </b-row>
            <b-row>
              <label><b>Teléfono:</b></label>
              <label>{{ solicitud.telefono }}</label>
            </b-row>
            <b-row v-if="solicitud.telefono_emergencia">
              <label><b>Teléfono emergencia:</b></label>
              <label>{{ solicitud.telefono_emergencia }}</label>
            </b-row>
          </b-list-group-item>

          <b-form-group id="input-group-2" label="Tipo de solicitud:" label-for="input-2">
            <b-form-input id="input-2" v-model="solicitud.nombre" disabled></b-form-input>
          </b-form-group>

          <b-form-group label="Detalle de la solicitud:" label-for="name-input">
            <b-form-textarea
              id="detalle"
              :value="solicitud.detalle"
              plaintext
              rows="5"
              max-rows="10"
              disabled
            ></b-form-textarea>
          </b-form-group>

          <b-form-group
            label="Respuesta para la solicitud del postulante:"
            label-for="name-input"
            invalid-feedback="Respuesta es requerida"
            :state="state"
          >
            <b-button variant="primary" @click="automatico()">
              Enviar Respuesta Automatica DUA
            </b-button>
            <b-form-textarea
              id="respuesta"
              v-model="solicitud.respuesta"
              placeholder="Ingrese la respuesta al postulante"
              rows="3"
              max-rows="6"
              required
              :state="state"
            ></b-form-textarea>
          </b-form-group>
        </form>
      </b-modal>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  components: {
    AdminLayout,
  },
  data() {
    return {
      items: [],
      fields: [
        { key: "id", label: "ID", sortable: true, class: "text-center" },
        {
          key: "name",
          label: "Nombres y apellidos",
          sortable: true,
          class: "text-center",
        },
        {
          key: "dni",
          label: "Número de documento",
          sortable: true,
          class: "text-center",
        },
        { key: "nombre", label: "Tipo", sortable: true, class: "text-center" },
        { key: "fecha", label: "Fecha", sortable: true, class: "text-center" },
        { key: "actions", label: "Acciones", class: "text-center" },
      ],
      totalRows: 1,
      currentPage: 1,
      perPage: 20,
      pageOptions: [30, 50, 100],
      sortBy: "",
      sortDesc: false,
      sortDirection: "asc",
      filter: null,
      filterOn: [],
      isBusy: false,
      solicitud: {
        nombre: "",
        detalle: "",
        respuesta: "",
      },
      state: null,
    };
  },
  methods: {
    refreshTable() {
      this.$refs.tbl_solicitudes.refresh();
    },
    onFiltered(filteredItems) {
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
    toggleBusy() {
      this.isBusy = !this.isBusy;
    },
    myProvider(ctx) {
      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`operador/solicitudes${params}`);

      return promise.then((response) => {
        const asignaciones = response.data.data;
        this.totalRows = response.data.total;
        return asignaciones || [];
      });
    },
    atender(item) {
      this.solicitud = item;
      this.$refs["modal-info"].show();
    },
    resetModal() {
      this.solicitud.respuesta = "";
    },
    verificar() {
      const valid = this.$refs.form.checkValidity();
      this.state = valid;
      return valid;
    },
    handleOkderivar(bvModalEvt) {
      bvModalEvt.preventDefault();
      this.guardar();
    },
    guardar() {
      if (!this.verificar()) {
        return;
      }
      this.$inertia.post(
        route("operador.atender_solicitud", { solicitud: this.solicitud.id }),
        this.solicitud
      );
      this.$nextTick(() => {
        this.$refs["modal-info"].hide();
        this.refreshTable();
      });
    },
    automatico() {
      this.solicitud.respuesta =
        "Consulte con admisión al correo: dua@unsa.edu.pe o dua_informes@unsa.edu.pe";
      this.$inertia.post(
        route("operador.atender_solicitud", { solicitud: this.solicitud.id }),
        this.solicitud
      );
      this.$nextTick(() => {
        this.$refs["modal-info"].hide();
        this.refreshTable();
      });
    },
  },
};
</script>
