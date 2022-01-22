<template>
    <admin-layout>
        <div class="card">
            <div class="card-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('dashboard')">Inicio</inertia-link>
                    </li>
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('admin.fases.index')">Lista de Fases</inertia-link>
                    </li>
                    <li class="breadcrumb-item active">
                        {{ accion }} Fases
                    </li>
                </ol>
            </div>
            <div class="card-body">
                <b-form>
                    <b-form-group id="input-group-2" label="Descripción:" label-for="input-2">
                        <b-form-input
                            id="input-2"
                            v-model="faseForm.descripcion"
                            placeholder="Descripción"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.descripcion" class="text-danger">
                            {{ $page.props.errors.descripcion }}
                        </div>                               
                    </b-form-group>
                    <!--<b-form-group id="input-group-4" label="Estado:" label-for="checkboxes">
                        <b-form-checkbox id="input-40" v-model="faseForm.estado" name="check-button" :disabled="accion == 'Mostrar'" switch>
                            Activo
                        </b-form-checkbox>
                        <div v-if="$page.props.errors.estado" class="text-danger">
                            {{ $page.props.errors.estado }}
                        </div>                    
                    </b-form-group>-->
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
    name: "admin.fases.mostrar",
    props: ["fase"],
    components: {
        AdminLayout
    },
    data() {
        return {
            accion: "",
            faseForm: {}
        };
    },
    created() {
        if (!this.fase || !this.fase.id) {
            this.accion = "Crear";
        } else {
            this.faseForm = {
                id: this.fase.id,
                descripcion: this.fase.descripcion,
                estado: this.fase.estado?true:false,
            };

            this.accion = "Mostrar";
        }
    },
    methods: {
        registrar() {
            this.$inertia.post(route("admin.fases.store"), this.faseForm);
        },
        actualizar() {
            this.$inertia.put(route("admin.fases.update", [this.fase.id]), this.faseForm);
        }
    }
};
</script>
