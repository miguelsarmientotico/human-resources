<template>
  <admin-layout>
    <div class="card-header">
      <b-button
        class="float-right"
        variant="warning"
        id="button-create"
        @click="bringEscuelas()"
        >Traer escuelas de admision</b-button
      >
    </div>
    <provider-table
      ref="provider_table"
      :fields="fields"
      :provider_url="`admin/proceso_escuelas/${proceso_id}/${tipo_extraordinario_id}`"
      :sortBy="'admision_escuela_id'"
      :sortDesc="false"
      :breadcum_tabs="tabs"
      :action_buttons="action_buttons"
    >
      <template v-slot:cell(acciones)="row">
        <b-form-checkbox
          v-model="row.item.estado"
          @change="changeStatus(row.item)"
          name="check-button"
          switch
          class="d-inline-block"
        >
        </b-form-checkbox>
        <b-button variant="danger" size="sm" title="Eliminar" @click="eliminar(row.item)">
          <b-icon icon="trash"></b-icon>
        </b-button>
      </template>
    </provider-table>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import ProviderTable from "@/Components/ProviderTable";

export default {
  name: "admin.proceso_escuelas.index",
  props: ["proceso_id", "tipo_extraordinario_id"],
  components: {
    AdminLayout,
    ProviderTable,
  },
  data() {
    return {
      fields: [
        {
          key: "admision_escuela_id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        {
          key: "admision_escuela.escuela_dufa.nues",
          label: "Codigo",
          sortable: true,
        },
        {
          key: "admision_escuela.escuela_dufa.nesc",
          label: "Nombre",
          class: "text-center",
        },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      tabs: [
        {
          name: "Inicio",
          path: route("admin.dashboard"),
        },
        {
          name: "Procesos",
          path: route("admin.procesos.index"),
        },
        {
          name: "Lista de escuelas",
          path: "#",
          active: true,
        },
      ],
      action_buttons: [],
    };
  },
  methods: {
    eliminar(item) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer eliminar esta escuela del proceso?", {
          title: "Eliminar escuela",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.delete(
              route("admin.proceso_escuelas.destroy", [
                item.proceso_id,
                item.admision_escuela_id,
                item.tipo_extraordinario_id,
              ]),
              {
                onFinish: (visit) => {
                  this.$refs.provider_table.refreshTable();
                },
              }
            );
          }
        });
    },
    async bringEscuelas() {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de querer procesar las escuelas de admision?", {
          title: "Procesar escuelas",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then(async (value) => {
          if (value) {
            await this.$inertia.post(route("admin.proceso_escuelas.bring"), {
              proceso_id: this.proceso_id,
              tipo_extraordinario_id: this.tipo_extraordinario_id,
            });
            await this.$refs.provider_table.refreshTable();
          }
        });
    },
    changeStatus(item) {
      console.log(item);
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro?", {
          title: "Activar/Desactivar escuela",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            this.$inertia.post(route("admin.proceso_escuelas.change_status"), {
              proceso_id: item.proceso_id,
              tipo_extraordinario_id: item.tipo_extraordinario_id,
              admision_escuela_id: item.admision_escuela_id,
              estado: item.estado,
            });
            //this.$refs.provider_table.refreshTable();
          } else {
            item.estado = !item.estado;
          }
        });
    },
  },
};
</script>

<style scoped>
#button-create {
  position: absolute;
  right: 5%;
  z-index: 100;
  margin: 2%;
}
</style>
