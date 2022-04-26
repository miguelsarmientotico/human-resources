<template>
    <div>
        <br>
        <b-card
            style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
            border-variant="secondary"
            :header="`Información de Datos Medicos y Clínicos`"
            header-bg-variant="secondary"
            header-text-variant="white"        
        >
        <b-row>
          <b-col>
            <b-form-group label="Examen médico:" 
              style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
              label-size="sm"
            >
              <b-form-input
                    size="sm"
                    autocomplete="off"
                    placeholder="Ingrese descripción y/o nombre del examen medico ha registrar"
                    class="input"
                    trim
              ></b-form-input>
            </b-form-group>
          </b-col>          
          <b-col>
            <b-form-group label="Fecha examén:" 
              style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
              label-size="sm"
            >
              <b-form-datepicker
                        size="sm"
                        class="mb-2 input"
                        placeholder="Fije fecha que realizó el examen medico"
                        :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                        trim
              >
              </b-form-datepicker>
            </b-form-group>
          </b-col>
        </b-row>
        <b-row>
          <b-col>
            <b-form-group label="Fecha inicio descanso:" 
              style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
              label-size="sm"
            >
              <b-form-datepicker
                size="sm"
                class="mb-2 input"
                placeholder="Fije dia que inicia el descanso medico"
                :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                trim
              >
              </b-form-datepicker>
            </b-form-group>
          </b-col>
          <b-col>
            <b-form-group label="Fecha fin descanso:" 
              style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
              label-size="sm"
            >
              <b-form-datepicker
                size="sm"
                class="mb-2 input"
                placeholder="Fije dia que finalice el descanso medico"
                :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                trim
              >
              </b-form-datepicker>
            </b-form-group>
          </b-col>
        </b-row>
        <b-row class="text-center">
          <b-col>
            <b-button @click="limpiar" variant="danger" squared>Limpiar</b-button>
          <b-button @click="registrar()" variant="success" squared  
          >
            Registrar
          </b-button>
          </b-col>
        </b-row>
        </b-card>
    </div>
</template>
<script>
export default {
    name: "tabs-datos-medicos",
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
