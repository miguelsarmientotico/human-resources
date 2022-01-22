<template>
    <admin-layout>
        <!-- Table -->
        <provider-table
            ref="provider_table"
            :fields="fields"
            :provider_url="'admin/ubigeos'"
            :sortBy="'pais'"
            :breadcum_tabs="tabs"
            :action_buttons="action_buttons"
        >
            <template v-slot:cell(acciones)="row">
                <inertia-link
                    class="btn btn-primary btn-sm"
                    :href="
                        route('admin.ubigeos.show', row.item.id)
                    "
                >
                    <b-icon icon="eye"></b-icon>
                </inertia-link>
                <b-button
                    variant="danger"
                    size="sm"
                    title="Eliminar"
                    @click="eliminar(row.item)"
                >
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
    name: "admin.colegios.index",
    components: {
        AdminLayout,
        ProviderTable,
    },
    data() {
        return {
            fields: [
                {
                    key: "id",
                    label: "ID",
                    sortable: true,
                    class: "text-center"
                },                
                { key: "description", label: "Descripcion", sortable: true },
                { key: "pais", label: "Pais", class: "text-center", sortable: true },
                { key: "dpto", label: "Dpto", class: "text-center", sortable: true },
                { key: "prov", label: "Prov", class: "text-center", sortable: true },
                { key: "dist", label: "Dist", class: "text-center", sortable: true },
                { key: "flag_upda", label: "flag upda", class: "text-center" },
                { key: "acciones", label: "Acciones", class: "text-center" }
            ],
            tabs: [
                {
                    name: 'Inicio',
                    path: route('admin.dashboard')
                },
                {
                    name: 'Lista de Ubigeos',
                    path: "#",
                    active: true
                }
            ],
            action_buttons: [
                {
                    name: 'Nuevo',
                    path: route('admin.ubigeos.create'),
                    classes: 'btn btn-success float-right'
                },
                {
                    name: 'Crear parents',
                    path: route('admin.ubigeos.create_parents'),
                    classes: 'btn btn-primary float-right'
                }
            ]
        };
    },
    methods: {
        eliminar(item) {
            this.$bvModal.msgBoxConfirm(
                "¿Esta seguro de querer eliminar este registro?",
                {
                    title: "Eliminar registro",
                    okVariant: "danger",
                    okTitle: "SI",
                    cancelTitle: "NO",
                    centered: true
                }
            )
            .then(value => {
                if (value) {
                    this.$inertia.delete(route("admin.ubigeos.destroy", [item.id]));
                    this.$refs.provider_table.refreshTable();
                }
            });
        },
    }
};
</script>