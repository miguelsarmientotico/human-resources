<template>
    <admin-layout>
        <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <ul>
                    <li v-for="insc in cola_inscripciones" :key="insc.id">
                        <p>Fecha: {{ insc.created_at }}</p>
                        <p><inertia-link :href="route('operador.revisar', {'inscripcion': insc.id})">id: {{ insc.id }}</inertia-link></p>
                        <p>estado: {{ insc.estado }}</p>
                    </li>
                </ul>
            </div>
        </div>
        </div>
    </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

    export default {
        props: ["cola_inscripciones"],
        components: {
            AdminLayout,
        },
    }
</script>

<style lang="scss" scoped>
</style>