<template>
    <admin-layout>
        
        <div class="card-header d-flex align-items-center">
            <inertia-link
                class="ml-auto btn btn-success"
                :href="route('escalafon.roles.create')"
                

            >
                Nuevo
            </inertia-link>
        </div>
        <provider-table
            ref="provider_table"
            :fields="fields"
            :provider_url="'escalafon/roles'"
            :sortBy="'name'"
            :breadcum_tabs="tabs"
        >
            <template v-slot:cell(acciones)="row">
                <inertia-link
                    class="btn btn-primary btn-sm"
                    :href="route('escalafon.roles.show', row.item.id)"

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
import { useAdminNavStore } from '@/Store/admin-nav';

export default {
    name: "escalafon.roles.index",
    components: {
        AdminLayout,
        ProviderTable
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
                { key: "name", label: "Nombre", sortable: true },
                { key: "acciones", label: "Acciones", class: "text-center" }
            ],
            tabs: [
                {
                    name: "Inicio",
                    path: route("admin.dashboard")
                },
                {
                    name: "Lista de Roles",
                    path: "#",
                    active: true
                }
            ],
        };
    },
    methods: {
        eliminar(item) {
            this.$bvModal
                .msgBoxConfirm(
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
                        this.$inertia.delete(
                            route("escalafon.roles.destroy", [item.id])
                        );
                        this.$refs.provider_table.refreshTable();
                    }
                });
        }
    }
};
</script>
