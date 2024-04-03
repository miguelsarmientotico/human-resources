<template>
  <div>
    <b-card 
      style="
        font-size: 16px;
        font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;
      "
      border-variant="secondary"
      :header="`Información de Vacuna`"
      header-bg-variant="secondary"
      header-text-variant="white"
    >
    <b-alert v-if="this.observaciones != null" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación: </b>{{ this.observaciones }} </b-alert>
      <div class="pb-3">
        <b-button
          pill
          size="sm"
          variant="success"
          class="text-center"
          v-b-modal.modal-create
          >
          <b-icon icon="plus-circle-fill" size="sm" variant="light"></b-icon>
          Añadir Vacuna&nbsp;&nbsp;&nbsp;
        </b-button>
      </div>
      <b-modal ref="modal-create" id="modal-create" hide-footer centered title="Registrar Vacunacion">
        <FormulateForm
          @submit="create"
        >
          <FormulateInput
            type="select"
            name="tipo_vacuna_id"
            label="Tipo de Vacunacion"
            placeholder="Seleccione una opcion"
            validation="required"
            :options="lista_tipo_vacunaciones"
            :validation-messages="{ required: 'Seleccione un tipo de Vacunacion' }"
          />
          <FormulateInput
            type="number"
            name="numero_dosis"
            label="Numero de dosis que recibio"
            validation="required|number"
            :validation-messages="{ 
              number: 'Ingrese un numero',
              required: 'El numero de dosis es requerido'
            }"
            min="1"
            max="5"
          />
          <FormulateInput
            type="date"
            name="fecha_vacuna"
            label="Fecha en la que recibio la ultima dosis"
            validation="required"
            :validation-messages="{ required: 'La Fecha es requerida' }"
          />
          <FormulateInput
            type="text"
            name="fabricante_lote"
            label="Fabricante"
          />
          <FormulateInput
            type="text"
            name="lugar_direccion"
            label="Lugar de Vacunacion"
            validation="required"
            :validation-messages="{ required: 'El lugar de Vacunacion es requerido' }"
          />
          <FormulateInput
            type="file"
            name="archivo"
            label="Documentos de Vacunacion"
            help="Seleccione un PDF"
            upload-behavior="delayed"
            validation="mime:application/pdf"
            :validation-messages="{ required: 'El Documento es requerido' }"
            @input="handleFileChange"
          />
          <FormulateInput type="submit" name="guardar" />
        </FormulateForm>
      </b-modal>
      <b-modal ref="modal-update" id="modal-update" hide-footer centered title="Actualizar Vacunacion">
        <FormulateForm
          @submit="update"
          :values="dataUpdate"
        >
          <FormulateInput
            type="select"
            name="tipo_vacuna_id"
            label="Tipo de Vacunacion"
            placeholder="Seleccione una opcion"
            validation="required"
            :options="lista_tipo_vacunaciones"
            :validation-messages="{ required: 'Seleccione un tipo de Vacunacion' }"
          />
          <FormulateInput
            type="number"
            name="numero_dosis"
            label="Numero de dosis que recibio"
            validation="required|number"
            min="1"
            max="5"
            :validation-messages="{ 
              required: 'El numero de dosis es requerido',
              number: 'Ingrese un numero'
            }"
          />
          <FormulateInput
            type="date"
            name="fecha_vacuna"
            label="Fecha en la que recibio la ultima dosis"
            validation="required"
            :validation-messages="{ required: 'La Fecha es requerida' }"
          />
          <FormulateInput
            type="text"
            name="fabricante_lote"
            label="Fabricante"
          />
          <FormulateInput
            type="text"
            name="lugar_direccion"
            label="Lugar de Vacunacion"
            validation="required"
            :validation-messages="{ required: 'El lugar de Vacunacion es requerido' }"
          />
          <FormulateInput
            type="file"
            name="archivo"
            label="Documentos de Vacunacion:"
            help="Seleccione un PDF"
            upload-behavior="delayed"
            accept="application/pdf"
            @input="handleFileChange"
          />
          <FormulateInput type="submit" name="Actualizar" />
        </FormulateForm>
      </b-modal>
      <b-modal id="modal-detail" centered title="Detalle Vacunacion">
        <p class="my-4">modal de detail</p>
      </b-modal>
      <b-container class="bv-example-row" >
        <b-row cols="12" cols-sm="12" cols-md="12" cols-lg="12">
          <template v-for="info_vacuna in list_vacunaciones" >
            <b-card
              :title="info_vacuna.tipo_vacuna.descripcion"
              img-top
              tag="article"
              style="max-width: 20rem; background-color: rgba(249, 89, 112, 0.08)"
              class="mb-2"
            >
              <b-card-body>
                <b-row align-v="center">
                  <strong>Fecha de Vacuna: </strong> {{ info_vacuna.fecha_vacuna }}
                </b-row>
                <b-row align-v="center">
                  <strong>Numero de Dosis: </strong> {{ info_vacuna.numero_dosis }}
                </b-row>
                <b-row align-v="center">
                  <strong>Fabricante: </strong> {{ info_vacuna.fabricante_lote }}
                </b-row>
                <b-row align-v="center">
                  <strong>Lugar de Vacunacion: </strong> {{ info_vacuna.lugar_direccion }}
                </b-row>
                <b-row align-v="center" class="mt-1">
                  <b-button 
                    variant="primary"
                    @click="showDocument(info_vacuna.documento_legajo.archivo_id)"
                  >
                    Ver Documento
                  </b-button>
                </b-row>
                <b-row align-v="center" class="mt-2 justify-content-between">
                  <!--

                  -->
                  <b-button 
                    variant="success"
                    v-b-modal.modal-update
                    @click="openUpdate(info_vacuna)"
                  >
                    Editar
                  </b-button>
                  <b-button 
                    variant="danger"
                    @click="eliminar(info_vacuna.id)"
                  >
                    Eliminar
                  </b-button>
                </b-row>
              </b-card-body>
            </b-card>
          </template>
        </b-row>
      </b-container>
    </b-card>
  </div>
</template>
<script>
export default {
  name: "tabs-vacunaciones",
  props: {
    persona_id: Number,
    info_vacunas: Array,
    rol: Number,
    info_vacunas_obs: Object,
  },
  data() {
    return {
      lista_tipo_vacunaciones: [],
      dataUpdate: {},
      observaciones:null,
      list_vacunaciones: [],
      valuesVacunacionForm: {
        file: null
      },
    };
  },
  inject: ['info_validacion_vacunaciones'],
  created(){
    if(this.info_vacunas_obs != null) this.observaciones = this.info_vacunas_obs.observacion;
    this.list(this.info_validacion_vacunaciones.id);
    this.listTipoVacuna();
  },
  methods: {
    openUpdate: function(item){
      console.log('item update', item);
      this.dataUpdate = {
        ...item,
        numero_dosis: parseInt(item.numero_dosis),
        archivo: [{
          name: item.documento_legajo.archivo.alias,
          url: 'http://via.placeholder.com/350x150.png'
        }]
      };
    },
    handleFileChange: function(value){
      this.valuesVacunacionForm.file = value.files[0].file;
    },
    handleSubmit: async function(){
      await this.create(this.values);
    },
    list: async function(id){
      const res = await axios.get(`escalafon/trabajador/vacunacion/${id}`);
      if(res.status === 200){
        this.list_vacunaciones = res.data;
        console.log("Mi Lista es",this.list_vacunaciones);
        this.$emit('registro-completado',{numero:9,arreglo:this.list_vacunaciones});
      }
      else{
        console.log('error en la peticion');
        return [];
      }
    },
    create: async function(form){
      form = {
        ...form,
        numero_dosis: parseInt(form.numero_dosis),
        info_validacion_id: this.info_validacion_vacunaciones.id,
        archivo: form.archivo,
        file: this.valuesVacunacionForm.file,
      };
      let formData = new FormData();
      for (const key in form) {
        formData.append(key, form[key]);
      }
      const res = await axios.post(`escalafon/trabajador/vacunacion`, formData, {
        headers: {
          "Content-Type": "multipart/form-data",
        },
        
      });
      
      this.$refs['modal-create'].hide();
      this.list(this.info_validacion_vacunaciones.id);
      
    },
    update: async function(form){
      form = {
        ...form,
        numero_dosis: parseInt(form.numero_dosis),
        info_validacion_id: this.info_validacion_vacunaciones.id,
        archivo: form.archivo,
      };
      if(this.valuesVacunacionForm.file.type === "application/pdf"){
        form.file = this.valuesVacunacionForm.file;
      }
      let formData = new FormData();
      for (const key in form) {
        formData.append(key, form[key]);
      }
      const res = await axios.post(`escalafon/trabajador/vacunacion/actualizar`, formData, {
        headers: {
          "Content-Type": "multipart/form-data",
        },
      });
      this.$refs['modal-update'].hide();
      this.list(this.info_validacion_vacunaciones.id);
     
    },
    remove: async function(id){
      const res = await axios.delete(`escalafon/trabajador/vacunacion/${id}`);
      this.list(this.info_validacion_vacunaciones.id);
      //this.emit('registro-completado');
    },
    eliminar(id) {
      this.$bvModal
        .msgBoxConfirm("¿Esta seguro que quiere eliminar la Vacunacion?", {
          title: "Eliminar Vacunacion",
          okVariant: "danger",
          okTitle: "SI",
          cancelTitle: "NO",
          centered: true,
        })
        .then((value) => {
          if (value) {
            axios.delete(`escalafon/trabajador/vacunacion/${id}`).then(()=>{
              //this.refreshTable();
              this.list(this.info_validacion_vacunaciones.id);
            
            });
          }
        });
    },
    showDocument(id_documento) {
      console.log(id_documento);
      if (id_documento != null || id_documento != '') {
        const urlDoc = process.env.MIX_APP_URL + `api/documentos_general/show/${id_documento}`;
        window.open(urlDoc, '_blank');
      } else {
        this.stateDoc = false;
      }
    },
    listTipoVacuna: async function(id){
      const res = await axios.get(`escalafon/trabajador/vacunacion/tipos`);
      if(res.status === 200){
        this.lista_tipo_vacunaciones = res.data;
      }
      else{
        console.log('error en la peticion');
        return [];
      }
    },
  },
};
//<b-alert v-if="this.observaciones != 'S/O'" show variant="danger" style="margin-bottom: 0rem; important!"><b>Observación: </b>{{ this.observaciones }} </b-alert>
</script>
<style scoped>
.label {
  color: #74788d;
  font-size: 14px;
  font-family: "Poppins", "Arial", "Helvetica Neue", sans-serif;
}
.input {
  border: #74788d solid 1px;
}
</style>