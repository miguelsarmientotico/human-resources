<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.procesos.index')"
              >Lista de Procesos</inertia-link
            >
          </li>
          <li class="breadcrumb-item active">{{ accion }} Procesos</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Descripción:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="procesoForm.descripcion"
              placeholder="Descripción"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.descripcion" class="text-danger">
              {{ $page.props.errors.descripcion }}
            </div>
          </b-form-group>
          <!--<b-form-group id="input-group-4" label="Estado:" label-for="checkboxes">
                        <b-form-checkbox id="input-40" v-model="procesoForm.estado" name="check-button" :disabled="accion == 'Mostrar'" switch>
                            Activo
                        </b-form-checkbox>
                        <div v-if="$page.props.errors.estado" class="text-danger">
                            {{ $page.props.errors.estado }}
                        </div>                    
                    </b-form-group>-->
          <b-button v-if="accion == 'Crear'" @click="registrar" variant="success">
            Registrar
          </b-button>
          <b-button
            v-else-if="accion == 'Mostrar'"
            @click="accion = 'Editar'"
            variant="warning"
            >Editar</b-button
          >
          <b-button v-else-if="accion == 'Editar'" @click="actualizar" variant="success">
            Actualizar
          </b-button>
        </b-form>
      </div>
    </div>
    <provider-table
      v-if="proceso.id == 3"
      ref="provider_table"
      :fields="fields"
      :provider_url="'admin/tipo_extraordinarios'"
      :sortBy="'descripcion'"
      :sortDesc="false"
      :breadcum_tabs="[]"
      :action_buttons="[]"
    >
      <template v-slot:cell(estado)="row">
        <b-badge v-if="row.item.estado" variant="success">Activo</b-badge>
        <b-badge v-else variant="secondary">Inactivo</b-badge>
      </template>
      <template v-slot:cell(acciones)="row">
        <inertia-link
          v-if="!row.item.deleted_at"
          class="btn btn-primary btn-sm"
          :href="route('admin.tipo_extraordinarios.show', row.item.id)"
        >
          <b-icon icon="eye"></b-icon>
        </inertia-link>
        <inertia-link
          class="btn btn-warning btn-sm"
          :href="
            route('admin.proceso_escuelas.listar', {
              proceso: proceso.id,
              tipo_extraordinario: row.item.id,
            })
          "
        >
          <b-icon icon="building"></b-icon>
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
    </provider-table>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import ProviderTable from "@/Components/ProviderTable";

export default {
  name: "admin.procesos.mostrar",
  props: ["proceso"],
  components: {
    AdminLayout,
    ProviderTable,
  },
  data() {
    return {
      accion: "",
      procesoForm: {},
      fields: [
        {
          key: "id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        { key: "descripcion", label: "Descripcion", sortable: true },
        { key: "estado", label: "Estado", class: "text-center" },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
    };
  },
  created() {
    if (!this.proceso || !this.proceso.id) {
      this.accion = "Crear";
    } else {
      this.procesoForm = {
        id: this.proceso.id,
        descripcion: this.proceso.descripcion,
        estado: this.proceso.estado ? true : false,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("admin.procesos.store"), this.procesoForm);
    },
    actualizar() {
      this.$inertia.put(
        route("admin.procesos.update", [this.proceso.id]),
        this.procesoForm
      );
    },
    eliminar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer eliminar este Tipo de extraordinario?", {
          title: "Eliminar tipo de extraordinario",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.delete(route("admin.tipo_extraordinarios.destroy", [item.id]), {
              onFinish: (visit) => {
                this.$refs.provider_table.refreshTable();
              },
            });
          }
        });
    },
    async restaurar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer restaurar este Tipo de extraordinario?", {
          title: "Restaurar tipo de extraordinario",
          okVariant: "primary",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then(async (value) => {
          if (value) {
            await this.$inertia.post(
              route("admin.tipo_extraordinarios.restore", [item.id])
            );
            await this.$refs.provider_table.refreshTable();
          }
        });
    },
  },
};
</script>
