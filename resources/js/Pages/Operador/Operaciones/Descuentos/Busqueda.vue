<template>
    <admin-layout>
        <b-card
            header="Buscar postulante"
            header-tag="header"
            footer=""
            footer-tag=""
        >
            <b-form @submit="onSubmit" @reset="onReset" v-if="show">
                <b-form-group
                    id="input-group-3"
                    label="Proceso:"
                    label-for="input-3"
                >
                    <b-form-select
                        id="input-3"
                        v-model="form.proceso_fase_id"
                        :options="modalidades_activas"
                        required
                    ></b-form-select>
                </b-form-group>
                <b-form-group
                    id="input-group-3"
                    label="Buscar por:"
                    label-for="input-3"
                >
                    <b-form-select
                        id="input-3"
                        v-model="form.field"
                        :options="options"
                        required
                    ></b-form-select>
                </b-form-group>
                <b-form-group
                    id="input-group-2"
                    label="Terminos:"
                    label-for="input-2"
                >
                    <b-form-input
                        id="input-2"
                        v-model="form.keywords"
                        placeholder="Escribe aqui"
                        required
                    ></b-form-input>
                </b-form-group>
                <b-button type="submit" variant="primary">Buscar</b-button>
                <b-button type="reset" variant="danger">Limpiar</b-button>
            </b-form>
        </b-card>

        <b-overlay
            id="overlay-table"
            :show="loadingData"
            :opacity="0.54"
            rounded="sm"
            class="card"
        >
            <b-row>
                <b-col sm="12" md="4" lg="4" class="my-1">
                    <b-form-group
                        label="Registros por página: "
                        label-cols-sm="6"
                        label-align-sm="right"
                        label-size="sm"
                        label-for="perPageSelect"
                        class="mb-0"
                    >
                        <b-form-select
                            v-model="perPage"
                            id="perPageSelect"
                            size="sm"
                            :options="pageOptions"
                        ></b-form-select>
                    </b-form-group> </b-col
            ></b-row>
            <b-table
                ref="bdatatable"
                :items="postulantes_encontrados"
                :fields="columns"
                responsive="sm"
                primary-key="id"
                show-empty
                striped
                hover
                bordered
                small
                stacked="md"
                :current-page="currentPage"
                :per-page="perPage"
                :filter="filter"
                :filterIncludedFields="filterOn"
                :sort-by.sync="sortBy"
                :sort-desc.sync="sortDesc"
                :sort-direction="sortDirection"
                empty-text="No hay registros para mostrar"
                @filtered="onFiltered"
            >
                <template v-slot:cell(postulante_id)="row">
                    <b-badge v-if="row.item.postulante_id" variant="success"
                        >Si</b-badge
                    >
                    <b-badge v-else variant="secondary">No</b-badge>
                </template>

                <template v-slot:cell(acciones)="row" v-if="$permissions.can([{ name: 'Mostrar Descuentos' }])">
                    <inertia-link
                        size="sm"
                        variant="primary"
                        :href="
                                route('operador.descuentos.mostrar_recibo', { inscripcion: row.item.inscripcion_id })
                            "
                        ><b-icon icon="clipboard-minus"></b-icon
                    ></inertia-link>
                    <inertia-link
                        size="sm"
                        variant="primary"
                        :href="
                                route('operador.descuentos.mostrar_recibo_reintegro', { inscripcion: row.item.inscripcion_id })
                            "
                        ><b-icon icon="cart-plus"></b-icon
                    ></inertia-link>
                    <inertia-link
                        size="sm"
                        variant="primary"
                        :href="
                                route('operador.descuentos.mostrar_retiro', { inscripcion: row.item.inscripcion_id })
                            "
                        ><b-icon icon="x-octagon"></b-icon
                    ></inertia-link>
                </template>
            </b-table>
            <b-row>
                <b-col>
                    <a class="page-link"
                        >Se encontraron {{ totalRows }} resultados en total.</a
                    >
                </b-col>
                <b-col offset-md="8" md="4" class="my-1">
                    <b-pagination
                        v-model="currentPage"
                        :total-rows="totalRows"
                        :per-page="perPage"
                        align="fill"
                        size="sm"
                        class="my-0"
                    ></b-pagination>
                </b-col>
            </b-row>
        </b-overlay>
    </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
    name: "operador.busqueda",
    props: ["modalidades_activas"],
    components: {
        AdminLayout
    },
    data() {
        return {
            options: [
                { value: null, text: "Selecciona una opcion" },
                { value: "ndoc", text: "Documento de identidad" },
                { value: "codigo_web", text: "Codigo web" },
                { value: "nombre_completo", text: "Apellidos y Nombres" },
                { value: "email", text: "Correo electronico" }
            ],
            form: {
                proceso_fase_id: null,
                field: null,
                keywords: ""
            },
            data: {},
            show: true,
            loadingData: false,
            postulantes_encontrados: [],
            columns: [
                {
                    key: "ndoc",
                    label: "Documento",
                    sortable: true,
                    class: "text-center"
                },
                {
                    key: "nombre",
                    label: "Apellidos y Nombre",
                    sortable: true,
                    class: "text-center"
                },
                {
                    key: "email",
                    label: "Correo Electronico",
                    sortable: true
                },
                /*{
                    key: "postulante_id",
                    label: "Es postulante"
                },*/
                /*{
                    key: "modalidad",
                    label: "Modalidad",
                    sortable: true,
                    class: "text-center"
                },*/
                { key: "acciones", label: "Acciones", class: "text-center" }
            ],
            totalRows: 0,
            currentPage: 1,
            perPage: 10,
            pageOptions: [10, 20, 50],
            sortBy: "nombre",
            sortDesc: false,
            sortDirection: "asc",
            filter: null,
            filterOn: []
        };
    },
    created(){
        if(this.modalidades_activas.length > 0){
            this.form.proceso_fase_id = this.modalidades_activas[0].value;
        }
    },
    methods: {
        onFiltered(filteredItems) {
            this.totalRows = filteredItems.length;
            this.currentPage = 1;
        },
        onSubmit(event) {
            event.preventDefault();
            if (this.form.field == null) {
                return;
            }
            this.loadingData = true;
            axios
                .post(route("operador.descuentos.search_postulante"), this.form)
                .then(response => {
                    this.postulantes_encontrados = response.data;
                    //console.log(this.postulantes_encontrados);
                    this.totalRows = this.postulantes_encontrados.length;
                })
                .catch(error => {
                    console.log(error);
                })
                .then(() => {
                    this.loadingData = false;
                });
            //this.onReset();
        },
        onReset(event) {
            event.preventDefault();
            // Reset our form values
            this.form.field = null;
            this.form.keywords = "";
            // Trick to reset/clear native browser form validation state
            this.show = false;
            this.$nextTick(() => {
                this.show = true;
            });
        },
        editar_datos(item) {
            this.data = {
                user: item.id,
                postulante: item.postulante_id,
                inscripcion: item.inscripcion_id
            };
            this.$inertia.post(route("operador.editar"), this.data);
        },
    }
};
</script>

<style lang="scss" scoped></style>
