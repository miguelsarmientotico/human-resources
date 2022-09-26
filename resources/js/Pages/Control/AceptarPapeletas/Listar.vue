<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.registro_previas.iniciar')">Revisar Vacaciones</inertia-link>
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
        <FullCalendar :options="calendarOptions"/>
        <b-modal
          v-model="modalShow"  
          id="aceptacion-previa"
          ref="modal"
          title="Aceptación de Vacación"
          size="lg"
          hide-footer
          scrollable
          >
          <b v-if="previa">
              Vacación del {{previa.start | fecha}} al {{previa.fecha_fin | fecha}} perteneciente a {{previa.contrato.persona.apellido_paterno + ' ' + 
              previa.contrato.persona.apellido_materno + ', ' + previa.contrato.persona.nombres}}
          </b>
          <b-form @submit.prevent="aceptar_previa" style="margin-top: 20px">
            <b-form-group id="input-group-1" label="Estado:" label-for="input-1">
              <b-form-select
                  v-model="estado"
                  id="input-1"
                  size="sm"
                  :options="estados"
                  required
              >
                <template v-slot:first>
                  <option :value="null" disabled>
                  -- Por favor seleccione una opción --
                  </option>
                </template>
              </b-form-select>
            </b-form-group>
            <b-form-group v-if="estado === 'Observado'" id="input-group-2" label="Observación:" label-for="input-2">
              <quill-editor
                id="input-2"
                ref="myQuillEditor"
                v-model="observacion"
                :options="editorOption"
                required
                @blur="onEditorBlur($event)"
                @focus="onEditorFocus($event)"
                @ready="onEditorReady($event)"
                placeholder="Ingrese la observación"
              /> 
            </b-form-group>
            <b-button
                type = "submit"
                variant="success"
                style="margin-top:20px; margin-left:10px; float:right;"
            >
                Actualizar
            </b-button>
            <b-button 
                @click="modalShow = false" 
                variant="secondary" 
                style="margin-top:20px; float:right;"
            >
                Cancelar
            </b-button>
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
  name: "control.aceptarPrevias",
  components: {
    AdminLayout,
    FullCalendar,
    moment,
    quillEditor,
  },
  data() {
    return {
      previa: null,
      modalShow: false,
      calendarOptions: {
        headerToolbar: {
          left: 'prev, next today',
          center: 'title',
        },
        plugins: [ dayGridPlugin, timeGridPlugin, interactionPlugin ],
        initialView: 'dayGridMonth',
        showNonCurrentDates: false,
        editable: false,
        selectable: true,
        height: 600,
        slotDuration: '00:30',
        allDaySlot: false,
        views: {
          dayGrid: {
              dayMaxEventRows: 3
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
          this.previa = this.calendarOptions.events.find(event => event.id == view.event._def.publicId);
          if(this.previa.estado === 'Pendiente'){
            this.modalShow = true;
          }
        }.bind(this)
      },
      estado: null,
      estados: ['Aceptado', 'Observado'],
      observacion: '',
      editorOption: {
        placeholder: 'Ingrese la observación de la previa'
      },
    };
  },
  filters: {
    fecha: function (date) {      
        return moment(date).format("DD-MM-YYYY")      
    },
    fecha_hora: function (date) {      
        return moment(date).format("DD-MM-YYYY, hh:mm A")      
    }
  },
  created() {
    this.get_previas();
  },
  watch:{
    modalShow: function(value) {
      if(value === false){
        this.previa = null;
        this.estado = null;
        this.observacion = '';
      }
    },
    estado: function(value){
      if(value === 'Aceptado'){
        this.observacion = '';
      }
    }
  },
  methods: {
    get_previas() {
      /* axios.get('control/aceptar_papeletas')
      .then(response => {
        const previas = response.data;
        previas.forEach(previa => {
          previa.title = previa.estado.toUpperCase() + ': ' + previa.contrato.persona.apellido_paterno + ' ' + previa.contrato.persona.apellido_materno + ', ' + 
          previa.contrato.persona.nombres;
          previa.fecha_fin = previa.end;
          previa.end = moment(previa.end).add(1, 'days').format("YYYY-MM-DD");
          if(previa.estado === 'Pendiente'){
            previa.color = 'orange';    
          }     
        }); 
          this.calendarOptions.events = previas;
      }); */
      this.calendarOptions.events = [
            {
              "title": "Solicitud 1",
              "start": "2022-09-21T08:30:00",
              "end": "2022-09-21T17:30:00",
              "estado": "Pendiente"
            },
            {
              "title": "Solicitud 2",
              "start": "2022-09-22T09:00:00",
              "end": "2019-09-22T11:00:00",
              "estado": "Pendiente"
            },
            {
              "title": "Solicitud 3",
              "start": "2022-09-22T14:00:00",
              "end": "2019-09-22T15:00:00",
              "estado": "Pendiente"
            },
          ]
    },
    onFiltered(filteredItems) {
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
    aceptar_previa(){
      axios.post(route('control.aceptar_previas.aceptar', this.previa.id), {
        estado: this.estado,
        observacion: this.observacion
      }).then((resp)=>{
        if(!resp.data.error){
          this.makeToast('success', true, resp.data.successMessage)
          this.get_previas();
        }else{
            this.makeToast('danger', true, resp.data.errorMessage)
        }
        this.modalShow = false;
      })
    },
    makeToast(variant = null, append = false, mensaje) {
      this.$bvToast.toast(mensaje, {
        title: 'Aceptación de Previa',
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
.fc-event, .fc-event-dot {
    background-color: #c8f2f6 !important;
}
</style>
