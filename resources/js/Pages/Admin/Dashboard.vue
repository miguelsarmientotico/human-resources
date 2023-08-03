<template>
  <admin-layout>
    <!--<h1 style="text-align: center; margin-top: 2.5rem; color:#64001D;"> Bienvenido! </h1>-->
    <!--Charts-->
    <div class="row">
        <div class="col-xl-4">
          <b-card header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="mb-1 text-uppercase text-muted ls-1">
                  Cantidad de Personas por Sexo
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
        <div class="col-xl-4">
          <b-card header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="mb-1 text-uppercase text-muted ls-1">
                  Cantidad de Personas por Estado Civil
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
                <h6 class="mb-1 text-uppercase text-muted ls-1">
                  Cantidad de Personas por Sexo y Edad
                </h6>
              </b-col>
            </b-row>

            <BarChart :height="350" ref="barChart" :chart-data="rededadChart.chartData" :chart-options="rededadChart.extraOptions.legend">
            </BarChart>
          </b-card>
        </div>
          

      
        <!--<div class="col-xl-4">
          <b-card header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="mb-1 text-uppercase text-muted ls-1">
                  Cantidad de Trabajadores por Categoria
                </h6>
              </b-col>
            </b-row>
            <Doughnut :height="350" ref="barChart" :chart-data="blueBarChart.chartData">
            </Doughnut>
          </b-card>
        </div>-->
      </div>
      <!--<div class="row">
        <div class="col-xl-12">
          <b-card type="default" header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="mb-1 text-uppercase text-muted ls-1">
                  Cantidad de Trabajadores por Dependencia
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
      </div>-->
      <!--<div class="row">
        <div class="col-xl-12">
          <b-card type="default" header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="mb-1 text-uppercase text-muted ls-1">
                  Cantidad de Personas por edad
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
      </div>-->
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
import { useAdminNavStore } from '@/Store/admin-nav';

export default {
  name: "admin.dashboard",
  props: [
    "personas_sexo_dataset",
    "personas_sexo_labels",
    "personas_estado_civil_dataset",
    "personas_estado_civil_labels",
    "personas_dependencias_dataset",
    "personas_dependencias_labels",
    "personas_categoria_dataset",
    "personas_categoria_labels",
    "personas_categoria_edad_dataset",
    "personas_categoria_edad_labels",
    "personas_edad_masculino_dataset",
    "personas_edad_femenino_dataset",
    "personas_edad_labels",
    "personas_edad_nodefinidos_dataset",
    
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
      rededadChart: {
        chartData: {
          labels: [],
          datasets: [
            {
              label: "Cantidad",
              data: [],
            },
          ],
        },
        extraOptions: {
          responsive: true,
          legend: {
            display: true,
            labels: ["a","b"],
          },
          title: {
            display: true,
            text: 'Monthly Income'
          },
          scales: {
            yAxes: [
              {
                ticks: {
                  beginAtZero: true
                }
              }
            ]
          }
        },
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
    this.initedadBarChart();
    console.log(this.personas_edad_nodefinidos_dataset);

  },
  created() {
    //console.log(this.modalidades_activas);
    // console.log(this.inscritos_estado_dataset);
    // console.log(this.inscritos_estado_labels);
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
    initedadBarChart() {
      let chartData = {
        datasets: [
          {
            label: "No definidos",
            data: this.personas_edad_nodefinidos_dataset,
            backgroundColor: '#c90722',
          },
          {
            label: "Masculinos",
            data: this.personas_edad_masculino_dataset,
            backgroundColor: '#123bd1',
          },
           {
            label: "Femeninos",
            data: this.personas_edad_femenino_dataset,
             backgroundColor: '#0ae338',
           },
        ],
        labels: this.personas_edad_labels,
      };
      let extraOptions = {
        legend:{
          display:true,
          labels:['varon','mujer']
        }
      }

      this.rededadChart.chartData = chartData;
      this.rededadChart.extraOptions = extraOptions;
    },
    initBigChart() {
      let chartData = {
        datasets: [
          {
            label: "Cantidad",
            data: this.personas_dependencias_dataset,
          },
        ],
        labels: this.personas_dependencias_labels,
      };

      this.bigLineChart.chartData = chartData;
    },
    initBigChartS() {
      let chartData = {
        datasets: [
          {
            label: "Cantidad",
            data: this.personas_categoria_edad_dataset,
          },
        ],
        labels: this.personas_categoria_edad_labels,
      };

      this.bigLineChartS.chartData = chartData;
    },
    initredBarChart() {
      let chartData = {
        datasets: [
          {
            label: "Cantidad",
            data: this.personas_estado_civil_dataset,
          },
        ],
        labels: this.personas_estado_civil_labels,
      };
      this.redBarChart.chartData = chartData;
    },    
    initblueBarChart() {
      let chartData = {
        datasets: [
          {
            label: "Cantidad",
            data: this.personas_categoria_dataset,
          },
        ],
        labels: this.personas_categoria_labels,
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
            data: this.personas_sexo_dataset,
          },
        ],
        labels: this.personas_sexo_labels,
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
        labels:this.inscritos_estado_labels,
      };
      this.blackBarChart2.chartData = chartData;
    },
  },
};
</script>
