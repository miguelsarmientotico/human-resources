<template>
  <admin-layout>
    Reportes generales
    <div class="card">
      <b-form-select
        v-model="modalidad.year"
        :options="years"
        @change="modalidad.proceso_id = null"
      >
        <!-- This slot appears above the options from 'options' prop -->
        <template #first>
          <b-form-select-option :value="null" disabled
            >-- Selecciona un año --</b-form-select-option
          >
        </template>
      </b-form-select>
      <b-form-select
        v-model="modalidad.proceso_id"
        :options="procesos"
        :disabled="!modalidad.year"
        @change="buscarModalidades"
      >
        <!-- This slot appears above the options from 'options' prop -->
        <template #first>
          <b-form-select-option :value="null" disabled
            >-- Selecciona un proceso --</b-form-select-option
          >
        </template>
      </b-form-select>
      <b-form-select v-model="modalidad" :disabled="!modalidad.proceso_id">
        <!-- This slot appears above the options from 'options' prop -->
        <template #first>
          <b-form-select-option :value="null" disabled selected
            >-- Selecciona una modalidad --</b-form-select-option
          >
        </template>
        <b-form-select-option
          v-for="modalidad in modalidades"
          :value="modalidad"
          :key="modalidad.id"
          >{{ modalidad.text }}</b-form-select-option
        >
      </b-form-select>

      <b-table-simple
        hover
        small
        caption-top
        responsive
        bordered
        v-if="modalidad.id"
        class="p-4 w-50"
      >
        <caption>
          Universidad Nacional de San Agustin
        </caption>
        <b-thead head-variant="dark">
          <b-tr>
            <b-th colspan="2" class="text-center"
              >Reportes generales de este proceso</b-th
            >
          </b-tr>
          <b-tr>
            <b-th class="text-left">Reporte</b-th>
            <b-th class="text-center">Descarga</b-th>
          </b-tr>
        </b-thead>
        <b-tbody style="border: 2px solid #555555">
          <b-tr>
            <b-td class="text-left">Reporte de Inscritos</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteInscritos"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i></b-button
            ></b-td>
          </b-tr>
          <b-tr>
            <b-td class="text-left">Reporte de Preinscritos</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReportePreinscritos"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>
          <b-tr>
            <b-td class="text-left">Reporte de Inscritos Suficiencia</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteInscritosSuficiencia"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i></b-button
            ></b-td>
          </b-tr>
          <b-tr>
            <b-td class="text-left">Reporte de Preinscritos Suficiencia</b-td>
            <b-td class="text-center"
              ><b-button
                variant="outline-success"
                @click="getReportePreinscritosSuficiencia"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>
          <b-tr>
            <b-td class="text-left">Reporte de Aceptados No Pagados Suficiencia</b-td>
            <b-td class="text-center"
              ><b-button
                variant="outline-success"
                @click="getReporteAceptadoNoPagadoficiencia"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>
          <b-tr v-if="modalidad.activo == false">
            <b-td class="text-left"
              >Reporte de Ingresantes (Regularizacion de Expedientes)</b-td
            >
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteIngresantes"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>
          <b-tr v-if="modalidad.proceso_id == 2">
            <b-td class="text-left">Reporte de asignación de correos</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteAsignacionCorreos"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>

          <b-tr v-if="modalidad.proceso_id == 2">
            <b-td class="text-left">Reporte Ceprunsa por aulas</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReportePorAulas"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>

          <b-tr v-if="modalidad.proceso_id == 2">
            <b-td class="text-left">Reporte Ceprunsa general</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteCeprunsaGeneral"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i
              ></b-button>
            </b-td>
          </b-tr>

          <!-- <b-tr>
            <b-td class="text-left">Reporte de ingresantes</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i></b-button
            ></b-td>
          </b-tr>
          <b-tr>
            <b-td class="text-left">Reporte por colegios</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i></b-button
            ></b-td>
          </b-tr>
          <b-tr>
            <b-td class="text-left">Reporte por ubigeo</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i></b-button
            ></b-td>
          </b-tr>
          <b-tr>
            <b-td class="text-left">Reporte por carreras</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i></b-button
            ></b-td>
          </b-tr> -->
        </b-tbody>
        <b-tfoot>
          <download-excel
            :data="reportData"
            :fields="(fields = getFields())"
            ref="generator"
            :name="(name = getName())"
            style="display: none"
          ></download-excel>
        </b-tfoot>
      </b-table-simple>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import JsonExcel from "vue-json-excel";

export default {
  name: "operador.reportes.generales",
  props: ["procesos", "fases"],
  components: {
    AdminLayout,
    downloadExcel: JsonExcel,
  },
  data() {
    return {
      years: [
        2024,
        2023,
        2022,
        /*2021,
        2020,
        2019,
        2018,
        2017,
        2016,
        2015,
        2014,
        2013,
        2012,
        2011,
        2010,*/
      ],
      modalidad: {
        year: null,
        proceso_id: null,
        id: null,
      },
      modalidades: [],
      reportDocname: "",
      columnasSeleccionadas: null,

      columns: [
        { key: "escuela.facultad.nfac", header: "Facultad" }, // 0
        { key: "escuela.nesc", header: "Programa" }, // 1
        { key: "especialidad.nomesp", header: "Especialidad" },
        { key: "instrumento.nombre", header: "Instrumento" },
        { key: "codigo_web", header: "Codigo web" },
        { key: "nro_expediente", header: "Nro. de expediente" },
        { key: "postulante.user.firstname", header: "Nombres" },
        { key: "postulante.user.fathername", header: "Apellido Paterno" },
        { key: "postulante.user.mothername", header: "Apellido Materno" },
        { key: "postulante.user.docuTipo.desc", header: "Tipo de documento" }, // 0
        { key: "postulante.user.ndoc", header: "Nro. de documento" }, // 1
        { key: "postulante.telefono", header: "Telefono" },
        { key: "postulante.user.email", header: "Email" },
        { key: "postulante.fnac", header: "Fecha De Nacimiento" },
        { key: "postulante.ubigeo_direccion.description", header: "Lugar de Residencia" },
        { key: "postulante.sexo", header: "Sexo" },
        { key: "postulante.colegio.nombre", header: "Colegio" },
        { key: "postulante.colegio.ubig_dire_id", header: "Ubigeo del colegio" },
        { key: "ubicacion_colegio", header: "Ubicacion del colegio" }, // 0
        { key: "postulante.colegio.tipo", header: "Tipo de colegio" }, // 1
        { key: "postulante.ano_egre", header: "Anho de egreso" },
        { key: "postulante.universidad_id", header: "Universidad procedencia" },
        { key: "modalidad_postulacion", header: "Modalidad de postulacion" },
        { key: "sede", header: "Sede" },
        { key: "created_at", header: "Fecha de preinscripcion" },
        { key: "estado", header: "Estado de inscripcion" },
        { key: "situacion", header: "Situacion" },
        { key: "atenciones.0.razon", header: "Observacion" },
        { key: "user.postulante.id", header: "Id de postulante" },
        { key: "id", header: "Id de inscripcion" },
        { key: "aula_asignada.aula.nombre", header: "Aula" }, //28
        { key: "aula_asignada.turno.hora_inicio", header: "Turno" },
        { key: "correo_ceprunsa", header: "Correo Institucional" },
      ],
      columnKeys: {
        preinscritos: [
          0,
          1,
          2,
          3,
          4,
          5,
          6,
          7,
          8,
          9,
          10,
          11,
          12,
          13,
          14,
          15,
          16,
          17,
          18,
          19,
          20,
          21,
          22,
          23,
          24,
          25,
          28,
          29,
          30,
        ],
        inscritos: [1, 2, 3, 4],
      },
      reportData: [],
    };
  },
  computed: {
    nombre_modalidad() {
      return this.modalidades.length > 0
        ? this.modalidades.find((x) => x.value == this.modalidad.id).text
        : "";
    },
  },
  methods: {
    buscarModalidades() {
      this.modalidad.id = null;
      axios
        .get(`api/proceso_fases/${this.modalidad.year}/${this.modalidad.proceso_id}`)
        .then((response) => {
          this.modalidades = response.data;
        })
        .catch((error) => {
          console.log(error);
        });
    },
    getFields() {
      var myfields = {};
      if (this.columnasSeleccionadas) {
        this.columns.forEach((col, i) => {
          if (this.columnasSeleccionadas.includes(i)) {
            myfields[String(col.header)] = String(col.key);
          }
        });
      }

      return myfields;
    },
    getName() {
      return (
        this.reportDocname /*+ "_" + format(new Date(), "yyyy/mm/dd_HH:mm")*/ + ".xls"
      );
    },
    getReporteInscritos() {
      if (!this.modalidad.id) return;
      axios
        .post("operador/reportes/inscritos", { proceso_fase_id: this.modalidad.id })
        .then((response) => {
          this.reportDocname = "reporte_inscritos_" + this.nombre_modalidad;
          this.columnasSeleccionadas = this.columnKeys.preinscritos;
          this.reportData = response.data;
          this.$nextTick(function () {
            this.exportExcel();
          });
        })
        .catch((error) => {
          console.log(error);
        });
    },
    getReportePreinscritos() {
      if (!this.modalidad.id) return;
      axios
        .post("operador/reportes/preinscritos", { proceso_fase_id: this.modalidad.id })
        .then((response) => {
          this.reportDocname = "reporte_preinscritos_" + this.nombre_modalidad;
          this.columnasSeleccionadas = this.columnKeys.preinscritos;
          this.reportData = response.data;
          this.$nextTick(function () {
            this.exportExcel();
          });
        })
        .catch((error) => {
          console.log(error);
        });
    },
    getReporteInscritosSuficiencia() {
      if (!this.modalidad.id) return;
      axios
        .post("operador/reportes/inscritos-suficiencia", {
          proceso_fase_id: this.modalidad.id,
        })
        .then((response) => {
          //console.log(response.data);

          this.reportDocname = "reporte_inscritos-suficiencia_" + this.nombre_modalidad;
          this.columnasSeleccionadas = this.columnKeys.preinscritos;
          this.reportData = response.data;
          this.$nextTick(function () {
            this.exportExcel();
          });
        })
        .catch((error) => {
          console.log(error);
        });
    },
    getReportePreinscritosSuficiencia() {
      if (!this.modalidad.id) return;
      axios
        .post("operador/reportes/preinscritos-suficiencia", {
          proceso_fase_id: this.modalidad.id,
        })
        .then((response) => {
          //console.log(response.data);
          this.reportDocname =
            "reporte_preinscritos-suficiencia_" + this.nombre_modalidad;
          this.columnasSeleccionadas = this.columnKeys.preinscritos;
          this.reportData = response.data;
          this.$nextTick(function () {
            this.exportExcel();
          });
        })
        .catch((error) => {
          console.log(error);
        });
    },
    getReporteAceptadoNoPagadoficiencia() {
      if (!this.modalidad.id) return;
      axios
        .post("operador/reportes/aceptado-no-pagado-suficiencia", {
          proceso_fase_id: this.modalidad.id,
        })
        .then((response) => {
          //console.log(response.data);
          this.reportDocname =
            "reporte_aceptados-no-pagados-suficiencia_" + this.nombre_modalidad;
          this.columnasSeleccionadas = this.columnKeys.preinscritos;
          this.reportData = response.data;
          this.$nextTick(function () {
            this.exportExcel();
          });
        })
        .catch((error) => {
          console.log(error);
        });
    },
    getReporteAsignacionCorreos() {
      if (!this.modalidad.id) return;
      let URL =
        process.env.MIX_APP_URL +
        `/operador/reportes/correos-ceprunsa/${this.modalidad.id}`;
      window.open(URL, "_blank");
    },
    getReportePorAulas() {
      if (!this.modalidad.id) return;
      let URL =
        process.env.MIX_APP_URL +
        `/operador/reportes/inscritos-ceprunsa/${this.modalidad.id}`;
      window.open(URL, "_blank");
    },
    getReporteCeprunsaGeneral() {
      let URL =
        process.env.MIX_APP_URL +
        `/operador/reportes/inscritos-ceprunsa-general/${this.modalidad.id}`;
      window.open(URL, "_blank");
    },
    getReporteIngresantes() {
      window.open(route("operador.reportes.ingresantes", this.modalidad.id), "_blank");
    },
    exportExcel() {
      if (this.reportData.length > 0) {
        this.$refs.generator.generate();
      } else {
        alert("No existen filas para generar el excel");
      }
    },
  },
};
</script>
