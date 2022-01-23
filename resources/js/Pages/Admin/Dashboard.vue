<template>
  <admin-layout>
    <b-card no-body>
      <div class="card-header">
        <select
          v-model="modalidad"
          @change="updateBandejas"
          class="float-right mr-2 mt-2 p-2"
        >
          <option v-for="p in modalidades_activas" :key="p.id" :value="p.id">
            {{ p.proceso + " " + p.fase + " " + p.anho }}
          </option>
        </select>
      </div>
      <div class="row">
        <div class="col-xl-12">
          <b-card type="default" header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="text-uppercase text-muted ls-1 mb-1">
                  Cantidad de Inscritos por Escuela
                </h6>
              </b-col>
            </b-row>
            <LineChart
              :height="350"
              ref="bigChart"
              :chart-data="bigLineChart.chartData"
              :extra-options="bigLineChart.extraOptions"
            >
            </LineChart>
          </b-card>
        </div>
      </div>
      <div class="row">
        <div class="col-xl-12">
          <b-card header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="text-uppercase text-muted ls-1 mb-1">
                  Cantidad de Expedientes por Estado de Inscripción
                </h6>
              </b-col>
            </b-row>

            <HorizontalBar
              :height="350"
              ref="barChart"
              :chart-data="blackBarChart2.chartData"
            >
            </HorizontalBar>
          </b-card>
        </div>
      </div>
      <div class="row">
        <div class="col-xl-12">
          <b-card type="default" header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="text-uppercase text-muted ls-1 mb-1">
                  Cantidad de Inscritos por Escuelas de SUFICIENCIA
                </h6>
              </b-col>
            </b-row>
            <LineChart
              :height="350"
              ref="bigChart"
              :chart-data="bigLineChartS.chartData"
              :extra-options="bigLineChartS.extraOptions"
            >
            </LineChart>
          </b-card>
        </div>
      </div>
      <div class="row">
        <div class="col-xl-4">
          <b-card header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="text-uppercase text-muted ls-1 mb-1">
                  Cantidad de Expedientes por Estado de Atención
                </h6>
              </b-col>
            </b-row>

            <BarChart :height="350" ref="barChart" :chart-data="redBarChart.chartData">
            </BarChart>
          </b-card>
        </div>
        <div class="col-xl-4">
          <b-card header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>

                <h6 class="text-uppercase text-muted ls-1 mb-1">
                  Cantidad de Expedientes por tipo de Colegio
                </h6>
              </b-col>
            </b-row> 
            <Doughnut :height="350" ref="barChart" :chart-data="blueBarChart.chartData">
            </Doughnut>
          </b-card>
        </div>

        <!--<div class="col-xl-4">
          <b-card header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="text-uppercase text-muted ls-1 mb-1">
                  Cantidad de Expedientes por submodalidades de Extraordinarios
                </h6>
              </b-col>
            </b-row>
            <Pie :height="350" ref="barChart" :chart-data="grayBarChart.chartData"> </Pie>
          </b-card>
        </div>-->

        <div class="col-xl-4">
          <b-card header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="text-uppercase text-muted ls-1 mb-1">
                  Cantidad de Inscritos por area
                </h6>
              </b-col>
            </b-row>
            <HorizontalBar
              :height="350"
              ref="barChart"
              :chart-data="blackBarChart.chartData"
            >
            </HorizontalBar>
          </b-card>
        </div>
      </div>
    </b-card>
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
