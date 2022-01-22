<template>
    <admin-layout>
        <div class="card">
            <div class="card-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('dashboard')">Inicio</inertia-link>
                    </li>
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('admin.docutipos.index')">Lista de Tipos de Documentos de Identidad</inertia-link>
                    </li>
                    <li class="breadcrumb-item active">
                        {{ accion }} tipo documento de identidad
                    </li>
                </ol>
            </div>
            <div class="card-body">
                <b-form>
                    <b-form-group id="input-group-2" label="Descripción:" label-for="input-2">
                        <b-form-input
                            id="input-2"
                            v-model="docutipoForm.desc"
                            placeholder="Descripción"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.desc" class="text-danger">
                            {{ $page.props.errors.desc }}
                        </div>                               
                    </b-form-group>
                    <b-form-group id="input-group-2" label="Abreviatura:" label-for="input-2">
                        <b-form-input
                            id="input-2"
                            v-model="docutipoForm.abrev"
                            placeholder="Abreviatura"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.abrev" class="text-danger">
                            {{ $page.props.errors.abrev }}
                        </div>                               
                    </b-form-group>
                    <b-form-group id="input-group-2" label="Estado:" label-for="input-2">
                        <b-form-input
                            id="input-2"
                            v-model="docutipoForm.status"
                            placeholder="Estado"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.status" class="text-danger">
                            {{ $page.props.errors.status }}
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
    name: "admin.docu_tipos.mostrar",
    props: ["docutipo"],
    components: {
        AdminLayout
    },
    data() {
        return {
            accion: "",
            docutipoForm: {}
        };
    },
    created() {
        if (!this.docutipo || !this.docutipo.id) {
            this.accion = "Crear";
        } else {
            this.docutipoForm = {
                id: this.docutipo.id,
                desc: this.docutipo.desc,
                abrev: this.docutipo.abrev,
                status: this.docutipo.status,
            };

            this.accion = "Mostrar";
        }
    },
    methods: {
        registrar() {
            this.$inertia.post(route("admin.docutipos.store"), this.docutipoForm);
        },
        actualizar() {
            this.$inertia.put(route("admin.docutipos.update", [this.docutipo.id]), this.docutipoForm);
        }
    }
};
</script>
