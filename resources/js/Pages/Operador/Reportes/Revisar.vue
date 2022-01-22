<template>
  <admin-layout>
    <b-card no-body>
      <b-alert show variant="success" v-if="$page.props.successMessage">
        {{ $page.props.successMessage }}
      </b-alert>
      <b-alert show variant="danger" v-if="$page.props.errorMessage">
        {{ $page.props.errorMessage }}
      </b-alert>
      <div class="card-header">
        <breadcum :tabs="tabs"></breadcum>
        <b-button v-if="user_rol[0]=='Supervisor'"
          class="btn btn-warning float-right mx-1"
          v-b-modal.modal-correo
          variant="warning"
        >
          Cambio de correo
        </b-button>
        <b-button v-if="user_rol[0]=='Supervisor'"
          class="btn btn-warning float-right mx-1"
          v-b-modal.modal-colegio
          variant="warning"
        >
          Cambio de Colegio
        </b-button>
        <b-button v-if="user_rol[0]=='Supervisor'"
          class="btn btn-warning float-right mx-1"
          v-b-modal.modal-eliminar
          variant="danger"
        >
          Eliminar Registro
        </b-button>
        <b-button v-if="user_rol[0]=='Supervisor'"
          class="btn btn-warning float-right mx-1"
          v-b-modal.modal-eliminar
          variant="danger"
        >
          Eliminar Postulante
        </b-button>
        <b-button v-if="user_rol[0]=='Supervisor'"
          class="btn btn-warning float-right mx-1"
          v-b-modal.modal-eliminar
          variant="danger"
        >
          Eliminar Inscripción
        </b-button>
        <b-button v-if="user_rol[0]=='Supervisor'"
          class="btn btn-warning float-right mx-1"
          v-b-modal.modal-eliminar-total
          variant="danger"
        >
          Eliminación TOTAL
        </b-button>
        <b-button 
          v-if="this.atencion.razon "
          class="btn btn-primary float-right mx-1"
          v-b-modal.modal-ver-observaciones
          variant="primary"
        >
          Observaciones hechas
        </b-button>
      </div>
      <div class="card-body">
        <jet-validation-errors class="tw-mb-4" />
        <b-row>
          <b-col cols="2">
            <div v-for="d in documentacion" :key="d.id">
              <b-card v-on:click="loadDocument(d.archivo_id)">
                <h5 class="card-title text-uppercase mb-0">
                  {{ d.tipo_doc.titulo }}
                </h5>
              </b-card>
            </div>
          </b-col>
          <b-col cols="2">
            <b-list-group flush>
              <h5>
                <b-list-group-item>
                                    <b-row v-if="ceprequintos">
                                        <b-badge variant="danger"
                                            >POSTULANTE CEPREQUINTOS</b-badge
                                        >
                                    </b-row>
                                    <!--<b-row v-if="exoneracion">
                                        <b-badge variant="primary"
                                            >BENEFICIADO EXONERACION DE
                                            PAGO</b-badge
                                        >
                                    </b-row>-->
                                    <b-row v-if="alumno_unsa.length > 0">
                                        <b-badge variant="danger"
                                            >ALUMNO UNSA</b-badge
                                        >
                                    </b-row>
                                </b-list-group-item>
                                <b-list-group-item>
                                    <b-row>
                                        {{ datos.docu_tipo.desc }}:
                                        {{ datos.ndoc }}
                                    </b-row>
                                </b-list-group-item>
                                <b-list-group-item>
                                    <b-row v-if="editar == false">
                                        Nombres:<b-form-input
                                            type="text"
                                            v-model="datos.firstname"
                                        ></b-form-input>
                                        Apellido Paterno:<b-form-input
                                            type="text"
                                            v-model="datos.fathername"
                                        ></b-form-input>
                                        Apellido Materno:<b-form-input
                                            type="text"
                                            v-model="datos.mothername"
                                        ></b-form-input>
                                    </b-row>
                                    <b-row v-else>
                                        {{ datos.fathername }}
                                        {{ datos.mothername }},
                                        {{ datos.firstname }}
                                    </b-row>
                                </b-list-group-item>
                                <b-list-group-item>
                                    <b-row v-if="editar == false">
                                        <b-form-group label="Sexo:">
                                            <b-form-radio
                                                v-model="datos.postulante.sexo"
                                                name="some-radios"
                                                value="M"
                                                >Masculino</b-form-radio
                                            >
                                            <b-form-radio
                                                v-model="datos.postulante.sexo"
                                                name="some-radios"
                                                value="F"
                                                >Femenino</b-form-radio
                                            >
                                        </b-form-group>
                                    </b-row>
                                    <b-row v-else>
                                        Sexo: {{ datos.postulante.sexo }}
                                    </b-row>
                                </b-list-group-item>
                                <b-list-group-item>
                                    <b-row v-if="editar == false">
                                        F. Nacimiento:
                                        <b-form-datepicker
                                            id="example-datepicker"
                                            v-model="datos.postulante.fnac"
                                            class="mb-2"
                                            locale="es-ES"
                                        ></b-form-datepicker>
                                    </b-row>
                                    <b-row v-else>
                                        F. Nacimiento:
                                        {{ datos.postulante.fnac }}
                                    </b-row>
                                </b-list-group-item>
                                <b-list-group-item>
                                    <b-row> Edad: {{ edad_actual }} </b-row>
                                </b-list-group-item>
                                <b-list-group-item>
                                    <b-row v-if="editar == false">
                                        Ubigeo Nacimiento:
                                        <b-form-input
                                            v-model="ubigeo"
                                        ></b-form-input>
                                    </b-row>
                                    <b-row v-else>
                                        Ubigeo Nacimiento:
                                        {{
                                            datos.postulante.ubigeo_nacimiento
                                                .dpto
                                        }}
                                        {{
                                            datos.postulante.ubigeo_nacimiento
                                                .prov
                                        }}
                                        {{
                                            datos.postulante.ubigeo_nacimiento
                                                .dist
                                        }}
                                    </b-row>
                                </b-list-group-item>
                                <b-list-group-item>
                                    <b-row v-if="editar == false">
                                        Año de Egreso:
                                        <b-form-select
                                            id="input-26"
                                            v-model="datos.postulante.ano_egre"
                                        >
                                            <template v-slot:first>
                                                <option :value="null" disabled
                                                    >Seleccione...</option
                                                >
                                            </template>
                                            <option
                                                v-for="(year, i) in getYears"
                                                :key="i"
                                                :value="year"
                                            >
                                                {{ year }}
                                            </option>
                                        </b-form-select>
                                    </b-row>
                                    <b-row v-else>
                                        Año de Egreso:
                                        {{ datos.postulante.ano_egre }}
                                    </b-row>
                                </b-list-group-item>
                                <b-list-group-item>
                                    <b-row>
                                        Telefono: {{ postulante.telefono }}
                                    </b-row>
                                </b-list-group-item>
                                <b-list-group-item>
                                    <b-row>
                                        Telefono de emergencia:
                                        {{ postulante.telefono_emergencia }}
                                    </b-row>
                                </b-list-group-item>
                                <b-list-group-item>
                                    <b-row> Email: {{ datos.email }} </b-row>
                                </b-list-group-item>
                                <b-list-group-item>
                                    <b-row v-if="datos.postulante.colegio.tipo == '1'">
                                        Colegio Nacional
                                    </b-row>
                                    <b-row v-else-if="datos.postulante.colegio.tipo == '2'">
                                        Colegio Parroquial
                                    </b-row>
                                    <b-row v-else-if="datos.postulante.colegio.tipo == '3'">
                                        Colegio Particular
                                    </b-row>
                                </b-list-group-item>
                                <b-list-group-item>
                                    <b-row
                                        v-if="
                                            datos.postulante.colegio_ext != null
                                        "
                                    >
                                        {{ datos.postulante.colegio_ext }}
                                    </b-row>
                                    <b-row v-else>
                                        {{ datos.postulante.colegio.nombre }}
                                    </b-row>
                                </b-list-group-item>
                                <b-list-group-item>
                                    <b-row>
                                        Total a pagar: S/{{recibo.monto_calculado}}
                                    </b-row>
                                    
                                </b-list-group-item>
                                <b-list-group-item> </b-list-group-item>
                                <b-list-group-item>
                                    <b-row v-if="editar == false">
                                        <p>Programa Estudios:</p>
                                        <div
                                            class="align-items-center my-1 text-black"
                                        >
                                            <select
                                                v-model="escuela"
                                                class="custom-select"
                                            >
                                                <option
                                                    value=""
                                                    selected
                                                    disabled
                                                >
                                                    Seleccione programa de
                                                    estudios
                                                </option>
                                                <option
                                                    v-for="e in escuelas_pre"
                                                    :key="e.nues"
                                                    :value="e.nues"
                                                >
                                                    {{ e.nesc }}
                                                </option>
                                            </select>
                                        </div>
                                        <div
                                            v-show="especialidades.length"
                                            class="align-items-center my-1"
                                        >
                                            <label class="text-black"
                                                >Especialidad:</label
                                            >
                                            <select
                                                v-model="especialidad"
                                                class="custom-select"
                                            >
                                                <option
                                                    value="0"
                                                    selected
                                                    disabled
                                                >
                                                    Seleccione especialidad
                                                </option>
                                                <option
                                                    v-for="e in especialidades"
                                                    :key="e.numesp"
                                                    :value="e.numesp"
                                                >
                                                    {{ e.nomesp }}
                                                </option>
                                            </select>
                                        </div>

                                        <div
                                            v-show="
                                                escuela == 471 &&
                                                    especialidad == 1 &&
                                                    especialidades.length
                                            "
                                            class="align-items-center my-1"
                                        >
                                            <label class="text-black"
                                                >Instrumento musical:</label
                                            >
                                            <select
                                                v-model="instrumento"
                                                class="custom-select"
                                            >
                                                <option
                                                    value=""
                                                    selected
                                                    disabled
                                                    >Seleccione
                                                    instrumento</option
                                                >
                                                <option
                                                    v-for="i in instrumentos"
                                                    :key="i.id"
                                                    :value="i.id"
                                                >
                                                    {{ i.nombre }}
                                                </option>
                                            </select>
                                        </div>
                                    </b-row>
                                    <b-row v-else>
                                        <p>
                                            Programa Estudios:
                                            {{ inscripcion.escuela.nesc }}
                                        </p>
                                        <p v-if="inscripcion.especialidad">
                                            Especialidad:
                                            {{
                                                inscripcion.especialidad.nomesp
                                            }}
                                        </p>
                                        <p v-if="inscripcion.instrumento">
                                            Instrumento:
                                            {{ inscripcion.instrumento.nombre }}
                                        </p></b-row
                                    >
                                </b-list-group-item>
                <b-list-group-item>
                  <b-row v-if="datos.tipo_extraordinario_id == '7'">
                    Disciplina deportiva:
                    {{ inscripcion.subtipo }}
                  </b-row>
                  <b-row v-if="datos.tipo_extraordinario_id == 'V'">
                    Discapacidad: {{ inscripcion.subtipo }}
                  </b-row>
                </b-list-group-item>
                <show-errors :errors="errores_validacion" />
                <div>
                    <b-button-group>
                        <b-button
                            variant="warning"
                            @click="m_editar()"
                            v-if="editar === true"
                            >Editar</b-button
                        >
                        <b-button
                            variant="secondary"
                            @click="m_cancelar()"
                            v-if="cancelar === true"
                            >Cancelar</b-button
                        >
                        <b-button
                            variant="success"
                            @click="
                                validacion_escuelas_por_apn_fecha_nac()
                            "
                            v-if="guardar === true"
                            >Guardar</b-button
                        >
                    </b-button-group>
                </div>
              </h5>
            </b-list-group>
          </b-col>
          <b-col id="pdf-viewer"> </b-col>
        </b-row>
      </div>
    </b-card>
    <b-modal id="modal-ver-observaciones" ref="modal" title="Observaciones hechas">
      <b-form-textarea
        id="textarea-plaintext"
        plaintext
        :value="atencion.razon"
      ></b-form-textarea>
    </b-modal>
    <b-modal
      id="modal-correo"
      ref="modal"
      title="Cambio correo"
      @show="resetModalcorreo"
      @hidden="resetModalcorreo"
      @ok="handleOkcorreo"
    >
      <form ref="form" @submit.stop.prevent="handleSubmitcorreo">
        <b-form-group
          label="Datos del postulante"
          label-for="name-input"
          invalid-feedback="Indicacion es requerido"
          :state="scorreo"
        >
          <b-list-group flush>
            <b-list-group-item>
              <b-row>
                {{ datos.docu_tipo.desc }}:
                {{ datos.ndoc }}
              </b-row>
              <b-row>
                {{ datos.fathername }} {{ datos.mothername }},
                {{ datos.firstname }}
              </b-row>
              <b-row> Email actual: {{ datos.email }} </b-row>
            </b-list-group-item>
          </b-list-group>
        </b-form-group>
        <b-form-group
          label="Nuevo Correo electrónico:"
          label-for="name-input"
          invalid-feedback="Correo es requerido"
          :state="scorreo"
        >
          <b-form-input
            id="correo_electronico"
            v-model="pcorreo.nuevo_correo"
            placeholder="Ingrese el correo"
            rows="3"
            max-rows="6"
            required
            :state="scorreo"
          ></b-form-input>
        </b-form-group>
      </form>
    </b-modal>
    <b-modal
      id="modal-colegio"
      ref="modal"
      title="Cambio colegio"
      @show="resetModalcolegio"
      @hidden="resetModalcolegio"
      @ok="handleOkcolegio"
    >
      <form ref="form" @submit.stop.prevent="handleSubmitcolegio">
        <b-form-group
          label="Datos del postulante"
          label-for="name-input"
          invalid-feedback="Indicacion es requerido"
          :state="scolegio"
        >
          <b-list-group flush>
            <b-list-group-item>
              <b-row>
                {{ datos.docu_tipo.desc }}:
                {{ datos.ndoc }}
              </b-row>
              <b-row>
                {{ datos.fathername }} {{ datos.mothername }},
                {{ datos.firstname }}
              </b-row>
              <b-row> Email actual: {{ datos.email }} </b-row>
              <b-row> Colegio actual: {{ datos.postulante.colegio.nombre }} </b-row>
            </b-list-group-item>
          </b-list-group>
        </b-form-group>
        <b-form-group
          label="Nuevo Colegio:"
          label-for="colegio-input"
          invalid-feedback="Colegio es requerido"
          :state="scolegio"
        >
          <!-- <b-form-input
            id="colegio"
            v-model="pcorreo.nuevo_colegio"
            placeholder="Ingrese el correo"
            rows="3"
            max-rows="6"
            required
            :state="scolegio"
          ></b-form-input> -->
           <!--<b-row
                      
                      v-if="!datos_siac || !datos_siac.direccion_alumno.ccol"
                    >-->
                    <b-row>
                      <b-col cols="4">
                        <b-form-group
                          id="input-group-22"
                          label="Departamento:"
                          label-for="input-22"
                        >
                          <b-form-select id="input-22" v-model="Dedu">
                            <template v-slot:first>
                              <option :value="null" disabled>Seleccione...</option>
                            </template>
                            <option
                              v-for="dpto in departamentos"
                              :key="dpto.id"
                              :value="dpto.id"
                            >
                              {{ dpto.description }}
                            </option>
                          </b-form-select>
                          <div
                            v-if="select_dpto_edu"
                            class="alert alert-danger"
                            role="alert"
                          >
                            Seleccione departamento
                          </div>
                        </b-form-group>
                      </b-col>
                      <b-col cols="4">
                        <b-form-group
                          id="input-group-23"
                          label="Provincia:"
                          label-for="input-23"
                        >
                          <b-form-select id="input-23" v-model="Predu">
                            <template v-slot:first>
                              <option :value="null" disabled>Seleccione...</option>
                            </template>
                            <option
                              v-for="prov in provincias_cole"
                              :key="prov.id"
                              :value="prov.id"
                            >
                              {{ prov.description }}
                            </option>
                          </b-form-select>
                          <div
                            v-if="select_prov_edu"
                            class="alert alert-danger"
                            role="alert"
                          >
                            Seleccione provincia
                          </div>
                        </b-form-group>
                      </b-col>
                      <b-col cols="4">
                        <b-form-group
                          id="input-group-24"
                          label="Distrito:"
                          label-for="input-24"
                        >
                          <b-form-select id="input-24" v-model="pcolegio.ubig_colegio">
                            <template v-slot:first>
                              <option :value="null" disabled>Seleccione...</option>
                            </template>
                            <option
                              v-for="dist in distritos_cole"
                              :key="dist.id"
                              :value="dist.ubigeo"
                            >
                              {{ dist.description }}
                            </option>
                          </b-form-select>
                          <div
                            v-if="select_dist_edu"
                            class="alert alert-danger"
                            role="alert"
                          >
                            Seleccione distrito
                          </div>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-row >
                      <!-- <b-col v-if="!datos_siac || !datos_siac.direccion_alumno.ccol"> -->
                        <b-col>
                        <b-form-group
                          id="input-group-25"
                          label="Centro Educativo:"
                          label-for="input-25"
                        >
                          <v-select
                            id="input-25"
                            v-model="pcolegio.colegio_id"
                            :options="colegios"
                            label="nombre"
                            value="codigo"
                            key="id"
                            :reduce="(colegio) => colegio.codigo"
                            placeholder="Búsqueda por nombre del centro educativo"
                          />
                          <div
                            v-if="select_colegio"
                            class="alert alert-danger"
                            role="alert"
                          >
                            Seleccione colegio
                          </div>
                        </b-form-group>
                      </b-col>
                    </b-row> 
        </b-form-group>
      </form>
    </b-modal>
    <b-modal
      id="modal-eliminar"
      ref="modal"
      title="Eliminar Inscripcion"
      @ok="handleOkeliminar"
      ok-variant="danger"
      ok-title="Eliminar"
    >
      <form ref="form" @submit.stop.prevent="handleSubmitcolegio">
        <h3>¿Está seguro de eliminar la inscripción del siguiente postulante?</h3>
        <b-form-group
          label="Datos del postulante"
          label-for="name-input"
          invalid-feedback="Indicacion es requerido"
          :state="scolegio"
        >
          <b-list-group flush>
            <b-list-group-item>
              <b-row>
                {{ datos.docu_tipo.desc }}:
                {{ datos.ndoc }}
              </b-row>
              <b-row>
                {{ datos.fathername }} {{ datos.mothername }},
                {{ datos.firstname }}
              </b-row>
              <b-row> Email actual: {{ datos.email }} </b-row>
              <b-row> Colegio actual: {{ datos.postulante.colegio.nombre }} </b-row>
            </b-list-group-item>
          </b-list-group>
        </b-form-group>
        <!-- <b-form-group
          label="Nuevo Colegio:"
          label-for="colegio-input"
          invalid-feedback="Colegio es requerido"
          :state="scolegio"
        >
          <b-row >
            <b-col>
              <b-button>

              </b-button>
            </b-col>
          </b-row> 
        </b-form-group> -->
      </form>
    </b-modal>
    <b-modal
      id="modal-eliminar-total"
      ref="modal"
      title="Eliminación Total"
      @ok="handleOkeliminarTotal"
      ok-variant="danger"
      ok-title="Eliminar"
    >
      <form ref="form" @submit.stop.prevent="handleSubmitcolegio">
        <h3>¿Está seguro de eliminar todos los datos del siguiente postulante?</h3>
        <b-form-group
          label="Datos del postulante"
          label-for="name-input"
          invalid-feedback="Indicacion es requerido"
          :state="scolegio"
        >
          <b-list-group flush>
            <b-list-group-item>
              <b-row>
                {{ datos.docu_tipo.desc }}:
                {{ datos.ndoc }}
              </b-row>
              <b-row>
                {{ datos.fathername }} {{ datos.mothername }},
                {{ datos.firstname }}
              </b-row>
              <b-row> Email actual: {{ datos.email }} </b-row>
              <b-row> Colegio actual: {{ datos.postulante.colegio.nombre }} </b-row>
            </b-list-group-item>
          </b-list-group>
        </b-form-group>
      </form>
    </b-modal>
    <b-modal
      id="modal-eliminar-postulante"
      ref="modal"
      title="Eliminación Postulante"
      @ok="handleOkeliminarPostulante"
      ok-variant="danger"
      ok-title="Eliminar"
    >
      <form ref="form" @submit.stop.prevent="handleSubmitcolegio">
        <h3>¿Está seguro de eliminar todos los datos del siguiente postulante?</h3>
        <b-form-group
          label="Datos del postulante"
          label-for="name-input"
          invalid-feedback="Indicacion es requerido"
          :state="scolegio"
        >
          <b-list-group flush>
            <b-list-group-item>
              <b-row>
                {{ datos.docu_tipo.desc }}:
                {{ datos.ndoc }}
              </b-row>
              <b-row>
                {{ datos.fathername }} {{ datos.mothername }},
                {{ datos.firstname }}
              </b-row>
              <b-row> Email actual: {{ datos.email }} </b-row>
              <b-row> Colegio actual: {{ datos.postulante.colegio.nombre }} </b-row>
            </b-list-group-item>
          </b-list-group>
        </b-form-group>
      </form>
    </b-modal>
    <b-modal
      id="modal-eliminar-registro"
      ref="modal"
      title="Eliminación Registro"
      @ok="handleOkeliminarRegistro"
      ok-variant="danger"
      ok-title="Eliminar"
    >
      <form ref="form" @submit.stop.prevent="handleSubmitcolegio">
        <h3>¿Está seguro de eliminar todos los datos del Registro?</h3>
        <b-form-group
          label="Datos del Registro"
          label-for="name-input"
          invalid-feedback="Indicacion es requerido"
          :state="scolegio"
        >
          <b-list-group flush>
            <b-list-group-item>
              <b-row>
                {{ datos.docu_tipo.desc }}:
                {{ datos.ndoc }}
              </b-row>
              <b-row>
                {{ datos.fathername }} {{ datos.mothername }},
                {{ datos.firstname }}
              </b-row>
              <b-row> Email actual: {{ datos.email }} </b-row>
              <b-row> Colegio actual: {{ datos.postulante.colegio.nombre }} </b-row>
            </b-list-group-item>
          </b-list-group>
        </b-form-group>
      </form>
    </b-modal>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import PDFObject from "pdfobject";
import Breadcum from "@/Components/Breadcum";
import JetValidationErrors from "@/Jetstream/ValidationErrors";
import ShowErrors from "@/Components/ShowErrors";
export default {
  props: [
    "atencion",
    "postulante",
    "documentacion",
    "datos",
    "operadores",
    "inscripcion",
    "ceprequintos",
    "alumno_unsa",
    "modalidad",
    "escuelas_pre",
    "recibo",
    "user", "datos_siac", "paises", "departamentos",
    "user_rol"
  ],
  components: {
    AdminLayout,
    Breadcum,
    JetValidationErrors,
    ShowErrors,
  },
  data() {
    return {
        especialidades: [],
        instrumentos: [],
        escuela: this.inscripcion.nues,
        especialidad: this.inscripcion.numesp,
        instrumento: this.inscripcion.instrumento_id,
        errores_validacion: [],
        sobservacion: null,
        sderivar: null,
       
      //exoneracion:false,
      scorreo: null,
      scolegio: null,
      nuevo_correo_actual: "",
      ubigeo: "",
      edad_actual: 0,
      editar: true,
      cancelar: false,
      guardar: false,
      tabs: [
        {
          name: "Inicio",
          path: route("admin.dashboard"),
        },
        {
          name: "Reportes Atendidos",
          path: route("operador.reportes.viewatendidos"),
        },
        {
          name: "Atención",
          path: "#",
          active: true,
        },
      ],
      pcorreo: {
        nuevo_correo: "",
      },
      pcolegio: {
        //nuevo_colegio: "",
        ubig_colegio: "",
        colegio_id:"",
      },
      Dedu: null,
      Predu: null,
      select_dpto_edu: false,
      select_prov_edu: false,
      select_dist_edu: false,
      select_colegio: false,
      provincias_cole: [],
      distritos_cole: [],
      colegios: [],
      form: {
        ubig_colegio: "",
        colegio_id:"",
      },

    };
  },
  created() {
    this.ubigeo =
      this.datos.postulante.ubigeo_nacimiento.dpto +
      this.datos.postulante.ubigeo_nacimiento.prov +
      this.datos.postulante.ubigeo_nacimiento.dist;
    var hoy = new Date();
    var cumpleanos = new Date(this.datos.postulante.fnac);
    var edad = hoy.getFullYear() - cumpleanos.getFullYear();
    var m = hoy.getMonth() - cumpleanos.getMonth();

    if (m < 0 || (m === 0 && hoy.getDate() < cumpleanos.getDate())) {
      edad--;
    }
    this.edad_actual = edad;
  },
  watch: {
      escuela(newValue, oldValue) {
        const escuela = this.escuelas_pre.find(
            escuela => escuela.nues === newValue
        );
        //this.error_escuela = false;
        if (escuela.especialidad) {
            // Si tiene al menos una especialidad
            this.especialidad = 0;
            this.loadEspecialidades(newValue);
        } else {
            this.especialidades = [];
        }
    },
    especialidad(newValue, oldValue) {
        if (newValue == 1) {
            this.instrumento = "";
            this.loadInstrumentos();
        }
    },
    Dedu: function (val) {
      if (val != null) {
        this.loadProvinciasEdu(val);
        if (!this.page_created) {
          this.Predu = null;
          this.pcolegio.ubig_colegio = null;
          this.pcolegio.colegio_id = null;
          this.select_dpto_edu = false;
        }
      }
    },
    Predu: function (val) {
      if (val != null) {
        this.loadDistritosEdu(val);
        if (!this.page_created) {
          this.pcolegio.ubig_colegio = null;
          this.pcolegio.colegio_id = null;
          this.select_prov_edu = false;
        }
      }
    },
    "pcolegio.ubig_colegio": function (val) {
      if (val != null) {
        this.loadColegios(val);
        if (!this.page_created) {
          this.pcolegio.colegio_id = null;
          this.select_dist_edu = false;
        }
      }
    }
  },
  methods: {
      m_editar() {
            this.editar = false;
            this.cancelar = true;
            this.guardar = true;
        },
        m_cancelar() {
            this.editar = true;
            this.cancelar = false;
            this.guardar = false;
        },
        async loadEspecialidades(nues) {
            try {
                const response = await axios.get(
                    `api/escuelas/${nues}/especialidades`
                );
                this.especialidades = response.data;
            } catch (error) {
                console.log(error);
            }
        },
        async loadInstrumentos() {
            try {
                const response = await axios.get(`api/escuelas/instrumentos`);
                this.instrumentos = response.data;
            } catch (error) {
                console.log(error);
            }
        },
        /*async exoneracion_por_dni() {
            try {
                const response = await axios.get(
                    `/validar/exoneracion_por_dni`,
                    {
                        params: {
                            ndoc: this.datos.ndoc
                        }
                    }
                );
                if (response.data.exo_encontrado) {
                    this.exoneracion = true;
                }
            } catch (error) {
                console.log(error);
            }
        },*/
        async validacion_escuelas_por_apn_fecha_nac() {
            this.errores_validacion = [];

            try {
                const response = await axios.get(
                    `/validar/escuelas_por_apn_fecha_nac`,
                    {
                        params: {
                            apellidos:
                                this.datos.fathername +
                                "/" +
                                this.datos.mothername,
                            nombres: this.datos.firstname,
                            fecha_nac: this.datos.postulante.fnac,
                            sexo: this.datos.postulante.sexo
                        }
                    }
                );

                if (!response.data.error) {
                    this.validacion_ingresantes_por_proceso();
                } else {
                    this.errores_validacion.push(response.data.mensaje);
                }
            } catch (error) {
                console.log(error);
            }
        },
        async validacion_ingresantes_por_proceso() {
            this.errores_validacion = [];

            try {
                const response = await axios.get(
                    `/validar/ingresantes_por_proceso`,
                    {
                        params: {
                            apPaterno: this.datos.fathername,
                            apMaterno: this.datos.mothername,
                            nombres: this.datos.firstname,
                            ndoc: this.datos.ndoc,
                            apellidos:
                                this.datos.fathername +
                                "/" +
                                this.datos.mothername,
                            nombres: this.datos.firstname,
                            fecha_nac: this.datos.postulante.fnac,
                            sexo: this.datos.postulante.sexo,
                            anio_ingreso: this.modalidad.anho
                        }
                    }
                );

                if (!response.data.error) {
                    this.m_guardar();
                } else {
                    this.errores_validacion.push(response.data.mensaje);
                }
            } catch (error) {
                console.log(error);
            }
        },
        m_guardar() {
            let data = {};
            data = {
                        firstname: this.datos.firstname,
                        fathername: this.datos.fathername,
                        mothername: this.datos.mothername,
                        fnac: this.datos.postulante.fnac,
                        ubigeo: this.ubigeo,
                        ano_egre: this.datos.postulante.ano_egre,
                        sexo: this.datos.postulante.sexo,
                        escuela: this.escuela,
                        especialidad: this.especialidad,
                        instrumento: this.instrumento
                    };
            const promise = axios.post(
                route("operador.asignaciones.update_data", this.atencion.id),
                data
            );
            return promise
                .then(response => {
                    if (!response.data.error) {
                        this.editar = true;
                        this.cancelar = false;
                        this.guardar = false;
                        this.$bvToast.toast(response.data.successMessage, {
                            title: "Actualizacion de datos",
                            variant: "success",
                            solid: true
                        });
                    } else {
                        this.$bvToast.toast(response.data.successMessage, {
                            title: "Actualizacion de datos",
                            variant: "danger",
                            solid: true
                        });
                    }
                })
                .catch(error => {
                    console.log(error);
                });
        },
    async loadDocument(archivo_id) {
      var options = {
        pdfOpenParams: {
          /*navpanes: 0,
                        toolbar: 0,
                        statusbar: 0,
                        view: "FitV"*/
          zoom: "100,200,100",
          //view: "FitH"
        },
      };
      let ruta = route("files.load", { archivo_id: archivo_id });
      PDFObject.embed(ruta, "#pdf-viewer", options);
    },
    checkFormValiditycorreo() {
      const valid = this.$refs.form.checkValidity();
      this.scorreo = valid;
      return valid;
    },
    resetModalcorreo() {
      this.nuevo_correo_actual = this.pcorreo.nuevo_correo;
      this.pcorreo.nuevo_correo = "";
      
    },
    handleOkcorreo(bvModalEvt) {
      // Prevent modal from closing
      bvModalEvt.preventDefault();
      // Trigger submit handler
      this.handleSubmitcorreo();
    },
    handleSubmitcorreo() {
      if (!this.checkFormValiditycorreo()) {
        return;
      }
      axios
        .post(route("operador.reportes.update_correo", this.atencion.id), this.pcorreo)
        .then((response) => {
          if (!response.data.error) {
            this.$bvToast.toast(response.data.successMessage, {
              title: "Actualizacion de datos",
              variant: "success",
              solid: true,
            });
            this.datos.email = this.nuevo_correo_actual;
          } else {
            this.$bvToast.toast(response.data.errorMessage, {
              title: "Actualizacion de datos",
              variant: "danger",
              solid: true,
            });
          }
        });
      // Hide the modal manually
      this.$nextTick(() => {
        this.$bvModal.hide("modal-correo");
      });
    },
    checkFormValiditycolegio() {
      const valid = this.$refs.form.checkValidity();
      this.scolegio = valid;
      return valid;
    },
    resetModalcolegio() {
      //this.pcolegio.nuevo_colegio = "";
      this.pcolegio.ubig_colegio = null;
      this.pcolegio.colegio_id = null;
      this.Dedu= null;
      this.Predu= null;
    },
    handleOkcolegio(bvModalEvt) {
      // Prevent modal from closing
      bvModalEvt.preventDefault();
      // Trigger submit handler
      this.handleSubmitcolegio();
    },
    handleSubmitcolegio() {
      if (!this.checkFormValiditycolegio()) {
        return;
      }
      axios
        .post(route("operador.reportes.update_colegio", this.atencion.id), this.pcolegio)
        .then((response) => {
          if (!response.data.error) {
            this.$bvToast.toast(response.data.successMessage, {
              title: "Actualizacion de datos",
              variant: "success",
              solid: true,
            });

            this.datos.postulante.colegio = response.data.nuevo_colegio;
          } else {
            this.$bvToast.toast(response.data.errorMessage, {
              title: "Actualizacion de datos",
              variant: "danger",
              solid: true,
            });
          }
        });
      // Hide the modal manually
      this.$nextTick(() => {
        this.$bvModal.hide("modal-colegio");
      });
    },
    handleOkeliminar(bvModalEvt) {
      // Prevent modal from closing
      bvModalEvt.preventDefault();
      // Trigger submit handler
      this.handleSubmitEliminar();
    },
    handleSubmitEliminar() {
      
      //console.log("eliminando inscripción " + this.inscripcion.id)

      this.$inertia.post(route("operador.reportes.eliminar_incripcion", this.inscripcion.id));
        
      // Hide the modal manually
      this.$nextTick(() => {
        this.$bvModal.hide("modal-eliminar");
      });
    },
    handleOkeliminarTotal(bvModalEvt) {
      // Prevent modal from closing
      bvModalEvt.preventDefault();
      // Trigger submit handler
      this.handleSubmitEliminarTotal();
    },
    handleSubmitEliminarTotal() {
      
      //console.log("Eliminando inscripción " + this.inscripcion.id)

      this.$inertia.post(route("operador.reportes.eliminacion_total", this.inscripcion.id));
        
      // Hide the modal manually
      this.$nextTick(() => {
        this.$bvModal.hide("modal-eliminar-total");
      });
    },
    handleOkeliminarPostulante(bvModalEvt) {
      // Prevent modal from closing
      bvModalEvt.preventDefault();
      // Trigger submit handler
      this.handleSubmitEliminarPostulante();
    },
    handleSubmitEliminarPostulante() {
      
      //console.log("Eliminando inscripción " + this.inscripcion.id)

      this.$inertia.post(route("operador.reportes.eliminacion_postulante", this.inscripcion.id));
        
      // Hide the modal manually
      this.$nextTick(() => {
        this.$bvModal.hide("modal-eliminar-postulante");
      });
    },
    handleOkeliminarRegistro(bvModalEvt) {
      // Prevent modal from closing
      bvModalEvt.preventDefault();
      // Trigger submit handler
      this.handleSubmitEliminarRegistro();
    },
    handleSubmitEliminarRegistro() {
      
      //console.log("Eliminando inscripción " + this.inscripcion.id)

      this.$inertia.post(route("operador.reportes.eliminacion_registro", this.inscripcion.id));
        
      // Hide the modal manually
      this.$nextTick(() => {
        this.$bvModal.hide("modal-eliminar-registro");
      });
    },
    
    async loadProvinciasEdu(departamento_id) {
      let me = this;

      await axios
        .get(`api/ubigeos/${departamento_id}/provincias`)
        .then(function (response) {
          me.provincias_cole = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
      /*const response = await axios.get(`api/ubigeos/${this.Dedu}/provincias`);
      this.provincias_cole = response.data;*/
    },
    async loadDistritosEdu(provincia_id) {
      let me = this;

      await axios
        .get(`api/ubigeos/${provincia_id}/distritos`)
        .then(function (response) {
          me.distritos_cole = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
      /*const response = await axios.get(
        `api/ubigeos/${this.Dedu}/${this.Predu}/distritos`
      );
      this.distritos_cole = response.data;*/
    },
    async loadColegios(colegio_ubig) {
      let me = this;

      await axios
        .get(`api/colegios/in/${colegio_ubig}`)
        .then(function (response) {
          me.colegios = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
      
    },
  },
  computed: {
    getYears() {
      let currentYear = new Date().getFullYear();
      let initRange = currentYear - 50;
      var years = [];
      for (let i = currentYear; i >= initRange; i--) {
        years.push(i);
      }
      return years;
    },
  },
};
</script>

<style lang="css" scoped>
.pdfobject-container {
  width: 100%;
  /*max-width: 600px;*/
  height: 800px;
  /*margin: 2em 0;*/
}

.pdfobject {
  border: solid 1px #666;
}
#results {
  padding: 1rem;
}
.hidden {
  display: none;
}
.success {
  color: #4f8a10;
  background-color: #dff2bf;
}
.fail {
  color: #d8000c;
  background-color: #ffbaba;
}
</style>
