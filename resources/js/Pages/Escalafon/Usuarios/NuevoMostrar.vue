<template>
    <admin-layout>
        <div class="card">
            <div class="card-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('admin.dashboard')"
                            >Inicio</inertia-link
                        >
                    </li>
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('escalafon.usuarios.index')"
                            >Lista de usuarios</inertia-link
                        >
                    </li>
                    <li class="breadcrumb-item active">
                        {{ accion }} usuario
                    </li>
                </ol>
            </div>
            <div class="card-body">
                <b-form>
                    <b-form-group
                        id="input-group-2"
                        label="Nombre:"
                        label-for="input-2"
                    >
                        <b-form-input
                            id="input-2"
                            v-model="usuarioForm.name"
                            placeholder="Nombres"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div
                            v-if="$page.props.errors.name"
                            class="text-danger"
                        >
                            {{ $page.props.errors.name }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-2"
                        label="Correo:"
                        label-for="input-2"
                    >
                        <b-form-input
                            id="input-2"
                            v-model="usuarioForm.email"
                            placeholder="correo electronico unsa"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div
                            v-if="$page.props.errors.email"
                            class="text-danger"
                        >
                            {{ $page.props.errors.email }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-4"
                        label="Roles2:"
                        label-for="checkboxes"
                    >
                        <b-col cols="6">
                            <b-form-select
                                id="input-4"
                                v-model="usuarioForm.roles_seleccionados"
                                :options="roles"
                                multiple
                                :select-size="4"
                                :disabled="accion == 'Mostrar'"
                            >
                            </b-form-select>
                            <div
                                v-if="$page.props.errors.roles_seleccionados"
                                class="text-danger"
                            >
                                {{ $page.props.errors.roles_seleccionados[0] }}
                            </div>
                        </b-col>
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
    name: "escalafon.usuarios.mostrar",
    props: [
        "usuario",
        "roles",
        "permissions"
    ],
    components: {
        AdminLayout
    },
    data() {
        return {
            accion: "",
            usuarioForm: {
                id: "",
                name: "",
                email: "",
                roles_seleccionados: "",
            }
        };
    },
    created() {
        if (!this.usuario || !this.usuario.id) {
            this.accion = "Crear";
        } else {
            this.usuarioForm = {
                id: this.usuario.id,
                name: this.usuario.name,
                email: this.usuario.email,
                roles_seleccionados: this.usuario.roles_seleccionados,
            };

            this.accion = "Mostrar";
        }
        console.log("usuario", this.usuario);

    },
    methods: {
        registrar() {
            //console.log(this.operadorForm);
            this.$inertia.post(
                route("escalafon.usuarios.store"),
                this.usuarioForm
            );
        },
        actualizar() {
            this.$inertia.put(
                route("escalafon.usuarios.update", [this.usuario.id]),
                this.usuarioForm
            );
        }
    }
};
</script>
