<template>
    <admin-layout>
        <!-- Table -->
        <provider-table
            ref="provider_table"
            :fields="fields"
            :provider_url="'admin/universidades'"
            :sortBy="'nombre'"
            :breadcum_tabs="tabs"
            :action_buttons="action_buttons"
        >
            <template v-slot:cell(acciones)="row">
                <inertia-link
                    v-if="row.item.status"
                    class="btn btn-primary btn-sm"
                    :href="
                        route('admin.universidades.show', row.item.id)
                    "
                >
                    <b-icon icon="eye"></b-icon>
                </inertia-link>
                <b-button
                    v-if="row.item.status"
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
    name: "admin.universidades.index",
    components: {
        AdminLayout,
        ProviderTable,
    },
    data() {
        return {
            fields: [
                {
                    key: "id",
                    label: "Codigo",
                    sortable: true,
                    class: "text-center"
                },                
                { key: "tipo", label: "Tipo", sortable: true },
                { key: "nombre", label: "Nombre", sortable: true },
                { key: "fecha_creacion", label: "Fec. Creacion", class: "text-center"},
                { key: "licenciada", label: "Licenciada", class: "text-center"},
                { key: "acciones", label: "Acciones", class: "text-center" }
            ],
            tabs: [
                {
                    name: 'Inicio',
                    path: route('admin.dashboard')
                },
                {
                    name: 'Lista de universidades',
                    path: "#",
                    active: true
                }
            ],
            action_buttons: [
                {
                    name: 'Nuevo',
                    path: route('admin.universidades.create'),
                    classes: 'btn btn-success float-right'
                }
            ]
        };
    },
    methods: {
        eliminar(item) {
            this.$bvModal.msgBoxConfirm(
                "¿Esta seguro de querer eliminar esta universidad?",
                {
                    title: "Eliminar universidad",
                    okVariant: "danger",
                    okTitle: "SI",
                    cancelTitle: "NO",
                    centered: true
                }
            )
            .then(value => {
                if (value) {
                    this.$inertia.delete(route("admin.universidades.destroy", [item.id]), {
                        onFinish: visit => {
                            this.$refs.provider_table.refreshTable();
                        },
                    });
                }
            });
        },
        async restaurar(item) {
            this.$bvModal.msgBoxConfirm(
                "¿Esta seguro de querer restaurar esta universidad?",
                {
                    title: "Restaurar universidad",
                    okVariant: "primary",
                    okTitle: "SI",
                    cancelTitle: "NO",
                    centered: true
                }
            )
            .then(async(value) => {
                if (value) {
                    await this.$inertia.post(route("admin.universidades.restore", [item.id]))
                    await this.$refs.provider_table.refreshTable();
                }
            });
        },
    }
};
</script>