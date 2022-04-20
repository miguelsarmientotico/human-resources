<template>
    <div>
        <b-card
            style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
            border-variant="secondary"
            :header="`Datos de Vacunación COVID-19`"
            header-bg-variant="secondary"
            header-text-variant="white">
            <h5 style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
             variant="secondary">Primera Dosis</h5>
            <b-row>
              <b-col cols="4">
                <b-form-group
                  label="Fecha de vacunación:"
                  class="label"
                  label-size="sm"
                >
                  <b-form-datepicker
                    size="sm"
                    class="mb-2 input"
                    placeholder="Seleccione fecha"
                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                    trim
                    >
                    </b-form-datepicker>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group
                  label="Lugar de vacunación:"
                  class="label"
                  label-size="sm"
                >
                  <b-form-input
                    size="sm"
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
            <h5 style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
             variant="secondary">Segunda Dosis</h5>
              <b-row>
                <b-col cols="4">
                <b-form-group
                  label="Fecha de vacunación:"
                  class="label"
                  label-size="sm"
                >
                  <b-form-datepicker
                    size="sm"
                    class="mb-2 input"
                    placeholder="Seleccione fecha"
                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                    trim
                    >
                    </b-form-datepicker>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group
                  label="Lugar de vacunación:"
                  class="label"
                  label-size="sm"
                >
                  <b-form-input
                    class="input"
                    size="sm"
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
            <h5 style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
             variant="secondary">Tercera Dosis</h5>
              <b-row>
                <b-col cols="4">
                <b-form-group
                  label="Fecha de vacunación:"
                  class="label"
                  label-size="sm"
                >
                  <b-form-datepicker
                    size="sm"
                    class="mb-2 input"
                    placeholder="Seleccione fecha"
                    :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                    trim
                    >
                    </b-form-datepicker>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group
                  label="Lugar de vacunación:"
                  class="label"
                  label-size="sm"
                >
                  <b-form-input
                    class="input"
                    size="sm"
                    placeholder="Ingrese el lugar de vacunación"
                    autocomplete="off"
                    required
                    trim
                  >
                  </b-form-input>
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
    }
  },
  methods: {
    verNombreArchivo(event) {
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.files.status_doc =  true;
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