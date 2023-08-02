<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')" v-if="$permissions.can([{ name: 'Listar Inicio' }])">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.aceptar_previas.listar')" v-if="$permissions.can([{ name: 'Revisar Vacaciones' }])">Revisar Vacaciones</inertia-link>
          </li>
        </ol>
      </div>
      <div class="pr-1 mt-3 mr-3">
        <b-row>
          <b-col md="3" offset-md="4">
            <b-form-group  
              label="Fecha Inicio:"
              label-for="input-1"
              label-cols-sm="4"
              label-align-sm="right"
              label-size="sm">
                <b-form-input
                  id="input-1"
                  v-model="fecha_inicio"
                  v-if="calendarOptions.events.length"
                  placeholder="Fecha de Inicio"
                  autocomplete="off"
                  type="date"
                  size="sm"
                ></b-form-input>
            </b-form-group>
          </b-col>
          <b-col md="3">
            <b-form-group  
              label="Fecha Fin:"
              label-for="input-1"
              label-cols-sm="4"
              label-align-sm="right"
              label-size="sm">
                <b-form-input
                  id="input-1"
                  v-model="fecha_fin"
                  v-if="calendarOptions.events.length"
                  placeholder="Fecha de Fin"
                  autocomplete="off"
                  type="date"
                  size="sm"
                ></b-form-input>
            </b-form-group>
          </b-col>
          <b-col>
            <b-button
              class="float-right"
              v-if="calendarOptions.events.length"
              :disabled="!fecha_inicio || !fecha_fin"
              variant="success"
              title="excel"
              size="sm"
              @click="reporteExcel()"
              >
              Descargar Excel <b-icon icon="file-earmark-excel-fill"></b-icon>
            </b-button>
          </b-col>
        </b-row>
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
              {{previa.vacaciones.contrato.persona.apellido_paterno + ' ' + previa.vacaciones.contrato.persona.apellido_materno + ', ' + 
              previa.vacaciones.contrato.persona.nombres}} ha solicitado vacaciones en los siguientes periodos de tiempo:
              <ul v-for="(sub_previa) in previa.vacaciones.previas" :key="sub_previa.id">
                <li>Del {{sub_previa.fecha_inicio | fecha}} al {{sub_previa.fecha_fin | fecha}}</li>
              </ul>
              <!-- Vacación del {{previa.start | fecha}} al {{previa.fecha_fin | fecha}} perteneciente a {{previa.vacaciones.contrato.persona.apellido_paterno 
              + ' ' + previa.vacaciones.contrato.persona.apellido_materno + ', ' + previa.vacaciones.contrato.persona.nombres}} -->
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
          if(this.previa.vacaciones.estado === 'Pendiente' && this.$permissions.can([{ name: 'Revisar Vacaciones' }])){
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
      fecha_inicio: null,
      fecha_fin: null,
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
      axios.get('control/aceptar_previas')
      .then(response => {
        const previas = response.data;
        previas.forEach(previa => {
          previa.title = previa.vacaciones.estado.toUpperCase() + ': ' + previa.vacaciones.contrato.persona.apellido_paterno + ' ' + 
          previa.vacaciones.contrato.persona.apellido_materno + ', ' + previa.vacaciones.contrato.persona.nombres;
          previa.fecha_fin = previa.end;
          previa.end = moment(previa.end).add(1, 'days').format("YYYY-MM-DD");
          if(previa.vacaciones.estado === 'Pendiente'){
            previa.color = 'orange';    
          }     
        });
          this.calendarOptions.events = previas;
      });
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
    reporteExcel(){
      axios.get(route("control.aceptar_previas.exportar"),{params:{
        'fecha_inicio': this.fecha_inicio,
        'fecha_fin': this.fecha_fin
      },
      responseType: 'blob'})
      .then((response) => {
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', 'reporte_vacaciones.xlsx');
        document.body.appendChild(link);
        link.click();
    });
    },
  },
};
</script>
