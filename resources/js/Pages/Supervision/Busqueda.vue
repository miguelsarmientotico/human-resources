<template>
  <admin-layout>
    <b-card header="Buscar postulante" header-tag="header" footer="" footer-tag="">
      <b-alert show variant="success" v-if="$page.props.successMessage">
        {{ $page.props.successMessage }}
      </b-alert>
      <b-alert show variant="danger" v-if="$page.props.errorMessage">
        {{ $page.props.errorMessage }}
      </b-alert>
      <b-form @submit.prevent="onSubmit" @reset="onReset" v-if="show" ref="search_form">
        <b-form-group id="input-group-1" label="Proceso Fase:" label-for="input-1">
          <b-form-select id="input-1" v-model="form.proceso_fase_id" required>
            <b-form-select-option
              v-for="p in modalidades_activas"
              :key="p.id"
              :value="p.id"
            >
              {{ p.nombre }}
            </b-form-select-option>
            <b-form-select-option :value="null"> General </b-form-select-option>
          </b-form-select>
        </b-form-group>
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
        :items="postulantes_encontrados"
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
        <template v-slot:cell(estado)="row">
          <b-badge
            v-if="['1', '2', '5'].includes(row.item.inscripcion_estado)"
            variant="success"
            >Pre-Inscrito</b-badge
          >
          <b-badge
            v-else-if="['3'].includes(row.item.inscripcion_estado)"
            variant="success"
            >Inscrito</b-badge
          >
          <b-badge
            v-else-if="['4'].includes(row.item.inscripcion_estado)"
            variant="success"
            >Retirado</b-badge
          >
          <b-badge
            v-else-if="['6'].includes(row.item.inscripcion_estado)"
            variant="danger"
            >No ingresante</b-badge
          >
          <b-badge
            v-else-if="['7'].includes(row.item.inscripcion_estado)"
            variant="success"
            >Ingresante</b-badge
          >
          <b-badge v-else-if="row.item.postulante_id" variant="primary"
            >registrado</b-badge
          >
          <b-badge v-else-if="row.item.user_id" variant="info">usuario</b-badge>
        </template>

        <template v-slot:cell(acciones)="row">
          <inertia-link
            v-if="row.item.inscripcion_id"
            class="btn btn-primary btn-sm"
            :href="route('supervision.revisar', row.item.inscripcion_id)"
          >
            <b-icon icon="eye"></b-icon>
          </inertia-link>
          <inertia-link
            v-else-if="
              (row.item.postulante_id || row.item.user_id) &&
              row.item.inscripcion_id == null
            "
            class="btn btn-primary btn-sm"
            :href="route('supervision.revisar_usuario_postulante', row.item.user_id)"
            :data="{ postulante_id: row.item.postulante_id }"
          >
            <b-icon icon="eye"></b-icon>
          </inertia-link>
          <inertia-link
            v-if="row.item.inscripcion_id"
            class="btn btn-success btn-sm"
            :href="route('supervision.mostrar_recibo_supervision', row.item.inscripcion_id)"
          >
            <b-icon icon="credit-card2-back-fill"></b-icon>
          </inertia-link>
          <inertia-link
            v-if="row.item.inscripcion_id"
            class="btn btn-warning btn-sm"
            :href="route('supervision.detalle', row.item.inscripcion_id)"
          >
            <b-icon icon="layout-text-sidebar-reverse"></b-icon>
          </inertia-link>
          <inertia-link
            v-if="row.item.inscripcion_id"
            class="btn btn-primary btn-sm"
            :href="route('supervision.historial', row.item.inscripcion_id)"
          >
            <b-icon icon="clock-history"></b-icon>
          </inertia-link>

          <b-button
            v-if="row.item.postulante_id && row.item.inscripcion_id == null"
            variant="danger"
            size="sm"
            @click="modal_eliminar_postu(row.item)"
          >
            <b-icon icon="trash"></b-icon
          ></b-button>
          <b-button
            v-else-if="row.item.user_id && row.item.inscripcion_id == null"
            variant="danger"
            size="sm"
            @click="modal_eliminar_user(row.item)"
          >
            <b-icon icon="trash"></b-icon
          ></b-button>

          <!-- <b-button variant="success" size="sm" @click="revisar(row.item)">
                        <b-icon icon="eye"></b-icon>
                    </b-button> -->
          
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
    <b-modal
      id="modal-informacion-user"
      ref="modal-informacion-user"
      title="Detalles de Usuario"
      v-if="user_data"
    >
      <form ref="form">
        <b-form-group
          label="Datos del postulante"
          label-for="name-input"
          invalid-feedback="Indicacion es requerido"
        >
          <b-list-group flush>
            <b-list-group-item>
              <!-- <b-row>
                    {{ user_data.email }}:
                    {{ user_data.nombre }}
                </b-row>
                <b-row>
                    {{ datos.fathername }} {{ datos.mothername }},
                    {{ datos.firstname }}
                </b-row> -->
              <b-row> Email: {{ user_data.email }} </b-row>
              <b-row> Nombre: {{ user_data.nombre }} </b-row>
              <b-row> Documento: {{ user_data.ndoc }} </b-row>
            </b-list-group-item>
          </b-list-group>
        </b-form-group>
        <!-- <b-form-group
            label="Nuevo Correo electrónico:"
            label-for="name-input"
            invalid-feedback="Correo es requerido"
            :state="scorreo"
            >
            <b-form-input
                id="correo_electronico"
                v-model="pcorreo.nuevo_correo"
                placeholder="Ingrese el correo"
                rows="3"
                max-rows="6"
                required
                :state="scorreo"
            ></b-form-input>
            </b-form-group> -->
      </form>
    </b-modal>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "supervision.busqueda",
  props: ["modalidades_activas"],
  components: {
    AdminLayout,
  },
  data() {
    return {
      options: [
        { value: null, text: "Selecciona una opcion" },
        { value: "ndoc", text: "Documento de identidad" },
        { value: "codigo_web", text: "Codigo web" },
        { value: "nombre_completo", text: "Apellidos y Nombres" },
        //{ value: "fathername", text: "Apellido paterno" },
        //{ value: "mothername", text: "Apellido materno" },
        //{ value: "firstname", text: "Nombres" },
        { value: "email", text: "Correo electronico" },
        //{ value: 'd', text: 'This one is disabled', disabled: true }
      ],
      form: {
        field: null,
        keywords: "",
        proceso_fase_id: this.modalidades_activas ? this.modalidades_activas[0].id : null,
      },
      data: {},
      show: true,
      loadingData: false,
      postulantes_encontrados: [],
      columns: [
        {
          key: "ndoc",
          label: "Documento",
          sortable: true,
          class: "text-center",
        },
        {
          key: "nombre",
          label: "Apellidos y Nombre",
          sortable: true,
          class: "text-center",
        },
        {
          key: "email",
          label: "Correo Electronico",
          sortable: true,
        },
        // {
        //     key: "postulante_id",
        //     label: "Es postulante"
        // },
        {
          key: "estado",
          label: "Estado",
        },
        {
          key: "modalidad",
          label: "Modalidad",
          sortable: true,
          class: "text-center",
        },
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
  created() {},
  methods: {
    onFiltered(filteredItems) {
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
    onSubmit(event) {
      //event.preventDefault();
      if (this.form.field == null) {
        return;
      }
      this.loadingData = true;
      axios
        .get(route("supervision.busqueda.search"), { params: this.form })
        .then((response) => {
          this.postulantes_encontrados = response.data;
          this.totalRows = this.postulantes_encontrados.length;
        })
        .catch((error) => {
          console.log(error);
        })
        .then(() => {
          this.loadingData = false;
        });
      //this.onReset();
    },
    onReset(event) {
      event.preventDefault();
      // Reset our form values
      this.form.field = null;
      this.form.keywords = "";
      // Trick to reset/clear native browser form validation state
      this.show = false;
      this.$nextTick(() => {
        this.show = true;
      });
    },
    editar_datos(item) {
      this.data = {
        user: item.id,
        postulante: item.postulante_id,
        inscripcion: item.inscripcion_id,
      };
      this.$inertia.post(route("operador.editar"), this.data);
    },
    load_user_data(item) {
      this.user_data = { ...item };
    },
    modal_eliminar_user(item) {
      console.log(item);
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de eliminar el registro de:\n" + item.nombre, {
          title: "Eliminar Usuario",
          okVariant: "danger",
          okTitle: "Eliminar",
          cancelTitle: "Cancelar",
          footerClass: "p-2",
          hideHeaderClose: false,
          centered: true,
        })
        .then((value) => {
          if (value) {
            // if confim
            this.$inertia
              .post(route("supervision.eliminar_registrado", item.user_id))
              .then(() => {
                this.onSubmit();
              });
          }
        })
        .catch((err) => {
          // An error occurred
        });
    },
    modal_eliminar_postu(item) {
      console.log(item);
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de eliminar el registro de " + item.nombre, {
          title: "Eliminar Postulante",
          okVariant: "danger",
          okTitle: "Eliminar",
          cancelTitle: "Cancelar",
          footerClass: "p-2",
          hideHeaderClose: false,
          centered: true,
        })
        .then((value) => {
          if (value) {
            // if confim
            this.$inertia
              .post(route("supervision.eliminar_postulante", { user: item.user_id }))
              .then(() => {
                this.onSubmit();
              });
          }
        })
        .catch((err) => {
          // An error occurred
        });
    },
  },
};
</script>

<style lang="scss" scoped></style>
