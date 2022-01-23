<template>
    <admin-layout>
        <div class="card">
            <div class="card-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('dashboard')">Inicio</inertia-link>
                    </li>
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('admin.conceptos.index')">Lista de Conceptos</inertia-link>
                    </li>
                    <li class="breadcrumb-item active">
                        {{ accion }} Conceptos
                    </li>
                </ol>
            </div>
            <div class="card-body">
                <b-form>
                    <b-form-group id="input-group-2" label="Nombre:" label-for="input-2">
                        <b-form-input
                            id="input-2"
                            v-model="conceptoForm.nombre"
                            placeholder="Nombre"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.nombre" class="text-danger">
                            {{ $page.props.errors.nombre }}
                        </div>                               
                    </b-form-group>
                    <!-- <b-form-group v-if="accion != 'Crear'"
                    id="input-group-2" label="Estado:" label-for="input-2">
                        
                        <b-form-select 
                            v-model="conceptoForm.estado" 
                            :options="estado_options"
                            :disabled="accion == 'Mostrar'"
                            >
                            <template #first>
                                <b-form-select-option disabled>-- Selecciones una opción --</b-form-select-option>
                            </template>
                        </b-form-select>
                                                       
                        <div v-if="$page.props.errors.estado" class="text-danger">
                            {{ $page.props.errors.estado }}
                        </div>                               
                    </b-form-group> -->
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
    name: "admin.conceptos.mostrar",
    props: ["concepto"],
    components: {
        AdminLayout
    },
    data() {
        return {
            accion: "",
            conceptoForm: {},
            estado_options:[
                { value: true, text: 'Activo' },
                { value: false, text: 'Inactivo' },],
        };
    },
    created() {
        if (!this.concepto || !this.concepto.id) {
            this.accion = "Crear";
        } else {
            this.conceptoForm = {
                id: this.concepto.id,
                nombre: this.concepto.nombre,
                estado: this.concepto.estado,
            };

            this.accion = "Mostrar";
        }
    },
    methods: {
        registrar() {
            this.$inertia.post(route("admin.conceptos.store"), this.conceptoForm);
        },
        actualizar() {
            this.$inertia.put(route("admin.conceptos.update", [this.concepto.id]), this.conceptoForm);
        }
    }
};
</script>
