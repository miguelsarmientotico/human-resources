<template>
  <admin-layout>
    <!--<h1 style="text-align: center; margin-top: 2.5rem; color:#64001D;"> Bienvenido! </h1>-->
    <!--Charts-->
    <div class="row">
      <div class="col-xl-12">
          <b-card header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="mb-1 text-uppercase text-muted ls-1">
                  Cantidad de personas registradas por día
                </h6>
              </b-col>
            </b-row>

            <LineChart :height="350" ref="barChart" :chart-data="rededadChart3.chartData" :chart-options="rededadChart3.extraOptions.legend">
            </LineChart>
          </b-card>
        </div>
      </div>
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
      </div>
      <div class="row">
        <div class="col-xl-4">
          <b-card header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="mb-1 text-uppercase text-muted ls-1">
                  Validaciones Datos Personales
                </h6>
              </b-col>
            </b-row>
            <HorizontalBar
              :height="350"
              ref="barChart"
              :chart-data="validaciones_datos_personales"
            >
            </HorizontalBar>
          </b-card>
        </div>
        <div class="col-xl-4">
          <b-card header-classes="bg-transparent">
            <b-row align-v="center" slot="header">
              <b-col>
                <h6 class="mb-1 text-uppercase text-muted ls-1">
                  Validaciones CV
                </h6>
              </b-col>
            </b-row>
            <HorizontalBar
              :height="350"
              ref="barChart"
              :chart-data="validaciones_cv"
            >
            </HorizontalBar>
          </b-card>
        </div>
      </div>
      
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
import axios from "axios";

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
    "users_dia_datasets",
    "users_dia_labels",
    "personas_validacion_datasets",
    "personas_validacion_labels"
    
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
      validaciones_datos_personales: null,
      validaciones_cv: null,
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
      rededadChart3: {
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
            labels: ["a"],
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
      blackBarChart4: {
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
    this.initedadBarChart3();
    this.initblackBarChart4();

  },
  created() {
    this.initChartValidacionesToDatosPersonales();
    this.initChartValidacionesToCv();
  },
  methods: {
    updateBandejas() {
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
    initedadBarChart3() {
      let chartData = {
        datasets: [
          {
            label: "Registrados",
            data: this.users_dia_datasets,
            backgroundColor: '#c90722',
          },
        ],
        labels: this.users_dia_labels,
      };
      let extraOptions = {
        legend:{
          display:true,
          labels:['registrados']
        }
      }

      this.rededadChart3.chartData = chartData;
      this.rededadChart3.extraOptions = extraOptions;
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
    initblackBarChart4() {
      let chartData = {
        datasets: [
          {
            label: "Numero de personas",
            data: [40, 20, 12],
            backgroundColor: '#123bd1'
          },
        ],
        labels: [ 'January', 'February', 'March'],
      };
      this.blackBarChart4.chartData = chartData;
    },
    async initChartValidacionesToDatosPersonales() {
      const resp = await axios.get('escalafon/reportes/1');
      const data = resp.data;
      console.log('dataaa', data);

      let chartData = {
        datasets: [
          {
            label: "Numero de personas",
            data: data.data,
            backgroundColor: '#123bd1'
          },
        ],
        labels: data.labels,
      };
      this.validaciones_datos_personales = chartData;
    },
    async initChartValidacionesToCv() {
      const resp = await axios.get('escalafon/reportes/2');
      const data = resp.data;

      let chartData = {
        datasets: [
          {
            label: "Numero de personas",
            data: data.data,
            backgroundColor: '#123bd1'
          },
        ],
        labels: data.labels,
      };
      this.validaciones_cv = chartData;
    },
  },
};
</script>
