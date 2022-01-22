<template>
    <admin-layout>
        <!-- Table -->
        <provider-table
            ref="provider_table"
            :fields="fields"
            :provider_url="'admin/tipo_docs'"
            :sortBy="'descripcion'"
            :breadcum_tabs="tabs"
            :action_buttons="action_buttons"
            :per-page="perPage"
        >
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
                        route('admin.tipo_docs.show', row.item.id)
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
    name: "admin.tipo_docs.index",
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
                { key: "titulo", label: "Titulo", sortable: true },                
                { key: "descripcion", label: "Descripcion", sortable: true },
                { key: "ext_permitida", label: "Ext", class: "text-center" },
                { key: "acciones", label: "Acciones", class: "text-center" }
            ],
            perPage: 100,
            pageOptions: [20, 50, 100],
            tabs: [
                {
                    name: 'Inicio',
                    path: route('admin.dashboard')
                },
                {
                    name: 'Tipos de documentos',
                    path: "#",
                    active: true
                }
            ],
            action_buttons: [
                {
                    name: 'Nuevo',
                    path: route('admin.tipo_docs.create'),
                    classes: 'btn btn-success float-right'
                }
            ]
        };
    },
    created () {
        //console.log("creado");
    },
    mounted () {
        //console.log("montado");
    },
    methods: {
        eliminar(item) {
            this.$bvModal.msgBoxConfirm(
                "¿Esta seguro de querer eliminar este tipo?",
                {
                    title: "Eliminar tipo de documento",
                    okVariant: "danger",
                    okTitle: "SI",
                    cancelTitle: "NO",
                    centered: true
                }
            )
            .then(value => {
                if (value) {
                    this.$inertia.delete(route("admin.tipo_docs.destroy", [item.id]), {
                        onFinish: visit => {
                            this.$refs.provider_table.refreshTable();
                        },
                    });
                }
            });
        },
        async restaurar(item) {
            this.$bvModal.msgBoxConfirm(
                "¿Esta seguro de querer restaurar este tipo?",
                {
                    title: "Restaurar tipo de documento",
                    okVariant: "primary",
                    okTitle: "SI",
                    cancelTitle: "NO",
                    centered: true
                }
            )
            .then(async(value) => {
                if (value) {
                    await this.$inertia.post(route("admin.tipo_docs.restore", [item.id]))
                    await this.$refs.provider_table.refreshTable();
                }
            });
        },
    }
};
</script>