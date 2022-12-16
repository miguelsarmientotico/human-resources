<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.personales.index')">Lista de Personas</inertia-link>
          </li>
          <li class="breadcrumb-item active">Puestos Laborales - {{persona.apellido_paterno}} {{persona.apellido_materno}}, {{persona.nombres}}</li>
        </ol>
      </div>
      <div class="color-font p-4 d-flex">
        <div class="d-flex flex-column ml-2 w-20 p-2">
          <div class="mx-auto card w-100">

            <div class="col picture mx-auto mb-2 w-100">
              <center class="m-4"><img class="m-4 circle responsive-img" style="width: 60px; height: 60px" src="https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fwww.iconpacks.net%2Ficons%2F2%2Ffree-user-icon-3296-thumb.png&f=1&nofb=1"></center>
              <center>
                <p ><b>
                    Nombres:</b></br> {{persona.apellido_paterno}} {{persona.apellido_materno}}, {{persona.nombres}}
                </p>
              </center>
              <center>
                <p>
                  <b>Correo Institucional: </b>
                  </br>{{persona.correo_institucional}}
                </p>
              </center>
              <center v-if="documento_identidad">
                <p>
                  <b>Documento Identidad: </b>
                  </br>{{documento_identidad.numero_documento}}
                </p>
              </center>
              <center>
                <p>
                  <b>Nacionalidad: </b>
                  </br>{{persona.nacionalidad}}
                </p>
              </center>
              <center>
                <p>
                  <b>Fecha de Nacimiento: </b>
                  </br>{{persona.fecha_nacimiento}} 
                </p>
              </center>
              <center>
                <p>
                  <b>Celular: </b>
                  </br>{{persona.celular}} 
                  </br>
                </p>
              </center>
                <inertia-link
                  class="float-right btn btn-success mx-auto"
                  :href="route('escalafon.historial_puesto_laboral_show',persona)"
                >
                  Historial de la persona
                </inertia-link>
            </div>
          </div>
        </div>
        <div class="card flex-grow-1">
          <div class="pr-1 mt-3 mr-3">
            <inertia-link
              class="float-right btn btn-success"
              :href="route('escalafon.rolinformaciondocumentolegajopersonacreate',persona)"
            >
              Nuevo
            </inertia-link>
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
              ref="tbl_personas"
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
              <template v-slot:cell(tipo_trabajador)="data">
                {{getTipoTrabajador(data.item.tipo_trabajador)}}
              </template>
              <template v-slot:cell(condicion_trabajador)="data">
                {{getCondicionTrabajador(data.item.condicion_trabajador)}}
              </template>
              <template v-slot:cell(categoria_trabajador)="data">
                {{getCategoriaTrabajador(data.item.categoria_trabajador)}}
              </template>
              <template v-slot:cell(tipo_puesto_laboral)="data">
                {{getTipoPuestoLaboral(data.item.tipo_puesto_laboral)}}
              </template>
              <template v-slot:cell(condicion)="row">
                <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
                <b-badge v-else variant="secondary">Inactivo</b-badge>
              </template>
              <template v-slot:cell(fecha_inicio)="data">
                {{getFechaInicio(data)}}
              </template>
              <template v-slot:cell(fecha_fin)="data">
                {{getFechaFin(data)}}
              </template>
              <template v-slot:cell(estado)="data">
                <b-badge >{{getEstado(data)}}</b-badge>
              </template>
              <template v-slot:cell(acciones)="row">
                <inertia-link
                  v-if="!row.item.deleted_at"
                  class="btn btn-info btn-sm"
                  :href="route('escalafon.historial_rol_show', row.item.id )"
                >
                  <b-icon icon="clock-history"></b-icon>
                </inertia-link>
                <inertia-link
                  v-if="!row.item.deleted_at"
                  class="btn btn-primary btn-sm"
                  :href="route('escalafon.rolinformaciondocumentolegajopersonashow', row.item.id )"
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
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
export default {
  name: "escalafon.legajo.index",
  props: ['persona', 'rol_informacion_documento_legajos', 'rol_usuarios', 'roles', 'documento_identidad'],
  components: {
    AdminLayout,
  },
  data() {
    return {
      fields: [
        {
          key: "id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        { key: "tipo_trabajador", label: "Tipo de Trabajador", class: "text-center", sortable: true },
        { key: "condicion_trabajador", label: "Condicion de Trabajador", class: "text-center", sortable: true },
        { key: "categoria_trabajador", label: "Categoria de Trabajador", class: "text-center", sortable: true },
        { key: "tipo_puesto_laboral", label: "Puesto de Trabajo", class: "text-center", sortable: true },
        { key: "fecha_inicio", label: "Fecha de Inicio", class: "text-center", sortable: true },
        { key: "fecha_fin", label: "Fecha de Finalizacion", class: "text-center", sortable: true },
        { key: "estado", label: "Estado", class: "text-center", sortable: true },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      index: 1,
      totalRows: 1,
      currentPage: 1,
      perPage: 15,
      pageOptions: [15, 30, 50, 100],
      sortBy: null,
      sortDesc: false,
      sortDirection: "asc",
      filter: null,
    };
  },
  created(){
    console.log("rolsssss",this.rol_informacion_documento_legajos);
  },
  methods: {
    getFechaInicio(informacion_rol){
      return informacion_rol.item.informacion_rol?.fecha_inicio?(informacion_rol.item.informacion_rol.fecha_inicio).substring(0,10):null;
    },
    getFechaFin(informacion_rol){
      return informacion_rol.item.informacion_rol?.fecha_fin?(informacion_rol.item.informacion_rol.fecha_fin).substring(0,10):null;
    },
    getEstado(informacion_rol){
      switch(informacion_rol.item.estado){
        case 'A': return 'Activo';
        case 'I': return 'Inactivo';
        case 'R': return 'Retirado';
        case 'C': return 'Cese';
        default: return 'Incompleto';
      }
    },
    getTipoTrabajador(tipo_trabajador){
      return tipo_trabajador.nombre;
    },
    getCondicionTrabajador(condicion_trabajador){
      return condicion_trabajador.nombre;

    },
    getCategoriaTrabajador(categoria_trabajador){
      return categoria_trabajador.nombre;
    },
    getTipoPuestoLaboral(tipo_puesto_laboral){
      return !tipo_puesto_laboral?'Ninguno':tipo_puesto_laboral.nombre;
    },
    refreshTable() {
      this.$refs.tbl_personas.refresh();
    },
    myProvider(ctx) {
      //console.log(this.rol_informacion_documento_legajos);

      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage + "&persona_id=" + this.persona.id;
      //debugger;
      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }
      console.log(params);

      const promise = axios.get(`escalafon/rol_informacion_documento_legajos${params}`);

      return promise.then((response) => {
        const legajos = response.data.data;
        this.totalRows = response.data.total;
        //console.log('legajos',legajos);
        return legajos || [];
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
            this.$inertia.delete(route("escalafon.rol_informacion_documento_legajos.destroy", [item.id]));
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
            this.$inertia.post(route("escalafon.rol_informacion_documento_legajos.restore", [item.id]));
            this.refreshTable();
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
<style>
body {
    font-family: 'Saira Semi Condensed', sans-serif;
}

.color-font {
  background-color: #F2F3F4;
}

.w-fonts {
  width: 30%;
  background-color: #FFFFFF;
  margin-top: 40px;
  margin-bottom: 40px
}

.tick {
    position: relative;
    top: 0.5vh
}

.main {
    height: auto;
    width: 35vw;
    background-color: white;
    margin: auto;
    position: relative;
    top: 15vh;
    padding: 3vh
}

.picture img {
    height: 8vw;
    width: 8vw;
    position: relative;
    top: 1vw
}

.add {
    background-color: #43a047;
    position: relative;
    top: 3vw;
    right: 2vw
}

.name {
    font-size: 20px
}

.details p {
    position: relative;
    top: 1vw
}

.name i {
    color: blue
}

td {
    text-align: center
}

tr {
    border: 2px solid white
}

.table {
    margin-top: 2vw
}

.edit {
    background-color: #43a047;
    width: 90%;
    color: #fff !important
}

@media only screen and (max-width: 425px) {
    .main {
        width: 100vw;
        height: auto
    }

    .picture img {
        height: 40vw;
        width: 40vw;
        position: relative;
        left: 5vw
    }

    .details p {
        position: relative;
        top: 5vw
    }

    .add {
        position: relative;
        top: 8vw
    }
}

@media only screen and (max-height: 725px) {
    .main {
        height: auto
    }
}
</style>
