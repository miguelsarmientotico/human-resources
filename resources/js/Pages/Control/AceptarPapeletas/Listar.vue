<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')" v-if="$permissions.can([{ name: 'Listar Inicio' }])">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.aceptar_papeletas.iniciar')" v-if="$permissions.can([{ name: 'Autorizar Papeleta' }])">Autorizar Salida</inertia-link>
          </li>
        </ol>
      </div>
      <div class="card-body">
        <b-alert show variant="success" v-if="$page.props.successMessage">
          {{ $page.props.successMessage }}</b-alert
        >
        <b-alert show variant="danger" v-if="$page.props.errorMessage">
          {{ $page.props.errorMessage }}
        </b-alert>
        <FullCalendar ref="calendarSalida" id='calendar' :options="calendarOptions"/>
        <b-modal
          v-model="modalShow"  
          id="aceptacion-papeleta"
          ref="modal"
          title="Autorizar salida"
          hide-footer
          scrollable
          >
          <b v-if="papeleta">
              Autorización de salida solicitada del tipo {{papeleta.tipo_papeleta.nombre}} desde las {{ papeleta.hora_salida | hora}} hasta las {{papeleta.hora_retorno_propuesto | hora}} horas, 
              perteneciente a {{papeleta.contrato.persona.apellido_paterno + ' ' + papeleta.contrato.persona.apellido_materno + ', ' + 
              papeleta.contrato.persona.nombres}} {{papeleta.dependencia_destino ? 'hacia ' + papeleta.dependencia_destino.nombre : (papeleta.destino ? 
              'hacia ' + papeleta.destino : '')}}
          </b>
          <br>
          <b v-if="papeleta">
            Asunto: {{papeleta.asunto}}
          </b>
          <b-form style="margin-top: 20px">
            <div class="row justify-content-center">
              <b-button
                  @click="actualizar_papeleta('Aceptado')"
                  variant="success"
                  style="margin-top:20px; margin-right:10px;"
              >
                  Aceptar
              </b-button>
              <b-button 
                  @click="actualizar_papeleta('Rechazado')"
                  variant="danger"
                  style="margin-top:20px;"
              >
                  Rechazar
              </b-button>
            </div>
          </b-form>
        </b-modal>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import FullCalendar from '@fullcalendar/vue';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import esLocale from "@fullcalendar/core/locales/es";
import moment from 'moment';
import 'quill/dist/quill.core.css';
import 'quill/dist/quill.snow.css';
import 'quill/dist/quill.bubble.css';
import { quillEditor } from 'vue-quill-editor';
// import PapeletasRetorno from "./PapeletasRetorno.vue";
const axios = require("axios");

export default {
  name: "control.aceptarPapeletas",
  components: {
    AdminLayout,
    FullCalendar,
    moment,
    quillEditor,
    // PapeletasRetorno,
  },
  data() {
    return {
      papeleta: null,
      modalShow: false,
      calendarOptions: {
        headerToolbar: {
          // left: 'timeGridDay,timeGridWeek',
          left: 'timeGridDay',
          center: 'title',
        },
        plugins: [ dayGridPlugin, timeGridPlugin, interactionPlugin ],
        initialView: 'timeGridDay',
        showNonCurrentDates: false,
        editable: false,
        selectable: true,
        eventOverlap: false,
        height: 600,
        slotMinWidth: 30,
        expandRows: true,
        slotEventOverlap: false,
        // dayHeaderFormat: {
        //   weekday: 'long', month: 'numeric', day: 'numeric', omitCommas: true
        // },
        eventMaxStack: 6,
        slotDuration: '00:30',
        allDaySlot: false,
        views: {
          dayGrid: {
              dayMaxEventRows: 2
          }
        },
        eventTimeFormat: {
          hour: '2-digit',
          minute: '2-digit',
          meridiem: true
        },
        locale: esLocale,
        events: [
        {
            "title": "Solicitud 4",
            "start": "2022-09-21T11:30:00",
            "end": "2022-09-21T13:30:00",
            "estado": "Pendiente",
            "color": "Orange"
          },
          {
            "title": "Solicitud 1",
            "start": "2022-09-21T08:30:00",
            "end": "2022-09-21T13:30:00",
            "estado": "Pendiente",
            "color": "Orange"
          },
          {
            "title": "Solicitud 3",
            "start": "2022-09-21T09:00:00",
            "end": "2022-09-21T12:00:00",
            "estado": "Pendiente",
            "color": "Orange"
          },
          {
            "title": "Solicitud 2",
            "start": "2022-09-22T09:00:00",
            "end": "2022-09-22T11:00:00",
            "estado": "Pendiente",
            "color": "Orange"
          },
        ],
        eventClick: function(view) {
          this.papeleta = this.calendarOptions.events.find(event => event.id == view.event._def.publicId);
          if(this.papeleta.estado === 'Pendiente' && this.papeleta.fecha === moment().format('YYYY-MM-DD')  && this.$permissions.can([{ name: 'Autorizar Papeleta' }])){
            this.modalShow = true;
          }
        }.bind(this)
      },
      estados: ['Aceptado', 'Rechazado'],
      editorOption: {
        placeholder: 'Ingrese la observación de la papeleta'
      },
    };
  },
  filters: {
    fecha: function (date) {      
      return moment(date).format("DD-MM-YYYY")      
    },
    fecha_hora: function (date) {      
      return moment(date).format("DD-MM-YYYY, hh:mm A")      
    },
    hora: function (date) {
      return moment(date, 'HH:mm:ss').format('HH:mm');      
    }
  },
  created() {
    this.get_papeletas();
  },
  watch:{
    modalShow: function(value) {
      if(value === false){
        this.papeleta = null;
      }
    },
  },
  methods: {
    get_papeletas() {
      axios.get('control/aceptar_papeletas')
      .then(response => {
        
        const papeletas = response.data;
        papeletas.forEach(papeleta => {
          papeleta.start = papeleta.fecha + "T" + papeleta.hora_salida;
          papeleta.end = papeleta.fecha + "T" + papeleta.hora_retorno_propuesto;
          papeleta.title = papeleta.contrato.persona.apellido_paterno + ' ' + papeleta.contrato.persona.apellido_materno + ', ' + 
          papeleta.contrato.persona.nombres;
          if(papeleta.estado === 'Pendiente'){
            papeleta.color = 'orange';    
          }else if(papeleta.estado === 'Aceptado'){
            papeleta.color = 'green'; 
          }    
        });
        console.log("Mostrando2",papeletas);
        // this.$refs.papeletasRetornoComponente.get_papeletas();
        this.calendarOptions.events = papeletas;
      });
    },
    onFiltered(filteredItems) {
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
    actualizar_papeleta(estado){
      axios.post(route('control.papeleta.actualizar', this.papeleta.id), {
        estado: estado,
      }).then((resp)=>{
        if(!resp.data.error){
          this.makeToast('success', true, resp.data.successMessage)
          this.get_papeletas();
        }else{
            this.makeToast('danger', true, resp.data.errorMessage)
        }
        this.modalShow = false;
      })
    },
    makeToast(variant = null, append = false, mensaje) {
      this.$bvToast.toast(mensaje, {
        title: 'Actualización de Papeleta',
        toaster: 'b-toaster-bottom-right',
        solid: true,
        variant: variant,
        appendToast: append
      })
    },
    onEditorBlur(quill) {
      //console.log('editor blur!', quill)
    },
    onEditorFocus(quill) {
      //console.log('editor focus!', quill)
    },
    onEditorReady(quill) {
      //console.log('editor ready!', quill)
    },
  },
};
</script>
<style>
/* .fc-event, .fc-event-dot {
    background-color: #c8f2f6 !important;
} */
#calendar {
    margin: 0 auto;
}

.fc-event-time, .fc-event-title {
text-align: 'left';
}
.fc-timeline-event .fc-content {
  overflow: visible;
}

.fc-event-title {
  overflow: visible;
}

.fc-timeline-event .fc-title {
  position: static !important; /* undo sticky */
  overflow: visible;
  text-align: 'left';
}

.fc .fc-button .fc-icon {
  vertical-align: bottom !important;
}
.fc-event {
  min-height: 45px;
}
/* .fc-event-main,
.fc-event-title {
  white-space: pre-wrap;
} */
/* .fc-event-title-container {
  padding: 2px 6px;
} */
</style>
