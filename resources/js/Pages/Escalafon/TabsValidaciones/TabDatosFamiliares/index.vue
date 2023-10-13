<template>
  <validacion-layout :info_validaciones="info_validaciones">

            <b-card
              style="font-size: 16px; font-family: 'Poppins', 'Arial', 'Helvetica Neue', sans-serif;"
              border-variant="dark"
              header-border-variant="dark"
              header= "Datos Personales del Trabajador"
              header-text-variant="white"
              header-tag="header"
              header-bg-variant="darkred"
              body-bg-variant="white"
              body-border-variant="dark"
              footer=" "
              footer-tag="footer"
              footer-bg-variant="darkred"
              footer-border-variant="dark"
              align="center"
            >
              <b-card-text>
                <!-- Header and footers variants. -->
                <b-row>
                  <b-col class="text-right">
                    <b-badge variant="darkred" align="right">Nombres:</b-badge>
                  </b-col>
                  <b-col class="text-left">
                    <span>
                      <b> {{this.persona.nombres}} </b>
                    </span>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col class="text-right">
                    <b-badge variant="darkred" align="right">Apellido Paterno:</b-badge>
                  </b-col>
                  <b-col class="text-left">
                    <span>
                      <b> {{this.persona.apellido_paterno}} </b>
                    </span>
                  </b-col>
                </b-row>
                <b-row>
                  <b-col class="text-right">
                    <b-badge variant="darkred" align="right">Apellido Materno:</b-badge>
                  </b-col>
                  <b-col class="text-left">
                    <span>
                      <b> {{this.persona.apellido_materno}} </b>
                    </span>
                  </b-col>
                </b-row>
              </b-card-text>
            </b-card>
    <div class="card">
      <div class="card-header">
        <b-row>
          <b-col>
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <inertia-link :href="route('escalafon.dependencias.index')"
                  >Inicio</inertia-link
                >
              </li>
              <li class="breadcrumb-item">
                <inertia-link :href="route('escalafon.dependencias.index')"
                  >Lista de Dependencias</inertia-link
                >
              </li>
              <li class="breadcrumb-item active">{{ accion }} Dependencia</li>
            </ol>
          </b-col>
        </b-row>
        <b-row>
          <b-col cols="auto" class="p-3 mr-auto">
            <b-button variant="warning" v-b-modal.modal-observacion>
              Observacion <b-icon icon="plus-circle"></b-icon>
            </b-button>
            <b-modal
              id="modal-observacion"
              size="xl"
              centered
              title="Observaciones"
              @ok="cambiar_observacion"
            >
              <p class="my-4">
                <b-form-textarea
                  id="textarea"
                  v-model="tempObservacion.observacion"
                  placeholder="Descripcion de la Obsernacion..."
                  rows="3"
                  max-rows="6"
                ></b-form-textarea>
              </p>
            </b-modal>
          </b-col>
          <b-col cols="auto" class="p-3">
            <inertia-link :href="route('escalafon.validaciones.specific',1)">
              <b-button variant="success">Salir</b-button>
            </inertia-link>
          </b-col>
        </b-row>
      </div>
    </div>
    <b-card bg-variant="default" header="Observaciones" class="text-center">
      <b-card-text>{{tempObservacion.observacion}}</b-card-text>
    </b-card>

    <div class="card">
      <b-row>
        <b-col>
          <b-row class="text-center">
            <b-col>
              <span class="p-2 text-white d-block bg-dark">Información registrada por el Trabajador</span>
            </b-col>
          </b-row>

          <div class="card-header" role="tablist">
            <b-card
              no-body
              class="mb-1"
              v-for="(listFamilias, index) in listFamilias"
              :key="index"
            >
              <b-card-header header-tag="header" class="p-1" role="tab">
                <b-button block v-b-toggle="'accordion-' + index" variant="info">
                  {{ listFamilias.tipo_familiar }} {{ index + 1 }}
                </b-button>
              </b-card-header>
              <b-collapse
                :id="'accordion-' + index"
                visible
                accordion="my-accordion"
                role="tabpanel"
              >
              <div>
                <data_form_familia :listFamilias="listFamilias"></data_form_familia>
              </div>
              </b-collapse>
            </b-card>
          </div>
        </b-col>
        <b-col>
          <b-row class="text-center">
            <b-col>
              <span class="p-2 text-white d-block bg-dark">Información registrada en Recursos Humanos</span>
            </b-col>
          </b-row>
          <div class="card-header" role="tablist">
            <b-card
              no-body
              class="mb-1"
              v-for="(listFamiliasTemp, index) in listFamiliasTemp"
              :key="index"
            >
              <b-card-header header-tag="header" class="p-1" role="tab">
                <b-button block v-b-toggle="'accordion-' + index" variant="info">
                  {{ listFamiliasTemp.tipo_familiar }} {{ index + 1 }}
                </b-button>
              </b-card-header>
              <b-collapse
                :id="'accordion-' + index"
                visible
                accordion="my-accordion"
                role="tabpanel"
              >
              <div>
                <data_form_familia :listFamilias="listFamiliasTemp"></data_form_familia>
              </div>
              </b-collapse>
            </b-card>

          </div>
        </b-col>
      </b-row>
    </div>

    <div class="card">
      <b-row>
        <b-col>
          <div class="card-header">
            <b-row class="text-center">
              <!-- <b-col>
                <b-button variant="warning">Editar</b-button>
              </b-col> -->
              <b-col>
                <b-button variant="success" @click="completo">Completo</b-button>
              </b-col>
              <b-col>
                <b-button variant="danger" @click="incompleto">Incompleto</b-button>
              </b-col>
            </b-row>
          </div>
        </b-col>
        <b-col> </b-col>
      </b-row>
    </div>
  </validacion-layout>
</template>

<script>
import ValidacionLayout from "@/Layouts/ValidacionLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";
import data_form_familia from "@/Components/data-familia.vue";

export default {
  name: "escalafon.dependencias.show",
  props: [
    "info_validaciones",
    "info_validacion",
    "temp_info_familiares",
    "info_familiares",
    "persona_id",
    "persona"
  ],
  components: {
    ValidacionLayout,
    TableCargoLaboral,
    FormCargoLaboral,
    data_form_familia,
  },
  data() {
    //const responseTipoInstituciones = await axios.get(`escalafon/tipo_instituciones`);
    //const responseUbigeos = await axios.get(`escalafon/ubigeos`);
    //console.log(responseTipoInstituciones);
    //console.log(responseUbigeos);
    return {
      accion: "",
      tempObservacion: {
        observacion: "",
      },
      institucionForm: {
        parent_id: null,
      },
      // ejemplo para los selects
      selected: null,
      options: [{ value: null, text: "Seleccione una opcion" }],
      listFamilias: [],
      listFamiliasTemp: [],
      familiarForm: {
        nombres: null,
        apellido_paterno: null,
        apellido_materno: null,
        nacionalidad: null,
        sexo: null,
        fecha_nacimiento: null,
        correo_principal: null,
        grupo_sanguineo: null,
        telefono: null,
        celular: null,
        estado_civil: "ND",
        es_unsa: null,
        desclaracion_jurada: null,
        paisN: null,
        departamentoN: null,
        provinciaN: null,
      },
      state_registro: false,
      // datapicker'
      optionPais: [],
      optionDepartamentoN: [],
      optionProvinciaN: [],
      optionDistritoN: [],
      optionGrupoSanguineo: [
        // { value: 'A', text: 'A' },
        // { value: 'B', text: 'B' },
        // { value: 'AB', text: 'AB' },
        // { value: 'O', text: 'O' },
        { value: "O-  ", text: "O-  " },
        { value: "O+  ", text: "O+  " },
        { value: "A-  ", text: "A-  " },
        { value: "A+  ", text: "A+  " },
        { value: "B-  ", text: "B-  " },
        { value: "B+  ", text: "B+  " },
        { value: "AB- ", text: "AB- " },
        { value: "AB+ ", text: "AB+ " },
        { value: "AB  ", text: "AB " },
      ],
      form_nacimiento: {
        ubigeo_id: null,
        direccion: null,
        referencia: null,
        tipo: "N",
        persona_id: this.persona_id,
      },
      numeroForm: [
        {
          id: null,
          numero: null,
          descripcion: null,
          estado: null,
        },
      ],
      form: {
        paisN: "PERU",
        departamentoN: null,
        provinciaN: null,
      },
      optionEstadoTelefono: [
        { value: true, text: "ACTIVO" },
        { value: false, text: "INACTIVO" },
      ],
    };
  },
  created() {
    console.log("info_validaciones", this.info_validaciones);
    console.log("info_validacion", this.info_validacion);
    console.log("temp_info_familiares", this.temp_info_familiares);
    console.log("info_familiares", this.info_familiares);
      this.tempObservacion.observacion = this.info_validacion.observacion;
    this.temp_info_familiares.forEach((element) => {
      this.familiarForm = {
        id: element.id,
        nombres: element.nombres,
        apellido_paterno: element.apellido_paterno,
        apellido_materno: element.apellido_materno,
        nacionalidad: element.nacionalidad,
        sexo: element.sexo,
        fecha_nacimiento: element.fecha_nacimiento,
        correo_principal: element.correo_principal,
        estado_civil: element.estado_civil,
        grupo_sanguineo: element.grupo_sanguineo,
        es_unsa: element.trabajador_unsa,
        paisN: element.pais,
        departamentoN: element.departamento,
        provinciaN: element.provincia,
        distritoN: element.distrito,
        direccionN: element.direccion,
        referenciaN: element.referencia,
        tipo_familiar_id: element.tipo_familiar_id,
        numero: element.numero,
        estado: element.estado,
        descripcion: element.descripcion,
        tipo_familiar: element.tipo_familia.descripcion,
      };
      this.listFamilias.push(this.familiarForm);
    });

    this.info_familiares.forEach((element) => {
      this.familiarForm = {
        id: element.id,
        nombres: element.nombres,
        apellido_paterno: element.apellido_paterno,
        apellido_materno: element.apellido_materno,
        nacionalidad: element.nacionalidad,
        sexo: element.sexo,
        fecha_nacimiento: element.fecha_nacimiento,
        correo_principal: element.correo_principal,
        estado_civil: element.estado_civil,
        grupo_sanguineo: element.grupo_sanguineo,
        es_unsa: element.trabajador_unsa,
        paisN: element.pais,
        departamentoN: element.departamento,
        provinciaN: element.provincia,
        distritoN: element.distrito,
        direccionN: element.direccion,
        referenciaN: element.referencia,
        tipo_familiar_id: element.tipo_familiar_id,
        numero: element.numero,
        estado: element.estado,
        descripcion: element.descripcion,
        tipo_familiar: element.tipo_familia.descripcion,
      };
      this.listFamiliasTemp.push(this.familiarForm);
    });

    //this.tempObservacion.observacion = this.info_validacion.observacion;
    this.accion = "Mostrar";

    // this.form.paisN = this.info_familiar.pais;
    //   this.form.departamentoN = this.info_familiar.departamento;
    //   this.form.provinciaN = this.info_familiar.provincia;
    this.temp_info_familiares.provincia = null;
    this.loadPaises();
    this.loadDepartamentos();
  },
  computed: {
    validar_nombre() {
      if (this.state_registro)
        return this.familiarForm.nombres == null
          ? false
          : this.familiarForm.nombres.length > 0 &&
              this.familiarForm.nombres.length <= 50;
      return this.familiarForm.nombres == null
        ? null
        : this.familiarForm.nombres.length > 0 && this.familiarForm.nombres.length <= 50;
    },
    validar_apellidoP() {
      if (this.state_registro)
        return this.familiarForm.apellido_paterno == null
          ? false
          : this.familiarForm.apellido_paterno.length > 0 &&
              this.familiarForm.apellido_paterno.length <= 50;
      return this.familiarForm.apellido_paterno == null
        ? null
        : this.familiarForm.apellido_paterno.length > 0 &&
            this.familiarForm.apellido_paterno.length <= 50;
    },
    validar_apellidoM() {
      if (this.state_registro)
        return this.familiarForm.apellido_materno == null
          ? false
          : this.familiarForm.apellido_materno.length > 0 &&
              this.familiarForm.apellido_materno.length <= 50;
      return this.familiarForm.apellido_materno == null
        ? null
        : this.familiarForm.apellido_materno.length > 0 &&
            this.familiarForm.apellido_materno.length <= 50;
    },
    validar_correoP() {
      const email_pattern = /^[a-z0-9!#$%&'+/=?^_`{|}~-]+(?:\.[a-z0-9!#$%&'+/=?^_`{|}~-]+)@(?:[a-z0-9](?:[a-z0-9-][a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/;
      if (this.state_registro)
        return this.familiarForm.correo_principal == null
          ? false
          : email_pattern.test(this.familiarForm.correo_principal) &&
              this.familiarForm.correo_principal.length > 0 &&
              this.familiarForm.correo_principal.length < 251;
      return this.familiarForm.correo_principal == null
        ? null
        : email_pattern.test(this.familiarForm.correo_principal) &&
            this.familiarForm.correo_principal.length > 0 &&
            this.familiarForm.correo_principal.length < 251;
    },
    validar_sexo() {
      if (this.state_registro)
        return this.familiarForm.sexo == null
          ? false
          : this.familiarForm.sexo.length > 0 && this.familiarForm.sexo.length < 251;
      return this.familiarForm.sexo == null
        ? null
        : this.familiarForm.sexo.length > 0 && this.familiarForm.sexo.length < 251;
    },
    validar_es_unsa() {
      return this.state_registro && this.familiarForm.es_unsa == null ? false : true;
    },
    validar_nacionalidad() {
      return this.state_registro && this.familiarForm.nacionalidad == null ? false : true;
    },
    validar_fechaN() {
      if (this.state_registro)
        return this.familiarForm.fecha_nacimiento == null
          ? false
          : this.familiarForm.fecha_nacimiento.length > 0 &&
              this.familiarForm.fecha_nacimiento.length < 251;
      return this.familiarForm.fecha_nacimiento == null
        ? null
        : this.familiarForm.fecha_nacimiento.length > 0 &&
            this.familiarForm.fecha_nacimiento.length < 251;
    },
    validar_declaracion_jurada() {
      return this.state_registro && this.familiarForm.desclaracion_jurada == null
        ? false
        : true;
    },
    validar_departamentoN() {
      return this.state_registro && this.form.departamentoN == null ? false : true;
    },
    validar_provinciaN() {
      return this.state_registro && this.form.provinciaN == null ? false : true;
    },
    validar_distritoN() {
      return this.state_registro && this.form_nacimiento.ubigeo_id == null ? false : true;
    },
    validar_direccionN() {
      if (this.state_registro)
        return this.form_nacimiento.direccion == null
          ? false
          : this.form_nacimiento.direccion.length > 0 &&
              this.form_nacimiento.direccion.length < 251;
      return this.form_nacimiento.direccion == null
        ? null
        : this.form_nacimiento.direccion.length > 0 &&
            this.form_nacimiento.direccion.length < 251;
    },
    validar_referenciaN() {
      if (this.state_registro)
        return this.form_nacimiento.referencia == null
          ? false
          : this.form_nacimiento.referencia.length > 0 &&
              this.form_nacimiento.referencia.length < 251;
      return this.form_nacimiento.referencia == null
        ? null
        : this.form_nacimiento.referencia.length > 0 &&
            this.form_nacimiento.referencia.length < 251;
    },
    validar_grupoS() {
      return this.state_registro && this.familiarForm.grupo_sanguineo == null
        ? false
        : true;
    },
  },
  watch: {
    // "listFamilias.0.departamentoN" (val) {
    //   // console.log("departamento_ xzczxczxczxcx"+val);
    //   if (val != null) {
    //     this.loadProvinciasN(val);
    //     // if(this.accion == 'Crear' || this.accion == 'Editar'){
    //     //   this.temp_info_familiares.provincia = null;
    //     //   this.temp_info_familiares.ubigeo_id = null;
    //     // }
    //   }
    // },

    // listFamilias: {
    
    //   handler: function (val, oldVal) {
    
    //     val.forEach((element, index) => {
   
    //       this.loadProvinciasN(element.departamentoN);
    //       if(this.loadProvinciasN(element.departamentoN) != null)
    //         this.loadDistritosN(element.provinciaN);
    
    //     });
    //   },
    //   deep: true,
    // },


    // "listFamilias.1.departamentoN" (val) {
    //   // console.log("departamento_ xzczxczxczxcx"+val);
    //   if (val != null) {
    //     this.loadProvinciasN(val);
    //     // if(this.accion == 'Crear' || this.accion == 'Editar'){
    //     //   this.temp_info_familiares.provincia = null;
    //     //   this.temp_info_familiares.ubigeo_id = null;
    //     // }
    //   }
    // },
    // "listFamilias.provincia"(val) {
    //   if (val != null) {
    //     this.loadDistritosN(val);
    //     if (this.accion == "Crear" || this.accion == "Editar") {
    //       this.form_nacimiento.ubigeo_id = null;
    //     }
    //   }
    // },
    // "temp_info_familiares.pais"(val) {
    //   if (this.form.paisN != "PERU") {
    //     if (this.optionPais.length) {
    //       var found = this.optionPais.find((element) => element.value == this.form.paisN);
    //       this.form_nacimiento.ubigeo_id = found.id;
    //     }
    //   } else {
    //     this.form.departamentoN = null;
    //     this.form.provinciaN = null;
    //     this.form_nacimiento.ubigeo_id = null;
    //   }
    // },
  },
  methods: {
    // selecionar(e){
    //   this.loadProvinciasN(e);
    //   //console.log("m"+e);
    // },
    async loadPaises() {
      await axios
        .get(`api/ubigeos/paises`)
        .then((response) => {
          this.optionPais.push(response.data);
        })
        .catch((error) => {
          console.log(error);
        });
    },
    async loadDepartamentos() {
      await axios
        .get(`api/ubigeos/departamentos`)
        .then((response) => {
          this.optionDepartamentoN = response.data;
        })
        .catch((error) => {
          console.log(error);
        });
    },
    async loadProvinciasN(departamento_id) {
      await axios
        .get(`api/ubigeos/${departamento_id}/provincias`)
        .then((response) => {
          this.optionProvinciaN.push(response.data);
          // this.listFamilias[index].provinciaN = response.data;
        })
        .catch((error) => {
          console.log(error);
        });
    },
    async loadDistritosN(provincia_id) {
      await axios
        .get(`api/ubigeos/${provincia_id}/distritos`)
        .then((response) => {
          this.optionDistritoN.push(response.data);
        })
        .catch((error) => {
          console.log(error);
        });
    },
    AddDistrito(val) {
      if (val != null) {
        this.loadProvinciasN(val);
        console.log("Ingrese para el Llenado");
      }
    },
    v_telefono(idx) {
      if (this.state_registro)
        return this.numeroForm[idx].numero == null
          ? false
          : this.numeroForm[idx].numero.length >= 6 &&
              this.numeroForm[idx].numero.length <= 15;
      return this.numeroForm[idx].numero == null
        ? null
        : this.numeroForm[idx].numero.length >= 6 &&
            this.numeroForm[idx].numero.length <= 15;
    },

    v_descricion(idx) {
      if (this.state_registro)
        return this.numeroForm[idx].descripcion == null
          ? false
          : this.numeroForm[idx].descripcion.length > 3 &&
              this.numeroForm[idx].descripcion.length <= 50;
      return this.numeroForm[idx].descripcion == null
        ? null
        : this.numeroForm[idx].descripcion.length > 3 &&
            this.numeroForm[idx].descripcion.length <= 50;
    },

    v_estado(idx) {
      return this.state_registro && this.numeroForm[idx].estado == null ? false : true;
    },
    isText(event) {
      if (!/^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$/g.test(event.key) || event.key === ".")
        return event.preventDefault();
    },
    formatter(value) {
      return String(value).substring(0, 50).toUpperCase();
    },
    formatter_minus(value) {
      return String(value).substring(0, 50).toLowerCase();
    },
    registrar() {
      this.$inertia.post(route("escalafon.dependencias.store"), this.institucionForm);
    },
    actualizar() {
      // debugger;
      console.log("this.legajoForm:", this.institucionForm);
      this.$inertia.put(
        route("escalafon.dependencias.update", [this.dependencia.id]),
        this.institucionForm
      );
    },
    cambiar_observacion() {
      console.log("observacionessss");
            this.tempObservacion.id=this.info_validacion.id;
      axios.post(route("escalafon.cambiar_observacion"), this.tempObservacion);
      this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 2);
      //this.$inertia.put(
        //route("escalafon.observaciones.cambiar_observacion", [this.info_validacion.id]),
        //this.tempObservacion
      //);
      //this.$inertia.put(route("escalafon.estados.cambiar_estado", [this.info_validacion.id]), 2);
    },
    completo() {
      this.$inertia.put(
        route("escalafon.estados.cambiar_estado", [this.info_validacion.id]),
        1
      );
    },
    incompleto() {
      this.$inertia.put(
        route("escalafon.estados.cambiar_estado", [this.info_validacion.id]),
        2
      );
    },
    cancelar() {
      this.$inertia.get(route("escalafon.dependencias.index"));
    },
  },
};
</script>
<style scoped>
::v-deep .nav-pills .mytab .nav-link:not(.active) {
  background-color: #f6f6f6 !important;
}

::v-deep .nav-pills .mytab .nav-link {
  background-color: #64001d !important;
}

.tab-content > .tab-pane {
  border: 1px solid;
  border-left: 0px none;
  border-color: #f6f6f6;
}
</style>