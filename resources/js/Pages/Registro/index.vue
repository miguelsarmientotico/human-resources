<template>
    <div>
        <!-- Botones de navegación entre tabs -->
        <button @click="cambiarTab('datosPersonales')">Datos Personales</button>
        <button @click="cambiarTab('documentosIdentidad')">Documentos Identidad</button>
        <!-- Otros botones según sea necesario -->
        <DatosPersonales v-if="currentTab === 'datosPersonales'" />
        <DocumentosIdentidad v-if="currentTab === 'documentosIdentidad'" />
        <!-- Otros tabs según sea necesario -->

    </div>
</template>
  
<script>
import DatosPersonales from './../../Components/Registro/DatosPersonales.vue';
import DocumentosIdentidad from './../../Components/Registro/DocumentosIdentidad.vue';

export default {
    components: {
        DatosPersonales,
        DocumentosIdentidad,
    },
    data(){
        return {
            currentTab : 'datosPersonales'
        };
    },
    methods: {
        cambiarTab (tab) {
            console.log(tab);
            this.currentTab = tab;
        },
    },
};
</script>