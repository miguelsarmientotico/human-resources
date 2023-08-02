<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('control.asistencias.index')" v-if="$permissions.can([{ name: 'Listar Asistencias' }])">Lista de asistencias</inertia-link>
          </li>
          <li class="breadcrumb-item active">
            {{ accion }} asistencia
          </li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-row>
            <b-col>
              <b-form-group id="input-group-1" label="Hora de Inicio:" label-for="example-input" label-align="left" style="text-align:left">
                <b-input-group class="mb-3">
                  <b-form-input
                    id="example-input"
                    v-model="form.hora_inicio"
                    type="text"
                    placeholder="HH:mm:ss"
                    :disabled="accion == 'Mostrar'"
                  ></b-form-input>
                  <b-input-group-append>
                  <b-form-timepicker
                    v-model="form.hora_inicio"
                    button-only
                    right
                    show-seconds
                    locale="en"
                    :disabled="accion == 'Mostrar'"
                    aria-controls="example-input"
                    ></b-form-timepicker>
                  </b-input-group-append>
                </b-input-group>
                <div v-if="$page.props.errors.hora_inicio" class="text-danger">
                  {{ $page.props.errors.hora_inicio }}
                </div>
              </b-form-group>
            </b-col>
            <b-col>
              <b-form-group id="input-group-2" label="Hora Fin:" label-for="example-input" style="text-align:left">
                <b-input-group class="mb-3">
                  <b-form-input
                    id="example-input"
                    v-model="form.hora_fin"
                    type="text"
                    placeholder="HH:mm:ss"
                    :disabled="accion == 'Mostrar'"
                  ></b-form-input>
                  <b-input-group-append>
                  <b-form-timepicker
                    v-model="form.hora_fin"
                    button-only
                    right
                    show-seconds
                    locale="en"
                    :disabled="accion == 'Mostrar'"
                    aria-controls="example-input"
                    ></b-form-timepicker>
                  </b-input-group-append>
                </b-input-group>
                <div v-if="$page.props.errors.hora_fin" class="text-danger">
                  {{ $page.props.errors.hora_fin }}
                </div>
              </b-form-group>
            </b-col>
            <b-col>
              <b-form-group id="input-group-1" label="Fecha de Registro:" label-for="input-1" label-align="left" style="margin: 0 auto; margin-bottom:1rem; text-align:left">
                <b-form-datepicker
                    id="imput-1"
                    v-model="form.fecha"
                    placeholder="Fecha de Asistencia"
                    :disabled="accion == 'Mostrar'"
                    required
                ></b-form-datepicker>
                <div v-if="$page.props.errors.fecha" class="text-danger">
                  {{ $page.props.errors.fecha }}
                </div>
              </b-form-group>
            </b-col>
          </b-row>
          <b-row>
            
            <b-col>
              <b-form-group id="input-group-2" label="Estado:" label-for="input-2">
                <b-form-select 
                  id="input-9" 
                  v-model="form.estado"
                  :options="estados"
                  :disabled="accion == 'Mostrar'"
                >
                </b-form-select>
                <div v-if="$page.props.errors.estado" class="text-danger">
                  {{ $page.props.errors.estado }}
                </div>
              </b-form-group>
            </b-col>
            <!-- <b-col>
              <b-form-group id="input-group-2" label="Tipo:" label-for="input-2">
                <b-form-select 
                  id="input-9" 
                  v-model="form.tipo"
                  :options="tipos"
                  :disabled="accion == 'Mostrar'"
                >
                </b-form-select>
                <div v-if="$page.props.errors.tipo" class="text-danger">
                  {{ $page.props.errors.tipo }}
                </div>
              </b-form-group>
            </b-col> -->
            <b-col>
              <b-form-group id="input-group-2" label="Número de Documento:" label-for="input-2">
                <b-form-input
                  id="input-2"
                  v-model="dni"
                  placeholder="Número de DNI"
                  autocomplete="off"
                  :readonly="accion == 'Mostrar'"
                ></b-form-input>
                <div v-if="$page.props.errors.dni" class="text-danger">
                  {{ $page.props.errors.dni }}
                </div>                               
              </b-form-group>
            </b-col>
          </b-row>
          <b-form-group id="input-group-2" label="Informacion Rol:" label-for="input-2">
            <b-form-select 
              id="input-9" 
              v-model="form.informacion_rol_id"
              :options="informacion_roles"
              :disabled="accion == 'Mostrar'"
            >
            </b-form-select>
            <div v-if="$page.props.errors.informacion_rol_id" class="text-danger">
              {{ $page.props.errors.informacion_rol_id }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Justificacion:" label-for="input-2">
            <b-form-input
              id="input-2"
              v-model="form.justificacion"
              :min="8" :max="9"
              placeholder="Escriba una breve descripción"
              autocomplete="off"
              :readonly="accion == 'Mostrar'"
            ></b-form-input>
            <div v-if="$page.props.errors.justificacion" class="text-danger">
              {{ $page.props.errors.justificacion }}
            </div>
          </b-form-group>

          <b-card-body class="text-center tw-justify-items-center">
            <div
                class="border border-secondary rounded text-secondary m-3 p-3"
                style="border-width: 3px !important"
              >
              <div v-if="has_file" 
                class="m-0 text-light rounded container" style="text-align: center !important;"
                >
                <b-button
                  style="background-color:#311b92; width: 300px;"
                  size="sm"
                  @click="showDocument()"
                  title="Ver documento"
                >
                  <span style="font-size:14px;">Ver Documento</span>
                  <i class="fa fa-eye" style="color:white !important;"></i>
                </b-button>
              </div>
                <div class="w-8 border-r px-1">
                  <div class="container">
                    <div class="m-2" v-if="files.status_doc == null || files.status_doc == false">
                      Ningún archivo seleccionado
                    </div>
                    <div v-else class="m-2">
                      <b>Archivo cargado:</b> {{ files.file_doc.name }}
                    </div>
                    <div
                        class="text-center text-light rounded container"
                        :style="accion == 'Crear' || accion == 'Editar' ? 
                        'background-color: #113b66; width: 300px' : 'background-color: #c4c0c1; width: 300px'"
                      >
                        <label>
                          <span
                            v-if="files.status_doc == null || files.status_doc == false"
                            >Click para subir archivo
                          </span>
                          <span v-else>Click para cambiar archivo</span>
                          <input
                            @change="verNombreArchivo($event)"
                            type="file"
                            class="sr-only"
                            :disabled="accion == 'Mostrar'"
                          />
                        </label>
                      </div>
                  </div>
                </div>
                <div style="margin-top:0.15rem;">
                    <span v-if="tamaño_maximo_archivo">
                      <b style="color: red;">Este archivo supero el limite permitido</b>
                    </span>
                </div>
              </div>
              <div v-if="accion != 'Mostrar'">
            </div>
          </b-card-body>


          <!-- <b-button
            v-if="accion == 'Crear' && $permissions.can([{ name: 'Crear Asistencias' }])"
            @click="registrar"
            variant="success"
          >
            Registrar
          </b-button>
          <b-button
            v-else-if="accion == 'Mostrar' && $permissions.can([{ name: 'Editar Asistencias' }])"
            @click="accion = 'Editar'"
            variant="warning"
          >Editar</b-button
        >
          <b-button
            v-else-if="accion == 'Editar' && $permissions.can([{ name: 'Editar Asistencias' }])"
            @click="actualizar"
            variant="success"
          >
            Actualizar
          </b-button> -->
        </b-form>

        <!-- <div v-if="accion = 'Mostrar'" class="mt-4">
          <h5>Modificaciones:</h5>
          <b-row v-for="justificacion in asistencia.justificaciones" :key="justificacion.id">
            <b-col>
              {{justificacion.descripcion}}
            </b-col>
            <b-col v-if="justificacion.documento_legajo">
              Ver Documento
            </b-col>
          </b-row>
        </div> -->

      </div>
        
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "asistencias.mostrar",
  props: ["asistencia", "numero_documento", "info_rol"],
  components: {
    AdminLayout
  },
  data() {
    return {
      accion: "",
      form: {
        informacion_rol_id: null,
      },
      dni: null,
      informacion_roles: [],
      estados:
        [
          { value: null, text: '-- Seleccione --', disabled: true },
          { value: 'Tardanza', text: 'Tardanza'},
          { value: 'Completa', text: 'Completa'},
          { value: 'Incompleta', text: 'Incompleta'},
          { value: 'Completa-Tardanza', text: 'Completa-Tardanza'},
          { value: 'Incompleta-Tardanza', text: 'Incompleta-Tardanza'},
        ],
        files: {
          status_doc: null,
          file_doc: null,
        },
        state_registro:false,
        has_file: false,
        tamaño_maximo_archivo:false,
        flag_update_label:false,
    };
  },
  created() {
    if (!this.asistencia || !this.asistencia.id) {
      this.accion = "Crear";
    } else {
      this.dni = this.numero_documento;
      this.informacion_roles = this.info_rol;
      this.form = {
        id: this.asistencia.id,
        hora_inicio: this.asistencia.hora_inicio,
        hora_fin: this.asistencia.hora_fin,
        fecha: this.asistencia.fecha,
        estado: this.asistencia.estado,
        user_id: this.asistencia.user_id,
        informacion_rol_id: this.asistencia.informacion_rol_id,
        justificacion: null,
      };
      this.accion = "Mostrar";
    }
  },
  watch: {
    dni: function(value) {
      if(value.toString().length > 7){
        axios.get(`/control/informacion_roles/${this.dni}`)
          .then((response) => {
            if(response.data !=''){
              this.informacion_roles = response.data;
            }
            if(response.data.length == 1) {
              this.form.informacion_rol_id = response.data[0].value;
            }
            
        });
      }
    },
  },
  methods: {
    registrar() {
      //this.$inertia.post(route("control.asistencias.store"), this.form);
      //let id_asistencia = (this.asistencia == null && this.asistencia.id == null)? null : this.asistencia.id;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      var formData = new FormData();
      formData.append("documento", this.files.file_doc);
      const json = JSON.stringify(this.form);
      formData.append("from", json);
      this.$inertia.post(route("control.asistencias.store"), formData, config);
        // .then((response) => {
        //   if(this.files.file_doc != null) this.has_file = true;
        //   this.accion = "Mostrar";
        //   this.flag_update_label = true;
        //   this.$emit('flag_update_label', this.flag_update_label)
        //   this.show_mensaje(response.data.mensaje, response.data.status);
        // })
        // .catch((error) => {
        //   this.$forceUpdate();
        //   console.log("Error: " + error);
        // });
    },
    actualizar() {
      let id_asistencia =  this.asistencia === null ? this.form.id : this.asistencia.id;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      var formData = new FormData();
      formData.append("documento", this.files.file_doc);
      const json = JSON.stringify(this.form);
      formData.append("from", json);
      this.$inertia.put(route("control.asistencias.update", id_asistencia), formData, config);
        // .then((response) => {
        //   if(this.files.file_doc != null) this.has_file = true;
        //   this.accion = "Mostrar";
        //   this.flag_update_label = true;
        //   this.$emit('flag_update_label', this.flag_update_label)
        //   this.show_mensaje(response.data.mensaje, response.data.status);
        // })
        // .catch((error) => {
        //   this.$forceUpdate();
        //   console.log("Error: " + error);
        // });
      

    },
    verNombreArchivo(event) {
      this.tamaño_maximo_archivo = (event.target.files[0].size > 2000000)?true:false; 
      this.$forceUpdate();
      this.files.file_doc = event.target.files[0];
      this.files.status_doc =  true;
    },
    showDocument() {
      if(this.rol!=5){
        window.open(process.env.MIX_APP_URL + `api/discapacidades/show/${id_discapacidad}`,
          "_blanck"
        );
      }
      
    },
    show_mensaje(mensaje, status) {
      const h = this.$createElement;
      const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [mensaje]);
      const vNodesTitle = h(
        "div",
        { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
        [h("strong", { class: "mr-2" }, "Mensaje:")]
      );
      this.$bvToast.toast([vNodesMsg], {
        title: [vNodesTitle],
        solid: true,
        variant: status ? "success" : "danger",
      });
    },
  }
};
</script>
