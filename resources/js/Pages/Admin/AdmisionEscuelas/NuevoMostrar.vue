<template>
    <admin-layout>
        <div class="card">
            <div class="card-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('dashboard')">Inicio</inertia-link>
                    </li>
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('admin.admision_escuelas.index')">Lista de Admision-Escuelas</inertia-link>
                    </li>
                    <li class="breadcrumb-item active">
                        {{ accion }} Admision-Escuela
                    </li>
                </ol>
            </div>
            <div class="card-body">
                <b-form>
                    <fieldset class="mb-3">
				        <legend align="left">Información académica: </legend>
                        <b-row>
                            <b-col cols="2">
                                <b-form-group
                                    id="input-group-1"
                                    label="Código:"
                                    label-for="input-1"
                                >
                                    <b-form-input
                                        id="input-1"
                                        v-model="escuela.nues"
                                        disabled
                                    ></b-form-input>                        
                                </b-form-group>
                            </b-col>
                            <b-col cols="4">
                                <b-form-group id="input-group-2" label="Área:" label-for="input-2">
                                    <b-form-select id="input-2" v-model="escuela.area" disabled>                                       
                                        <option value="1">CIENCIAS BIOMEDICAS</option>
                                        <option value="2">CIENCIAS FISICAS E INGENIERIAS</option>
                                        <option value="3">CIENCIAS SOCIALES</option>
                                    </b-form-select>                               
                                </b-form-group>
                            </b-col>
                            <b-col cols="6">
                                <b-form-group
                                    id="input-group-3"
                                    label="Escuela:"
                                    label-for="input-3"
                                >
                                    <b-form-input
                                        id="input-3"
                                        v-model="escuela.nesc"                       
                                        readonly
                                    ></b-form-input>                        
                                </b-form-group> 
                            </b-col>                                          
                        </b-row>
                    </fieldset> 
                    <fieldset>
				        <legend align="left">Información admisión: </legend>
                        <b-row>
                            <b-col cols="4">
                                <b-form-group id="input-group-4" label="Admisión área:" label-for="input-4">
                                    <b-form-select
                                        id="input-4"
                                        v-model="admision_escuela_form.admision_area"
                                        :disabled="accion == 'Mostrar'"
                                        >
                                        <template v-slot:first>
                                            <option :value="null" disabled>Seleccione...</option>
                                        </template>
                                        <option value="1">Biomédicas</option>
                                        <option value="2">Ingenierías</option>
                                        <option value="3">Sociales</option>
                                    </b-form-select>
                                    <div v-if="$page.props.errors.admision_area" class="text-danger">
                                        {{ $page.props.errors.admision_area }}
                                    </div> 
                                </b-form-group>
                            </b-col>
                            <b-col cols="3" offset-lg="1">
                                <b-form-group id="input-group-5" label="Es carrera de suficiencia:" label-for="input-5">
                                    <b-form-checkbox id="input-5" v-model="admision_escuela_form.estado_suficiencia" name="check-button" :disabled="accion == 'Mostrar'" switch>
                                    </b-form-checkbox>
                                    <div v-if="$page.props.errors.estado_suficiencia" class="text-danger">
                                        {{ $page.props.errors.estado_suficiencia }}
                                    </div>                    
                                </b-form-group>
                            </b-col>
                            <b-col cols="3" offset-lg="1">
                                <b-form-group id="input-group-6" label="Tiene especialidades:" label-for="input-6">
                                    <b-form-checkbox id="input-6" v-model="admision_escuela_form.estado_especialidad" name="check-button" :disabled="accion == 'Mostrar'" switch>
                                    </b-form-checkbox>
                                    <div v-if="$page.props.errors.estado_especialidad" class="text-danger">
                                        {{ $page.props.errors.estado_especialidad }}
                                    </div>                    
                                </b-form-group>
                            </b-col>
                        </b-row>
                    </fieldset>                                  
                </b-form>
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
            </div>
        </div>
    </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
    name: "admin.admision_escuela.mostrar",
    props: ["escuela", "admision_escuela"],
    components: {
        AdminLayout
    },
    data() {
        return {
            accion: "",
            admision_escuela_form: {
                nues: this.escuela.nues,
                admision_area: null,
                estado_suficiencia: false,
                estado_especialidad: false,             
            }
        };
    },
    created() {
        if (!this.admision_escuela || !this.admision_escuela.id) {
            this.accion = "Crear";
        } else {
            this.admision_escuela_form = {
                id: this.admision_escuela.id,              
                admision_area: this.admision_escuela.admision_area,
                estado_suficiencia: this.admision_escuela.estado_suficiencia,
                estado_especialidad: this.admision_escuela.estado_especialidad,
            };

            this.accion = "Mostrar";
        }
    },
    methods: {
        registrar() {
            this.$inertia.post(route("admin.admision_escuelas.store"), this.admision_escuela_form);
        },
        actualizar() {
            this.$inertia.put(route("admin.admision_escuelas.update", [this.admision_escuela_form.id]), this.admision_escuela_form);
        }
    },   
};
</script>
<style scoped>
fieldset {
	border-radius: 4px;
	border: 1px solid #ddd;
	background-color: #fff;
	padding: 15px;
	height: auto;
}

legend {
	background-color: #fff;
	border: 1px solid #ddd;
	border-radius: 4px;
	font-size: 16px;
	font-weight: 600;
	padding: 3px 5px 3px 7px;
	width: auto;
}
</style>