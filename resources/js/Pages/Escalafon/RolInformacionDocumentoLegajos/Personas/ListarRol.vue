<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.ubigeos.index')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.ubigeos.index')">Lista de ubigeos</inertia-link>
          </li>
          <li class="breadcrumb-item active">
            {{ accion }} ubigeo
          </li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Persona:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="nombre"
              placeholder="descripcion del ubigeo"
              autocomplete="off"
              :readonly="true"
            ></b-form-input>
            <div v-if="$page.props.errors.description" class="text-danger">
              {{ $page.props.errors.description }}
            </div>                               
          </b-form-group>
          <div class="py-3 pr-1 mt-3 mb-3 mr-3">
            <inertia-link
              class="float-right btn btn-success"
              :href="route('escalafon.rol_informacion_documento_legajos.personas', ridl_persona)"
            >
              Asignar Rol2
            </inertia-link>
          </div>
          <b-table
            ref="tbl_rol"
            show-empty
            striped
            hover
            bordered
            small
            responsive
            stacked="md"
            :items="myProvider"
            :fields="fieldsRol"
            :current-page="currentPage"
            :per-page="perPage"
            :filter="filter"
            :sort-by:sync="sortBy"
            :sort-desc:sync="sortDesc"
            :sort-direction="sortDirection"
            @filtered="onFiltered"
            empty-text="No hay roles para mostrar"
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
                :href="route('escalafon.informacion_roles.show', row.item.id)"
              >
                Rol
              </inertia-link>
              <inertia-link
                v-if="!row.item.deleted_at"
                class="btn btn-primary btn-sm"
                :href="route('escalafon.rol_informacion_documento_legajos.show', row.item.id)"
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
  props: ["ridl_persona"],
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
          key: "persona_id",
          label: "PERSONA",
          class: "text-center",
          sortable: true,
        },
        {
          key: "rol_usuario_id",
          label: "ROL USUARIO",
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
          label: "ENLACE",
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
      nombre: `${this.ridl_persona.nombres} ${this.ridl_persona.apellido_paterno} ${this.ridl_persona.apellido_materno}`,
      form_rol_informacion_documento_legajo: {
        persona_id: this.ridl_persona.id,
        documento_legajo_id: null,
        rol_id: null,
        informacion_rol_id: null,
      },
      form: {
        flag_upda: false,
        parent_id: null,
      },
      ubigeost: [],
      persona_id: this.ridl_persona.id,
      persona: {
        ...this.ridl_persona,
        id: `${this.ridl_persona.id}`
      },
    };
  },
  created() {
    console.log(this.formPersona);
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
    },
    asignar() {
      this.$inertia.get(route("escalafon.rol_informacion_documento_legajos.personas", [this.ridl_persona]));
    },
    refreshTable() {
      this.$refs.tbl_rol.refresh();
    },
    myProvider(ctx) {

      let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage;

      if (ctx.filter !== "" && ctx.filter !== null) {
        params += "&filter=" + ctx.filter;
      }

      if (ctx.sortBy !== "" && ctx.sortBy !== null) {
        params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
      }

      const promise = axios.get(`escalafon/rol_informacion_documento_legajos${params}`);
      console.log('promise',promise);
      return promise.then((response) => {
        const legajos = response.data.data;
        this.totalRows = response.data.total;
        console.log('legajos',legajos);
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
            this.$inertia.delete(route("escalafon.legajos.destroy", [item.id]));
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
            this.$inertia.post(route("escalafon.legajos.restore", [item.id]));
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
