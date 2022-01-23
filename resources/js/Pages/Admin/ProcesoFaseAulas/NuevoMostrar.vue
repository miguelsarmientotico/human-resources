<template>
    <admin-layout>
        <div class="card">
            <div class="card-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('dashboard')">Inicio</inertia-link>
                    </li>
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('admin.proceso_fase_aulas.index')">Lista de Modalidades por aula</inertia-link>
                    </li>
                    <li class="breadcrumb-item active">
                        {{ accion }} Modalidades por aula
                    </li>
                </ol>
            </div>
            <div class="card-body">
                <b-form>
                    <b-form-group id="input-group-2" label="Modalidad:" label-for="input-2">
                        <b-form-select 
                            v-model="proceso_faseForm.proceso_fase_id"
                            :options="modalidades" 
                            size="sm" 
                            :disabled="accion == 'Mostrar'"
                        >
                            <template v-slot:first>
                                <option :value="null" disabled>Seleccione...</option>
                            </template>
                        </b-form-select>
                        <div v-if="$page.props.errors.proceso_fase_id" class="text-danger">
                            {{ $page.props.errors.proceso_fase_id }}
                        </div>                               
                    </b-form-group>
                    <b-form-group id="input-group-3" label="Area:" label-for="input-3">
                        <b-form-select 
                            v-model="proceso_faseForm.area_id"
                            :options="areas" 
                            size="sm" 
                            :disabled="accion == 'Mostrar'"
                        >
                            <template v-slot:first>
                                <option :value="null" disabled>Seleccione...</option>
                            </template>
                        </b-form-select>
                        <div v-if="$page.props.errors.area_id" class="text-danger">
                            {{ $page.props.errors.area_id}}
                        </div>                               
                    </b-form-group>
                    <b-form-group id="input-group-4" label="Turno:" label-for="input-4">
                        <b-form-select 
                            v-model="proceso_faseForm.turno_id"
                            :options="turnos" 
                            size="sm" 
                            :disabled="accion == 'Mostrar'"
                        >
                            <template v-slot:first>
                                <option :value="null" disabled>Seleccione...</option>
                            </template>
                        </b-form-select>
                        <div v-if="$page.props.errors.turno_id" class="text-danger">
                            {{ $page.props.errors.turno_id }}
                        </div>                               
                    </b-form-group>
                    <b-form-group id="input-group-5" label="Aula:" label-for="input-5">
                        <b-form-select 
                            v-model="proceso_faseForm.aula_id"
                            :options="aulas" 
                            size="sm" 
                            :disabled="accion == 'Mostrar'"
                        >
                            <template v-slot:first>
                                <option :value="null" disabled>Seleccione...</option>
                            </template>
                        </b-form-select>
                        <div v-if="$page.props.errors.aula_id" class="text-danger">
                            {{ $page.props.errors.aula_id }}
                        </div>                               
                    </b-form-group>
                    <b-form-group id="input-group-6" label="Capacidad Máxima:" label-for="input-6">
                        <b-form-input
                            id="input-6"
                            v-model="proceso_faseForm.capacidad_maxima"
                            placeholder="Capacidad Máxima"
                            autocomplete="off"
                            type="number"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.capacidad_maxima" class="text-danger">
                            {{ $page.props.errors.capacidad_maxima }}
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
    name: "admin.proceso_fase_aulas.mostrar",
    props: ["proceso_fase_aula", "modalidades", "aulas","turnos","areas"],
    components: {
        AdminLayout
    },
    data() {
        return {
            accion: "",
            proceso_faseForm: {
                proceso_fase_id: null,
                aula_id: null,
                area_id: null,
                turno_id: null,
                capacidad: 0,
                capacidad_maxima: "",
            }
        };
    },
    created() {
        if (!this.proceso_fase_aula || !this.proceso_fase_aula.id) {
            this.accion = "Crear";
        } else {
            this.proceso_faseForm = {
                id: this.proceso_fase_aula.id,
                proceso_fase_id: this.proceso_fase_aula.proceso_fase_id,
                aula_id: this.proceso_fase_aula.aula_id,
                turno_id: this.proceso_fase_aula.turno_id,
                area_id: this.proceso_fase_aula.area_id,
                capacidad: this.proceso_fase_aula.capacidad,
                capacidad_maxima: this.proceso_fase_aula.capacidad_maxima,
            };

            this.accion = "Mostrar";
        }
    },
    methods: {
        registrar() {
            console.log("registrar",this.proceso_faseForm)
            this.$inertia.post(route("admin.proceso_fase_aulas.store"), this.proceso_faseForm);
        },
        actualizar() {
            this.$inertia.put(route("admin.proceso_fase_aulas.update", [this.proceso_fase_aula.id]), this.proceso_faseForm);
        }
    },
};
</script>
