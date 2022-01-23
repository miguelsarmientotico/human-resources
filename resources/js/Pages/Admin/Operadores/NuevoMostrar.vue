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
                        <inertia-link :href="route('admin.operadores.index')"
                            >Lista de operadores</inertia-link
                        >
                    </li>
                    <li class="breadcrumb-item active">
                        {{ accion }} operador
                    </li>
                </ol>
            </div>
            <div class="card-body">
                <b-form>
                    <b-form-group
                        id="input-group-2"
                        label="Nombres:"
                        label-for="input-2"
                    >
                        <b-form-input
                            id="input-2"
                            v-model="operadorForm.firstname"
                            placeholder="Nombres"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div
                            v-if="$page.props.errors.firstname"
                            class="text-danger"
                        >
                            {{ $page.props.errors.firstname }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-2"
                        label="Apellido Paterno:"
                        label-for="input-2"
                    >
                        <b-form-input
                            id="input-2"
                            v-model="operadorForm.fathername"
                            placeholder="Apellido paterno"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div
                            v-if="$page.props.errors.fathername"
                            class="text-danger"
                        >
                            {{ $page.props.errors.fathername }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-2"
                        label="Apellido Materno:"
                        label-for="input-2"
                    >
                        <b-form-input
                            id="input-2"
                            v-model="operadorForm.mothername"
                            placeholder="Apellido materno"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div
                            v-if="$page.props.errors.mothername"
                            class="text-danger"
                        >
                            {{ $page.props.errors.mothername }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-2"
                        label="Correo:"
                        label-for="input-2"
                    >
                        <b-form-input
                            id="input-2"
                            v-model="operadorForm.email"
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
                        id="input-group-2"
                        label="Documento de identidad:"
                        label-for="input-2"
                    >
                        <!--<b-form-input
                            id="input-2"
                            v-model="operadorForm.docu_tipo_id"
                            placeholder="Documento de identidad"
                            autocomplete="off"
                        ></b-form-input>-->
                        <b-form-select
                            v-model="operadorForm.docu_tipo_id"
                            :options="docu_tipos"
                            size="sm"
                            :disabled="accion == 'Mostrar'"
                        ></b-form-select>
                        <div
                            v-if="$page.props.errors.docu_tipo_id"
                            class="text-danger"
                        >
                            {{ $page.props.errors.docu_tipo_id }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-2"
                        label="Nro de documento:"
                        label-for="input-2"
                    >
                        <b-form-input
                            id="input-2"
                            v-model="operadorForm.ndoc"
                            placeholder="nro de documento"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.ndoc" class="text-danger">
                            {{ $page.props.errors.ndoc }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-sup"
                        label="Supervisor:"
                        label-for="input-sup"
                    >
                        <b-form-select
                            v-model="operadorForm.supervisor_id"
                            :options="supervisores"
                            class="mb-3"
                            value-field="id"
                            text-field="user.full_name"
                            :disabled="accion == 'Mostrar'"
                        >
                            <template #first>
                                <b-form-select-option :value="null"
                                    >-- Selecciona un supervisor si no es uno
                                    --</b-form-select-option
                                >
                            </template>
                        </b-form-select>
                        <div
                            v-if="$page.props.errors.supervisor_id"
                            class="text-danger"
                        >
                            {{ $page.props.errors.supervisor_id }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-4"
                        label="Roles:"
                        label-for="checkboxes"
                    >
                        <b-col cols="6">
                            <b-form-select
                                id="input-4"
                                v-model="operadorForm.roles_seleccionados"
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
                        <!--<b-form-checkbox
                            id="input-40"
                            v-model="operadorForm.is_admin"
                            name="check-button"
                            :disabled="accion == 'Mostrar'"
                            switch
                        >
                            Es administrador
                        </b-form-checkbox>
                        <b-form-checkbox
                            id="input-41"
                            v-model="operadorForm.is_supervisor"
                            name="check-button"
                            :disabled="accion == 'Mostrar'"
                            switch
                        >
                            Es supervisor
                        </b-form-checkbox>
                        <div
                            v-if="$page.props.errors.is_supervisor"
                            class="text-danger"
                        >
                            {{ $page.props.errors.is_supervisor }}
                        </div>
                        <div
                            v-if="$page.props.errors.is_admin"
                            class="text-danger"
                        >
                            {{ $page.props.errors.is_admin }}
                        </div>-->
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
    name: "admin.operadores.mostrar",
    props: [
        "operador",
        "docu_tipos",
        "supervisores",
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
            operadorForm: {
                id: "",
                firstname: "",
                fathername: "",
                mothername: "",
                email: "",
                docu_tipo_id: "",
                ndoc: "",
                is_admin: true,
                supervisor_id: "",
                roles_seleccionados: ""
            }
        };
    },
    created() {
        if (!this.operador || !this.operador.id) {
            this.accion = "Crear";
        } else {
            this.operadorForm = {
                id: this.operador.id,
                firstname: this.operador.user.firstname,
                fathername: this.operador.user.fathername,
                mothername: this.operador.user.mothername,
                email: this.operador.user.email,
                docu_tipo_id: this.operador.user.docu_tipo_id,
                ndoc: this.operador.user.ndoc,
                is_admin: true,
                supervisor_id: this.operador.supervisor_id,
                roles_seleccionados: this.operador.user.roles_seleccionados
            };

            this.accion = "Mostrar";
        }
    },
    methods: {
        registrar() {
            //console.log(this.operadorForm);
            this.$inertia.post(
                route("admin.operadores.store"),
                this.operadorForm
            );
        },
        actualizar() {
            this.$inertia.put(
                route("admin.operadores.update", [this.operador.id]),
                this.operadorForm
            );
        }
    }
};
</script>
