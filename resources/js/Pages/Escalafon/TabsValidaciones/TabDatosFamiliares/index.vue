<template>
  <validacion-layout :info_validaciones="info_validaciones">
    <div class="card">
      <div class="card-header">
        <b-row>
          <b-col>
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <inertia-link :href="route('escalafon.dependencias.index')"
                  >Inicio</inertia-link
                >
              </li>
              <li class="breadcrumb-item">
                <inertia-link :href="route('escalafon.dependencias.index')"
                  >Lista de Dependencias</inertia-link
                >
              </li>
              <li class="breadcrumb-item active">{{ accion }} Dependencia</li>
            </ol>
          </b-col>
        </b-row>
        <b-row>
          <b-col cols="auto" class="p-3 mr-auto">
            <b-button variant="warning" v-b-modal.modal-observacion>
              Observacion <b-icon icon="plus-circle"></b-icon>
            </b-button>
            <b-modal
              id="modal-observacion"
              size="xl"
              centered
              title="Observaciones"
              @ok="cambiar_observacion"
            >
              <p class="my-4">
                <b-form-textarea
                  id="textarea"
                  v-model="tempObservacion.observacion"
                  placeholder="Descripcion de la Obsernacion..."
                  rows="3"
                  max-rows="6"
                ></b-form-textarea>
              </p>
            </b-modal>
          </b-col>
          <b-col cols="auto" class="p-3">
            <inertia-link :href="route('escalafon.validaciones.index')">
              <b-button variant="success">Salir</b-button>
            </inertia-link>
          </b-col>
        </b-row>
      </div>
    </div>

    <div class="card">
      <b-row>
        <b-col>
          <b-row class="text-center">
            <b-col>
              <span class="p-2 text-white d-block bg-dark">Informacion del Familiar</span>
            </b-col>
          </b-row>

          <div class="card-header" role="tablist">
            <b-card
              no-body
              class="mb-1"
              v-for="(listFamilias, index) in listFamilias"
              :key="index"
            >
              <b-card-header header-tag="header" class="p-1" role="tab">
                <b-button block v-b-toggle="'accordion-' + index" variant="info">
                  hijo {{ index + 1 }}
                </b-button>
              </b-card-header>
              <b-collapse
                :id="'accordion-' + index"
                visible
                accordion="my-accordion"
                role="tabpanel"
              >
                <b-card-body>
                  <b-row>
                    <b-col>
                      <b-form-group
                        id="input-group-7"
                        label="Nombres:"
                        label-for="input-7"
                        :state="validar_nombre"
                        class="label"
                        invalid-feedback="Debe ingresar el nombre"
                      >
                        <b-form-input
                          id="input-7"
                          class="input"
                          v-model="listFamilias.nombres"
                          placeholder="Ingrese nombre"
                          autocomplete="off"
                          :readonly="accion == 'Mostrar'"
                          @keypress="isText($event)"
                          :formatter="formatter"
                          trim
                        ></b-form-input>
                      </b-form-group>
                    </b-col>
                    <b-col>
                      <!-- <b-form-group id="input-group-1" label="Apellido Paterno:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Apellido Paterno"
                    placeholder="Apellido Paterno"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group> -->
                      <b-form-group
                        id="input-group-8"
                        label="Apellido Paterno:"
                        label-for="input-8"
                        :state="validar_apellidoP"
                        class="label"
                        invalid-feedback="Debe ingresar el apellido paterno"
                      >
                        <b-form-input
                          id="input-8"
                          class="input"
                          v-model="listFamilias.apellido_paterno"
                          placeholder="Ingrese apellido paterno"
                          :readonly="accion == 'Mostrar'"
                          @keypress="isText($event)"
                          :formatter="formatter"
                          autocomplete="off"
                          trim
                        ></b-form-input>
                      </b-form-group>
                    </b-col>
                  </b-row>
                  <b-row>
                    <b-col>
                      <!-- <b-form-group id="input-group-1" label="Apellido Materno:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Apellido Materno"
                    placeholder="Apellido Materno"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group> -->
                      <b-form-group
                        id="input-group-9"
                        label="Apellido Materno:"
                        label-for="input-9"
                        :state="validar_apellidoM"
                        class="label"
                        invalid-feedback="Debe ingresar el apellido materno"
                      >
                        <b-form-input
                          id="input-9"
                          v-model="listFamilias.apellido_materno"
                          :formatter="formatter"
                          class="input"
                          placeholder="Ingrese apellido materno"
                          :readonly="accion == 'Mostrar'"
                          @keypress="isText($event)"
                          autocomplete="off"
                          trim
                        ></b-form-input>
                      </b-form-group>
                    </b-col>
                    <b-col>
                      <!-- <b-form-group id="input-group-1" label="Nacionalidad:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Nacionalidad"
                    placeholder="Nacionalidad"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group> -->
                      <b-form-group
                        id="input-group-10"
                        label="Nacionalidad:"
                        label-for="input-10"
                        :state="validar_nacionalidad"
                        style="
                          color: #74788d;
                          font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                          font-size: 14px;
                        "
                        invalid-feedback="Debe seleccionar el pais"
                      >
                        <v-select
                          v-model="listFamilias.nacionalidad"
                          :options="optionPais[index]"
                          label="text"
                          value="value"
                          style="border-radius: 8px"
                          :reduce="(pais) => pais.value"
                          placeholder="Búsqueda por nombre de país"
                          :disabled="accion == 'Mostrar'"
                          class="mt-0 input"
                          trim
                        />
                      </b-form-group>
                    </b-col>
                  </b-row>
                  <b-row>
                    <b-col>
                      <!-- <div>
                    <b-form-group label="Sexo:">
                      <b-form-radio name="some-radios" value="M">Masculino</b-form-radio>
                      <b-form-radio name="some-radios" value="F">Femenino</b-form-radio>
                    </b-form-group>
                  </div> -->
                      <b-form-group
                        id="input-group-11"
                        label="Sexo:"
                        label-for="input-11"
                        :state="validar_sexo"
                        class="label"
                        invalid-feedback="Debe seleccionar el sexo"
                      >
                        <b-form-radio
                          v-model="listFamilias.sexo"
                          :disabled="accion == 'Mostrar'"
                          value="Masculino"
                          trim
                          style="color: #3b3342"
                          ><span
                            style="
                              font-weight: 100 !important;
                              font-family: 'Poppins', 'Arial', 'Helvetica Neue',
                                sans-serif;
                            "
                            >Masculino</span
                          >
                        </b-form-radio>
                        <b-form-radio
                          v-model="listFamilias.sexo"
                          :disabled="accion == 'Mostrar'"
                          value="Femenino"
                          style="
                            color: #3b3342;
                            font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                          "
                          trim
                          ><span style="font-weight: 100 !important">Femenino</span>
                        </b-form-radio>
                      </b-form-group>
                    </b-col>
                    <b-col>
                      <!-- <b-form-group id="input-group-1" label="Fecha nacimiento:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Fecha nacimiento"
                    placeholder="Fecha nacimiento"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group> -->
                      <b-form-group
                        id="input-group-14"
                        label="Fecha nacimiento:"
                        label-for="input-2"
                        :state="validar_fechaN"
                        class="label"
                        invalid-feedback="Debe seleccionar la fecha de nacimiento"
                      >
                        <b-form-input
                          type="date"
                          id="example-datepicker"
                          v-model="listFamilias.fecha_nacimiento"
                          :disabled="accion == 'Mostrar'"
                          locale="es-ES"
                          autocomplete="off"
                          class="input"
                          placeholder="Seleccione fecha"
                          :date-format-options="{
                            year: 'numeric',
                            month: 'numeric',
                            day: 'numeric',
                          }"
                          trim
                        >
                          <template v-slot:first>
                            <option :value="null" disabled>
                              Fije fecha de nacimiento
                            </option>
                          </template>
                        </b-form-input>
                      </b-form-group>
                    </b-col>
                  </b-row>
                  <b-row>
                    <b-col>
                      <!-- <b-form-group id="input-group-1" label="Estado Civil:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Estado Civil"
                    placeholder="Estado Civil"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group> -->
                      <b-form-group
                        id="input-group-18"
                        label="Grupo Sanguineo:"
                        label-for="input-18"
                        :state="validar_grupoS"
                        class="label"
                        invalid-feedback="Debe seleccionar el grupo sanguineo del trabajador"
                      >
                        <b-form-select
                          v-model="listFamilias.grupo_sanguineo"
                          :disabled="accion == 'Mostrar'"
                          :options="optionGrupoSanguineo"
                          class="input mt-0"
                          trim
                        >
                          <template v-slot:first>
                            <option :value="null" disabled>
                              Seleccione grupo sanguineo
                            </option>
                          </template>
                        </b-form-select>
                      </b-form-group>
                    </b-col>
                    <b-col>
                      <!-- <b-form-group id="input-group-1" label="Grupo Sanguineo:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Grupo Sanguineo"
                    placeholder="Grupo Sanguineo"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group> -->
                      <b-form-group
                        id="input-group-14"
                        label="Correo Personal: (Opcional)"
                        label-for="input-14"
                        :state="validar_correoP"
                        class="label"
                        invalid-feedback="Debe ingresar un correo personal válido"
                      >
                        <b-form-input
                          id="input-14"
                          v-model="listFamilias.correo_principal"
                          :readonly="accion == 'Mostrar'"
                          placeholder="Ingrese correo personal"
                          autocomplete="off"
                          :formatter="formatter_minus"
                          trim
                          class="input"
                        ></b-form-input>
                      </b-form-group>
                    </b-col>
                  </b-row>
                  <b-row>
                    <b-col>
                      <!-- <b-form-group id="input-group-1" label="Correo Personal:" label-for="input-2">
                    <b-form-input
                    id="input-1"
                    type="Correo Personal"
                    placeholder="Correo Personal"
                    required                    
                    >
                    </b-form-input>
                  </b-form-group> -->
                      <b-form-group
                        label="Es trabajador UNSA?"
                        label-for="input-11"
                        :state="validar_es_unsa"
                        class="label"
                        invalid-feedback="Debe confirmar la pregunta"
                      >
                        <b-form-radio
                          v-model="listFamilias.es_unsa"
                          :disabled="accion == 'Mostrar'"
                          value="true"
                          trim
                          style="color: #3b3342"
                          ><span
                            style="
                              font-weight: 100 !important;
                              font-family: 'Poppins', 'Arial', 'Helvetica Neue',
                                sans-serif;
                            "
                            >Si</span
                          >
                        </b-form-radio>
                        <b-form-radio
                          v-model="listFamilias.es_unsa"
                          :disabled="accion == 'Mostrar'"
                          value="false"
                          style="
                            color: #3b3342;
                            font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                          "
                          trim
                          ><span style="font-weight: 100 !important">No</span>
                        </b-form-radio>
                      </b-form-group>
                    </b-col>
                  </b-row>
                  <hr />
                  <h5
                    style="
                      font-size: 16px;
                      font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                      margin-top: 1.75rem;
                    "
                    variant="secondary"
                  >
                    Lugar de Nacimiento del Familiar
                  </h5>
                  <b-row>
                    <b-col>
                      <b-form-group
                        id="input-group-21"
                        label="País:"
                        label-for="input-21"
                      >
                        <v-select
                          v-model="listFamilias.paisN"
                          :options="optionPais[index]"
                          label="text"
                          value="value"
                          :reduce="(pais) => pais.value"
                          placeholder="Búsqueda por nombre de país"
                          :disabled="accion == 'Mostrar'"
                          class="mt-0 input"
                          style="border-radius: 8px"
                          trim
                        />
                      </b-form-group>
                    </b-col>
                    <b-col v-if="listFamilias.paisN == 'PERU'">
                      <b-form-group
                        id="input-group-22"
                        label="Departamento:"
                        label-for="input-22"
                        :state="validar_departamentoN"
                        class="label"
                        invalid-feedback="Indique departamento"
                      >
                        <b-form-select
                          v-model="listFamilias.departamentoN"
                          :options="optionDepartamentoN"
                          :disabled="accion == 'Mostrar'"
                          class="input mt-0"
                          aria-describedby="input-live-feedback"
                          trim
                        >
                          <template v-slot:first>
                            <option :value="null" disabled>
                              Seleccione departamento
                            </option>
                          </template>
                        </b-form-select>
                      </b-form-group>
                    </b-col>
                    <b-col v-if="listFamilias.paisN == 'PERU'">
                      <b-form-group
                        id="input-group-23"
                        label="Provincia:"
                        label-for="input-23"
                        :state="validar_provinciaN"
                        class="label"
                        invalid-feedback="Indique provincia"
                      >
                        <b-form-select
                          v-model="listFamilias.provinciaN"
                          :options="optionProvinciaN[index]"
                          :disabled="accion == 'Mostrar'"
                          class="input mt-0"
                          trim
                        >
                          <template v-slot:first>
                            <option :value="null" disabled>Seleccione provincia</option>
                          </template>
                        </b-form-select>
                      </b-form-group>
                    </b-col>
                  </b-row>

                  <b-row>
                    <b-col v-if="listFamilias.paisN == 'PERU'" cols="4">
                      <b-form-group
                        id="input-group-24"
                        label="Distrito:"
                        label-for="input-24"
                        :state="validar_distritoN"
                        class="label"
                        invalid-feedback="Indique distrito"
                      >
                        <b-form-select
                          v-model="listFamilias.distritoN"
                          :options="optionDistritoN[index]"
                          :disabled="accion == 'Mostrar'"
                          class="input mt-0"
                          trim
                        >
                          <template v-slot:first>
                            <option :value="null" disabled>Seleccione distrito</option>
                          </template>
                        </b-form-select>
                      </b-form-group>
                    </b-col>
                    <b-col>
                      <b-form-group
                        id="input-group-25"
                        label="Dirección:"
                        label-for="input-25"
                        class="label"
                      >
                        <b-form-input
                          id="input-25"
                          v-model="listFamilias.direccionN"
                          :readonly="accion == 'Mostrar'"
                          placeholder="Ingrese observación y/o dirección"
                          autocomplete="off"
                          class="input"
                          :formatter="formatter"
                          trim
                        ></b-form-input>
                      </b-form-group>
                    </b-col>
                    <b-col>
                      <b-form-group
                        id="input-group-26"
                        label="Referencia:"
                        label-for="input-26"
                        :state="validar_referenciaN"
                        class="label"
                        invalid-feedback="Indique referencia"
                      >
                        <b-form-input
                          id="input-26"
                          class="input"
                          v-model="listFamilias.referenciaN"
                          :readonly="accion == 'Mostrar'"
                          placeholder="Ingrese referencia"
                          autocomplete="off"
                          :formatter="formatter"
                          trim
                        ></b-form-input>
                      </b-form-group>
                    </b-col>
                  </b-row>

                  <!-- AQUI VA EL FORMULARIO DE LOS TELEFONOS -->
                  <div v-for="(input, i) in numeroForm" :key="i">
                    <hr />
                    <b-row>
                      <b-col class="text-left">
                        <label
                          for="duration"
                          style="
                            font-size: 16px;
                            font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                            margin-top: 0.5rem;
                          "
                          variant="secondary"
                          >Número de celular y/o teléfono del Familiar</label
                        >
                      </b-col>
                    </b-row>
                    <b-row>
                      <b-col cols="3">
                        <b-form-group
                          label="Número:"
                          class="label"
                          :state="v_telefono(i)"
                          invalid-feedback="Debe ingresar un número de teléfono válido"
                        >
                          <b-form-input
                            v-model="input.numero"
                            class="input"
                            placeholder="Ingrese numero teléfono y/o celular"
                            :readonly="accion == 'Mostrar'"
                            :formatter="formatter"
                            type="text"
                            required
                            trim
                          ></b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col cols="6">
                        <b-form-group
                          label="Descripción:"
                          class="label"
                          :state="v_descricion(i)"
                          invalid-feedback="Debe ingresar descripcion del telefono"
                        >
                          <b-form-input
                            v-model="input.descripcion"
                            :formatter="formatter"
                            :readonly="accion == 'Mostrar'"
                            class="input"
                            placeholder="Ingrese descripción del telefóno y/o celular"
                            autocomplete="off"
                            trim
                          ></b-form-input>
                        </b-form-group>
                      </b-col>
                      <b-col cols="3">
                        <b-form-group
                          label="Estado:"
                          class="label"
                          :state="v_estado(i)"
                          invalid-feedback="Debe seleccionar un estado"
                        >
                          <b-form-select
                            v-model.trim="input.estado"
                            class="input mt-0"
                            :disabled="accion == 'Mostrar'"
                            :options="optionEstadoTelefono"
                            trim
                          >
                            <template v-slot:first>
                              <option :value="null" disabled>
                                Seleccione estado del número
                              </option>
                            </template>
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                    </b-row>
                  </div>
                </b-card-body>
              </b-collapse>
            </b-card>
          </div>
        </b-col>
        <b-col>
          <b-row class="text-center">
            <b-col>
              <span class="p-2 text-white d-block bg-dark">Visor de Informacion</span>
            </b-col>
          </b-row>
          <div class="card-header" role="tablist">
            <b-card no-body class="mb-1">
              <b-card-header header-tag="header" class="p-1" role="tab">
                <b-button block v-b-toggle.accordion-1 variant="info"
                  >Informacion Almacenada del Trabajador</b-button
                >
              </b-card-header>
              <b-collapse
                id="accordion-1"
                visible
                accordion="my-accordion"
                role="tabpanel"
              >
                <b-card-body>
                  <b-card-text>Informacion Antigua del Usuario</b-card-text>
                </b-card-body>
              </b-collapse>
            </b-card>

            <b-card no-body class="mb-1">
              <b-card-header header-tag="header" class="p-1" role="tab">
                <b-button block v-b-toggle.accordion-2 variant="info"
                  >Documento 1</b-button
                >
              </b-card-header>
              <b-collapse
                id="accordion-2"
                visible
                accordion="my-accordion"
                role="tabpanel"
              >
                <b-card-body>
                  <b-card-text>Informacion de PDF</b-card-text>
                </b-card-body>
              </b-collapse>
            </b-card>
          </div>
        </b-col>
      </b-row>
    </div>

    <div class="card">
      <b-row>
        <b-col>
          <div class="card-header">
            <b-row class="text-center">
              <b-col>
                <b-button variant="warning">Editar</b-button>
              </b-col>
              <b-col>
                <b-button variant="success" @click="completo">Completo</b-button>
              </b-col>
              <b-col>
                <b-button variant="danger" @click="incompleto">Incompleto</b-button>
              </b-col>
            </b-row>
          </div>
        </b-col>
        <b-col> </b-col>
      </b-row>
    </div>
  </validacion-layout>
</template>

<script>
import ValidacionLayout from "@/Layouts/ValidacionLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";

export default {
  name: "escalafon.dependencias.show",
  props: [
    "info_validaciones",
    "info_validacion",
    "temp_info_familiares",
    "info_familiares",
  ],
  components: {
    ValidacionLayout,
    TableCargoLaboral,
    FormCargoLaboral,
  },
  data() {
    //const responseTipoInstituciones = await axios.get(`escalafon/tipo_instituciones`);
    //const responseUbigeos = await axios.get(`escalafon/ubigeos`);
    //console.log(responseTipoInstituciones);
    //console.log(responseUbigeos);
    return {
      accion: "",
      tempObservacion: {
        observacion: "",
      },
      institucionForm: {
        parent_id: null,
      },
      // ejemplo para los selects
      selected: null,
      options: [{ value: null, text: "Seleccione una opcion" }],
      listFamilias: [],
      familiarForm: {
        nombres: null,
        apellido_paterno: null,
        apellido_materno: null,
        nacionalidad: null,
        sexo: null,
        fecha_nacimiento: null,
        correo_principal: null,
        grupo_sanguineo: null,
        telefono: null,
        celular: null,
        estado_civil: "No Disponible",
        es_unsa: null,
        desclaracion_jurada: null,
        paisN: null,
        departamentoN: null,
        provinciaN: null,
      },
      state_registro: false,
      // datapicker'
      optionPais: [],
      optionDepartamentoN: [],
      optionProvinciaN:any,
      optionDistritoN: [],
      optionGrupoSanguineo: [
        // [0] = [{1,2,3,4,4,5}]
        // [1] = [{4,4,3,3,4,4,5}]

        // { value: 'A', text: 'A' },
        // { value: 'B', text: 'B' },
        // { value: 'AB', text: 'AB' },
        // { value: 'O', text: 'O' },
        { value: "O-  ", text: "O-  " },
        { value: "O+  ", text: "O+  " },
        { value: "A-  ", text: "A-  " },
        { value: "A+  ", text: "A+  " },
        { value: "B-  ", text: "B-  " },
        { value: "B+  ", text: "B+  " },
        { value: "AB- ", text: "AB- " },
        { value: "AB+ ", text: "AB+ " },
        { value: "AB  ", text: "AB " },
      ],
      form_nacimiento: {
        ubigeo_id: null,
        direccion: null,
        referencia: null,
        tipo: "N",
        persona_id: this.persona_id,
      },
      numeroForm: [
        {
          id: null,
          numero: null,
          descripcion: null,
          estado: null,
        },
      ],
      form: {
        paisN: "PERU",
        departamentoN: null,
        provinciaN: null,
      },
      optionEstadoTelefono: [
        { value: true, text: "ACTIVO" },
        { value: false, text: "INACTIVO" },
      ],
    };
  },
  created() {
    console.log("info_validaciones", this.info_validaciones);
    console.log("info_validacion", this.info_validacion);
    console.log("temp_info_familiares", this.temp_info_familiares);
    console.log("info_familiares", this.info_familiares);

    this.temp_info_familiares.forEach((element) => {
      this.familiarForm = {
        nombres: element.nombres,
        apellido_paterno: element.apellido_paterno,
        apellido_materno: element.apellido_materno,
        nacionalidad: element.nacionalidad,
        sexo: element.sexo,
        fecha_nacimiento: element.fecha_nacimiento,
        correo_principal: element.correo_principal,
        estado_civil: element.estado_civil,
        grupo_sanguineo: element.grupo_sanguineo,
        es_unsa: element.trabajador_unsa,
        paisN: element.pais,
        departamentoN: element.departamento,
        provinciaN: element.provincia,
        distritoN: element.distrito,
        direccionN: element.direccion,
        referenciaN: element.referencia,
      };
      this.listFamilias.push(this.familiarForm);
    });

    console.log("Liss", this.listFamilias);
    this.tempObservacion.observacion = this.info_validacion.observacion;
    this.accion = "Mostrar";

    // this.form.paisN = this.info_familiar.pais;
    //   this.form.departamentoN = this.info_familiar.departamento;
    //   this.form.provinciaN = this.info_familiar.provincia;
    this.temp_info_familiares.provincia = null;
    this.loadPaises();
    this.loadDepartamentos();
  },
  computed: {
    validar_nombre() {
      if (this.state_registro)
        return this.familiarForm.nombres == null
          ? false
          : this.familiarForm.nombres.length > 0 &&
              this.familiarForm.nombres.length <= 50;
      return this.familiarForm.nombres == null
        ? null
        : this.familiarForm.nombres.length > 0 && this.familiarForm.nombres.length <= 50;
    },
    validar_apellidoP() {
      if (this.state_registro)
        return this.familiarForm.apellido_paterno == null
          ? false
          : this.familiarForm.apellido_paterno.length > 0 &&
              this.familiarForm.apellido_paterno.length <= 50;
      return this.familiarForm.apellido_paterno == null
        ? null
        : this.familiarForm.apellido_paterno.length > 0 &&
            this.familiarForm.apellido_paterno.length <= 50;
    },
    validar_apellidoM() {
      if (this.state_registro)
        return this.familiarForm.apellido_materno == null
          ? false
          : this.familiarForm.apellido_materno.length > 0 &&
              this.familiarForm.apellido_materno.length <= 50;
      return this.familiarForm.apellido_materno == null
        ? null
        : this.familiarForm.apellido_materno.length > 0 &&
            this.familiarForm.apellido_materno.length <= 50;
    },
    validar_correoP() {
      const email_pattern = /^[a-z0-9!#$%&'*+/=?^_`{|}~-]+(?:\.[a-z0-9!#$%&'*+/=?^_`{|}~-]+)*@(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/;
      if (this.state_registro)
        return this.familiarForm.correo_principal == null
          ? false
          : email_pattern.test(this.familiarForm.correo_principal) &&
              this.familiarForm.correo_principal.length > 0 &&
              this.familiarForm.correo_principal.length < 251;
      return this.familiarForm.correo_principal == null
        ? null
        : email_pattern.test(this.familiarForm.correo_principal) &&
            this.familiarForm.correo_principal.length > 0 &&
            this.familiarForm.correo_principal.length < 251;
    },
    validar_sexo() {
      if (this.state_registro)
        return this.familiarForm.sexo == null
          ? false
          : this.familiarForm.sexo.length > 0 && this.familiarForm.sexo.length < 251;
      return this.familiarForm.sexo == null
        ? null
        : this.familiarForm.sexo.length > 0 && this.familiarForm.sexo.length < 251;
    },
    validar_es_unsa() {
      return this.state_registro && this.familiarForm.es_unsa == null ? false : true;
    },
    validar_nacionalidad() {
      return this.state_registro && this.familiarForm.nacionalidad == null ? false : true;
    },
    validar_fechaN() {
      if (this.state_registro)
        return this.familiarForm.fecha_nacimiento == null
          ? false
          : this.familiarForm.fecha_nacimiento.length > 0 &&
              this.familiarForm.fecha_nacimiento.length < 251;
      return this.familiarForm.fecha_nacimiento == null
        ? null
        : this.familiarForm.fecha_nacimiento.length > 0 &&
            this.familiarForm.fecha_nacimiento.length < 251;
    },
    validar_declaracion_jurada() {
      return this.state_registro && this.familiarForm.desclaracion_jurada == null
        ? false
        : true;
    },
    validar_departamentoN() {
      return this.state_registro && this.form.departamentoN == null ? false : true;
    },
    validar_provinciaN() {
      return this.state_registro && this.form.provinciaN == null ? false : true;
    },
    validar_distritoN() {
      return this.state_registro && this.form_nacimiento.ubigeo_id == null ? false : true;
    },
    validar_direccionN() {
      if (this.state_registro)
        return this.form_nacimiento.direccion == null
          ? false
          : this.form_nacimiento.direccion.length > 0 &&
              this.form_nacimiento.direccion.length < 251;
      return this.form_nacimiento.direccion == null
        ? null
        : this.form_nacimiento.direccion.length > 0 &&
            this.form_nacimiento.direccion.length < 251;
    },
    validar_referenciaN() {
      if (this.state_registro)
        return this.form_nacimiento.referencia == null
          ? false
          : this.form_nacimiento.referencia.length > 0 &&
              this.form_nacimiento.referencia.length < 251;
      return this.form_nacimiento.referencia == null
        ? null
        : this.form_nacimiento.referencia.length > 0 &&
            this.form_nacimiento.referencia.length < 251;
    },
    validar_grupoS() {
      return this.state_registro && this.familiarForm.grupo_sanguineo == null
        ? false
        : true;
    },
  },
  watch: {
    // "listFamilias.0.departamentoN" (val) {
    //   // console.log("departamento_ xzczxczxczxcx"+val);
    //   if (val != null) {
    //     this.loadProvinciasN(val);
    //     // if(this.accion == 'Crear' || this.accion == 'Editar'){
    //     //   this.temp_info_familiares.provincia = null;
    //     //   this.temp_info_familiares.ubigeo_id = null;
    //     // }
    //   }
    // },
    listFamilias: {
      // console.log("departamento_ xzczxczxczxcx"+val);
      handler: function (val, oldVal) {
        // console.log(JSON.stringify(val) + " - ");
        // console.log("departamentoN", val[0].departamentoN + " - ");
        val.forEach((element, index) => {
          // console.log("[DepartamentoN]", element.departamentoN);
          // console.log("[index]", index);
            this.loadProvinciasN(element.departamentoN,index);
          // if(this.loadProvinciasN(element.departamentoN,index) != null)
            this.loadDistritosN(element.provinciaN,index);
          // if(this.accion == 'Editar'){
          //   this.listFamilias[index].provinciaN = null;
          //   this.listFamilias[index].ubigeo_id = null;
          // }
          // if(this.accion == 'Editar'){
          //   this.listFamilias[index].ubigeo_id = null;
          // }
        });
      },
      deep: true,
    },

    // "listFamilias.1.departamentoN" (val) {
    //   // console.log("departamento_ xzczxczxczxcx"+val);
    //   if (val != null) {
    //     this.loadProvinciasN(val);
    //     // if(this.accion == 'Crear' || this.accion == 'Editar'){
    //     //   this.temp_info_familiares.provincia = null;
    //     //   this.temp_info_familiares.ubigeo_id = null;
    //     // }
    //   }
    // },
    // "listFamilias.provincia"(val) {
    //   if (val != null) {
    //     this.loadDistritosN(val);
    //     if (this.accion == "Crear" || this.accion == "Editar") {
    //       this.form_nacimiento.ubigeo_id = null;
    //     }
    //   }
    // },
    // "temp_info_familiares.pais"(val) {
    //   if (this.form.paisN != "PERU") {
    //     if (this.optionPais.length) {
    //       var found = this.optionPais.find((element) => element.value == this.form.paisN);
    //       this.form_nacimiento.ubigeo_id = found.id;
    //     }
    //   } else {
    //     this.form.departamentoN = null;
    //     this.form.provinciaN = null;
    //     this.form_nacimiento.ubigeo_id = null;
    //   }
    // },
  },
  methods: {
    // selecionar(e){
    //   this.loadProvinciasN(e);
    //   //console.log("m"+e);
    // },
    async loadPaises() {
      await axios
        .get(`api/ubigeos/paises`)
        .then((response) => {
          this.optionPais.push(response.data);
        })
        .catch((error) => {
          console.log(error);
        });
    },
    async loadDepartamentos() {
      await axios
        .get(`api/ubigeos/departamentos`)
        .then((response) => {
          this.optionDepartamentoN = response.data;
        })
        .catch((error) => {
          console.log(error);
        });
    },
    async loadProvinciasN(departamento_id,index) {
      // this.optionProvinciaN=[];
      await axios
        .get(`api/ubigeos/${departamento_id}/provincias`)
        .then((response) => {
          this.optionProvinciaN[index].push(response.data);
          // console.log( this.optionProvinciaN[0]);
          // this.listFamilias[index].provinciaN = response.data;
        })
        .catch((error) => {
          console.log(error);
        });
    },
    async loadDistritosN(provincia_id,index) {
      // this.optionDistritoN=[];
      await axios
        .get(`api/ubigeos/${provincia_id}/distritos`)
        .then((response) => {
          this.optionDistritoN[index].push(response.data);
          console.log("esta es una opcion",this.optionDistritoN[index]);
        })
        .catch((error) => {
          console.log(error);
        });
    },
    AddDistrito(val) {
      if (val != null) {
        this.loadProvinciasN(val);
        console.log("Ingrese para el Llenado");
      }
    },
    v_telefono(idx) {
      if (this.state_registro)
        return this.numeroForm[idx].numero == null
          ? false
          : this.numeroForm[idx].numero.length >= 6 &&
              this.numeroForm[idx].numero.length <= 15;
      return this.numeroForm[idx].numero == null
        ? null
        : this.numeroForm[idx].numero.length >= 6 &&
            this.numeroForm[idx].numero.length <= 15;
    },

    v_descricion(idx) {
      if (this.state_registro)
        return this.numeroForm[idx].descripcion == null
          ? false
          : this.numeroForm[idx].descripcion.length > 3 &&
              this.numeroForm[idx].descripcion.length <= 50;
      return this.numeroForm[idx].descripcion == null
        ? null
        : this.numeroForm[idx].descripcion.length > 3 &&
            this.numeroForm[idx].descripcion.length <= 50;
    },

    v_estado(idx) {
      return this.state_registro && this.numeroForm[idx].estado == null ? false : true;
    },
    isText(event) {
      if (!/^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$/g.test(event.key) || event.key === ".")
        return event.preventDefault();
    },
    formatter(value) {
      return String(value).substring(0, 50).toUpperCase();
    },
    formatter_minus(value) {
      return String(value).substring(0, 50).toLowerCase();
    },
    registrar() {
      this.$inertia.post(route("escalafon.dependencias.store"), this.institucionForm);
    },
    actualizar() {
      // debugger;
      console.log("this.legajoForm:", this.institucionForm);
      this.$inertia.put(
        route("escalafon.dependencias.update", [this.dependencia.id]),
        this.institucionForm
      );
    },
    cambiar_observacion() {
      console.log("observacionessss");
      this.$inertia.put(
        route("escalafon.observaciones.cambiar_observacion", [this.info_validacion.id]),
        this.tempObservacion
      );
    },
    completo() {
      this.$inertia.put(
        route("escalafon.estados.cambiar_estado", [this.info_validacion.id]),
        1
      );
    },
    incompleto() {
      this.$inertia.put(
        route("escalafon.estados.cambiar_estado", [this.info_validacion.id]),
        2
      );
    },
    cancelar() {
      this.$inertia.get(route("escalafon.dependencias.index"));
    },
  },
};
</script>
<style scoped>
::v-deep .nav-pills .mytab .nav-link:not(.active) {
  background-color: #f6f6f6 !important;
}

::v-deep .nav-pills .mytab .nav-link {
  background-color: #64001d !important;
}

.tab-content > .tab-pane {
  border: 1px solid;
  border-left: 0px none;
  border-color: #f6f6f6;
}
</style>
