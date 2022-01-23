<template>
    <admin-layout>
        <!-- Table -->
        <provider-table
            ref="provider_table"
            :fields="fields"
            :provider_url="'admin/colegios'"
            :sortBy="'nombre'"
            :breadcum_tabs="tabs"
            :action_buttons="action_buttons"
        >
            <template v-slot:cell(tipo)="row">
                <span v-if="row.item.tipo == 1">Nacional</span>
                <span v-if="row.item.tipo == 2">Parroquial</span>
                <span v-if="row.item.tipo == 3">Particular</span>
            </template>
            <template v-slot:cell(condicion)="row">
                <b-badge v-if="!row.item.deleted_at" variant="success"
                    >Activo</b-badge
                >
                <b-badge v-else variant="secondary">Inactivo</b-badge>
            </template>
            <template v-slot:cell(acciones)="row">
                <inertia-link
                    v-if="!row.item.deleted_at"
                    class="btn btn-primary btn-sm"
                    :href="
                        route('admin.colegios.show', row.item.codigo)
                    "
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
        </provider-table>
    </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import ProviderTable from "@/Components/ProviderTable";

export default {
    name: "admin.colegios.index",
    components: {
        AdminLayout,
        ProviderTable,
    },
    data() {
        return {
            fields: [
                {
                    key: "codigo",
                    label: "Codigo",
                    sortable: true,
                    class: "text-center"
                },                
                { key: "codigo", label: "ID", sortable: true },
                { key: "nombre", label: "Nombre", sortable: true },
                { key: "codigo_modular", label: "Cod. Modular", class: "text-center", sortable: true },
                { key: "tipo", label: "Tipo", class: "text-center", sortable: true },
                //{ key: "nivel", label: "Nivel", class: "text-center", sortable: true },
                //{ key: "pais", label: "Pais", class: "text-center", sortable: true },
                { key: "ubig_dire_id", label: "Ubigeo", class: "text-center", sortable: true },
                //{ key: "created_at", label: "F. Creado", class: "text-center" },
                //{ key: "updated_at", label: "F. Actualizado", class: "text-center" },
                { key: "acciones", label: "Acciones", class: "text-center" }
            ],
            tabs: [
                {
                    name: 'Inicio',
                    path: route('admin.dashboard')
                },
                {
                    name: 'Lista de Colegios',
                    path: "#",
                    active: true
                }
            ],
            action_buttons: [
                {
                    name: 'Nuevo',
                    path: route('admin.colegios.create'),
                    classes: 'btn btn-success float-right'
                }
            ]
        };
    },
    methods: {
        eliminar(item) {
            this.$bvModal.msgBoxConfirm(
                "¿Esta seguro de querer eliminar este colegio?",
                {
                    title: "Eliminar cargo",
                    okVariant: "danger",
                    okTitle: "SI",
                    cancelTitle: "NO",
                    centered: true
                }
            )
            .then(value => {
                if (value) {
                    this.$inertia.delete(route("admin.colegios.destroy", [item.codigo]), {
                        onFinish: visit => {
                            this.$refs.provider_table.refreshTable();
                        },
                    });
                }
            });
        },
        async restaurar(item) {
            this.$bvModal.msgBoxConfirm(
                "¿Esta seguro de querer restaurar este colegio?",
                {
                    title: "Restaurar colegio",
                    okVariant: "primary",
                    okTitle: "SI",
                    cancelTitle: "NO",
                    centered: true
                }
            )
            .then(async(value) => {
                if (value) {
                    await this.$inertia.post(route("admin.colegios.restore", [item.codigo]))
                    await this.$refs.provider_table.refreshTable();
                }
            });
        },
    }
};
</script>