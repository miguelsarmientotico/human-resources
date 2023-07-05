<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')" v-if="$permissions.can([{ name: 'Listar Inicio' }])">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.papeletas_llegada.iniciar')" v-if="$permissions.can([{ name: 'Retorno Papeleta' }])">Retorno a Oficina</inertia-link>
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
        <FullCalendar ref="calendar_llegada" id='calendar-llegada' :options="calendarOptions"/>
        <b-modal
          v-model="modalShow"  
          id="modal-papeleta"
          ref="modal"
          title="Retorno a Oficina"
          hide-footer
          scrollable
          >
          <b v-if="papeleta">
              Papeleta de llegada del tipo {{papeleta.tipo_papeleta.nombre}} desde las {{ papeleta.hora_salida | hora}} hasta las {{papeleta.hora_retorno_propuesto | hora}} horas, 
              perteneciente a {{papeleta.contrato.persona.apellido_paterno + ' ' + papeleta.contrato.persona.apellido_materno + ', ' + 
              papeleta.contrato.persona.nombres}} {{papeleta.dependencia_destino ? 'desde "' + papeleta.dependencia_destino.nombre + '"' : (papeleta.destino ? 
              'desde "' + papeleta.destino + '"' : '')}}
          </b>
          <br>
          <b v-if="papeleta">
            Hora de llegada a destino: {{papeleta.hora_destino | hora}} <br>
            Asunto: {{papeleta.asunto}}
          </b>
          <GmapMap
            v-if="papeleta && papeleta.latitud"
            :center="{lat:papeleta.latitud, lng:papeleta.longitud}"
            :zoom="17"
            map-type-id="terrain"
            style="width: 500px; height: 200px"
          >
            <GmapMarker
              key="marker"
              v-if="papeleta && papeleta.latitud"
              :position="{lat:papeleta.latitud, lng:papeleta.longitud}"
              :clickable="true"
              :draggable="false"
            />
          </GmapMap>
          <b-form @submit.prevent="llegada_papeleta" style="margin-top: 20px">
            <b-form-group id="input-group-1" label="Hora real de llegada:" label-for="input-1">
              <b-form-input 
                id="input-1" 
                v-model="hora_retorno"
                required
                type=time>
              </b-form-input>
            </b-form-group>
            <div class="row justify-content-center">
              <b-button
                    type = "submit"
                    variant="success"
                    style="margin-top:20px; margin-right:10px;"
                >
                    Actualizar
                </b-button>
                <b-button 
                    @click="modalShow = false" 
                    variant="secondary" 
                    style="margin-top:20px;"
                >
                    Cancelar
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
const axios = require("axios");

export default {
  name: "control.papeletasLlegada",
  components: {
    AdminLayout,
    FullCalendar,
    moment,
    quillEditor,
  },
  data() {
    return {
      papeleta: null,
      modalShow: false,
      calendarOptions: {
        headerToolbar: {
          left: 'timeGridDay',
          center: 'title',
        },
        plugins: [ dayGridPlugin, timeGridPlugin, interactionPlugin ],
        initialView: 'timeGridDay',
        showNonCurrentDates: false,
        editable: false,
        selectable: true,
        // eventOverlap: false,
        height: 600,
        slotMinWidth: 30,
        slotEventOverlap: false,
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
        events: [],
        eventClick: function(view) {
          this.papeleta = this.calendarOptions.events.find(event => event.id == view.event._def.publicId);
          this.papeleta.latitud = parseFloat(this.papeleta.latitud);
          this.papeleta.longitud = parseFloat(this.papeleta.longitud);
          if(this.papeleta.jefe_llegada_id === null && this.papeleta.fecha === moment().format('YYYY-MM-DD')  && this.$permissions.can([{ name: 'Retorno Papeleta' }])){
            this.hora_retorno = moment().format('HH:mm'); 
            this.modalShow = true;
          }
        }.bind(this)
      },
      hora_retorno: null,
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
      return moment(date, 'HH:mm:ss').format('HH:mm A');      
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
      axios.get('control/papeletas_llegada')
      .then(response => {
        const papeletas = response.data;
        papeletas.forEach(papeleta => {
          papeleta.start = papeleta.fecha + "T" + papeleta.hora_salida;
          // papeleta.end = papeleta.fecha + "T" + papeleta.hora_retorno_propuesto;
          papeleta.title = papeleta.contrato.persona.apellido_paterno + ' ' + papeleta.contrato.persona.apellido_materno + ', ' + 
          papeleta.contrato.persona.nombres;
          if(papeleta.jefe_llegada_id === null){
            papeleta.end = papeleta.fecha + "T" + papeleta.hora_retorno_propuesto;
            // papeleta.title = 'Pendiente: ' + papeleta.contrato.persona.apellido_paterno + ' ' + papeleta.contrato.persona.apellido_materno + ', ' + 
            // papeleta.contrato.persona.nombres;
            papeleta.color = 'orange';  
          }else{
            papeleta.end = papeleta.fecha + "T" + papeleta.hora_retorno;
            // papeleta.title = 'Aceptado: ' + papeleta.contrato.persona.apellido_paterno + ' ' + papeleta.contrato.persona.apellido_materno + ', ' + 
            // papeleta.contrato.persona.nombres;
            papeleta.color = 'green';  
          }     
        });
        this.calendarOptions.events = papeletas;
      });
    },
    onFiltered(filteredItems) {
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
    llegada_papeleta(){
      axios.post(route('control.papeleta.llegada', this.papeleta.id), {
        hora_retorno: this.hora_retorno,
      }).then((resp)=>{
        if(!resp.data.error){
          this.makeToast('success', true, resp.data.successMessage)
          this.get_papeletas();
        }else{
            this.makeToast('danger', true, resp.data.errorMessage)
        }
        this.modalShow = false;
        this.hora_retorno = null;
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
#calendar-llegada {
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
</style>
