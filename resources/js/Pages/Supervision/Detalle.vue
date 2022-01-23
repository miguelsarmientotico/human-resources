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
      </div>
      <div class="card-body">
        <template>
          <b-container>
            <b-card>
              <h3>Información del postulante - Detalle de la Inscripción</h3>
              <p><strong>Nombre: </strong>{{ this.nombre }}</p>
              <p><strong>Nro. Doc: </strong>{{ this.ndoc }}</p>
              <p><strong>Codigo Web: </strong>{{ this.inscripciones[0].codigo_web }}</p>
            </b-card>
          </b-container>
          <b-container>
            <b-card>
          <div v-for="i in inscripciones" :key="i.id">
            <p><strong>Proceso: </strong>{{ i.proceso_fase.nombre }}</p>
            <p><strong>Fecha de Preinscripcion: </strong>{{ i.created_at }}</p>
            <p v-if="i.estado == 1"><strong>Estado Final de Inscripcion: </strong>Preinscrito</p>
            <p v-else-if="i.estado == 2"><strong>Estado Final de Inscripcion: </strong>Sin Turno</p>
            <p v-else-if="i.estado == 3"><strong>Estado Final de Inscripcion: </strong>Inscrito</p>
            <p v-else-if="i.estado == 4"><strong>Estado Final de Inscripcion: </strong>Retirado</p>
            <p v-else-if="i.estado == 5"><strong>Estado Final de Inscripcion: </strong>Preinscripción Aceptada</p>
            <p v-else-if="i.estado == 6"><strong>Estado Final de Inscripcion: </strong>No Ingresante</p>
            <p v-else-if="i.estado == 7"><strong>Estado Final de Inscripcion: </strong>Ingresante</p>
            
            <p><strong>Atenciones: </strong></p>
            <div>
              <timeline>
                <timeline-item bg-color="#9dd8e0" v-for="a in i.atenciones" :key="a.id"> 
                  <div v-if="a.estado == 1">Estado: Por Revisar - <b>Condición: {{ a.condicion }}</b></div>
                  <div v-else-if="a.estado == 2">Estado: Observado - <b>Condición: {{ a.condicion }}</b></div>
                  <div v-else-if="a.estado == 3">Estado: Revisado - <b>Condición: {{ a.condicion }}</b></div>
                  <div v-else-if="a.estado == 4">Estado: Derivado - <b>Condición: {{ a.condicion }}</b></div>
                  Operador: {{ a.operador.user.full_name }} <br>
                  Asignado: {{ a.fecha_asignado }} - Atendido: {{ a.fecha_atendido }}
                  
                  </timeline-item>
              </timeline>
            </div>
            <br>
            <p><strong>Recibos: </strong></p>
            <timeline>
              <div v-for="r in i.recibos" :key="r.id">
                <timeline-item bg-color="#9dd8e0" v-for="c in r.recibo_conceptos" :key="c.recibo_id">
                  {{ c.concepto_monto.concepto.nombre }} - {{ c.monto_actual}} - Cargado: {{ r.cargado }}<p v-if="r.monto_pagado"> - Monto Pagado: {{ r.monto_pagado}}</p><p v-if="r.fecha_pagado"> - Fecha Pago: {{ r.fecha_pagado}}</p>
                </timeline-item>
              </div>
            </timeline>
          </div>
          </b-card>
          </b-container>
        </template>
      </div>
    </b-card>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import PDFObject from "pdfobject";
import Breadcum from "@/Components/Breadcum";
import JetValidationErrors from "@/Jetstream/ValidationErrors";
import ShowErrors from "@/Components/ShowErrors";
import { Timeline, TimelineItem, TimelineTitle } from 'vue-cute-timeline'
import 'vue-cute-timeline/dist/index.css'
export default {
  name: "supervision.detalle",
  props: [
    "inscripciones",
    "nombre",
    "ndoc"
  ],
  components: {
    AdminLayout,
    Breadcum,
    JetValidationErrors,
    ShowErrors,
    Timeline,
    TimelineItem,
    TimelineTitle,
  },
  data() {
    return {
      tabs: [
        {
          name: "Inicio",
          path: route("admin.dashboard"),
        },
        {
          name: "Busqueda General",
          path: route("supervision.busquedageneral"),
        },
        {
          name: "Revisar Inscripcion",
          path: "#",
          active: true,
        },
      ],
    };
  },
  created() {

  },
  watch: {
   
    
  },
  methods: {
  },
  computed: {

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
.flexTotal {
    display: flex;
}
.centered {
    display: flex;
    justify-content: center;
    align-items: center;
}
.flexCol {
    flex-direction: row;
}
.flexRow {
    flex-direction: column;
}
.widthTotal {
    width: 100%;
}
.heightTotal {
    height: 100px;
}
.marginHistory {
    margin: 10px
}
.sizeIcon {
    width: 20px;
    height: 20px;
}
.sizeLine {
    width: 20px;
    height: 80px;
}
</style>
