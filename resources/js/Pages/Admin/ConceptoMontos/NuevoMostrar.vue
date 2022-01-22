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
                            :href="route('admin.concepto_montos.index')"
                            >Lista de Concepto Montos</inertia-link
                        >
                    </li>
                    <li class="breadcrumb-item active">
                        {{ accion }} Concepto monto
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
                            v-model="concepto_montoForm.proceso_id"
                            :options="proceso_options"
                            :disabled="accion == 'Mostrar'"
                        >
                            <template #first>
                                <b-form-select-option disabled
                                    >-- Selecciones una opción
                                    --</b-form-select-option
                                >
                            </template>
                        </b-form-select>
                        <div
                            v-if="$page.props.errors.proceso_id"
                            class="text-danger"
                        >
                            {{ $page.props.errors.proceso_id }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-2"
                        label="Tipo de postulante:"
                        label-for="input-2"
                    >
                        <b-form-select
                            id="input-2"
                            v-model="concepto_montoForm.tipo_postulante"
                            placeholder="Tipo de postulante"
                            :options="tipos_postulantes"
                            :disabled="accion == 'Mostrar'"
                            ><template #first>
                                <b-form-select-option disabled
                                    >-- Selecciones una opción
                                    --</b-form-select-option
                                >
                            </template></b-form-select
                        >
                        <div
                            v-if="$page.props.errors.tipo_postulante"
                            class="text-danger"
                        >
                            {{ $page.props.errors.tipo_postulante }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-2"
                        label="Tipo de colegio:"
                        label-for="input-2"
                    >
                        <b-form-select
                            id="input-2"
                            v-model="concepto_montoForm.tipo_colegio"
                            placeholder="Tipo de colegio"
                            :options="tipos_colegios"
                            :disabled="accion == 'Mostrar'"
                            ><template #first>
                                <b-form-select-option disabled
                                    >-- Selecciones una opción
                                    --</b-form-select-option
                                >
                            </template></b-form-select
                        >
                        <div
                            v-if="$page.props.errors.tipo_colegio"
                            class="text-danger"
                        >
                            {{ $page.props.errors.tipo_colegio }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-2"
                        label="Concepto:"
                        label-for="input-2"
                    >
                        <b-form-select
                            v-model="concepto_montoForm.concepto_id"
                            :options="concepto_options"
                            :disabled="accion == 'Mostrar'"
                        >
                            <template #first>
                                <b-form-select-option disabled
                                    >-- Selecciones una opción
                                    --</b-form-select-option
                                >
                            </template>
                        </b-form-select>
                        <div
                            v-if="$page.props.errors.concepto_id"
                            class="text-danger"
                        >
                            {{ $page.props.errors.concepto_id }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-3"
                        label="Concepto de Caja:"
                        label-for="input-3"
                    >
                        <b-form-select
                            v-model="concepto_montoForm.concepto_caja_id"
                            :options="concepto_caja_options"
                            :disabled="accion == 'Mostrar'"
                        >
                            <template #first>
                                <b-form-select-option disabled
                                    >-- Selecciones una opción
                                    --</b-form-select-option
                                >
                            </template>
                        </b-form-select>
                        <div
                            v-if="$page.props.errors.concepto_caja_id"
                            class="text-danger"
                        >
                            {{ $page.props.errors.concepto_caja_id }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-2"
                        label="Monto:"
                        label-for="input-2"
                    >
                        <b-form-input
                            id="input-2"
                            v-model="concepto_montoForm.monto"
                            placeholder="Monto"
                            autocomplete="off"
                            
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div
                            v-if="$page.props.errors.monto"
                            class="text-danger"
                        >
                            {{ $page.props.errors.monto }}
                        </div>
                    </b-form-group>
                    <!-- <b-form-group v-if="accion != 'Crear'"
                    id="input-group-2" label="Estado:" label-for="input-2">
                        
                        <b-form-select 
                            v-model="concepto_montoForm.estado" 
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
    name: "admin.concepto_montos.mostrar",
    props: ["concepto_monto", "procesos", "conceptos","tipos_extraordinario","conceptos_caja"],
    components: {
        AdminLayout
    },
    data() {
        return {
            accion: "",
            concepto_montoForm: {},
            proceso_options: this.procesos,
            concepto_options: this.conceptos,
            concepto_caja_options: this.conceptos_caja,
            estado_options: [
                { value: true, text: "Activo" },
                { value: false, text: "Inactivo" }
            ],
            tipos_postulantes: [
                { value: 0, text: "Ceprunsa" },
                { value: 1, text: "Ordinario" }
            ],
            tipos_colegios: [
                { value: 1, text: "Nacional" },
                { value: 2, text: "Parroquial" },
                { value: 3, text: "Particular" }
            ]
        };
    },
    created() {
        this.tipos_postulantes=this.tipos_postulantes.concat(this.tipos_extraordinario);
        if (!this.concepto_monto || !this.concepto_monto.id) {
            this.accion = "Crear";
        } else {
            this.concepto_montoForm = {
                id: this.concepto_monto.id,
                proceso_id: this.concepto_monto.proceso_id,
                tipo_postulante: this.concepto_monto.tipo_postulante,
                tipo_colegio: this.concepto_monto.tipo_colegio,
                concepto_id: this.concepto_monto.concepto_id,
                concepto_caja_id: this.concepto_monto.concepto_caja_id,
                monto: this.concepto_monto.monto,
                estado: this.concepto_monto.estado
            };

            this.accion = "Mostrar";
        }
    },
    methods: {
        registrar() {
            this.$inertia.post(
                route("admin.concepto_montos.store"),
                this.concepto_montoForm
            );
        },
        actualizar() {
            this.$inertia.put(
                route("admin.concepto_montos.update", [this.concepto_monto.id]),
                this.concepto_montoForm
            );
        }
    }
};
</script>
