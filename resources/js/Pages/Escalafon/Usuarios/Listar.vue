<template>
    <admin-layout>
        <provider-table
            ref="provider_table"
            :fields="fields"
            :provider_url="'escalafon/usuarios'"
            :sortBy="'name'"
            :sortDesc="false"
            :breadcum_tabs="tabs"
            :action_buttons="action_buttons"
        >
            <template v-slot:cell(acciones)="row">
                <inertia-link
                    
                    class="btn btn-primary btn-sm"
                    :href="route('escalafon.usuarios.show', row.item.id)"
                    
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
import { useAdminNavStore } from '@/Store/admin-nav';

export default {
    name: "escalafon.usuarios.index",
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
                { key: "email", label: "Correo", class: "text-center" },
                { key: "acciones", label: "Acciones", class: "text-center" }
            ],
            tabs: [
                {
                    name: "Inicio",
                    path: route("admin.dashboard")
                },
                {
                    name: "Lista usuarios",
                    path: "#",
                    active: true
                }
            ],
            action_buttons: [
                {
                    name: "Nuevo",
                    path: route("escalafon.usuarios.create"),
                    classes: "btn btn-success float-right"
                }
            ]
        };
    },
    methods: {
        eliminar(item) {
            this.$bvModal
                .msgBoxConfirm(
                    "¿Esta seguro de querer eliminar este usuario?",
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
                        this.$inertia.delete(
                            route("escalafon.usuarios.destroy", [item.id]),
                            {
                                onFinish: visit => {
                                    this.$refs.provider_table.refreshTable();
                                }
                            }
                        );
                    }
                });
        },
        async restaurar(item) {
            this.$bvModal
                .msgBoxConfirm(
                    "¿Esta seguro de querer restaurar este operador?",
                    {
                        title: "Restaurar operador",
                        okVariant: "primary",
                        okTitle: "SI",
                        cancelTitle: "NO",
                        centered: true
                    }
                )
                .then(async value => {
                    if (value) {
                        await this.$inertia.post(
                            route("escalafon.usuarios.restore", [item.id])
                        );
                        await this.$refs.provider_table.refreshTable();
                    }
                });
        }
    }
};
</script>
