<template>
    <admin-layout>
        <div class="card">
            <div class="card-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('dashboard')">Inicio</inertia-link>
                    </li>
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('admin.tipo_solicitudes.index')">Lista de Tipos de solicitud</inertia-link>
                    </li>
                    <li class="breadcrumb-item active">
                        {{ accion }} Tipo de solicitud
                    </li>
                </ol>
            </div>
            <div class="card-body">
                <b-form>
                    <b-form-group id="input-group-2" label="Nombre:" label-for="input-2">
                        <b-form-input
                            id="input-2"
                            v-model="tipo_solicitudForm.nombre"
                            placeholder="Nombre"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.nombre" class="text-danger">
                            {{ $page.props.errors.nombre }}
                        </div>                               
                    </b-form-group>

                    <b-form-group id="input-group-2" label="Descripción:" label-for="input-2">
                        <b-form-input
                            id="input-2"
                            v-model="tipo_solicitudForm.descripcion"
                            placeholder="Descripción"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.descripcion" class="text-danger">
                            {{ $page.props.errors.descripcion }}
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
    name: "admin.tipo_solicitudes.mostrar",
    props: ["tipo_solicitud"],
    components: {
        AdminLayout
    },
    data() {
        return {
            accion: "",
            tipo_solicitudForm: {}
        };
    },
    created() {
        console.log(this.tipo_solicitud);
        if (!this.tipo_solicitud || !this.tipo_solicitud.id) {
            this.accion = "Crear";
        } else {
            this.tipo_solicitudForm = {
                id: this.tipo_solicitud.id,
                nombre: this.tipo_solicitud.nombre,
                descripcion: this.tipo_solicitud.descripcion,
                estado: this.tipo_solicitud.estado?true:false,
            };

            this.accion = "Mostrar";
        }
    },
    methods: {
        registrar() {
            this.$inertia.post(route("admin.tipo_solicitudes.store"), this.tipo_solicitudForm);
        },
        actualizar() {
            this.$inertia.put(route("admin.tipo_solicitudes.update", [this.tipo_solicitud.id]), this.tipo_solicitudForm);
        }
    }
};
</script>