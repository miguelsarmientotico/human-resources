<template>
    <admin-layout>
        <nav aria-label="breadcrumb" class="breadcrumb d-flex justify-content-between" >
            <ol class="breadcrumb">
                <li class="breadcrumb-item ml-auto">                    
                    <inertia-link :href="route('admin.dashboard')" v-if="$permissions.can([{ name: 'Listar Inicio' }])">Inicio</inertia-link>
                </li>
                <li class="breadcrumb-item active">{{ accion }} configuración</li>
            </ol>
        </nav> 
        <div class="card">
            <div class="card-header d-flex align-items-center">                
                <span class="font-weight-bold">{{ accion }} configuración</span>
            </div>
            <div class="card-body">
                <b-form>
                    
                    <b-row  align-v="center" style="margin-bottom:10px">
                        <b-col class="text-right" md="4">
                            <b>Tiempo mínimo entre marcaciones (minutos):</b> 
                        </b-col>
                        <b-col sm="6" >
                            <b-form-input
                                id="input-3"
                                type="number"
                                v-model="formData.min_entre_marcaciones"
                                placeholder="Número de Libro"
                                autocomplete="off"
                                :readonly="accion == 'Mostrar'"
                            ></b-form-input>
                            <div v-if="$page.props.errors.min_entre_marcaciones" class="text-danger">
                                {{ $page.props.errors.min_entre_marcaciones[0] }}
                            </div>
                        </b-col>
                    </b-row>
                    
                    <b-button
                        v-if="accion == 'Mostrar' && $permissions.can([{ name: 'Editar Configuración_Control' }])"
                        @click="accion = 'Editar'"
                        variant="warning"
                    >
                        Editar
                    </b-button>
                    <b-button
                        v-else-if="accion == 'Editar' && $permissions.can([{ name: 'Editar Configuración_Control' }])"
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

const axios = require("axios");

export default {
    name: "configuracion_control.show",
    props: ["configuracion"],
    components: {
        AdminLayout,
    },
    remember: 'formData',
    data() {
        return {
            accion: "Mostrar",
            formData: this.configuracion,
        };
    },
    created() {

    },
    methods: {
        actualizar() {
            axios.post(route("control.configuracion_control.update"), this.formData).then((resp) => {
                if (!resp.data.error) {   
                    this.makeToast('success', true, 'Configuración fue actualizada con éxito');
                    this.accion = "Mostrar";
                }
                else {                
                    this.makeToast('danger', true, 'No se pudo actualizar la Configuración');     
                }
            })
            .catch(error => {
                this.makeToast('danger', true, 'No se pudo actualizar la Configuración');
            });
        },
        makeToast(variant = null, append = false, mensaje) {
            this.$bvToast.toast(mensaje, {
                title: `Actualizar Configuración`,
                toaster: 'b-toaster-bottom-right',
                solid: true,
                variant: variant,
                appendToast: append
            })
        },
        
    },
};
</script>
<style scoped>
    .breadcrumb li a {
        color: blue;
    }
    .breadcrumb {
        margin-bottom: 0;
        background-color: white;
    }
</style> 
