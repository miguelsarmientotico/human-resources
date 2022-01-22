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
                        <inertia-link :href="route('admin.universidades.index')"
                            >Lista de universidades</inertia-link
                        >
                    </li>
                    <li class="breadcrumb-item active">{{ accion }} universidad</li>
                </ol>
            </div>
            <div class="card-body">
                <b-form>
                    <b-form-group
                        id="input-group-1"
                        label="Nombre:"
                        label-for="input-1"
                    >
                        <b-form-input
                            id="input-1"
                            v-model="form.nombre"
                            placeholder="Nombre"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div
                            v-if="$page.props.errors.nombre"
                            class="text-danger"
                        >
                            {{ $page.props.errors.nombre }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-7"
                        label="Fecha creacion:"
                        label-for="input-7"
                    >
                        <b-form-input
                            id="input-7"
                            v-model="form.fecha_creacion"
                            placeholder="Fecha de creacion"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div
                            v-if="$page.props.errors.fecha_creacion"
                            class="text-danger"
                        >
                            {{ $page.props.errors.fecha_creacion }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-2"
                        label="Tipo:"
                        label-for="input-2"
                    >
                        <b-form-select 
                            v-model="form.tipo"
                            :options="tipos" 
                            :disabled="accion == 'Mostrar'"
                        >
                            <template v-slot:first>
                                <option :value="null" disabled>Seleccione...</option>
                            </template>
                        </b-form-select>
                        <div v-if="$page.props.errors.tipo" class="text-danger">
                            {{ $page.props.errors.tipo }}
                        </div>
                    </b-form-group>
                    <b-form-group id="input-group-2" label-for="checkboxes">
                        <b-form-checkbox id="input-42" v-model="form.licenciada" name="check-button" :disabled="accion == 'Mostrar'" switch>
                            Licenciada
                        </b-form-checkbox>
                        <div v-if="$page.props.errors.licenciada" class="text-danger">
                            {{ $page.props.errors.licenciada }}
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
    name: "admin.universidades.mostrar",
    props: ["universidad"],
    components: {
        AdminLayout
    },
    data() {
        return {
            accion: "",
            form: this.universidad,
            tipos: [
                { value: 1, text: "Nacional" },
                { value: 2, text: "Parroquial" },
                { value: 3, text: "Particular" },
            ],
            page_created: true,
            licenciada: false,
        };
    },
    created() {
        if (!this.universidad.id) {
            this.accion = "Crear";
            this.page_created = false;
        } else {
            this.completeData(this.universidad);
            this.accion = "Mostrar";
        }
    },
    methods: {
        completeData(data){
            this.form.nombre = data.nombre;
            this.form.fecha_creacion = data.fecha_creacion;
            this.form.tipo = data.tipo;
            this.form.licenciada = data.licenciada;
        },
        registrar() {
            this.$inertia.post(route("admin.universidades.store"), this.form);
        },
        actualizar() {
            this.$inertia.put(
                route("admin.universidades.update", [this.universidad.id]),
                this.form
            );
        },
        
    }
};
</script>
