<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.historiales.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.historiales.index')">Lista de Informacion</inertia-link>
          </li>
          <li class="breadcrumb-item active">{{ accion }} Informacion</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Codigo:" label-for="input-2">
            <b-form-input
              id="input-2" v-model="formRolInformacion.codigo"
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
              v-model="formRolInformacion.estado"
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
              v-model="formRolInformacion.horas_semanales"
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
              v-model="formRolInformacion.cargo_laboral_id"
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
              v-model="formRolInformacion.tipo_categoria_id"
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
              v-model="formRolInformacion.observacion"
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
            @click="registrar"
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
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "informacion_role.mostrar",
  props: ["rol_informacion_documento_legajo","cargo_laborales", "tipo_categorias", "historiales", "reconocimientos", "informacion_rol"],
  components: {
    AdminLayout
  },
  data() {
    return {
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
        cargo_laboral_id: null,
        tipo_categoria_id: null,
        rol_informacion_documento_legajo_id: null,
      },
      ubigeost: []
    };
  },
  created() {
    console.log(this.rol_informacion_documento_legajo);
    console.log(this.cargo_laborales);
    console.log(this.tipo_categorias);
    console.log(this.historiales);
    console.log(this.reconocimientos);
    console.log(this.informacion_rol);
    //this.rol_informacion_documento_legajo = this.ordenarUbigeos()
    if (!this.rol_informacion_documento_legajo || !this.rol_informacion_documento_legajo.id) {
      this.accion = "Crear";
    } else {
      this.formRolInformacion = {
        cargo_laboral_id: null,
        tipo_categoria_id: null,
        rol_informacion_documento_legajo_id: null,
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
    registrar() {
      console.log(this.formRolInformacion);
      this.$inertia.post(route("escalafon.informacion_roles.store"), this.formRolInformacion);
    },
    actualizar() {
      this.$inertia.put(route("escalafon.informacion_roles.update", [this.informacion_role.id]), this.formRolInformacion);
    }
  }
};
</script>
