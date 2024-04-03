<template>
  <div>
    <b-card no-body
      style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
        border-variant="secondary"
        header="Datos del Estudio / Especializaciones"
        header-bg-variant="secondary"
        header-text-variant="white"
    >
  
    <b-alert v-if="this.observaciones!=null && this.observaciones.length > 3" show variant="danger" style="margin-bottom: 0rem;"><b>Observación: </b>{{ this.observaciones }} </b-alert>
        
      <b-tabs card v-model="tabSeleccionado">
        <b-tab v-for="(item, index) in tabs" :key="'dyn-tab-' + index"
           :title="item.escuela_grado ? item.escuela_grado : 'Nuevo Grado Academico'" active title-item-class="mytab" >
           <div class="d-flex justify-content-end">
            <b-button variant="link" class="ml-0" @click="showMsgBoxDelete(item)">
                <span class="d-flex align-items-center">
                    <i class="fas fa-trash fa-2x text-danger ml-1"></i><!-- Cambié el color del icono a rojo -->
                </span>
            </b-button>
        </div>
          <b-row>
            <b-col cols="4">
              <b-form-group label-size="sm" id="input-group-19" label="Nivel de Estudios:" label-for="input-2"
                 class="label"
                invalid-feedback="Debe seleccionar el grado académico" required>
                <b-form-select v-model="item.grado_id" size="sm" :options="grados" class="mt-0 input" trim
                  :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'"
                  @change="buscarInstTipoId(item.ubigeo_id, item.grado_id, index)" :state="validar_select(item.grado_id, item)">
                  <template v-slot:first>
                    <option :value="null" disabled>Seleccione grado</option>
                  </template>
                </b-form-select>
              </b-form-group>
            </b-col>
            <b-col>
              <b-form-group label-size="sm" id="input-group-20" label="Descripcion del Estudio Realizado:"
                label-for="input-2" class="label" invalid-feedback="Debe ingresar la descripción">
                <b-form-input v-model="item.escuela_grado" id="input-2" size="sm" class="input"
                  placeholder="Ingrese descripcion del grado" autocomplete="off" trim
                  :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'" :state="validar_escuela(item.escuela_grado, item)"></b-form-input>
              </b-form-group>
            </b-col>

          </b-row>
          <template>
            <b-row v-if="item.grado_id <= 4 && item.grado_id != null">
              <b-col>
                <b-form-group label="Departamento:" class="label">
                  <b-form-select v-model="item.ubigeo.departamento" :options="departamentos"
                    @change="loadProvinciasN(item.ubigeo.departamento, index)" class="input mt-0" trim
                    :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'" :state="validar_select(item.ubigeo.departamento, item)">
                  </b-form-select>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group label="Provincia:" class="label">
                  <b-form-select v-model="item.ubigeo.provincia" :options="provincias[index]"
                    @change="loadDistritosN(item.ubigeo.provincia, index)" class="input mt-0" trim
                    :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'" :state="validar_select(item.ubigeo.provincia, item)">
                  </b-form-select>
                </b-form-group>
              </b-col>
              <b-col>
                <b-form-group label="Distrito:" class="label">
                  <b-form-select v-model="item.ubigeo.distrito" :options="distritos[index]"
                    @change="buscarInstTipoId(item.ubigeo.distrito, item.grado_id, index)" class="input mt-0" trim
                    :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'" :state="validar_select(item.ubigeo.distrito, item)">
                  </b-form-select>
                </b-form-group>
              </b-col>
            </b-row>
          </template>
          <b-row>
            <b-col cols="4">
              <b-form-group label-size="sm" id="input-group-20" label="Descripcion del Estudio Realizado:"
                label-for="input-2" class="label" invalid-feedback="Debe ingresar la descripción">
                <b-form-input v-model="item.fecha_obtencion" type="date" placeholder="Fijar fecha" locale="es-ES" trim
                  :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'" :state="validar_select(item.fecha_obtencion, item)"></b-form-input>
              </b-form-group>
            </b-col>
            <b-col>

              <b-form-group label-size="sm" id="input-group-21" label-for="input-2" class="label mt-1"
                invalid-feedback="Debe seleccionar la institucion">
                <label>
                  <span style="color: black;">Institución:</span> <template
                    v-if="item.grado_id != 5 && item.grado_id != 6 && item.grado_id != null">(<span
                      style="color: #14a5af;">Seleccione el
                      departamento,provincia y distrito</span>):</template>
                </label>
                <v-select size="sm" v-model="item.institucion_id" :options="instituciones[index]" class="input"
                  style="border-radius:8px; margin-top:2px" label="text" value="value"
                  :reduce="(institucion) => institucion.value" placeholder="Búsqueda por nombre de la institución"
                  :disabled="tabs[index].id != null && tabs[index].accion == 'Mostrar'" trim required/>
                
                <label>
                  <p v-b-modal.modal-message-inst2 class="text-primary">¿Que hacer si no encuentro mi institucion?</p>
                  <b-modal id="modal-message-inst2" title="Mensaje">
                    <p> Envie el nombre de la institucion junto con el Departamento, Provincia y Distrito donde se ubica a: 
                      <a class="font-weight-medium text-primary" href="mailto:sisrrhhadm@unsa.edu.pe">
                        sisrrhhadm@unsa.edu.pe
                      </a>
                      desde su correo UNSA.
                    </p>
                  </b-modal>
                </label>
              </b-form-group>
            </b-col>
          </b-row>
          <template>
            <b-row v-if="item.grado_id <= 4 || item.grado_id == null">
              <b-col>
                <b-form-group label-size="sm" id="input-group-19" label="Validado por Sunedu:" label-for="input-2"
                  class="label" invalid-feedback="Debe seleccionar SI/NO">
                  <b-form-radio v-model="item.validado_sunedu" :value="true" trim style="color: #3b3342;"><span style="font-weight: 100 !important;
                      font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                    ">Si</span>
                  </b-form-radio>
                  <b-form-radio v-model="item.validado_sunedu" :value="false" trim style="color: #3b3342;"><span style="font-weight: 100 !important;
                      font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
                    ">No</span>
                  </b-form-radio>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row>
              <b-card-body class="text-center tw-justify-items-center">
                <div class="border border-secondary rounded text-secondary m-3 p-3" style="border-width: 3px !important">
                  <div v-if="item.hasFile" class="m-0 text-light rounded container"
                    style="text-align: center !important;">
                    <b-button style="background-color:#311b92; width: 300px;" size="sm" @click="showDocument(item)"
                      title="Ver documento">
                      <span style="font-size:14px;">Ver Documento</span>
                      <i class="fa fa-eye" style="color:white !important;"></i>
                    </b-button>
                  </div>
                  <div class="w-8 border-r px-1">
                    <div class="container">
                      <div class="m-2" v-if="item.hasFile == null">
                        Ningún archivo seleccionado
                      </div>
                      <div v-else class="m-2">
                        <b>Archivo cargado:</b> {{ item.file?.name }}
                      </div>
                      <div class="text-center text-light rounded container" :style="item.accion == 'Crear' || item.accion == 'Editar' ?
                        'background-color: #113b66; width: 300px' : 'background-color: #c4c0c1; width: 300px'">
                        <label>
                          <span v-if="item.hasFile">Click para subir archivo
                          </span>
                          <span v-else>Click para cambiar archivo</span>
                          <input @change="uploadFile($event, index)" type="file" class="sr-only"
                            :disabled="item.accion == 'Mostrar'" />
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-if="item.hasFile == false">
                  <b-alert show variant="danger">(*) Se debe subir un documento en formato PDF y no debe superar los 10 MB.</b-alert>
                </div>
              </b-card-body>
            </b-row>
          </template>
          <div v-if="item.hasFile == false">
            <b-alert show variant="danger">(*) Se debe subir un documento en formato PDF y no debe superar los 10 MB.</b-alert>
          </div>
          <b-row>
            <b-col class="text-center">
              <b-button squared v-if="tabs[index].id == null" @click="validar(index, item)" variant="success">
                Registrar
              </b-button>
              <b-button squared v-if="tabs[index].id != null && tabs[index].accion == 'Mostrar'"
                @click="cambiarAccion(index, 'Editar')" variant="warning">
                Editar
              </b-button>
              <b-button squared v-if="tabs[index].id != null && tabs[index].accion == 'Editar'"
                @click="validar(index, item)" variant="success">
                Actualizar
              </b-button>
            </b-col>
          </b-row>

        </b-tab>
        <!-- New Tab Button (Using tabs-end slot) -->
        <template #tabs-end>
          <b-nav-item role="presentation" @click.prevent="newTab" href="#" class="bg-light">
            <span style="color: #113b66;"><strong>Agregar</strong></span>
          <b-icon icon="plus-square" animation="throb" font-scale="1" style="color: #113b66 !important;"></b-icon>
          </b-nav-item>
        </template>

        <!-- Render this if no tabs -->
        <template #empty>
          <div class="text-center text-muted">

            There are no open tabs<br>
            Open a new tab using the <b>+</b> button above.
          </div>
        </template>
      </b-tabs>
    </b-card>
  </div>
</template>

<script>
export default {
  props: {
    info_estudios: Array,
    persona_id: Number,
    institucion_ubigeos: Array,
    rol: Number,
    info_grado_estudios_obs: Object,
  },
  data() {
    return {
      tabSeleccionado: 0,
      grados: [],
      departamentos: [],
      provincias: [],
      distritos: [],
      instituciones: [],
      tabs: [],
      state_registro: false,
      observaciones: "S/O",
      isRequisito:"",
      observaciones: "S/O",
    }
  },
  computed: {},
  created() {
    console.log(this.info_grado_estudios_obs);
    if(this.info_grado_estudios_obs != null) this.observaciones = this.info_grado_estudios_obs.observacion;
    this.loadDepartamentos();
    this.buscarTipoGrados();
    console.log("Estudios",this.info_estudios)
    if (this.info_estudios.length) {
      this.info_estudios.forEach((element) => {
        this.tabs.push(element);
      });
      this.tabs = this.tabs.map((x, index) => (
        {
          ...x,
          accion: 'Mostrar',
          state_registro: false,
          ubigeo: this.institucion_ubigeos[index],
          hasFile: x.documento_legajo_id != null ? true : false,
          tipo_documento_legajo_id: x.documento_legajo_id != null ? 4 : null,
          file: null
        }))

      this.tabs.forEach((tab, index) => {
        this.loadProvinciasN(tab.ubigeo.departamento, index);
        this.loadDistritosN(tab.ubigeo.provincia, index);
        this.buscarInstTipoId(tab.ubigeo.distrito, tab.grado_id, index);
      });
    }
  },
  methods: {
    closeTab(x) {
      for (let i = 0; i < this.tabs.length; i++) {
        if (this.tabs[i] === x) {
          this.tabs.splice(i, 1)
        }
      }
      if(x.id) this.eliminar(x)
    },
    newTab() {
      this.tabs.push({
        id: null,
        grado_id: null,
        grado: '',
        escuela_grado: null,
        institucion_id: null,
        fecha_obtencion: null,
        documento_legajo_id: null,
        tipo_documento_legajo_id: 4,
        persona_id: this.persona_id,
        validado_sunedu: true,
        ubigeo: {
          departamento: null,
          provincia: null,
          distrito: null,
          institucion_id: null
        },
        hasFile: false,
        file: null,
        accion: "Crear"
      });
      setTimeout(() => {
        this.tabSeleccionado = this.tabs.length - 1;
      }, 50);

    },

    cambiarAccion(index, nuevaAccion) {
      this.tabs[index].accion = nuevaAccion;
    },
    showMsgBoxTwo(nombre) {
        this.boxTwo = ''
        this.$bvModal.msgBoxConfirm('Falta requisito de grado academico anterior'+ nombre, {
          title: '',
          size: 'sm',
          buttonSize: 'sm',
          okVariant: 'danger',
          okTitle: 'OK',
          cancelTitle: 'CANCELAR',
          footerClass: 'p-2',
          hideHeaderClose: true,
          centered: true
        })
          .then(value => {
            this.boxTwo = value
          })
          .catch(err => {
            // An error occurred
          })
      },
    async validar(index, item) {
      //console.log("validar", item)
      item.state_registro = true;
      const accion = item.accion;

      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      console.log(index);
      console.log(index);
      let mensaje="";
      let formData = new FormData();
      const json = JSON.stringify(item);
      formData.append("estudioForm", json);
       await axios
       .post(`api/grad_tipos_academicos/temp_requisitos-grados`, formData, config)
        .then((response) => {console.log(response);
          this.isRequisito = response.data.isResponse;
          if(this.isRequisito == "true"){
            if(item.accion == "Crear" && item.hasFile == true){
                    this.guardar(item, index);
                  }
            if(item.accion == "Editar" && item.hasFile == true){
                      this.actualizar(item, index);
                    }
            
          }else{
            mensaje = response.data.mensaje;
            this.showMsgBoxTwo(mensaje);
            console.log("Le falta Requisito");
          }
        })
        .catch((error) => {
          console.log(error);
        });

      this.$forceUpdate();
    },
    async uploadFile(event, index) {
      const es_pdf = (event.target.files[0].type == "application/pdf") ? true : false
      this.tamaño_maximo_archivo = (event.target.files[0].size < 20000000) ? true : false;
      if (es_pdf && this.tamaño_maximo_archivo) {
        this.tabs[index].file = event.target.files[0];
        this.tabs[index].hasFile = true
      }
    },
    async showDocument(item) {
      if (item.id != null && item.documento_legajo_id != null && item.file == null) {
        if (this.rol != 5) {
          window.open(process.env.MIX_APP_URL + `api/grados/show/${item.id}`,
            "_blanck");
        } else {
          window.open(process.env.MIX_APP_URL + `api/grados_trabajador/show/${item.id}`,
            "_blanck");
        }
      } else {
        const url = URL.createObjectURL(item.file);
        window.open(url, '_blank');
      }

    },
    async guardar(item, index) {
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      let formData = new FormData();
      formData.append("documento", item.file)
      const json = JSON.stringify(item);
      formData.append("estudioForm", json);
      console.log("registro", item);
      if (this.rol != 5) {
        axios
          .post("escalafon/registrar-grados-estudio", formData, config)
          .then((response) => {
            if (response.data.status) {
              this.estudio_id = response.data.estudio_id;
              this.tabs[index].id = this.estudio_id;
              this.tabs[index].accion = "Mostrar";
              this.show_mensaje(response.data.mensaje, response.data.status);
              this.$emit('registro-completado',{numero:7,arreglo:this.tabs});
            }
          })
          .catch((error) => {
            console.log("Error: " + error);
          });
      } else {
        axios
          .post("trabajador/registrar-grados-estudio", formData, config)
          .then((response) => {
            if (response.data.status) {

              this.estudio_id = response.data.estudio_id;
              this.tabs[index].id = this.estudio_id;
              this.tabs[index].accion = "Mostrar";
              this.show_mensaje(response.data.mensaje, response.data.status);
              this.$emit('registro-completado',{numero:7,arreglo:this.tabs});

            }
          })
          .catch((error) => {
            console.log("Error: " + error);
          });
      }
    },
    async actualizar(item, index) {
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      let formData = new FormData();
      formData.append("documento", item.file)
      const json = JSON.stringify(item);
      formData.append("estudioForm", json);
      if (this.rol != 5) {
        await axios
          .post(route("escalafon.actualizar_grado_estudio", item.id), formData, config)
          .then((response) => {
            if (response.data.status) {
              this.tabs[index].accion = "Mostrar";
              this.show_mensaje(response.data.mensaje, response.data.status);
            }
          })
          .catch((error) => {
            console.log("Error: " + error);
          });
      } else {
        await axios
          .post(route("trabajador.actualizar_grado_estudio", item.id), formData, config)
          .then((response) => {
            if (response.data.status) {
              
              this.tabs[index].accion = "Mostrar";
              this.show_mensaje(response.data.mensaje, response.data.status);
              this.$emit('registro-completado',{numero:7,arreglo:this.tabs});

            }
          })
          .catch((error) => {
            console.log("Error: " + error);
          });
      }
    },
    async eliminar(item) {
        await axios
          .post(route("trabajador.eliminar_grado_estudios_general", item))
          .then((response) => {
            if (response.data.status) {
              this.show_mensaje(response.data.mensaje, response.data.status);
              this.$emit('registro-completado',{numero:7,arreglo:this.tabs});
            }
          })
          .catch((error) => {
            console.log("Error: " + error);
          });
      
    },
    async buscarInstTipoId(distrito, grado_id, index) {
      const ubigeo = distrito ? distrito : 'N/D';
      if(this.tabs[index].documento_legajo_id){
        if(grado_id === 11 || grado_id === 12){
          this.tabs[index].hasFile = true
        }
      }else{

        if(grado_id === 11 || grado_id === 12){
          this.tabs[index].hasFile = true
        }else {
          this.tabs[index].hasFile = false
        }
      }

      if (ubigeo != 'N/D') {
        const response = await axios.get(`api/inst_tipos/${grado_id}/${ubigeo}/tipo-instituciones`);
        if (response && response.data) {
          this.instituciones.splice(index, 1, response.data);
        }
      } else {
        this.instituciones[index] = [];
        const response = await axios.get(`api/inst_tipos/${grado_id}/${null}/tipo-instituciones`);
        if (response && response.data) {
          this.instituciones.splice(index, 1, response.data);
        }
      }

    },
    async buscarTipoGrados(item) {
      let me = this;
      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };
      //me.optionsInstitucion = [];
      let formData = new FormData();
      const json = JSON.stringify(item);
      formData.append("estudioForm", json);
      if(this.rol != 5){
      await axios
        .post(`api/grad_tipos_academicos/tipo-grados-academicos`,formData,config)
        .then(function (response) {
          me.grados = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
      }else{
         await axios
          .post(`api/grad_tipos_academicos/temp_tipo-grados-academicos`,formData,config)
          .then(function (response) {
            me.grados = response.data;
          })
          .catch(function (error) {
            console.log(error);
          });
      }
    },
    async buscarInstTipo() {
      let me = this;
      me.optionsInstitucion = [];
      await axios
        .get(`api/inst_tipos/tipo-instituciones`)
        .then(function (response) {
          me.optionsInstitucion = response.data;
          me.is_loading = true;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
    async loadDepartamentos() {
      await axios
        .get(`api/ubigeos/departamentos`)
        .then(response => {
          this.departamentos = response.data;
        })
        .catch(error => {
          console.log(error);
        });
    },
    async loadProvinciasN(departamento_id, index) {
      if (departamento_id != 'N/D') {
        await axios
          .get(`api/ubigeos/${departamento_id}/provincias`)
          .then(response => {
            this.provincias.splice(index, 1, response.data);
          })
          .catch(error => {
            console.log(error);
          });
      } else {
        this.provincias[index] = [];
      }
    },
    async loadDistritosN(provincia_id, index) {
      if (provincia_id != 'N/D') {
        await axios
          .get(`api/ubigeos/${provincia_id}/distritos`)
          .then(response => {
            this.distritos.splice(index, 1, response.data);
          })
          .catch(error => {
            console.log(error);
          });
      } else {
        this.distritos[index] = [];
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

    showMsgBoxDelete(item) {
      this.boxTwo = ''
          if(item.id){
            this.boxTwo = ''
            this.$bvModal.msgBoxConfirm('Estas seguro de querer el Estudio?.', {
            title: 'Eliminar/Cerrar-Estudio',
            size: 'sm',
            buttonSize: 'sm',
            okVariant: 'danger',
            okTitle: 'YES',
            cancelTitle: 'NO',
            footerClass: 'p-2',
            hideHeaderClose: false,
            centered: true
        })
          .then(value => {
            this.boxTwo = value;
            if(this.boxTwo){
              this.closeTab(item);
            }
            //console.log("Opciovalue",this.boxTwo);
            // 
          })
          .catch(err => {
            // An error occurred
          })
      
          }else{
            this.closeTab(item);
          }
      },

    validar_select(param, item) {
      if (item.state_registro) {
        return param != null;
      }
      return param == null ? null : true;
    },
    validar_escuela(param, item) {
      if (item.state_registro)
        return (param == null) ? false : param.length > 0 && param.length <= 100;
      return (param == null) ? null : param.length > 0 && param.length <= 100;
    },

  }
}
</script>
<style scoped>
::v-deep .mytab .nav-link:not(.active) {
  background-color: #ffffff !important;
  color: #64001D;
}

::v-deep .mytab .nav-link {
  background-color: #6e0000 !important;
  color: #fdfdfd;
}
</style>