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
                            :href="route('admin.tipo_extraordinarios.index')"
                            >Lista de Tipos de extraordinario</inertia-link
                        >
                    </li>
                    <li class="breadcrumb-item active">
                        {{ accion }} tipos de extraordinario
                    </li>
                </ol>
            </div>
            <div class="card-body">
                <b-form>
                    <b-form-group
                        id="input-group-1"
                        label="ID:"
                        label-for="input-1"
                    >
                        <b-form-input
                            id="input-1"
                            v-model="tipo_extraordinarioForm.id"
                            placeholder="id"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.id" class="text-danger">
                            {{ $page.props.errors.id }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-2"
                        label="Descripción:"
                        label-for="input-2"
                    >
                        <b-form-input
                            id="input-2"
                            v-model="tipo_extraordinarioForm.descripcion"
                            placeholder="Descripción"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div
                            v-if="$page.props.errors.descripcion"
                            class="text-danger"
                        >
                            {{ $page.props.errors.descripcion }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-3"
                        label="Estado:"
                        label-for="checkboxes"
                    >
                        <b-form-checkbox
                            id="input-40"
                            v-model="tipo_extraordinarioForm.estado"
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
                        {{ tipo_extraordinarioForm.estado }}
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
    name: "admin.tipo_extraordinarios.mostrar",
    props: ["tipo_extraordinario"],
    components: {
        AdminLayout
    },
    data() {
        return {
            accion: "",
            tipo_extraordinarioForm: {}
        };
    },
    created() {
        if (!this.tipo_extraordinario || !this.tipo_extraordinario.id) {
            this.accion = "Crear";
            this.tipo_extraordinarioForm.estado ? true : false;
        } else {
            this.tipo_extraordinarioForm = {
                id: this.tipo_extraordinario.id,
                descripcion: this.tipo_extraordinario.descripcion,
                estado: this.tipo_extraordinario.estado ? true : false
            };

            this.accion = "Mostrar";
        }
    },
    methods: {
        registrar() {
            this.$inertia.post(
                route("admin.tipo_extraordinarios.store"),
                this.tipo_extraordinarioForm
            );
        },
        actualizar() {
            this.$inertia.put(
                route("admin.tipo_extraordinarios.update", [
                    this.tipo_extraordinario.id
                ]),
                this.tipo_extraordinarioForm
            );
        }
    }
};
</script>
