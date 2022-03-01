<template>
  <admin-layout>
    <div class="card">
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Seleccionar Rol:" label-for="input-2">
            <b-form-select 
              id="input-9" 
              v-model="form.parent_id"
              :disabled="accion == 'Mostrar'"
            >
              <template v-slot:first>
                <option :value="null" selected >
                  Seleccione...
                </option>
              </template>
              <option
                v-for="ubig in ubigeost"
                :key="ubig.id"
                :value="ubig.id"
              >
                {{ ubig.description }}
              </option>
            </b-form-select>
            <div v-if="$page.props.errors.institucion" class="text-danger">
              {{ $page.props.errors.institucion }}
            </div>
          </b-form-group>

          <b-form-group id="input-group-2" label="Codigo:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="form.description"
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
              v-model="form.description"
              placeholder="Estado del Trabajador"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.description" class="text-danger">
              {{ $page.props.errors.description }}
            </div>                               
          </b-form-group>
          <b-form-group id="input-group-2" label="Cargo:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="form.description"
              placeholder="Cargo del Trabajador"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.description" class="text-danger">
              {{ $page.props.errors.description }}
            </div>                               
          </b-form-group>
          <b-form-group id="input-group-2" label="Duracion Semanal de Actividades:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="form.description"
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
              v-model="form.parent_id"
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
              v-model="form.parent_id"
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
          <b-form-group id="input-group-2" label="Estudio:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="form.description"
              placeholder="Estudio"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.description" class="text-danger">
              {{ $page.props.errors.description }}
            </div>                               
          </b-form-group>
          <b-form-group id="input-group-2" label="Observacion:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="form.description"
              placeholder="Observacion"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.description" class="text-danger">
              {{ $page.props.errors.description }}
            </div>                               
          </b-form-group>
          <b-form-group id="input-group-2" label=" Historial:" label-for="input-2">
          <div class="py-3 pr-1 mt-3 mb-3 mr-3">
            <inertia-link
              class="float-right btn btn-success"
              :href="route('escalafon.historiales.create')"
            >
              Agregar Historico
            </inertia-link>
          </div>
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
              <template v-slot:cell(condicion)="row">
                <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
                <b-badge v-else variant="secondary">Inactivo</b-badge>
              </template>
              <template v-slot:cell(acciones)="row">
                <inertia-link
                  v-if="!row.item.deleted_at"
                  class="btn btn-primary btn-sm"
                  :href="route('escalafon.rol_informacion_documento_legajo.ridl_personas.create', row.item.id)"
                >
                  Asignar Rol
                </inertia-link>
                <inertia-link
                  v-if="!row.item.deleted_at"
                  class="btn btn-primary btn-sm"
                  :href="route('escalafon.legajos.show', row.item.id)"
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
          </b-form-group>

          <b-form-group id="input-group-2" label="Reconocimientos:" label-for="input-2">
          <div class="py-3 pr-1 mt-3 mb-3 mr-3">
            <inertia-link
              class="float-right btn btn-success"
              :href="route('escalafon.reconocimientos.create')"
            >
              Agregar Reconocimiento
            </inertia-link>
          </div>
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
              <template v-slot:cell(condicion)="row">
                <b-badge v-if="!row.item.deleted_at" variant="success">Activo</b-badge>
                <b-badge v-else variant="secondary">Inactivo</b-badge>
              </template>
              <template v-slot:cell(acciones)="row">
                <inertia-link
                  v-if="!row.item.deleted_at"
                  class="btn btn-primary btn-sm"
                  :href="route('escalafon.rol_informacion_documento_legajo.ridl_personas.create', row.item.id)"
                >
                  Asignar Rol
                </inertia-link>
                <inertia-link
                  v-if="!row.item.deleted_at"
                  class="btn btn-primary btn-sm"
                  :href="route('escalafon.legajos.show', row.item.id)"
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
          </b-form-group>

          <b-form-group id="input-group-2" label="Info licencia:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="form.description"
              placeholder="descripcion del ubigeo"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
              :formatter="formatter"
            ></b-form-input>
            <div v-if="$page.props.errors.description" class="text-danger">
              {{ $page.props.errors.description }}
            </div>                               
          </b-form-group>

          <b-button
            @click="registrar"
            variant="success"
          >
            Registrar
          </b-button>
          <b-button
            @click="accion = 'Editar'"
            variant="warning"
          >Editar</b-button
        >
          <b-button
            @click="actualizar"
            variant="success"
          >
            Actualizar
          </b-button>
        </b-form>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "ubigeos.mostrar",
  props: ["rol_informacion_documento_legajo","cargo_laborales", "tipo_categorias"],
  components: {
    AdminLayout
  },
  data() {
    return {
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
      ubigeost: []
    };
  },
  created() {
    this.ubigeost= this.ordenarUbigeos()
    console.log(this.ubigeost);
    if (!this.ubigeo || !this.ubigeo.id) {
      this.accion = "Crear";
    } else {
      this.form = {
        id: this.ubigeo.id,
        pais: this.ubigeo.pais,
        dpto: this.ubigeo.dpto,
        prov: this.ubigeo.prov,
        dist: this.ubigeo.dist,
        description: this.ubigeo.description,
        flag_upda: this.ubigeo.flag_upda? true: false,
        ubigeo: this.ubigeo.ubigeo,
        parent_id: this.ubigeo.parent_id,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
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

    ordenarUbigeos() {
      let ubigeosRes = [];
      const ubigeosTemp = this.ubigeos.filter(element => element.parent_id===1);
      for(let i = 0;i<ubigeosTemp.length; i++){
        ubigeosRes.push(ubigeosTemp[i]);
        let ubigeost = this.ubigeos.filter(element => element.parent_id===ubigeosTemp[i].id);
        for(let j = 0;j<ubigeost.length; j++){
          ubigeost[j].description = `--${ubigeost[j].description}`;
          ubigeosRes.push(ubigeost[j]);
        }
      }
      return ubigeosRes;
    },
    registrar() {
      if(this.form.flag_upda === false){
        this.form.parent_id =null;
      }
      this.$inertia.post(route("escalafon.ubigeos.store"), this.form);
    },
    actualizar() {
      this.$inertia.put(route("escalafon.ubigeos.update", [this.ubigeo.id]), this.form);
    }
  }
};
</script>
