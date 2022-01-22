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
        <b-button
          class="float-right mx-1"
          v-b-modal.modal-rechazo
          variant="danger"
        >
          Rechazar
        </b-button>
        <b-button
          v-if="this.atencion.razon"
          class="btn btn-info float-right mx-1"
          v-b-modal.modal-ver-observaciones
          variant="info"
        >
          Observaciones hechas
        </b-button>
        <b-button
          class="float-right mx-1"
          v-b-modal.modal-observacion
          variant="warning"
        >
          Observar
        </b-button>
        <b-button
          class="float-right mx-1"
          v-b-modal.modal-derivacion
          variant="primary"
        >
          Derivar
        </b-button>
        <b-button class="float-right mx-1" variant="success" @click="Aceptar">
          Aceptar
        </b-button>
      </div>
      <div class="card-body">
        <jet-validation-errors class="tw-mb-4" />
        <b-row>
          <h3 class="ml-3">
            <b-badge variant="info">{{
              inscripcion.proceso_fase.nombre
            }}</b-badge>
          </h3>
          <h3 class="ml-3" v-if="tipo_extraordinario">
            <b-badge variant="info">{{
              tipo_extraordinario.descripcion
            }}</b-badge>
          </h3>
        </b-row>

        <b-row>
          <h4 class="ml-3" v-if="alumno_unsa.length > 0">
            <b-badge variant="danger">ALUMNO UNSA</b-badge>
          </h4>
          <h4 class="ml-3" v-if="postulante.postulante_antiguo">
            <b-badge variant="warning">POSTULANTE ANTIGUO</b-badge>
          </h4>
          <h4 class="ml-3" v-if="ceprunsa2022">
            <b-badge variant="danger">Ceprunsa FASE II 2022 </b-badge>
          </h4>
        </b-row>

        <b-row>
          <b-col cols="2">
            <b-nav vertical v-for="d in documentacion" :key="d.id">
              <b-nav-item :active="d.active">
                <b-card v-on:click="loadDocument(d)">
                  <h5 class="card-title text-uppercase mb-0">
                    {{ d.tipo_doc.titulo }}
                  </h5>
                </b-card>
              </b-nav-item>
            </b-nav>
          </b-col>
          <b-col cols="2">
            <b-list-group flush>
              <h5>
                <b-list-group-item>
                  <b-row>
                    Fecha de Pre-Inscripción:
                    <b>{{ fecha_pre_inscripcion }}</b>
                  </b-row>
                </b-list-group-item>
                <b-list-group-item v-if="estado_inscripcion.estado == '3' && estado_inscripcion.condicion == true">
                  <b-row>
                    Fecha de Aceptacion:
                    <b >{{estado_inscripcion.fecha_atendido.split(" ", -1)[0]}} </b>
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
                    Apellido Paterno:<b-form-input
                      type="text"
                      v-model="datos.fathername"
                    ></b-form-input>
                    Apellido Materno:<b-form-input
                      type="text"
                      v-model="datos.mothername"
                    ></b-form-input>
                    Nombres:<b-form-input
                      type="text"
                      v-model="datos.firstname"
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
                  <b-row v-else> Sexo: {{ datos.postulante.sexo }} </b-row>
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
                    <b-form-input v-model="ubigeo"></b-form-input>
                  </b-row>
                  <b-row v-else>
                    Ubigeo Nacimiento:
                    {{ datos.postulante.ubigeo_nacimiento.dpto }}
                    {{ datos.postulante.ubigeo_nacimiento.prov }}
                    {{ datos.postulante.ubigeo_nacimiento.dist }}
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
                        <option :value="null" disabled>Seleccione...</option>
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
                  <b-row> Telefono: {{ postulante.telefono }} </b-row>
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
                  <b-row v-if="datos.postulante.universidad">
                    Universidad:
                    {{ datos.postulante.universidad.nombre }}
                  </b-row>
                </b-list-group-item>
                <b-list-group-item>
                  <b-row v-if="postulante.colegio.tipo == '1'">
                    Colegio Nacional
                  </b-row>
                  <b-row v-else-if="postulante.colegio.tipo == '2'">
                    Colegio Parroquial
                  </b-row>
                  <b-row v-else-if="postulante.colegio.tipo == '3'">
                    Colegio Particular
                  </b-row>
                </b-list-group-item>
                <b-list-group-item>
                  <b-row v-if="postulante.colegio_ext != null">
                    {{ postulante.colegio_ext }}
                  </b-row>
                  <b-row v-else>
                    {{ postulante.colegio.nombre }}
                  </b-row>
                </b-list-group-item>
                <b-list-group-item>
                  <b-row>
                    Ubigeo del colegio:
                  </b-row>
                  <b-row>
                    {{postulante.colegio_distrito +" - "+
                    postulante.colegio_provincia +" - "+
                    postulante.colegio_departamento}}
                  </b-row>
                </b-list-group-item>
                <b-list-group-item>
                  <b-row>Recibos Generados:</b-row>
                  <b-row v-for="recibo in recibos" :key="recibo.id">
                    <b v-if="recibo.tipo_pag == 'I'">Inscripcion</b>
                    <b v-if="recibo.tipo_pag == 'P1'">Pension 1</b>
                    <b v-if="recibo.tipo_pag == 'P2'">Pension 2</b>
                    <b v-if="recibo.tipo_pag == 'P3'">Pension 3</b>
                    <b v-if="recibo.tipo_pag == 'C'">Cambio Carrera</b>
                    <b v-if="recibo.tipo_pag == 'R'">Reintegro</b>
                    (S/{{ recibo.monto_calculado }})
                  </b-row>
                </b-list-group-item>
                <b-list-group-item> </b-list-group-item>
                <b-list-group-item>
                  <b-row>
                    <p>
                      Programa Estudios:
                      {{ inscripcion.escuela.nesc }}
                    </p>
                    <p v-if="inscripcion.especialidad">
                      Especialidad:
                      {{ inscripcion.especialidad.nomesp }}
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
                      @click="validacion_escuelas_por_apn_fecha_nac()"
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
    <b-modal
      id="modal-rechazo"
      ref="modal"
      title="Rechazar inscripcion"
      @ok="handleSubmitRechazar"
    >
      <form ref="form" @submit.stop.prevent="handleSubmitRechazar">
        <b-form-group
          label="Motivo"
          label-for="motivo"
          invalid-feedback="Un motivo es requerido"
          :state="sobservacion"
        >
          <b-form-textarea
            id="motivo"
            v-model="pobservacion.razon"
            placeholder="Ingrese el motivo del rechazo de la inscripcion"
            rows="3"
            max-rows="6"
            required
            :state="sobservacion"
          ></b-form-textarea>
        </b-form-group>
      </form>
    </b-modal>
    <b-modal
      id="modal-ver-observaciones"
      ref="modal"
      title="Observaciones hechas"
    >
      <b-form-textarea
        id="textarea-plaintext"
        plaintext
        :value="atencion.razon"
      ></b-form-textarea>
    </b-modal>
    <b-modal
      id="modal-observacion"
      ref="modal"
      title="Observaciones"
      @show="resetModalobservar"
      @hidden="resetModalobservar"
      @ok="handleOk"
    >
      <form ref="form" @submit.stop.prevent="handleSubmit">
        <b-form-group label="Documentacion" v-slot="{ ariaDescribedby }">
          <b-form-checkbox
            v-for="d in documentacion"
            v-model="pobservacion.doc_observados"
            :key="d.id"
            :value="d.id"
            :aria-describedby="ariaDescribedby"
            name="flavour-3a"
          >
            {{ d.tipo_doc.titulo }}
          </b-form-checkbox>
        </b-form-group>
        <b-form-group
          label="Observacion"
          label-for="name-input"
          invalid-feedback="Observacion es requerido"
          :state="sobservacion"
        >
          <b-form-textarea
            id="observacion"
            v-model="pobservacion.razon"
            placeholder="Ingrese la observacion"
            rows="3"
            max-rows="6"
            required
            :state="sobservacion"
          ></b-form-textarea>
        </b-form-group>
      </form>
    </b-modal>
    <b-modal
      id="modal-derivacion"
      ref="modal"
      title="Derivacion"
      @show="resetModalderivar"
      @hidden="resetModalderivar"
      @ok="handleOkderivar"
    >
      <form ref="form" @submit.stop.prevent="handleSubmitderivar">
        <b-form-group label="Operadores">
          <b-form-select
            v-model="pderivacion.op_destino_id"
            :options="operadores"
            class="mb-3"
            value-field="operador.id"
            text-field="nombre"
            disabled-field="notEnabled"
          >
            <template #first>
              <b-form-select-option :value="null" disabled
                >-- Seleccion un operador --</b-form-select-option
              >
            </template>
          </b-form-select>
        </b-form-group>
        <b-form-group
          label="Indicacion"
          label-for="name-input"
          invalid-feedback="Indicacion es requerido"
          :state="sderivar"
        >
          <b-form-textarea
            id="indicacion"
            v-model="pderivacion.razon"
            placeholder="Ingrese la indicación"
            rows="3"
            max-rows="6"
            required
            :state="sderivar"
          ></b-form-textarea>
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
    "alumno_unsa",
    "modalidad",
    "escuelas_pre",
    "recibos",
    "tipo_extraordinario",
    "ceprunsa2022",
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
      ubigeo: "",
      edad_actual: 0,
      editar: true,
      cancelar: false,
      guardar: false,
      fecha_pre_inscripcion: null,
      estado_inscripcion: {
        estado: this.atencion.estado,
        // fecha_asignado: this.atencion.fecha_asignado,
        fecha_atendido: this.atencion.fecha_atendido,
        condicion: this.atencion.condicion
      },
      //exoneracion:false,
      tabs: [
        {
          name: "Inicio",
          path: route("admin.dashboard"),
        },
        {
          name: "Validaciones",
          path: route("operador.validaciones"),
        },
        {
          name: "Atención",
          path: "#",
          active: true,
        },
      ],
      pobservacion: {
        razon: "",
        indicador: "O",
        doc_observados: [],
      },
      pderivacion: {
        razon: "",
        op_destino_id: null,
      },
      archivo_id: null,
    };
  },
  created() {
    //this.exoneracion_por_dni()
    console.log("el estado y la fecha de inscripcion:", this.inscripcion);
    console.log("el estado y la fecha de inscripcion:", this.estado_inscripcion);
    this.fecha_pre_inscripcion = this.inscripcion.created_at.split(" ", -1)[0];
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
  mounted() {
    this.loadDocument(this.documentacion[0]);
  },
  watch: {
    escuela(newValue, oldValue) {
      const escuela = this.escuelas_pre.find(
        (escuela) => escuela.nues === newValue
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
        const response = await axios.get(`api/escuelas/${nues}/especialidades`);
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
              apellidos: this.datos.fathername + "/" + this.datos.mothername,
              nombres: this.datos.firstname,
              fecha_nac: this.datos.postulante.fnac,
              sexo: this.datos.postulante.sexo,
            },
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
        const response = await axios.get(`/validar/ingresantes_por_proceso`, {
          params: {
            apPaterno: this.datos.fathername,
            apMaterno: this.datos.mothername,
            nombres: this.datos.firstname,
            ndoc: this.datos.ndoc,
            apellidos: this.datos.fathername + "/" + this.datos.mothername,
            nombres: this.datos.firstname,
            fecha_nac: this.datos.postulante.fnac,
            sexo: this.datos.postulante.sexo,
            anio_ingreso: this.modalidad.anho,
            proceso_fase_id: this.modalidad.id,
            postulante_id: this.postulante_id,
          },
        });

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
        ndoc: this.datos.ndoc,
        /*escuela: this.escuela,
        especialidad: this.especialidad,
        instrumento: this.instrumento,*/
      };
      const promise = axios.post(
        route("operador.asignaciones.update_data", this.atencion.id),
        data
      );
      return promise
        .then((response) => {
          if (!response.data.error) {
            this.editar = true;
            this.cancelar = false;
            this.guardar = false;
            this.$bvToast.toast(response.data.successMessage, {
              title: "Actualizacion de datos",
              variant: "success",
              solid: true,
            });
          } else {
            this.$bvToast.toast(response.data.successMessage, {
              title: "Actualizacion de datos",
              variant: "danger",
              solid: true,
            });
          }
        })
        .catch((error) => {
          console.log(error);
        });
    },
    async loadDocument(document) {
      if (this.archivo_id == document.archivo_id) {
        return;
      }

      this.documentacion.map((x) => {
        if (x.id != document.id) {
          x.active = false;
        } else {
          x.active = true;
        }
      });

      this.archivo_id = document.archivo_id;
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
      let ruta = route("files.load", { archivo_id: this.archivo_id });
      PDFObject.embed(ruta, "#pdf-viewer", options);
    },
    Aceptar() {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro de aceptar esta inscripcion?", {
          title: "Aceptar Inscripcion",

          okVariant: "success",
          okTitle: "Aceptar",
          cancelTitle: "Cancelar",
          footerClass: "p-2",
          hideHeaderClose: false,
        })
        .then((value) => {
          //this.boxTwo = value
          if (value) {
            // if confim
            this.$inertia.get(
              route("operador.confirmar_preinscripcion", {
                atencion: this.atencion.id,
              })
            );
          }
        })
        .catch((err) => {
          // An error occurred
        });
    },
    checkFormValidityobservar() {
      const valid = this.$refs.form.checkValidity();
      this.sobservacion = valid;
      return valid;
    },
    resetModalobservar() {
      this.pobservacion.doc_observados = [];
      this.pobservacion.razon = "";
      this.pobservacion.indicador = "O";
    },
    handleOk(bvModalEvt) {
      // Prevent modal from closing
      bvModalEvt.preventDefault();
      // Trigger submit handler
      this.handleSubmit();
    },
    handleSubmit() {
      if (!this.checkFormValidityobservar()) {
        return;
      }
      if (this.pobservacion.doc_observados != []) {
        this.pobservacion.indicador = "D";
      }

      this.$inertia.put(
        route("operador.observar_preinscripcion", {
          atencion: this.atencion.id,
        }),
        this.pobservacion
      );
      // Hide the modal manually
      this.$nextTick(() => {
        this.$bvModal.hide("modal-observacion");
      });
    },
    checkFormValidityderivar() {
      const valid = this.$refs.form.checkValidity();
      this.sderivar = valid;
      return valid;
    },
    resetModalderivar() {
      this.pderivacion.razon = "";
      this.pderivacion.op_destino_id = null;
    },
    handleOkderivar(bvModalEvt) {
      // Prevent modal from closing
      bvModalEvt.preventDefault();
      // Trigger submit handler
      this.handleSubmitderivar();
    },
    handleSubmitderivar() {
      if (!this.checkFormValidityderivar()) {
        return;
      }
      this.$inertia.post(
        route("operador.derivar", { atencion: this.atencion.id }),
        this.pderivacion
      );
      // Hide the modal manually
      this.$nextTick(() => {
        this.$bvModal.hide("modal-derivacion");
      });
    },
    handleSubmitRechazar() {
      if (!this.pobservacion.razon) {
        return;
      }
      this.$inertia.post(
        route("operador.rechazar", { atencion: this.atencion.id }),
        {
          motivo: this.pobservacion.razon,
        }
      );
      // Hide the modal manually
      this.$nextTick(() => {
        this.$bvModal.hide("modal-rechazo");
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

.nav-link.active > .card {
  border: 1px solid #f5f6f8 !important;
  border-color: #f46a6a !important;
}
</style>
