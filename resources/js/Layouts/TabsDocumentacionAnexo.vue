<template>
    <div>
      <!-- 123 -->
      <b-container>
        <b-card
          style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
          border-variant="secondary"
          :header="`Documentación y/o Anexos del Trabajador`"
          header-bg-variant="secondary"
          header-text-variant="white"
        >
        </b-card>
      </b-container>
    </div>
</template>
<script>
export default {
    name: "tabs-documentacion-anexo",
    props: {
    },
    data() {
    },
    created(){
    },
    computed: {
    },
    watch: {
    },
    methods:{
    }
}
</script>
<style scoped>
/* estilo label */
  .label {
    color: #74788D;
    font-size: 14px;
    font-family: "Poppins", "Arial", "Helvetica Neue", sans-serif;
  }
  .input{
    border: #74788D solid 1px;
  }
</style>
