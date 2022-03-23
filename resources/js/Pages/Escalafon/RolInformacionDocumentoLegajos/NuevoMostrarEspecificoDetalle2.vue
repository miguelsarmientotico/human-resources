<template>
  <admin-layout>
    <div class="card">
      <div class="card-body">
        <div>
          <b-card no-body>
            <b-tabs pills card vertical start v-model="tabIndex">
              <b-tab 
                title="Rol" 
                :disabled="rolTab()"
              >
                <b-form>
                  <b-form-group id="input-group-2" label="Seleccionar Rol:" label-for="input-2">
                    <b-form-select 
                      id="input-9" 
                      v-model="formRolInformacion.rol_usuario_id"
                      :disabled="accion == 'Mostrar'"
                    >
                      <template v-slot:first>
                        <option :value="null" selected >
                          Seleccione...
                        </option>
                      </template>
                      <option
                        v-for="rol_usuario in rol_usuarios"
                        :key="rol_usuario.id"
                        :value="rol_usuario.id"
                      >
                        {{ rol_usuario.nombre }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.institucion" class="text-danger">
                      {{ $page.props.errors.institucion }}
                    </div>
                  </b-form-group>

                  <b-button
                    v-if="accion == 'Crear'"
                    @click="registrar"
                    variant="success"
                  >
                    Siguiente
                  </b-button>
                  <b-button
                    v-else-if="accion == 'Mostrar'"
                    @click="accion = 'Editar'"
                    variant="warning"
                  >Editar</b-button
                >
                  <b-button
                    v-else-if="accion == 'Editar'"
                    @click="actualizar"
                    variant="success"
                  >
                    Actualizar
                  </b-button>
                </b-form>
              </b-tab>
              <b-tab 
                title="Informacion"
                :disabled="informacionTab()"
              >
                <b-form>
                  <b-form-group id="input-group-2" label="Codigo:" label-for="input-2">
                    <b-form-input
                      id="input-2" v-model="formInformacionRol.codigo"
                      placeholder="Codigo del Trabajador"
                      autocomplete="off"
                      :readonly="accion == 'Mostrar'"
                      :formatter="formatter"
                    ></b-form-input>
                    <div v-if="$page.props.errors.description" class="text-danger">
                      {{ $page.props.errors.description }}
                    </div>                               
                  </b-form-group>

                  <b-form-group id="input-group-2" label="Estado:" label-for="input-2">
                    <b-form-input
                      id="input-2"
                      v-model="formInformacionRol.estado"
                      placeholder="Estado del Trabajador"
                      autocomplete="off"
                      :readonly="accion == 'Mostrar'"
                      :formatter="formatter"
                    ></b-form-input>
                    <div v-if="$page.props.errors.description" class="text-danger">
                      {{ $page.props.errors.description }}
                    </div>                               
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Horas Semanales:" label-for="input-2">
                    <b-form-input
                      id="input-2"
                      v-model="formInformacionRol.horas_semanales"
                      placeholder="Duracion Semanal de Actividades"
                      autocomplete="off"
                      :readonly="accion == 'Mostrar'"
                      :formatter="formatter"
                    ></b-form-input>
                    <div v-if="$page.props.errors.description" class="text-danger">
                      {{ $page.props.errors.description }}
                    </div>                               
                  </b-form-group>

                  <b-form-group id="input-group-2" label="Seleccionar Cargo:" label-for="input-2">
                    <b-form-select 
                      id="input-9" 
                      v-model="formInformacionRol.cargo_laboral_id"
                      :disabled="accion == 'Mostrar'"
                    >
                      <template v-slot:first>
                        <option :value="null" selected >
                          Seleccione...
                        </option>
                      </template>
                      <option
                        v-for="cargo_laboral in cargo_laborales"
                        :key="cargo_laboral.id"
                        :value="cargo_laboral.id"
                      >
                        {{ cargo_laboral.nombre }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.institucion" class="text-danger">
                      {{ $page.props.errors.institucion }}
                    </div>
                  </b-form-group>

                  <b-form-group id="input-group-2" label="Seleccionar Tipo de Categoria:" label-for="input-2">
                    <b-form-select 
                      id="input-9" 
                      v-model="formInformacionRol.tipo_categoria_id"
                      :disabled="accion == 'Mostrar'"
                    >
                      <template v-slot:first>
                        <option :value="null" selected >
                          Seleccione...
                        </option>
                      </template>
                      <option
                        v-for="tipo_categoria in tipo_categorias"
                        :key="tipo_categoria.id"
                        :value="tipo_categoria.id"
                      >
                        {{ tipo_categoria.descripcion }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.institucion" class="text-danger">
                      {{ $page.props.errors.institucion }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Observacion:" label-for="input-2">
                    <b-form-input
                      id="input-2"
                      v-model="formInformacionRol.observacion"
                      placeholder="Observacion"
                      autocomplete="off"
                      :readonly="accion == 'Mostrar'"
                      :formatter="formatter"
                    ></b-form-input>
                    <div v-if="$page.props.errors.description" class="text-danger">
                      {{ $page.props.errors.description }}
                    </div>                               
                  </b-form-group>
                  <b-button
                    v-if="accion == 'Crear'"
                    @click="registrarInformacionRol"
                    variant="success"
                  >
                    Registrar
                  </b-button>
                  <b-button
                    v-else-if="accion == 'Mostrar'"
                    @click="accion = 'Editar'"
                    variant="warning"
                  >Editar</b-button
                >
                  <b-button
                    v-else-if="accion == 'Editar'"
                    @click="actualizar"
                    variant="success"
                  >
                    Actualizar
                  </b-button>
                </b-form>
              </b-tab>
              <b-tab 
                title="Historial"
                :disabled="historialTab()"
                :active="!historialTab()"
              >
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
                    :items="myProviderHistorial"
                    :fields="fieldsHistorial"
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
                    <template v-slot:cell(condicion)="row">
                      <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
                      <b-badge v-else variant="secondary">Inactivo</b-badge>
                    </template>
                    <template v-slot:cell(acciones)="row">
                      <inertia-link
                        v-if="!row.item.deleted_at"
                        class="btn btn-primary btn-sm"
                        :href="route('escalafon.historiales.show', row.item.id)"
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
              </b-tab>
              <b-tab 
                title="Reconocimientos"
                :disabled="reconocimientoTab()"
              >
                Reconocimientos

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
                    :items="myProviderReconocimiento"
                    :fields="fieldsReconocimiento"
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
                    <template v-slot:cell(condicion)="row">
                      <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
                      <b-badge v-else variant="secondary">Inactivo</b-badge>
                    </template>
                    <template v-slot:cell(acciones)="row">
                      <inertia-link
                        v-if="!row.item.deleted_at"
                        class="btn btn-primary btn-sm"
                        :href="route('escalafon.historiales.show', row.item.id)"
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
              </b-tab>
            </b-tabs>
          </b-card>
        </div>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "ubigeos.mostrar",
  props: [
    "rol_usuarios",
    "persona",
    "rol_informacion_documento_legajo", 
    "cargo_laborales", 
    "tipo_categorias",
    'informacion_role',
    'historiales',
    'reconocimientos',
  ],
  components: {
    AdminLayout
  },
  data() {
    return {
      tabIndex: 0,
      fieldsReconocimiento: [
        {
          key: "id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        {
          key: "tipo_reconocimiento_id",
          label: "Tipo Reconocimientos",
          class: "text-center",
          sortable: true,
        },
        {
          key: "tiempo_efectivo",
          label: "Tiempo Efectivo",
          class: "text-center",
          sortable: true,
        },
        {
          key: "fecha",
          label: "Fecha",
          class: "text-center",
          sortable: true,
        },
        {
          key: "informacion_rol_id",
          label: "Informacion Rol",
          class: "text-center",
          sortable: true,
        },
        { key: "condicion", label: "Condicion", class: "text-center", sortable: true },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      fieldsHistorial: [
        {
          key: "id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        {
          key: "tipo_periodo_id",
          label: "Tipo Periodo",
          class: "text-center",
          sortable: true,
        },
        {
          key: "fecha_inicio",
          label: "Fecha de Inicio",
          class: "text-center",
          sortable: true,
        },
        {
          key: "fecha_fin",
          label: "Fecha de Finalizacion",
          class: "text-center",
          sortable: true,
        },
        {
          key: "informacion_rol_id",
          label: "Informacion Rol",
          class: "text-center",
          sortable: true,
        },
        { key: "condicion", label: "Condicion", class: "text-center", sortable: true },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      fieldsRol: [
        {
          key: "id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        {
          key: "rol_id",
          label: "ROL",
          class: "text-center",
          sortable: true,
        },
        {
          key: "informacion_rol_id",
          label: "INFORMACION",
          class: "text-center",
          sortable: true,
        },
        {
          key: "path",
          label: "Enlace",
          class: "text-center",
          sortable: true,
        },
        { key: "condicion", label: "Condicion", class: "text-center", sortable: true },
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
      accion: "",
      form: {
        flag_upda: false,
        parent_id: null,
      },
      formRolInformacion:{
        persona_id: this.persona.id,
        rol_usuario_id: null,
      },
      formInformacionRol:{
      },
      ubigeost: [],
      tabState: true

    };
  },
  created() {
    console.log('persona', this.persona.id);

    if(this.$page.props.successMessage){
      this.tabIndex++;
      console.log("data", this.$page.props);
    }
    //console.log("refresh",this.$page.props.successMessage);
    //this.rol_informacion_documento_legajo = this.ordenarUbigeos()
    if (!this.rol_informacion_documento_legajo || !this.rol_informacion_documento_legajo.id) {
      this.accion = "Crear";
    } else {
      this.formRolInformacion = {
        rol_usuario_id: this.rol_informacion_documento_legajo.rol_usuario_id,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    rolTab () {
      //console.log("data", this.$page.props);
      try{
        if(this.$page.props.successMessage.tipo ===2){
          this.accion = "Mostrar";
          return false;
        }
        else{
          return true;
        }
      }
      catch(e){

      }
      if(!this.tabState ){
        return true;
      }
      else{
        return false;
      }
    },
    informacionTab () {
      //console.log("data", this.$page.props);
      try{
        if(this.$page.props.successMessage.tipo ===1 || this.$page.props.successMessage.tipo ===2){
          this.tabState = false
          return false;
        }
        else{
          return true;
        }
      }
      catch(e){
      }
      return true;
    },
    historialTab () {
      console.log("data", this.$page.props.successMessage);
      try{
        if(this.$page.props.successMessage.tipo ===2){
          return false;
        }
        else{
          return true;
        }
      }
      catch(e){

      }
      return true;
    },
    reconocimientoTab () {
      //console.log("data", this.$page.props);
      try{
        if(this.$page.props.successMessage.tipo ===2){
          return false;
        }
        else{
          return true;
        }
      }
      catch(e){

        return true;
      }
    },
    formatter (value) {
      return value.toUpperCase();
    },
    formatter3 (value) {
      return this.formatter(value).substring(0,3);
    },
    formatter2 (value) {
      return this.formatter(value).substring(0,2);
    },
    formatter6 (value) {
      return this.formatter(value).substring(0,6);
    },
    registrar() {
      console.log('rol informacion',this.formRolInformacion);
      this.$inertia.post(route("escalafon.rolstore"), this.formRolInformacion);
    },
    registrarInformacionRol() {
      this.formInformacionRol.rol_informacion_documento_legajo_id = this.$page.props.successMessage.rol_informacion_documento_legajo.id;
      console.log('form', this.formInformacionRol);
      this.$inertia.post(route("escalafon.rolinformacionstore"), this.formInformacionRol);
    },
    actualizar() {
      this.$inertia.put(route("escalafon.rol_informacion_documento_legajo.rol_informacion_documento_legajos.update", [this.rol_informacion_documento_legajo.id]), this.formRolInformacion);
    },
    myProviderReconocimiento(ctx) {

      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage 
      + "&informacion_rol_id=" + this.informacion_role.id;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`escalafon/reconocimientos${params}`);

      return promise.then((response) => {
        const legajos = response.data.data;
        this.totalRows = response.data.total;
        console.log("legajos", legajos);
        return legajos || [];
      });
    },
    myProviderHistorial(ctx) {

      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage 
      + "&informacion_rol_id=" + this.informacion_role.id;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`escalafon/historiales${params}`);

      return promise.then((response) => {
        const legajos = response.data.data;
        this.totalRows = response.data.total;
        console.log("legajos", legajos);
        return legajos || [];
      });
    },

    onFiltered(filteredItems) {
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
  }
};
</script>
