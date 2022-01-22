<template>
    <admin-layout>
        <div class="card">
            <div class="card-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('dashboard')">Inicio</inertia-link>
                    </li>
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('admin.ubigeos.index')">Lista de ubigeos</inertia-link>
                    </li>
                    <li class="breadcrumb-item active">
                        {{ accion }} ubigeo
                    </li>
                </ol>
            </div>
            <div class="card-body">
                <b-form>
                    <b-form-group id="input-group-2" label="Descripcion:" label-for="input-2">
                        <b-form-input
                            id="input-2"
                            v-model="form.description"
                            placeholder="descripcion del ubigeo"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.description" class="text-danger">
                            {{ $page.props.errors.description }}
                        </div>                               
                    </b-form-group>
                    <b-form-group id="input-group-3" label="Pais:" label-for="input-3">
                        <b-form-input
                            id="input-3"
                            v-model="form.pais"
                            placeholder="pais"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.pais" class="text-danger">
                            {{ $page.props.errors.pais }}
                        </div>                               
                    </b-form-group>
                    <b-form-group id="input-group-4" label="Departamento:" label-for="input-4">
                        <b-form-input
                            id="input-4"
                            v-model="form.dpto"
                            placeholder="departamento"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.dpto" class="text-danger">
                            {{ $page.props.errors.dpto }}
                        </div>                               
                    </b-form-group>
                    <b-form-group id="input-group-5" label="Provincia:" label-for="input-5">
                        <b-form-input
                            id="input-5"
                            v-model="form.prov"
                            placeholder="provincia"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.prov" class="text-danger">
                            {{ $page.props.errors.prov }}
                        </div>                               
                    </b-form-group>
                    <b-form-group id="input-group-5" label="Distrito:" label-for="input-5">
                        <b-form-input
                            id="input-5"
                            v-model="form.dist"
                            placeholder="distrito"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.dist" class="text-danger">
                            {{ $page.props.errors.dist }}
                        </div>                               
                    </b-form-group>

                    <b-form-group id="input-group-5" label="Ubigeo:" label-for="input-5">
                        <b-form-input
                            id="input-5"
                            v-model="form.ubi"
                            placeholder="ubigeo"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.ubi" class="text-danger">
                            {{ $page.props.errors.ubi }}
                        </div>                               
                    </b-form-group>

                    <b-form-group
                        id="input-group-3"
                        label="Flag upda:"
                        label-for="checkboxes"
                    >
                        <b-form-checkbox
                            id="input-40"
                            v-model="form.flag_upda"
                            name="check-button"
                            :disabled="accion == 'Mostrar'"
                            switch
                        >
                            Activo
                        </b-form-checkbox>
                        <div
                            v-if="$page.props.errors.flag_upda"
                            class="text-danger"
                        >
                            {{ $page.props.errors.flag_upda }}
                        </div>
                        {{ form.flag_upda }}
                    </b-form-group>
                    <!--<b-form-group id="input-group-6" label="Flag upda:" label-for="input-6">
                        <b-form-input
                            id="input-6"
                            v-model="form.flag_upda"
                            placeholder="flag upda"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.flag_upda" class="text-danger">
                            {{ $page.props.errors.flag_upda }}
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
    name: "ubigeos.mostrar",
    props: ["ubigeo"],
    components: {
        AdminLayout
    },
    data() {
        return {
            accion: "",
            form: {}
        };
    },
    created() {
        if (!this.ubigeo || !this.ubigeo.id) {
            this.accion = "Crear";
        } else {
            this.form = {
                id: this.ubigeo.id,
                pais: this.ubigeo.pais,
                dpto: this.ubigeo.dpto,
                prov: this.ubigeo.prov,
                dist: this.ubigeo.dist,
                description: this.ubigeo.description,
                flag_upda: this.ubigeo.flag_upda? true: false,
                ubi: this.ubigeo.ubigeo,
            };

            this.accion = "Mostrar";
        }
    },
    methods: {
        registrar() {
            this.$inertia.post(route("admin.ubigeos.store"), this.form);
        },
        actualizar() {
            this.$inertia.put(route("admin.ubigeos.update", [this.ubigeo.id]), this.form);
        }
    }
};
</script>
