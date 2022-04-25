<template>
    <div>
        <br>
        <b-card
            style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
            border-variant="secondary"
            :header="`Información de Vacuna`"
            header-bg-variant="secondary"
            header-text-variant="white">
              <div 
              v-for="(applicant, counter) in applicants"
              v-bind:key="counter">
                <b-row>
                  <b-col>
                    <label for="duration" style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
                    variant="secondary">{{counter+1}}° Dosis:</label>
                  </b-col>
                  <b-col class="text-right">
                    <b-button style="background-color:white; border-color:white" @click="deleteVacuna(counter)" size="sm">
                      <b-icon icon="x-circle" size="lg" variant="danger"></b-icon>
                    </b-button>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col cols="3">
                    <b-form-group label-size="sm" label="Tipo de Vacuna:" class="label">
                      <b-form-select
                      size="sm"
                      v-model="vacunaForm.tipo_vacuna_id"
                      class="input mt-0"
                      :options="optionVacuna"
                      trim
                      >
                      <template v-slot:first>
                        <option :value="null" disabled>Seleccione vacuna</option>
                      </template>
                      </b-form-select>
                    </b-form-group>
                  </b-col>
                

                  <b-col cols="3">
                    <b-form-group
                      label="Fecha de vacunación:"
                      class="label"
                      label-size="sm"
                    >
                      <b-form-datepicker
                        v-model="vacunaForm.fecha_vacuna"
                        size="sm"
                        class="mb-2 input"
                        placeholder="Seleccione fecha"
                        :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                        trim
                        >
                        </b-form-datepicker>
                    </b-form-group>
                  </b-col>
                  <b-col cols="6">
                    <b-form-group
                      label="Fabricante - #Lote:"
                      class="label"
                      label-size="sm"
                    >
                      <b-form-input
                        v-model="vacunaForm.fabricante_lote"
                        size="sm"
                        class="input"
                        placeholder="Ingrese el fabricante y el número de lote"
                        autocomplete="off"
                        required
                        trim
                      >
                      </b-form-input>
                    </b-form-group>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col>
                    <b-form-group
                      label="Lugar de vacunación:"
                      class="label"
                      label-size="sm"
                    >
                      <b-form-input
                        size="sm"
                        v-model="vacunaForm.lugar_direccion"
                        class="input"
                        placeholder="Ingrese el lugar de vacunación"
                        autocomplete="off"
                        required
                        trim
                      >
                      </b-form-input>
                    </b-form-group>
                  </b-col>
                </b-row>
                <hr>
              </div>
            <b-button size="sm" variant="success" @click="addVacuna" class="text-center">(+) Añadir Dosis</b-button>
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
  name: "tabs-vacunaciones",
  data() {
    return {
      files: {
        status_doc: null,
        file_doc: null,
      },
      applicants:[
        {
          previous: '',
          expiration:''
        }
      ],
      optionVacuna: [
          { value: 1, text: 'COVID-19' },
      ],
      vacunaForm: {
        persona_id: 1,
        tipo_vacuna_id: null,
        numero_dosis: "1",
        fecha_vacuna: null,
        fabricante_lote: null,
        lugar_direccion: null,        
      },
    }
  },
  methods: {
    verNombreArchivo(event) {
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.files.status_doc =  true;
    },
    addVacuna(){
      this.applicants.push({
        previous:'',
        expiration: ''
      })
    },
    deleteVacuna(counter){
      this.applicants.splice(counter,1);
    },
    limpiar(){  
    },
    registrar(){
      axios
        .post(("escalafon/registrar-vacunas"), this.vacunaForm)
        .then(response => {
          if(response.data.status){
            console.log("Se registro la vacuna correctamente");
            this.show_mensaje(response.data.mensaje, response.data.status);
          }
        })
        .catch((error) => {
          console.log("Error:" + error);
        })
    },    
    show_mensaje(mensaje, status) {
      const h = this.$createElement;
      const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [mensaje]);
      const vNodesTitle = h(
        "div",
        { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
        [h("strong", { class: "mr-2" }, "Mensaje:")]
      );
      this.$bvToast.toast([vNodesMsg], {
        title: [vNodesTitle],
        solid: true,
        variant: status ? "success" : "danger",
      });
    },
  },
};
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