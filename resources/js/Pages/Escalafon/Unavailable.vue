<template>
  <admin-layout style="background-color:white">
    <h1> Sección no disponible.</h1>
    <!--Charts-->
  </admin-layout>
</template>

<script>
import * as chartConfigs from "@/Components/Graficos/config";
import LineChart from "@/Components/Graficos/LineChart.js";
import BarChart from "@/Components/Graficos/BarChart.js";
import Doughnut from "@/Components/Graficos/Doughnut.js";
import Pie from "@/Components/Graficos/Pie.js";
import HorizontalBar from "@/Components/Graficos/HorizontalBar.js";
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "admin.dashboard",
  props: [
    "modalidades_activas",
    "inscritos_escuela_dataset",
    "inscritos_escuela_labels",
    "atenciones_estado_dataset",
    "atenciones_estado_labels",
    "inscritos_estado_dataset",
    "inscritos_estado_labels",
    "inscritos_tipo_colegio_dataset",
    "inscritos_tipo_colegio_labels",
    "inscripciones_submodalidades_dataset",
    "inscripciones_submodalidades_labels",
    "inscripciones_area_dataset",
    "inscripciones_area_labels",
    "inscritos_suficiencia_labels",
    "inscritos_suficiencia_dataset"
  ],
  components: {
    AdminLayout,
    LineChart,
    BarChart,
    Doughnut,
    Pie,
    HorizontalBar,
  },
  data() {
    return {
      renderKey: 1,
      modalidad: null,
      bigLineChart: {
        chartData: {
          labels: [],
          datasets: [
            {
              label: "Cantidad",
              data: [],
            },
          ],
        },
        extraOptions: chartConfigs.blueChartOptions,
      },
      bigLineChartS: {
        chartData: {
          labels: [],
          datasets: [
            {
              label: "Cantidad",
              data: [],
            },
          ],
        },
        extraOptions: chartConfigs.blueChartOptions,
      },
      redBarChart: {
        chartData: {
          labels: [],
          datasets: [
            {
              label: "Cantidad",
              data: [],
            },
          ],
        },
        extraOptions: chartConfigs.lineChartOptionsBlue,
      },
      blueBarChart: {
        chartData: {
          labels: [],
          datasets: [
            {
              label: "Cantidad",
              data: [],
            },
          ],
        },
        extraOptions: chartConfigs.lineChartOptionsBlue,
      },
      grayBarChart: {
        chartData: {
          labels: [],
          datasets: [
            {
              label: "Cantidad",
              data: [],
            },
          ],
        },
        extraOptions: chartConfigs.lineChartOptionsBlue,
      },
      blackBarChart: {
        chartData: {
          labels: [],
          datasets: [
            {
              label: "Cantidad",
              data: [],
            },
          ],
        },
        extraOptions: chartConfigs.lineChartOptionsBlue,
      },
      blackBarChart2: {
        chartData: {
          labels: [],
          datasets: [
            {
              label: "Cantidad",
              data: [],
            },
          ],
        },
        extraOptions: chartConfigs.lineChartOptionsBlue,
      },
    };
  },
  mounted() {
    this.initredBarChart();
    this.initBigChart();
    this.initBigChartS();
    this.initblueBarChart();
    this.initgrayBarChart();
    this.initblackBarChart();
    this.initblackBarChart2();
  },
  created() {
    //console.log(this.modalidades_activas);
    // console.log(this.inscritos_estado_dataset);
    // console.log(this.inscritos_estado_labels);
    this.modalidad =
      this.modalidades_activas.length > 0 ? this.modalidades_activas[0].id : null;
  },
  methods: {
    updateBandejas() {
      /*var url = new URL(location.href)
      url.searchParams.set('option', '3')

      var modifiedUrl = url.toString();
      window.location.replace(modifiedUrl);
      console.log(modifiedUrl)*/
      this.renderKey++;
    },
    initBigChart() {
      let chartData = {
        datasets: [
          {
            label: "Cantidad",
            data: this.inscritos_escuela_dataset,
          },
        ],
        labels: this.inscritos_escuela_labels,
      };

      this.bigLineChart.chartData = chartData;
    },
    initBigChartS() {
      let chartData = {
        datasets: [
          {
            label: "Cantidad",
            data: this.inscritos_suficiencia_dataset,
          },
        ],
        labels: this.inscritos_suficiencia_labels,
      };

      this.bigLineChartS.chartData = chartData;
      // console.log(this.inscritos_suficiencia_labels);
      // console.log(this.inscritos_suficiencia_dataset);
    },
    initredBarChart() {
      let chartData = {
        datasets: [
          {
            label: "Cantidad",
            data: this.atenciones_estado_dataset,
          },
        ],
        labels: this.atenciones_estado_labels,
      };
      this.redBarChart.chartData = chartData;
    },
    initblueBarChart() {
      let chartData = {
        datasets: [
          {
            label: "Cantidad",
            data: this.inscritos_tipo_colegio_dataset,
          },
        ],
        labels: this.inscritos_tipo_colegio_labels,
      };
      this.blueBarChart.chartData = chartData;
    },
    initgrayBarChart() {
      let chartData = {
        datasets: [
          {
            label: "Cantidad",
            data: this.inscripciones_submodalidades_dataset,
          },
        ],
        labels: this.inscripciones_submodalidades_labels,
      };
      this.grayBarChart.chartData = chartData;
    },
    initblackBarChart() {
      let chartData = {
        datasets: [
          {
            label: "Cantidad",
            data: this.inscripciones_area_dataset,
          },
        ],
        labels: this.inscripciones_area_labels,
      };
      this.blackBarChart.chartData = chartData;
    },
    initblackBarChart2() {
      let chartData = {
        datasets: [
          {
            label: "Cantidad",
            data: this.inscritos_estado_dataset,
          },
        ],
        labels: this.inscritos_estado_labels,
      };
      this.blackBarChart2.chartData = chartData;
    },
  },
};
</script>