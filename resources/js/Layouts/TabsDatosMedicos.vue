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
                    v-model="infoMedicaForm.descripcion_examen"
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
          <b-col cols="4">
            <b-form-group label="Fecha inicial descanso medico:" 
              style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
              label-size="sm"
            >
              <b-form-datepicker
                size="sm"
                class="mb-2 input"
                placeholder="Fije fecha inicio"
                :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                trim
              >
              </b-form-datepicker>
            </b-form-group>
          </b-col>
          <b-col cols="4">
            <b-form-group label="Fecha final descanso medico:" 
              style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
              label-size="sm"
            >
              <b-form-datepicker
                size="sm"
                class="mb-2 input"
                placeholder="Fije fecha fin"
                :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                trim
              >
              </b-form-datepicker>
            </b-form-group>
          </b-col>
          <b-col cols="4">
            <b-form-group label="Horas descanso:" 
              style="color: #74788D; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif; font-size: 14px;"
              label-size="sm"
            >
              <b-form-input
                    size="sm"
                    autocomplete="off"
                    placeholder="Ingrese las horas del descanso medico"
                    class="input"
                    @keypress="isNumber($event)"
                    trim
              ></b-form-input>
            </b-form-group>
          </b-col>
        </b-row>
        <b-row>
              <b-card-body class="text-center tw-justify-items-center">
                <div
                  class="border border-secondary rounded text-secondary p-3"
                  style="border-width: 3px !important"
                >
                  <div class="w-8 border-r px-1">
                    <div class="container">
                      <div class="m-2" v-if="files.status_doc == null || files.status_doc == false">
                        Ningún archivo seleccionado
                      </div>
                      <div v-else class="m-2">
                        <b>Archivo cargado:</b> {{ files.file_doc.name }}
                      </div>
                      <div
                        class="text-center text-light rounded container"
                        style="background-color: #113b66 !important;"
                      >
                        <label>
                          <span
                            v-if="files.status_doc == null || files.status_doc == false"
                            >Click para subir archivo
                          </span>
                          <span v-else>Click para cambiar archivo</span>
                          <input
                            @change="verNombreArchivo($event)"
                            type="file"
                            class="sr-only"
                          />
                        </label>
                        </div>
                    </div>
                  </div>
                </div>
              </b-card-body>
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
    data() {
      return {
          files: {
            status_doc: null,
            file_doc: null,
          },
          infoMedicaForm:{
            persona_id: 1,
            descripcion_examen: null,
            fecha_examen: null,
            fecha_inicio_descanso: null,
            fecha_fin_descanso: null,
            horas_descanso: null,
          }
      }
    },
    methods:{
      limpiar(){
        
      },
      isNumber (event) {
        if (!/^[0-9]+$/.test(event.key) || event.key === '.') return event.preventDefault();
      },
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
