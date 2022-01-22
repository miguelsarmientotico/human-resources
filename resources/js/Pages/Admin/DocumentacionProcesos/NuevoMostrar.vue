<template>
    <admin-layout>
        <div class="card">
            <div class="card-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('dashboard')"
                            >Inicio</inertia-link
                        >
                    </li>
                    <li class="breadcrumb-item">
                        <inertia-link
                            :href="route('admin.documentacion_procesos.index')"
                            >Lista de Documentación por Proceso</inertia-link
                        >
                    </li>
                    <li class="breadcrumb-item active">
                        {{ accion }} Documentación por Proceso
                    </li>
                </ol>
            </div>
            <div class="card-body">
                <b-form>
                    <b-form-group
                        id="input-group-2"
                        label="Proceso:"
                        label-for="input-2"
                    >
                        <b-form-select
                            v-model="documentacion_procesoForm.proceso_id"
                            :options="procesos"
                            size="sm"
                            :disabled="accion == 'Mostrar'"
                        ></b-form-select>
                        <div
                            v-if="$page.props.errors.proceso_id"
                            class="text-danger"
                        >
                            {{ $page.props.errors.proceso_id }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-2"
                        label="Tipo de extraordinario:"
                        label-for="input-2"
                    >
                        <b-form-select
                            v-model="
                                documentacion_procesoForm.tipo_extraordinario_id
                            "
                            :options="tipo_extraordinarios"
                            size="sm"
                            :disabled="accion == 'Mostrar'"
                        ></b-form-select>
                        <div
                            v-if="$page.props.errors.tipo_extraordinario_id"
                            class="text-danger"
                        >
                            {{ $page.props.errors.tipo_extraordinario_id }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-2"
                        label="Tipo documento:"
                        label-for="input-2"
                    >
                        <b-form-select
                            v-model="documentacion_procesoForm.tipodoc_id"
                            :options="tipodocs"
                            size="sm"
                            :disabled="accion == 'Mostrar'"
                        ></b-form-select>
                        <div
                            v-if="$page.props.errors.tipodoc_id"
                            class="text-danger"
                        >
                            {{ $page.props.errors.tipodoc_id }}
                        </div>
                    </b-form-group>
                    <b-form-group id="input-group-8" label="Descripción:" label-for="input-5">
                        <b-form-input
                        id="input-8"
                        v-model="documentacion_procesoForm.descripcion"
                        placeholder="Descripción"
                        autocomplete="off"
                        :disabled="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.descripcion" class="text-danger">
                        {{ $page.props.errors.descripcion }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-4"
                        label="Estado:"
                        label-for="checkboxes"
                    >
                        <b-form-checkbox
                            id="input-40"
                            v-model="documentacion_procesoForm.estado"
                            name="check-button"
                            :disabled="accion == 'Mostrar'"
                            switch
                        >
                            Activo
                        </b-form-checkbox>
                        <div
                            v-if="$page.props.errors.estado"
                            class="text-danger"
                        >
                            {{ $page.props.errors.estado }}
                        </div>
                    </b-form-group>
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
    name: "admin.documentacion_procesos.mostrar",
    props: [
        "documentacion_proceso",
        "procesos",
        "tipodocs",
        "tipo_extraordinarios"
    ],
    components: {
        AdminLayout
    },
    data() {
        return {
            accion: "",
            documentacion_procesoForm: {}
        };
    },
    created() {
        if (!this.documentacion_proceso || !this.documentacion_proceso.id) {
            this.accion = "Crear";
        } else {
            this.documentacion_procesoForm = {
                id: this.documentacion_proceso.id,
                proceso_id: this.documentacion_proceso.proceso_id,
                tipo_extraordinario_id: this.documentacion_proceso
                    .tipo_extraordinario_id,
                tipodoc_id: this.documentacion_proceso.tipodoc_id,
                descripcion: this.documentacion_proceso.descripcion,
                estado: this.documentacion_proceso.estado ? true : false
            };

            this.accion = "Mostrar";
        }
    },
    methods: {
        registrar() {
            this.$inertia.post(
                route("admin.documentacion_procesos.store"),
                this.documentacion_procesoForm
            );
        },
        actualizar() {
            this.$inertia.put(
                route("admin.documentacion_procesos.update", [
                    this.documentacion_proceso.id
                ]),
                this.documentacion_procesoForm
            );
        }
    }
};
</script>
