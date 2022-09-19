<template>
    <admin-layout>
        <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <select v-model="modalidad" @change="getTotalInscritos">
                    <option v-for="p in modalidades_activas" :key="p.id" :value="p.id">{{ p.proceso + ' ' + p.fase + ' ' + p.anho }}</option>
                </select>
            </div>
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                Total de preinscritos en este proceso: {{ total_preinscritos}}
            </div>
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                REPARTIR:
                <ul>
                    <li v-for="(op, index) in operadores" :key="op.id">
                        Asignar a {{ op.firstname + ' ' + op.fathername }}: <input type="text" v-model="total_asignaciones[index]"/>
                    </li>
                </ul>
                <j-button>GUARDAR</j-button>
            </div>
        </div>
        </div>
    </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import JButton from "@/Jetstream/Button";

    export default {
        props: ["modalidades_activas", "operadores"],
        components: {
            AdminLayout,
            JButton
        },
        data() {
            return {
                modalidad: null,
                total_preinscritos: 0,
                total_asignaciones: null
            }
        },
        created () {
            if(this.modalidades_activas.length > 0){
                this.modalidad = this.modalidades_activas[0].id;
                this.getTotalInscritos();
            }
            this.total_asignaciones = Array(this.operadores.length).fill(0)
        },
        methods: {
            async getTotalInscritos() {
                if(this.modalidad == null){
                    return;
                }
                const response = await axios.get(`api/inscripciones/${this.modalidad}/total-preinscritos`);
                if(response.data){
                    this.total_preinscritos = response.data.total;
                }
                //console.log(response);
            }
        },
    }
</script>

<style lang="scss" scoped>
</style>