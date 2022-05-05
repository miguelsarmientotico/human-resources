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
          <li class="breadcrumb-item">
            <inertia-link 
              :href="route('escalafon.rolinformaciondocumentolegajopersona', persona)"
            >
              Roles - {{persona.apellido_paterno}} {{persona.apellido_materno}}, {{persona.nombres}}
            </inertia-link>
          </li>
          <li class="breadcrumb-item active">Creando Rol</li>
        </ol>
      </div>
      <div class="px-4 pt-2">
        <div class="row">
          <div class="col-sm-6 picture">
            <center class="mb-4"><img class="circle responsive-img" src="https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fwww.iconpacks.net%2Ficons%2F2%2Ffree-user-icon-3296-thumb.png&f=1&nofb=1"></center>
            <center>
              <p class="name"><b>
                  Nombres: {{persona.apellido_paterno}} {{persona.apellido_materno}}, {{persona.nombres}}
              </b></p>
            </center>
            <center>
              <p>
                Correo Institucional: {{persona.correo_institucional}}
              </p>
            </center>
            <center>
              <p>
                Celular: {{persona.celular}} 
              </p>
            </center>
          </div>
          <div class="flex-column d-flex justify-content-center col-sm-6 details">
            <center>
              <p>
                Nacionalidad: {{persona.nacionalidad}}
              </p>
            </center>
            <center>
              <p>
                Fecha de Nacimiento: {{persona.fecha_nacimiento}} 
              </p>
            </center>
          </div>
        </div>
      </div>
      <div class="card-body">
        <div>
          <b-card no-body>
            <div class="d-flex justify-content-center">
              <h2>
                {{rolTitulo(formRolInformacion.rol_id)}}
              </h2>
            </div>
            <b-tabs pills card vertical start v-model="tabIndex">
              <b-tab 
                title="Puesto Laboral" 
                :disabled="tabRol"
              >
                <b-form>
                  <b-form-group id="input-group-2" label="Seleccionar Tipo de Trabajador:" label-for="input-2">
                    <v-select
                      v-model="formRolInformacion.tipo_trabajador_id"
                      :options="tipo_trabajadores"
                      label="nombre"
                      value="id"
                      :reduce="(tipo_trabajadore) => tipo_trabajadore.id"
                      placeholder="Búsqueda por Tipo de Trabajador"
                      :disabled="accionRol == 'Mostrar'"
                      class="mt-0 input"
                      size="lg"
                      style="border-radius:8px;"
                      trim
                    />
                    <div v-if="errors.rol.value" class="text-danger">
                      {{ errors.rol.message }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Seleccionar Condicion del Trabajador:" label-for="input-2">
                    <v-select
                      v-model="formRolInformacion.condicion_trabajador_id"
                      :options="filterCondicionTrabajadores()"
                      label="nombre"
                      value="id"
                      :reduce="(categoria) => categoria.id"
                      placeholder="Búsqueda por Condicion del trabajador"
                      :disabled="accionRol == 'Mostrar'"
                      class="mt-0 input"
                      size="lg"
                      style="border-radius:8px;"
                      trim
                    />
                    <div v-if="errors.rol.value" class="text-danger">
                      {{ errors.rol.message }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Seleccionar Categoria del Trabajador:" label-for="input-2">
                    <v-select
                      v-model="formRolInformacion.categoria_trabajador_id"
                      :options="filterCategoriaTrabajadores()"
                      label="nombre"
                      value="id"
                      :reduce="(categoria) => categoria.id"
                      placeholder="Búsqueda por Categoria del Trabajador"
                      :disabled="accionRol == 'Mostrar'"
                      class="mt-0 input"
                      size="lg"
                      style="border-radius:8px;"
                      trim
                    />
                    <div v-if="errors.rol.value" class="text-danger">
                      {{ errors.rol.message }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Dependencia del Trabajador:" label-for="input-2">
                    <v-select
                      v-model="formRolInformacion.dependencia_id"
                      :options="ordenarDependencias()"
                      label="nombre"
                      value="id"
                      :reduce="(categoria) => categoria.id"
                      placeholder="Búsqueda por Dependencias"
                      :disabled="accionRol == 'Mostrar'"
                      class="mt-0 input"
                      size="lg"
                      style="border-radius:8px;"
                      trim
                    />
                    <div v-if="errors.rol.value" class="text-danger">
                      {{ errors.rol.message }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Ubicacion del Trabajador:" label-for="input-2">
                    <v-select
                      v-model="formRolInformacion.ubicacion_id"
                      :options="ubicaciones"
                      label="nombre"
                      value="id"
                      :reduce="(categoria) => categoria.id"
                      placeholder="Búsqueda por Ubicacion"
                      :disabled="accionRol == 'Mostrar'"
                      class="mt-0 input"
                      size="lg"
                      style="border-radius:8px;"
                      trim
                    />
                    <div v-if="errors.rol.value" class="text-danger">
                      {{ errors.rol.message }}
                    </div>
                  </b-form-group>

                  <b-form-group
                    id="input-group-3"
                    label="Es Operador:"
                    label-for="checkboxes"
                  >
                    <b-form-checkbox
                      id="input-40"
                      v-model="flag_upda"
                      name="check-button"
                      :disabled="accionRol == 'Mostrar'"
                      switch
                    >
                      Activo
                    </b-form-checkbox>
                    <div
                      v-if="$page.props.errors.flag_upda"
                      class="text-danger"
                    >
                      {{ $page.props.errors.flag_upda }}
                    </div>
                  </b-form-group>

                  <b-form-group v-if="getFlag()" id="input-group-2" label="Seleccionar Rol en el Sistema:" label-for="input-2">
                    <v-select
                      v-model="formRolInformacion.rol_id"
                      :options="rolesfiltrado"
                      label="name"
                      value="id"
                      :reduce="(rol) => rol.id"
                      placeholder="Búsqueda Rol en el Sistema"
                      :disabled="accionRol == 'Mostrar'"
                      class="mt-0 input"
                      size="lg"
                      style="border-radius:8px;"
                      trim
                    />
                    <div v-if="errors.rol.value" class="text-danger">
                      {{ errors.rol.message }}
                    </div>
                  </b-form-group>

                  <b-button
                    v-if="accionRol == 'Crear'"
                    @click="registrar"
                    variant="success"
                  >
                    Siguiente
                  </b-button>
                  <b-button
                    v-if="accionRol == 'Mostrar'"
                    @click="accionRol = 'Editar'"
                    variant="warning"
                  >Editar</b-button
                >
                  <b-button
                    v-if="accionRol == 'Editar'"
                    @click="actualizarRol"
                    variant="success"
                  >
                    Actualizar
                  </b-button>
                </b-form>
              </b-tab>
              <b-tab 
                title="Informacion"
                :disabled="tabInfo"
              >
                <b-form>
                  <b-form-group id="input-group-2" label="Codigo:" label-for="input-2">
                    <b-form-input
                      id="input-2" v-model="formInformacionRol.codigo"
                      placeholder="Codigo del Trabajador"
                      autocomplete="off"
                      :readonly="accionInfo == 'Mostrar'"
                      :formatter="formatter12"
                    ></b-form-input>
                    <div v-if="errors.codigo.value" class="text-danger">
                      {{ errors.codigo.message }}
                    </div>
                  </b-form-group>
                  <b-form-group 
                    v-if="accionInfo==='Mostrar'|| accionInfo==='Editar'"
                    id="input-group-2" 
                    label="Estado:" 
                    label-for="input-2"
                  >
                    <b-form-select 
                      id="input-9" 
                      v-model="formInformacionRol.estado"
                      :disabled="accionInfo == 'Mostrar'"
                    >
                      <option
                        v-for="estado in estados"
                        :key="estado.key"
                        :value="estado.key"
                      >
                        {{ estado.name }}
                      </option>
                    </b-form-select>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Horas Semanales:" label-for="input-2">
                    <b-form-input
                      id="input-2"
                      v-model="formInformacionRol.horas_semanales"
                      placeholder="Duracion Semanal de Actividades"
                      autocomplete="off"
                      type="number"
                      :readonly="accionInfo == 'Mostrar'"
                      :formatter="formatter2"
                    ></b-form-input>
                    <div v-if="errors.horas.value" class="text-danger">
                      {{ errors.horas.message }}
                    </div>
                  </b-form-group>


                  <b-form-group id="input-group-2" label="Seleccionar Tipo de Ley de Ingreso:" label-for="input-2">
                    <v-select
                      v-model="formInformacionRol.ley_ingreso_id"
                      :options="ley_ingresos"
                      label="descripcion"
                      value="id"
                      :reduce="(ley_ingreso) => ley_ingreso.id"
                      placeholder="Búsqueda por Tipo de Categoria"
                      :disabled="accionInfo == 'Mostrar'"
                      class="mt-0 input"
                      size="lg"
                      style="border-radius:8px;"
                      trim
                    />
                    <div v-if="errors.categoria.value" class="text-danger">
                      {{ errors.categoria.message }}
                    </div>
                  </b-form-group>

                  <b-form-group id="input-group-2" label="Fecha de Inicio:" label-for="input-2">
                    <b-form-input
                      id="input-2"
                      v-model="formInformacionRol.fecha_inicio"
                      placeholder="Nombre"
                      autocomplete="off"
                      type="date"
                      :readonly="accionInfo == 'Mostrar'"
                    ></b-form-input>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Fecha de Finalizacion:" label-for="input-2">
                    <b-form-input
                      id="input-2"
                      v-model="formInformacionRol.fecha_fin"
                      placeholder=""
                      autocomplete="off"
                      type="date"
                      :readonly="accionInfo == 'Mostrar'"
                    ></b-form-input>
                    <div v-if="$page.props.errors.descripcion" class="text-danger">
                      {{ $page.props.errors.descripcion }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Observacion:" label-for="input-2">
                    <b-form-input
                      id="input-2"
                      v-model="formInformacionRol.observacion"
                      placeholder="Observacion"
                      autocomplete="off"
                      :readonly="accionInfo == 'Mostrar'"
                      :formatter="formatter"
                    ></b-form-input>
                    <div v-if="errors.observacion.value" class="text-danger">
                      {{ errors.observacion.message }}
                    </div>
                  </b-form-group>
                  <b-button
                    v-if="accionInfo == 'Crear'"
                    @click="registrarInformacionRol"
                    variant="success"
                  >
                    Registrar
                  </b-button>
                  <b-button
                    v-else-if="accionInfo == 'Mostrar'"
                    @click="accionInfo = 'Editar'"
                    variant="warning"
                  >Editar</b-button
                >
                  <b-button
                    v-else-if="accionInfo == 'Editar'"
                    @click="actualizarInfo"
                    variant="success"
                  >
                    Actualizar
                  </b-button>
                </b-form>
              </b-tab>
              <b-tab 
                title="Eventos Laborales"
                :disabled="tabHistoriales" >
                <div class="card">
                  <div class="pr-1 mt-3 mr-3">
                    <inertia-link
                      class="float-right btn btn-success"
                      v-if="informacion_role"
                      :href="route('escalafon.historialinformacionrolcreate', informacion_role)"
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
                      :items="historiales"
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
                      <template v-slot:cell(tipo_periodo_id)="data">
                        {{getTipoPeriodo(data.item.tipo_periodo_id)}}
                      </template>
                      <template v-slot:cell(condicion)="row">
                        <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
                        <b-badge v-else variant="secondary">Inactivo</b-badge>
                      </template>
                      <template v-slot:cell(acciones)="row">
                        <inertia-link
                          v-if="!row.item.deleted_at"
                          class="btn btn-primary btn-sm"
                          :href="route('escalafon.historialinformacionrolshow', row.item.id)"
                        >
                          <b-icon icon="eye"></b-icon>
                        </inertia-link>
                        <b-button
                          v-if="!row.item.deleted_at"
                          variant="danger"
                          size="sm"
                          title="Eliminar"
                          @click="eliminarHistorial(row.item)"
                        >
                          <b-icon icon="trash"></b-icon>
                        </b-button>
                        <b-button
                          v-else
                          variant="success"
                          size="sm"
                          title="Restaurar"
                          @click="restaurarHistorial(row.item)"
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
              </b-tab>
              <b-tab 
                title="Ingresos"
                :disabled="tabHistoriales" >
                <div class="card">
                  <div class="pr-1 mt-3 mr-3">
                    <inertia-link
                      class="float-right btn btn-success"
                      v-if="informacion_role"
                      :href="route('escalafon.ingresoinformacionrolcreate', informacion_role)"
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
                      :items="ingresos"
                      :fields="fieldsIngreso"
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
                      <template v-slot:cell(tipo_periodo_id)="data">
                        {{getTipoPeriodo(data.item.tipo_periodo_id)}}
                      </template>
                      <template v-slot:cell(condicion)="row">
                        <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
                        <b-badge v-else variant="secondary">Inactivo</b-badge>
                      </template>
                      <template v-slot:cell(acciones)="row">
                        <inertia-link
                          v-if="!row.item.deleted_at"
                          class="btn btn-primary btn-sm"
                          :href="route('escalafon.ingresoinformacionrolshow', row.item.id)"
                        >
                          <b-icon icon="eye"></b-icon>
                        </inertia-link>
                        <b-button
                          v-if="!row.item.deleted_at"
                          variant="danger"
                          size="sm"
                          title="Eliminar"
                          @click="eliminarHistorial(row.item)"
                        >
                          <b-icon icon="trash"></b-icon>
                        </b-button>
                        <b-button
                          v-else
                          variant="success"
                          size="sm"
                          title="Restaurar"
                          @click="restaurarHistorial(row.item)"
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
    "roles",
    "rol_usuarios",
    "persona",
    "rol_informacion_documento_legajo", 
    "cargo_laborales", 
    "tipo_categorias",
    "informacion_role",
    'historiales',
    'ingresos',
    'reconocimientos',
    'tipo_periodos',
    'tipo_trabajadores',
    'condicion_trabajadores',
    'categoria_trabajadores',
    'dependencias',
    'ubicaciones',
    'ley_ingresos',
    'tipo_reconocimientos'
  ],
  components: {
    AdminLayout
  },
  data() {
    return {
      flag_upda: false,
      estados: [
        {
          key: 'A',
          name: 'Activo'
        },
        {
          key: 'I',
          name: 'Inactivo'
        },
        {
          key: 'R',
          name: 'Retirado'
        },
        {
          key: 'C',
          name: 'Cese'
        },
      ],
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
        { key: "condicion", label: "Condicion", class: "text-center", sortable: true },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      fieldsIngreso: [
        {
          key: "id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        {
          key: "descripcion",
          label: "Descripcion",
          class: "text-center",
          sortable: true,
        },
        {
          key: "monto",
          label: "Monto S/.",
          class: "text-center",
          sortable: true,
        },
        {
          key: "tipo_ingreso_id",
          label: "Tipo de Ingreso",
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
      tabIndex: 0,
      accion: "",
      accionRol: "",
      accionInfo: "",
      formRolInformacion:{
      },
      formInformacionRol:{
        cargo_laboral_id: null,
        tipo_categoria_id: null,
        ubicacion_id: null,
        estado: 'A'
      },
      ubigeost: [],
      tabState: true,
      tabRol: false,
      tabInfo: true,
      tabHistoriales: false,
      tabReconocimientos: false,
      errors:{
        rol: {
          message: 'No se asigno ningun rol',
          value: false,
        },
        codigo: {
          message: 'No se asigno ningun Codigo',
          value: false,
        },
        horas: {
          message: 'No se asigno ninguna Hora',
          value: false,
        },
        cargo: {
          message: 'No se asigno ningun Cargo',
          value: false,
        },
        categoria: {
          message: 'No se asigno ningun Categoria',
          value: false,
        },
        observacion: {
          message: 'No se asigno ningun Observacion',
          value: false,
        }
      },
      rolesfiltrado: [],
      roltitulo: '',
      regimenes: [
        {
          id: 1,
          descripcion: "Docente 1"
        },
        {
          id: 2,
          descripcion: "Docente 2"
        },
        {
          id: 3,
          descripcion: "Docente 3"
        },
      ],
      categorias: [
        {
          id: 1,
          name: "administrativo"
        },
        {
          id: 2,
          name: "docente"
        },
      ]
    };
  },
  created() {
    console.log("aubcaciones",this.ubicaciones);
    console.log("categorias",this.categoria_trabajadores);
    console.log("dependencias",this.dependencias);
    this.rolesfiltrado = this.roles.filter((rol)=>rol.tipo_rol_id===null);
    console.log("rol filtrado", this.rolesfiltrado);
    //console.log("rol informacion documento legajo", this.rol_informacion_documento_legajo);
    //console.log("rol informacion documento legajo", this.rol_informacion_documento_legajo.id);
    console.log("informacion_role", this.informacion_role);
    console.log("rol_ususarios", this.roles);
    //console.log("cargo_laboral_id", this.cargo_laborales);
    //console.log("tipo_categorias", this.tipo_categorias);
    //console.log("person", this.persona);
    console.log("accion rol",this.rol_informacion_documento_legajo);

    if(this.$page.props.successMessage){
      this.tabIndex++;
      console.log("data", this.$page.props);
    }
    if (!this.rol_informacion_documento_legajo || !this.rol_informacion_documento_legajo.id) {
      this.accionRol = "Crear";
      this.accionInfo = "Crear";
      this.formRolInformacion = {
        persona_id: this.persona.id,
        rol_id: null,
        tipo_trabajador_id: null,
        condicion_trabajador_id: null,
        categoria_trabajador_id: null,
        dependencia_id: null,
        ubicacion_id: null,
      };
      this.formInformacionRol = {
        estado: 'A'
      }
      this.tabRol=false;
      this.tabInfo=true;
      this.tabHistoriales=true;
      this.tabReconocimientos=true;
    } 
    else {
      console.log("si existe el puesto");
      console.log(this.rol_informacion_documento_legajo);
      this.formRolInformacion = {
        //id: this.rol_informacion_documento_legajo.id,
        persona_id: this.rol_informacion_documento_legajo.persona_id,
        rol_id: this.rol_informacion_documento_legajo.rol_id,
        tipo_trabajador_id: this.rol_informacion_documento_legajo.tipo_trabajador_id,
        condicion_trabajador_id: this.rol_informacion_documento_legajo.condicion_trabajador_id,
        categoria_trabajador_id: this.rol_informacion_documento_legajo.categoria_trabajador_id,
        dependencia_id: this.rol_informacion_documento_legajo.dependencia_id,
        ubicacion_id: this.rol_informacion_documento_legajo.ubicacion_id,
      };
      console.log("formrolinformaicon", this.formRolInformacion);
      this.flag_upda = !!this.formRolInformacion.rol_id;
      console.log("form rol", this.formInformacionRol);
      this.formInformacionRol = {};
      this.accionRol = "Mostrar";
      console.log("formRolInformacion", this.informacion_role);
      if(!this.informacion_role){
        this.tabRol=true;
        this.tabInfo=false;
        this.tabHistoriales=true;
        this.tabReconocimientos=true;
        this.formInformacionRol = {
          ...this.formInformacionRol,
          rol_informacion_documento_legajo_id: this.rol_informacion_documento_legajo.id,
          estado: 'A',
        };
        this.accionInfo= "Crear";
      }
      else{
        this.formInformacionRol = {
          codigo: this.informacion_role.codigo,
          estado: this.informacion_role.estado,
          horas_semanales: this.informacion_role.horas_semanales,
          fecha_inicio: this.informacion_role.fecha_inicio,
          fecha_fin: this.informacion_role.fecha_fin,
          observacion: this.informacion_role.observacion,
          ley_ingreso_id: this.informacion_role.ley_ingreso_id,
          rol_informacion_documento_legajo_id: this.informacion_role.rol_informacion_documento_legajo_id
        };
        this.accionInfo = "Mostrar";
        this.tabRol=false
        this.tabInfo=false
      }
    }
    console.log("acction", this.accion);
    //debugger;
  },
  methods: {

    ordenarDependencias() {
      let dependenciasRes = [];
      const dependenciasTemp = this.dependencias.filter(element => element.parent_id===null);
      for(let i = 0;i<dependenciasTemp.length; i++){
        dependenciasRes.push(dependenciasTemp[i]);
        let dependenciast = this.dependencias.filter(element => element.parent_id===dependenciasTemp[i].id);
        for(let j = 0;j<dependenciast.length; j++){
          dependenciast[j].nombre = `${("-"+dependenciast[j].nombre.toString()).replace("--------------------","")}`;
          dependenciasRes.push(dependenciast[j]);
        }
      }
      return dependenciasRes;
    },
    getFlag(){
      if(!this.flag_upda) this.formRolInformacion.rol_id = null;
      return this.flag_upda;
    },
    filterCondicionTrabajadores() {
      return this.condicion_trabajadores.filter(condicion_trabajadore => condicion_trabajadore.tipo_trabajador_id===this.formRolInformacion.tipo_trabajador_id);
      //const item = this.tipo_reconocimientos.find(element => element.id === tipo_reconocimiento_id);
      //return typeof(item) === 'undefined' ? "": item.descripcion;
    },
    filterCategoriaTrabajadores() {
      return this.categoria_trabajadores.filter(categoria_trabajadore => categoria_trabajadore.condicion_trabajador_id===this.formRolInformacion.condicion_trabajador_id);
      //const item = this.tipo_reconocimientos.find(element => element.id === tipo_reconocimiento_id);
      //return typeof(item) === 'undefined' ? "": item.descripcion;
    },
    getTipoReconocimiento(tipo_reconocimiento_id) {
      const item = this.tipo_reconocimientos.find(element => element.id === tipo_reconocimiento_id);
      return typeof(item) === 'undefined' ? "": item.descripcion;
    },
    getTipoPeriodo(tipo_periodo_id) {
      const item = this.tipo_periodos.find(element => element.id === tipo_periodo_id);
      return typeof(item) === 'undefined' ? "": item.descripcion;
    },
    rolTitulo (id) {
      if(!id){
        return '';
      }
      //console.log("filtereddd",this.rolesfiltrado.find((rol)=>rol.id===id));
      return this.rolesfiltrado.find((rol)=>rol.id===id).name;
    },
    rolTab () {
      //console.log("data", this.$page.props);
      if(this.accionRol==="Mostrar"||this.accionRol==="Editar"){
        this.tabRol = false;
      }
    },
    informacionTab () {
      if(this.accionInfo==="Mostrar"||this.accionInfo==="Editar"){
        this.tabInfo = false;
      }
      //console.log("data", this.$page.props);
    },
    formatter (value) {
      return value.toUpperCase();
    },
    formatternumber (value) {
      return this.formatter(value).substring(0,3);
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
    formatter12 (value) {
      return this.formatter(value).substring(0,12);
    },
    registrar() {
      console.log('rol informacion',this.formRolInformacion);
      console.log(!!this.formRolInformacion.rol_id);
      this.$inertia.post(route("escalafon.rolstore"), this.formRolInformacion);
      this.tabRol = true;
      this.tabInfo = false;
    },
    registrarInformacionRol() {
      console.log('form', this.formInformacionRol);
      if(!this.formInformacionRol.rol_informacion_documento_legajo_id ){
        this.formInformacionRol.rol_informacion_documento_legajo_id = this.$page.props.successMessage.rol_informacion_documento_legajo.id;
      }
      console.log('form', this.formInformacionRol);
      if(!this.formInformacionRol.codigo){
        this.errors.codigo.value=true;
        return;
      }
      if(!this.formInformacionRol.horas_semanales){
        this.errors.horas.value=true;
        return;
      }
      if(!this.formInformacionRol.observacion){
        this.errors.observacion.value=true;
        return;
      }
      console.log("informacion",this.formInformacionRol);
      this.$inertia.post(route("escalafon.rolinformacionstore"), this.formInformacionRol);
    },
    actualizar() {
      this.$inertia.put(route("escalafon.rol_informacion_documento_legajo.rol_informacion_documento_legajos.update", [this.rol_informacion_documento_legajo.id]), this.formRolInformacion);
    },
    actualizarRol() {
      console.log("actualizando Rol");
      this.$inertia.put(route("escalafon.rolupdate", [this.rol_informacion_documento_legajo.id]), this.formRolInformacion);
      this.accionRol="Mostrar";
    },
    actualizarInfo() {
      this.$inertia.put(route("escalafon.rolinformacionupdate", [this.informacion_role.id]), this.formInformacionRol);
      this.accionInfo="Mostrar";
    },
    eliminarHistorial(item) {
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
            console.log('item',item);
            this.$inertia.delete(route("escalafon.historiales.destroy", [item.id]));
            //this.refreshTable();
          }
        });
    },
    async restaurarHistorial(item) {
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
            this.$inertia.post(route("escalafon.historiales.restore", [item.id]));
            this.refreshTable();
          }
        });
    },
    eliminarReconocimiento(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer desactivar este Historial?", {
          title: "Desactivar Historial",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.delete(route("escalafon.reconocimientos.destroy", [item.id]));
            this.refreshTable();
          }
        });
    },
    async restaurarReconocimiento(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer restaurar este el Reconocimiento?", {
          title: "Restaurar Reconocimiento",
          okVariant: "primary",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.post(route("escalafon.reconocimientos.restore", [item.id]));
            this.refreshTable();
          }
        });
    },
    onFiltered(filteredItems) {
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
  }
};
</script>
<style>

body {
  font-family: 'Saira Semi Condensed', sans-serif;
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
