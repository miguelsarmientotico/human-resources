<template>
  <admin-layout>
    Reportes generales
    <div class="card">
      <b-form-select
        v-model="modalidad.sexo"
        :options="sexos"
        hidden
      >
        <!-- This slot appears above the options from 'options' prop -->
        <template #first>
          <b-form-select-option :value="null" disabled
            >-- Selecciona un sexo --</b-form-select-option
          >
        </template>
      </b-form-select>

      <b-table-simple
        hover
        small
        caption-top
        responsive
        bordered
        v-if="modalidad.sexo"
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
            <b-td class="text-left">Reporte de Prueba</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReporteTest"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i></b-button
            ></b-td>
          </b-tr>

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
      <b-table-simple
        hover
        small
        caption-top
        responsive
        bordered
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
            <b-td class="text-left">Reporte de Personas</b-td>
            <b-td class="text-center"
              ><b-button variant="outline-success" @click="getReportePersonas"
                ><i class="fas fa-file-excel fa-2x" variant="success"></i></b-button
            ></b-td>
          </b-tr>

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
      sexos: [
        'Masculino',
        'Femenino',
      ],
      modalidad: {
        sexo: null,
        id: null,
      },
      modalidades: [],
      reportDocname: "",
      columnasSeleccionadas: null,

      columns: [
        { key: "nombre", header: "Nombre" },
        { key: "dependencia_id", header: "Dependencia" },
        { key: "nombres", header: "Nombres" },
        { key: "apellido_paterno", header: "Apellido Paterno" },
        { key: "apellido_materno", header: "Apellido Materno" },
        { key: "nacionalidad", header: "Nacionalidad" },
        { key: "sexo", header: "Sexo" },
        { key: "edad", header: "Edad" },
        { key: "fecha_nacimiento", header: "Fecha Nacimiento" },
        { key: "correo_institucional", header: "Correo Institucional" },
        { key: "correo_principal", header: "Correo Pricncipal" },
        { key: "telefono", header: "Telefono" },
        { key: "celular", header: "Celular" },
        { key: "estado_civil", header: "Estodo Civil" },
        { key: "grupo_sanguineo", header: "Grupo Sanguineo" },
      ],
      columnKeys: {
        personas: [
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
          14
        ],
        test: [
          0,
          1,
        ],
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
    getReporteTest() {
      if (!this.modalidad.sexo) return;
      axios
        .post("reportes/inscritos", { sexo: this.modalidad.sexo })
        .then((response) => {
          this.reportDocname = "reporte_inscritos_" + this.nombre_modalidad;
          this.columnasSeleccionadas = this.columnKeys.test;
          this.reportData = response.data;
          console.log(this.reportData);
          this.$nextTick(function () {
            this.exportExcel();
          });
        })
        .catch((error) => {
          console.log(error);
        });
    },
    getReportePersonas() {
      axios
        .post("reportes/personas")
        .then((response) => {
          this.reportDocname = "reporte_personas_";
          this.columnasSeleccionadas = this.columnKeys.personas;
          console.log(this.columnasSeleccionadas);
          this.reportData = response.data;
          console.log(this.reportData);
          this.$nextTick(function () {
            this.exportExcel();
          });
        })
        .catch((error) => {
          console.log(error);
        });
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
