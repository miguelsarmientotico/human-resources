<template>
  <admin-layout>
    <div class="card">
      <div class="card-body">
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
  name: "ubigeos.mostrar",
  props: ["rol_informacion_documento_legajo","rol_usuarios","persona"],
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
      formRolInformacion:{
        persona_id: this.persona.id,
        rol_usuario_id: null,
      },
      ubigeost: []
    };
  },
  created() {
    console.log('persona', this.persona.id);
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
      this.$inertia.post(route("escalafon.rol_informacion_documento_legajo.rol_informacion_documento_legajos.store"), this.formRolInformacion);
    },
    actualizar() {
      this.$inertia.put(route("escalafon.rol_informacion_documento_legajo.rol_informacion_documento_legajos.update", [this.rol_informacion_documento_legajo.id]), this.formRolInformacion);
    }
  }
};
</script>
