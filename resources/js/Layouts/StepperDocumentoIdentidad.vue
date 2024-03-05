<template>
    <div>
      <div v-if="this.is_loading == false" class="text-center d-flex justify-content-center">
        <b-spinner variant="danger" size="lg"></b-spinner>
      </div>
      <b-card no-body>
  
        <b-alert show>Documento Identidad</b-alert>
        <b-tabs v-model="currentTab" content-class="mt-3" pills card @input="onTabChange">
          <div v-for="(input, i) in documentoIdentidadForm" :key="i">
            <b-tab :title="`Documento Identidad #${i + 1}`" active>
              <b-card-text>
                <b-col>
                  <b-row>
                    <b-col class="text-right">
                      <b-button v-if="input.remove" variant="danger" @click="remove(i)">Cerrar</b-button>
                      
                      <!-- <b-button v-if="input.id" variant="danger" @click="showModal(input,i)">Eliminar</b-button> -->
                      <b-button
                        v-if="input.id" 
                        variant="danger"
                        size="sm"
                        title="Eliminar"
                        @click="eliminar(input.id,i)"
                      >
                        <b-icon icon="trash"></b-icon>
                    </b-button>
                    
                    </b-col>
  
                  </b-row>
  
  
  
                  <b-row>
                    <!-- INICIOOO -->
  
                    <b-col cols="6">
                      <b-form-group label="Tipo de Documento" :class="{ 'required': !input.tipo_documento_id }"
                        :invalid-feedback="input.tipo_documento_id ? null : 'Campo Tipo Documento Obligatorio'"
                        :state="(!input.tipo_documento_id && save) ? false : true">
                        <b-form-select v-model="input.tipo_documento_id" :disabled="accion == 'Mostrar'"
                          :state="validar_select(input.tipo_documento_id)" style="border-radius:4px;" 
                          :options="tipos_documento" trim>
                          <template v-slot:first>
                            <option :value="null" disabled>Seleccione Tipo Documento</option>
                          </template>
                        </b-form-select>
                        <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                      </b-form-group>
                    </b-col>
                    <!-- :state="validar_input(input.numero_documento)"  -->
                    <b-col cols="6">
                      <b-form-group label="Número de documento" :class="{ 'required': !input.numero_documento }"
                        :invalid-feedback="input.numero_documento ? null : 'Campo Número de documento obligatorio'"
                        :state="(!input.numero_documento && save) ? false : true">
                        <b-form-input type="number" v-model="input.numero_documento" :disabled="accion == 'Mostrar'"
                          
                          placeholder="Número de documento" autocomplete="off" trim
                          :class="{ 'input-disabled': accion === 'Mostrar' }"
                          ></b-form-input>
                        <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                      </b-form-group>
                    </b-col>
              
                   
                    <b-col cols="6">
                      <b-form-group id="input-group-21" label="Fecha de Desde:" label-for="input-2"
                        :class="{ 'required': !input.fecha_vencimiento }"
                        :invalid-feedback="input.fecha_vencimiento ? null : 'Campo Fecha Vencimiento'"
                        :state="(!input.fecha_vencimiento && save) ? false : true">
                        <b-form-datepicker
                          id="datepicker-dateformat2"
                          :state="validar_fecha(input.fecha_vencimiento)"
                          v-model="input.fecha_vencimiento"
                          :disabled="accion == 'Mostrar'"
                          placeholder="Ingrese fecha de vencimiento"
                          :date-format-options="{ year: 'numeric', month: 'numeric', day: 'numeric' }"
                          locale="en"
                        ></b-form-datepicker>
                        <span class="required" style="position: absolute; top: 0; left: 0; color: red;">*</span>
                      </b-form-group>
                    </b-col>
                    <!-- <b-col cols="6">
                      <b-form-group label="Es Principal" :class="{ 'required': !input.es_principal }"
                        :invalid-feedback="input.es_principal ? null : 'Campo Principal'"
                        :state="(!input.es_principal && save) ? false : true">
                        <b-form-group id="input-group-21" label-for="input-2" class="label">
                          <b-form-checkbox v-model="input.es_principal" name="check-button" switch>
                          </b-form-checkbox>
  
                        </b-form-group>
  
                      </b-form-group>
                    </b-col> -->
                    <!--FIN-->
  
                  </b-row>
                </b-col>
              </b-card-text>
            </b-tab>
          </div>
          <template v-slot:tabs-end>
            <b-nav-item role="presentation" @click="add" href="#">
              Nuevo Documento Identidad <b-icon icon="plus-square"></b-icon>
            </b-nav-item>
          </template>
        </b-tabs>
        <div v-if="this.es_pdf == false">
          <b-alert show variant="danger">(*) El archivo debe estar en formato PDF</b-alert>
        </div>
        <div v-if="this.tamaño_maximo_archivo == false">
          <b-alert show variant="danger">(*) El archivo no debe superar los 10 MB.</b-alert>
        </div>
  
        <b-row>
          <b-col class="text-center mb-3">
            <b-button squared v-if="accion == 'Crear'" @click="validar()" variant="success">
              Registrar
            </b-button>
            <b-button squared v-if="accion == 'Mostrar'" @click="accion = 'Editar'" variant="warning"
              style="width:120px ;">Editar</b-button>
            <b-button squared v-if="accion == 'Editar'" @click="validar()" variant="success">
              Actualizar / Registrar
            </b-button>
          </b-col>
        </b-row>
      </b-card>
  
      <!-- <b-modal v-model="modalShow" title="Ejemplo de Modal" class="custom-modal" hide-footer centered>
        <p>Contenido del modal.</p>
        <div class="modal-footer">
          <b-button @click="handleOkClick" variant="success">OK</b-button>
        </div>
      </b-modal> -->
  
      <b-modal v-model="modalShow" title="Eliminar" class="custom-modal" hide-footer centered>
        <p>Número de Documento: {{ modalItem}}</p>
        <div class="modal-footer">
          <b-button @click="closeModal" variant="danger">Cerrar</b-button>
          <b-button @click="handleOkClick()" variant="success">OK</b-button>
        </div>
      </b-modal>
    </div>
  
  </template>
  <script>
  export default {
    name: "stepper-documento-identidad",
    props: {
      info_documento_identidad: {
        type: Array,
        required: true
      }
    },
    data() {
      return {
        idx2:null,
        modalItem: null,
        modalId:null,
        modalShow: false,
        type: 'date',
        currentTab: 0,
        tamaño_maximo_archivo: null,
        es_pdf: null,
        id_archivo: null,
        accion: "",
        has_file: false,
        files: [
          {
            file_doc: null,
          }
        ],
        infoDocAneCV: {
          persona_id: this.persona_id,
          desclaracion_jurada: null,
        },
        is_loading: false,
        state_registro: false,
        state_check: null,
        idx: 0,
        state_registro: false,
        archivos: null,
        tipos_documento:[],
        listaEstadoMembresia: [
          {
            text: "Titulo Profesional",
            value: "1"
          },
          {
            text: "Segunda especialidad",
            value: "2"
          }],
        documentoIdentidadForm: [
          {
            id: null,
            tipo_documento_id: null,
            numero_documento: null,
            servicio_militar: null,
            arma_militar: null,
            clase_militar: null,
            grado_militar: null,
            persona_id:null,
            fecha_vencimiento:null,
            es_principal:false,
            categoria_licencia:null,
            temp_persona_id:null,
            has_file: false,
            update_file: false,
            validation_file: false,
            remove: false,
          }],
        save: false,
        length_info_numero: 0,
        grados: [],
        errors: {},
      }
    },
    created() {
  
      this.buscarTipoDocumento();
      if (this.info_documento_identidad.length == 0) {
        this.accion = "Crear";
      }
      else {
        this.accion = "Mostrar";
        this.addActualizar();
      }
      this.buscarGradosAcademicos();
      setTimeout(() => this.is_loading = true, 750);
    },
    computed: {
      validar_declaracion_jurada() {
        return (this.state_check == false) ? false : true;
      },
    },
    watch: {
    },
    methods: {
      showModal(item,i) {
        this.idx2 = i;
        this.modalItem = item.numero_documento; // Establece el item seleccionado en una propiedad del componente principal
        this.modalId = item.id;
        this.modalShow = true; // Abre el modal
      },
      closeModal() {
        this.modalShow = false;
      },
      handleOkClick() {
        if (this.modalId) {
              this.$inertia.delete(route("postulantes.documentoidentidades.destroy", [this.modalId]));
              this.idx--;
              this.documentoIdentidadForm.splice(this.idx2, 1);
              this.$forceUpdate();
              // this.refreshTable();
            }
      },
  
      // eliminar(item) {
      //   this.$bvModal
      //     .msgBoxConfirm("¿Esta seguro de querer eliminar este Informe?", {
      //       title: "Eliminar Informe",
      //       okVariant: "danger",
      //       okTitle: "SI",
      //       cancelTitle: "NO",
      //       centered: true,
      //     })
      //     .then((value) => {
      //       if (value) {
      //         this.$inertia.delete(route("convenio.coordinadores.destroy", [item.id]));
      //         this.refreshTable();
      //       }
      //     });
      // },
      validar_input(param){
        if (this.state_registro)
          return (param == null) ? false : param.length > 0 && param.length <= 50;
        return (param == null) ? null : param.length > 0 && param.length <= 50;
      },
      validar_fecha(param){
        if (this.state_registro)
          return (param == null) ? false : true;
        return (param == null) ? null : true;
      },
      validar_select(param){
        if (this.state_registro)
          return (param == null) ? false : true;
        return (param == null) ? null : true;
      },
      remove(index) {
        this.idx--;
        this.documentoIdentidadForm.splice(index, 1);
        this.$forceUpdate();
      },
      onTabChange(newTab) {
        this.currentTab = newTab; // Actualizar el índice de la pestaña activa.
        if (this.documentoIdentidadForm[this.currentTab].id != null) {
          this.accion = "Mostrar";
        } else {
          this.accion = "Editar";
        }
        // console.log('Se cambió a la pestaña:', this.currentTab);
        // Realiza acciones adicionales según el índice de la pestaña activa (this.currentTab).
      },
  eliminar(item,index) {
    this.$bvModal
      .msgBoxConfirm("¿Estás seguro de querer eliminar este Documento?", {
        title: "Eliminar Documento",
        okVariant: "danger",
        okTitle: "SI",
        cancelTitle: "NO",
        centered: true,
      })
      .then((value) => {
        if (value) {
          // Realizar la solicitud DELETE con Axios
          axios
          .post(route("postulantes.eliminar-documentoidentidades",item))
          .then((response) => {
            // this.accion = "Mostrar";
            var j = 0;
            response.data.listaDocumentos.forEach(element => {
                this.documentoIdentidadForm[j].id =element.id;
                this.documentoIdentidadForm[j].remove =false;
                j++;
            });
            this.idx--;
            this.documentoIdentidadForm.splice(index, 1); 
            this.show_mensaje(response.data.mensaje, response.data.status);
            this.$emit('eliminar-registro', response.data.listaDocumentos);
            this.$forceUpdate();
  
          })
          .catch((error) => {
            this.$forceUpdate();
            console.log("Error: " + error);
          });
        }
      });
  },
  
  
      addActualizar() {
        this.documentoIdentidadForm.splice(0, 1);
        this.info_documento_identidad.forEach(element => {
          this.documentoIdentidadForm.push(
            {
              id: element.id,
              tipo_documento_id: element.tipo_documento_id,
              numero_documento: element.numero_documento,
              servicio_militar: element.servicio_militar,
              arma_militar: element.arma_militar,
              clase_militar: element.clase_militar,
              grado_militar: element.grado_militar,
              persona_id:element.persona_id,
              fecha_vencimiento:element.fecha_vencimiento,
              es_principal:element.es_principal,
              categoria_licencia:element.categoria_licencia,
              temp_persona_id:element.temp_persona_id,
              has_file: true,
              update_file: false,
              validation_file: true,
              remove: false,
  
            }
          );
          this.files.push(
            {
              file_doc: ''
            }
          );
          this.idx++;
        });
      },
      add() {
        this.idx++;
        this.documentoIdentidadForm.push({
          id: null,
          tipo_documento_id: null,
          numero_documento: null,
          servicio_militar: null,
          arma_militar: null,
          clase_militar: null,
          grado_militar: null,
          persona_id:null,
          fecha_vencimiento:null,
          es_principal:false,
          categoria_licencia:null,
          temp_persona_id:null,
          has_file: false,
          update_file: false,
          validation_file: false,
          remove: true,
        });
        this.files.push({
          file_doc: null,
        }
        )
      },
      async buscarGradosAcademicos() {
        await axios
          .post(`api/grad_tipos_academicos/tipo-grados`)
          .then(response => {
            //console.log("LA DATA ES", response.data);
            this.grados = response.data;
          })
          .catch(function (error) {
            console.log(error);
          });
      },
      async buscarTipoDocumento() {
        console.log("Ingrese R");
        await axios
          .post(`api/tipo_doc/tipo-documento`)
          .then(response => {
            console.log("LA DATA DEL TIPO DOCUMENTO ES:", response.data);
            this.tipos_documento = response.data;
          })
          .catch(function (error) {
            console.log(error);
          });
      },
      validar() {
        this.state_registro = true;
        this.save = true;
        if (this.validar_declaracion_jurada == false || this.validar_declaracion_jurada == null)
          return;
        this.infoDocAneCV.desclaracion_jurada == null;
  
        if (!this.validarCampos()) {
          if (this.accion == "Crear")
            this.registrar();
          else if (this.accion == "Editar")
            this.actualizar();
        }
  
      },
      deletee(){
  
      },
      validarCampos() {
        var j = 0;
        var state = false;
        this.documentoIdentidadForm.forEach(element => {
          if (
            !element.numero_documento || element.numero_documento == ''
            || !element.fecha_vencimiento || element.fecha_vencimiento == ''
  
          ) {
            //console.log("Falta validar");
            this.show_mensaje("Corregir  Grado Academico " + (j + 1), false)
            state = true;
          }
          j++;
        });
        if (state)
          return true;
        else
          return false;
  
      },
      registrar() {
        const config = {
          headers: {
            "content-type": "multipart/form-data",
          },
        };
        let formData = new FormData();
        var i = 0;
        // this.files.forEach(element => {
        //   formData.append(`documentos[${i}]`, element.file_doc);
        //   i++;
        // });
        const json1 = JSON.stringify(this.documentoIdentidadForm);
        formData.append("doc_identidades", json1);
        axios
          .post(route("trabajador.documentoidentidades.store"), formData)
          .then(response => {
            if (response.data.status) {
              this.accion = "Mostrar";
              this.show_mensaje(response.data.mensaje, response.data.status);
              // console.log("Mi lista de estudios",response.data.listaEstudios);
              var j = 0;
              response.data.listaDocumentos.forEach(element => {
                this.documentoIdentidadForm[j].id =element.id;
                // this.documentoIdentidadForm[j].archivo_id = element.archivo_id;
                // this.documentoIdentidadForm[j].update_file = false;
                this.documentoIdentidadForm[j].remove = false;
                j++;
              });
              this.$emit('registro-completado');
              this.$forceUpdate();
            }
          })
          .catch((error) => {
            this.$forceUpdate();
            console.log("Error: " + error);
          });
      },
      actualizar() {
        console.log("Voy aditar");
        const config = {
          headers: {
            "content-type": "multipart/form-data",
          },
        };
  
        let formData = new FormData();
        var i = 0;
        // this.documentoIdentidadForm.forEach(element => {
        //   if(element.update_file){
        //     formData.append(`documentos[${i}]`, element.file_doc);
        //     i++;
        //   }
        // });
        const json1 = JSON.stringify(this.documentoIdentidadForm);
        formData.append("doc_identidades", json1);
  
        axios
          .post(route("trabajador.actualizar-documentoidentidades", 18), formData)
          .then((response) => {
            this.accion = "Mostrar";
            var j = 0;
            response.data.listaDocumentos.forEach(element => {
                this.documentoIdentidadForm[j].id =element.id;
                // this.documentoIdentidadForm[j].archivo_id = element.archivo_id;
                // this.documentoIdentidadForm[j].update_file = false;
                this.documentoIdentidadForm[j].remove = false;
                j++;
            });
            this.show_menszaje(response.data.mensaje, response.data.status);
            this.$emit('registro-completado');
            this.$forceUpdate();
  
          })
          .catch((error) => {
            this.$forceUpdate();
            console.log("Error: " + error);
          });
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
  
      showDocument(valor) {
        // let id_archivo = this.id_archivo == null ? this.info_cv.id : this.id_archivo;
        window.open(process.env.MIX_APP_URL + `api/cv_docente/show/${valor}`,
          "_blanck");
      },
      verNombreArchivo(event, i) {
        // console.log("Nombre Archivo :",event);
        // console.log("valor es ",i);
        this.documentoIdentidadForm[i].status_doc = true;
        this.documentoIdentidadForm[i].file_doc = event.target.files[0];
        this.documentoIdentidadForm[i].has_file = true;
        this.documentoIdentidadForm[i].update_file = true;
        this.documentoIdentidadForm[i].validation_file = true;
        this.files[i].file_doc = event.target.files[0];
        this.$forceUpdate();
        //this.es_pdf = (event.target.files[0].type == "application/pdf") ? true : false
        // this.tamaño_maximo_archivo = (event.target.files[0].size < 2000000) ? true : false;
        // if(this.es_pdf && this.tamaño_maximo_archivo){
        //   this.$forceUpdate();
        //   this.files.file_doc = event.target.files[0];
        //   this.files.status_doc =  true;
        // }
      },
      limpiar() { }
    }
  }
  </script>
  <style scoped>
  /* estilo label */
  .label {
    color: #74788D;
    font-size: 14px;
    font-family: "Poppins", "Arial", "Helvetica Neue", sans-serif;
  }
  
  .input {
    border: #74788D solid 1px;
  }
  
  .truncate-text {
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
  }
  
  .custom-tabs {
    background-color: #f1f1f1;
    /* Replace with your desired color */
  }
  
  .required label::after {
    content: '*';
    color: red;
  }
  
  .required-label {
    display: inline-block;
    margin-right: 5px;
  }
  
  .required-indicator {
    position: absolute;
    top: 0;
    left: 100%;
    margin-left: 5px;
    color: red;
  }
  .input-disabled {
    background-color: #f2f2f2; /* Cambia el color de fondo a un tono más oscuro */
    color: #888; /* Cambia el color del texto a un tono más oscuro */
    cursor: not-allowed; /* Cambia el cursor a "no permitido" */
  }
  </style>
    